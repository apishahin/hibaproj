<?php

namespace App\Http\Controllers;

use App\Models\Handover;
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
            'note' => ['nullable', 'string', 'max:500'],
            'safe_hub_id' => ['nullable', 'exists:safe_hubs,id'],
        ], [], ['note' => 'বার্তা']);

        $fail = function (string $message) use ($request, $listing) {
            if ($request->expectsJson()) {
                return response()->json(['requested' => false, 'message' => $message], 422);
            }

            return back()->withErrors(['request' => $message])->withInput();
        };

        if ($listing->donor_id === $user->id) {
            return $fail('এটি আপনার নিজের দেওয়া উপহার — নিজেই অনুরোধ করা যাবে না।');
        }

        if ($listing->status !== 'approved') {
            return $fail('এই উপহারটি এখন অনুরোধের জন্য খোলা নেই (' . $listing->statusLabel() . ')।');
        }

        $already = Handover::where('listing_id', $listing->id)
            ->where('recipient_id', $user->id)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->exists();

        if ($already) {
            return $fail('আপনি ইতিমধ্যেই এই উপহারের জন্য অনুরোধ পাঠিয়েছেন।');
        }

        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $listing->donor_id,
            'recipient_id' => $user->id,
            'safe_hub_id' => $data['safe_hub_id'] ?? $listing->preferred_hub_id,
            'coordination_note' => $data['note'] ?? null,
            'status' => 'pending_acceptance',
            'scheduled_at' => null, // উপহারদাতা সম্মতি দিলে সময় ঠিক হবে
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'requested' => true,
                'count' => $this->pendingCount($listing),
                'message' => 'অনুরোধ পাঠানো হয়েছে — উপহারদাতার সম্মতির অপেক্ষায়। রেফারেন্স ' . $handover->reference_code,
            ]);
        }

        return redirect()->route('handovers.show', $handover)
            ->with('status', 'অনুরোধ পাঠানো হয়েছে। উপহারদাতা সম্মতি দিলে হাব ও সময় নির্ধারিত হবে। রেফারেন্স ' . $handover->reference_code);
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

        $handover->recipient?->notify(new \App\Notifications\HibaNotice(
            'আপনার অনুরোধ গৃহীত হয়েছে',
            'রেফারেন্স '.$handover->reference_code.' — অনুমোদিত সেফ হাবে সময়মতো আসুন।',
            'handshake',
            route('handovers.show', $handover),
        ));

        return back()->with('status', 'অনুরোধ গৃহীত — উপহারটি সংরক্ষিত হয়েছে। হাব ও সময় নির্ধারণ করুন।');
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

        if ($request->expectsJson()) {
            return response()->json(['cancelled' => true, 'message' => 'অনুরোধ প্রত্যাহার করা হয়েছে।']);
        }

        return back()->with('status', 'অনুরোধ প্রত্যাহার করা হয়েছে।');
    }

    private function pendingCount(Listing $listing): int
    {
        return Handover::where('listing_id', $listing->id)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->count();
    }
}
