<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\Listing;
use Illuminate\Http\Request;

/**
 * "অনুরোধ" — যে কেউ অনুমোদিত উপহারের জন্য অনুরোধ পাঠাতে পারেন।
 * অনুরোধ = pending_acceptance অবস্থার হস্তান্তর, যেখানে হাব/সময় এখনো ঠিক হয়নি
 * এবং উপহারদাতার সম্মতির অপেক্ষা। সম্মতি দিলে (HandoverController@accept)
 * লিস্টিং reserved হয় — তখনই হাব ও সময় নির্ধারিত হয়।
 */
class GiftRequestController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $user = $request->user();

        $data = $request->validate([
            // পপআপের বার্তা (hibav2 ধাঁচে) — আবশ্যক, অন্তত ১০ অক্ষর
            'note' => ['required', 'string', 'min:10', 'max:1000'],
            'safe_hub_id' => ['nullable', 'exists:safe_hubs,id'],
            'preferred_at' => ['nullable', 'date', 'after:now'],
            // কীভাবে নিতে চান — দাতা দেখবেন, বাধ্যতামূলক নয়
            'handover_methods' => ['nullable', 'array'],
            'handover_methods.*' => ['string', 'in:safe_hub,public_landmark,courier,self_drop,pickup'],
        ], [
            'note.required' => __t('প্রতিবেশীর জন্য অন্তত একটি ছোট বার্তা লিখুন।'),
            'note.min' => __t('বার্তাটি অন্তত ১০ অক্ষরের হতে হবে।'),
            'preferred_at.after' => __t('একটি ভবিষ্যতের সময় বেছে নিন।'),
        ], ['note' => __t('বার্তা'), 'preferred_at' => __t('সময়')]);

        $fail = function (string $message) use ($request, $listing) {
            if ($request->expectsJson()) {
                return response()->json(['requested' => false, 'message' => $message], 422);
            }

            return back()->withErrors(['request' => $message])->withInput();
        };

        if ($listing->donor_id === $user->id) {
            return $fail(__t('এটি আপনার নিজের দেওয়া উপহার — নিজেই অনুরোধ করা যাবে না।'));
        }

        if ($listing->status !== 'approved') {
            return $fail(__t('এই উপহারটি এখন অনুরোধের জন্য খোলা নেই (') . $listing->statusLabel() . ')।');
        }

        $already = Handover::where('listing_id', $listing->id)
            ->where('recipient_id', $user->id)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->exists();

        if ($already) {
            return $fail(__t('আপনি ইতিমধ্যেই এই উপহারের জন্য অনুরোধ পাঠিয়েছেন।'));
        }

        // ন্যায্য অংশগ্রহণ: ন্যূনতম উপহার-অবদান অ্যাডমিন চালু/বন্ধ ও সীমা নির্ধারণ করেন।
        if (setting_bool('requests.require_published_gift', true)) {
            $requiredGifts = max(1, min(20, (int) setting('requests.min_approved_gifts', 1)));
            $publishedGifts = Listing::where('donor_id', $user->id)->whereNotNull('approved_at')->count();
            if ($publishedGifts < $requiredGifts) {
                return $fail(__t('অনুরোধ পাঠাতে আগে অন্তত ').\App\Support\Locale::number($requiredGifts).__t('টি উপহার প্রকাশিত ও অনুমোদিত হতে হবে। এখন আপনার প্রকাশিত উপহার ').\App\Support\Locale::number($publishedGifts).__t('টি।'));
            }
        }

        // ০ = সীমাহীন; নইলে একই সময়ে চলমান অনুরোধের সংখ্যা অ্যাডমিনের সীমার মধ্যে রাখি।
        $maxActiveRequests = max(0, min(100, (int) setting('requests.max_active_per_user', 0)));
        if ($maxActiveRequests > 0) {
            $activeRequests = Handover::where('recipient_id', $user->id)
                ->whereNotNull('listing_id')
                ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])
                ->count();
            if ($activeRequests >= $maxActiveRequests) {
                return $fail(__t('একসাথে সর্বোচ্চ ').\App\Support\Locale::number($maxActiveRequests).__t('টি সক্রিয় অনুরোধ রাখা যাবে। আগের অনুরোধ শেষ বা বাতিল করে আবার চেষ্টা করুন।'));
            }
        }

        // আগে প্রত্যাহার/বাতিল করা অনুরোধ থাকলে সেটিই আবার জাগিয়ে দিই (নতুন সারি নয়)
        $revivable = Handover::where('listing_id', $listing->id)
            ->where('recipient_id', $user->id)
            ->whereIn('status', ['cancelled', 'no_show'])
            ->latest()
            ->first();

        // হস্তান্তরের উপায় ও সময় — অনুরোধের নোটেই লিখে রাখি, দাতা হস্তান্তর পাতায় দেখেন
        $note = $data['note'];
        if (! empty($data['handover_methods'])) {
            $labels = [
                'safe_hub' => __t('সেফ হাব'),
                'public_landmark' => __t('পাবলিক ল্যান্ডমার্ক'),
                'courier' => __t('কুরিয়ার'),
                'self_drop' => __t('দাতা নিজে পৌঁছে দেবেন'),
                'pickup' => __t('গ্রহীতা নিজে এসে নেবেন'),
            ];
            $picked = array_filter(array_map(fn ($k) => $labels[$k] ?? null, $data['handover_methods']));
            $note .= "\n\nপছন্দের উপায়: " . implode(', ', $picked);
        }
        if (! empty($data['preferred_at'])) {
            $note .= "\n\nগ্রহণের সময়: " . \Illuminate\Support\Carbon::parse($data['preferred_at'])->isoFormat('D MMMM YYYY, h:mm A');
        }

        $attrs = [
            'listing_id' => $listing->id,
            'donor_id' => $listing->donor_id,
            'recipient_id' => $user->id,
            'safe_hub_id' => $data['safe_hub_id'] ?? $listing->preferred_hub_id,
            'coordination_note' => $note,
            'status' => 'pending_acceptance',
            'scheduled_at' => null, // উপহারদাতা সম্মতি দিলে সময় ঠিক হবে
        ];

        $handover = $revivable
            ? tap($revivable)->update($attrs)
            : Handover::create($attrs);

        // অনুরোধের মূল বার্তাটিও একই thread-এ রাখি, যেন দাতা চ্যাটে পড়ে উত্তর দিতে পারেন।
        HandoverMessage::create([
            'handover_id' => $handover->id,
            'sender_id' => $user->id,
            'body' => $note,
        ]);
        foreach ([$handover->donor_id, $handover->recipient_id] as $userId) {
            \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.' . $userId);
        }

        // v19 — উপহারদাতাকে জানাই: কেউ তাঁর উপহার চেয়েছেন (ইন-অ্যাপ + ইমেইল/SMS)
        \App\Services\Notify\Notifier::send(
            $listing->donor,
            new \App\Notifications\HibaNotice(
                __t('কেউ আপনার উপহার চেয়েছেন'),
                $user->name.__t(' আপনার "').$listing->title.__t('" উপহারটি চেয়েছেন। রেফারেন্স ').$handover->reference_code.__t(' — সিদ্ধান্ত নিন।'),
                'volunteer_activism',
                route('handovers.show', $handover),
                \App\Services\Notify\Notifier::TYPE_REQUEST,
            ),
            \App\Services\Notify\Notifier::TYPE_REQUEST,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'requested' => true,
                'count' => $this->pendingCount($listing),
                'message' => __t('অনুরোধ পাঠানো হয়েছে — উপহারদাতার সম্মতির অপেক্ষায়। রেফারেন্স ') . $handover->reference_code,
            ]);
        }

        return redirect()->route('handovers.show', $handover)
            ->with('status', __t('অনুরোধ পাঠানো হয়েছে। উপহারদাতা সম্মতি দিলে হাব ও সময় নির্ধারিত হবে। রেফারেন্স ') . $handover->reference_code);
    }

    /** উপহারদাতা অনুরোধ গ্রহণ করলে — লিস্টিং reserved হয়, হাব ও সময় নির্ধারিত হয় */
    public function accept(Request $request, Handover $handover)
    {
        abort_unless($handover->donor_id === $request->user()->id, 403);
        abort_unless($handover->status === 'pending_acceptance', 403);

        $handover->update([
            'status' => 'scheduled',
            'scheduled_at' => $handover->scheduled_at ?? now()->addDays(2),
        ]);

        $handover->listing?->update(['status' => 'reserved']);

        \App\Services\Notify\Notifier::send(
            $handover->recipient,
            new \App\Notifications\HibaNotice(
                __t('আপনার অনুরোধ গৃহীত হয়েছে'),
                __t('রেফারেন্স ').$handover->reference_code.__t(' — অনুমোদিত সেফ হাবে সময়মতো আসুন।'),
                'handshake',
                route('handovers.show', $handover),
                \App\Services\Notify\Notifier::TYPE_REQUEST,
            ),
            \App\Services\Notify\Notifier::TYPE_REQUEST,
        );

        return back()->with('status', __t('অনুরোধ গৃহীত — উপহারটি সংরক্ষিত হয়েছে। হাব ও সময় নির্ধারণ করুন।'));
    }

    /** উপহারদাতা অনুরোধ প্রত্যাখ্যান করলে */
    public function cancel(Request $request, Handover $handover)
    {
        abort_unless(
            $handover->recipient_id === $request->user()->id || $handover->donor_id === $request->user()->id,
            403
        );
        abort_unless($handover->status === 'pending_acceptance', 403);

        $handover->update(['status' => 'cancelled']);

        if ($handover->listing_id) {
            $hasOtherCommitted = Handover::where('listing_id', $handover->listing_id)
                ->whereKeyNot($handover->id)
                ->whereIn('status', ['scheduled', 'at_hub'])
                ->exists();
            if (! $hasOtherCommitted && $handover->listing?->status === 'reserved') {
                $handover->listing->update(['status' => 'approved']);
            }
        }

        if ($handover->wish_id && $handover->wish?->status === 'matched') {
            $hasOtherActiveOffer = Handover::where('wish_id', $handover->wish_id)
                ->whereKeyNot($handover->id)
                ->whereNotIn('status', ['cancelled', 'no_show', 'completed'])
                ->exists();
            if (! $hasOtherActiveOffer) {
                $handover->wish->update(['status' => 'open']);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['cancelled' => true, 'message' => __t('অনুরোধ প্রত্যাহার করা হয়েছে।')]);
        }

        return back()->with('status', __t('অনুরোধ প্রত্যাহার করা হয়েছে।'));
    }

    private function pendingCount(Listing $listing): int
    {
        return Handover::where('listing_id', $listing->id)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->count();
    }
}
