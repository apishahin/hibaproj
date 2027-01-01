<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\Listing;
use Illuminate\Http\Request;

/**
 * "অনুরোধ" — যে কেউ অনুমোদিত উপহারের জন্য অনুরোধ পাঠাতে পারেন।
 * অনুরোধ = pending_acceptance অবস্থার হস্তান্তর, যেখানে হাব/সময় এখনো ঠিক হয়নি
 * এবং উপহারদাতার চূড়ান্ত নির্বাচনের অপেক্ষা। দাতা একটি অনুরোধ চূড়ান্ত করলে
 * পণ্য reserve হয়; অন্য অনুরোধগুলো বন্ধ ও সংশ্লিষ্টদের notify করা হয়।
 */
class GiftRequestController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $user = $request->user();
        if (! setting_bool('features.handovers', true)) {
            return $request->expectsJson()
                ? response()->json(['requested' => false, 'message' => __t('নতুন হস্তান্তর অনুরোধ সাময়িকভাবে বন্ধ।')], 423)
                : back()->withErrors(['request' => __t('নতুন হস্তান্তর অনুরোধ সাময়িকভাবে বন্ধ।')]);
        }

        $data = $request->validate([
            // পপআপের বার্তা ঐচ্ছিক; চাইলে শুধু অনুরোধ পাঠানো যাবে
            'note' => ['nullable', 'string', 'max:1000'],
            'quantity' => ['nullable', 'numeric', 'gt:0', 'max:999999999.999', 'regex:/^\d+(?:\.\d{1,3})?$/'],
            'safe_hub_id' => ['nullable', 'exists:safe_hubs,id'],
            'preferred_at' => ['nullable', 'date', 'after:now'],
            // কীভাবে নিতে চান — দাতা দেখবেন, বাধ্যতামূলক নয়
            'handover_methods' => ['nullable', 'array'],
            'handover_methods.*' => ['string', 'in:safe_hub,public_landmark,courier,self_drop,pickup'],
        ], [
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

        $requestedMethods = array_values(array_unique($data['handover_methods'] ?? []));
        $enabledMethodKeys = array_keys(Listing::enabledHandoverOptions());
        if (array_diff($requestedMethods, $enabledMethodKeys) !== []) {
            return $fail(__t('অ্যাডমিন বন্ধ রেখেছেন—এমন হস্তান্তর পদ্ধতি নির্বাচন করা যাবে না।'));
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

        // বাতিল/অনুপস্থিত হস্তান্তরের audit record অক্ষত রাখতে নতুন অনুরোধে নতুন row তৈরি করি।
        // পদ্ধতি structured ভাবে রাখি; অনুরোধের chat message-এ একই তালিকা আবার লিখি না।
        $messageBody = trim($data['note'] ?? '');
        if ($messageBody === '' && $requestedMethods !== []) {
            $messageBody = __t('আমি এই উপহারটি অনুরোধ করছি।');
        }
        $note = $messageBody;
        if ($requestedMethods !== []) {
            $labels = [
                'safe_hub' => __t('সেফ হাব'),
                'public_landmark' => __t('পাবলিক ল্যান্ডমার্ক'),
                'courier' => __t('কুরিয়ার'),
                'self_drop' => __t('দাতা নিজে পৌঁছে দেবেন'),
                'pickup' => __t('গ্রহীতা নিজে এসে নেবেন'),
            ];
            $picked = array_filter(array_map(fn ($k) => $labels[$k] ?? null, $requestedMethods));
            $note .= ($note !== '' ? "\n\n" : '') . 'পছন্দের উপায়: ' . implode(', ', $picked);
        }
        if (! empty($data['preferred_at'])) {
            $timeLine = 'গ্রহণের সময়: ' . \Illuminate\Support\Carbon::parse($data['preferred_at'])->isoFormat('D MMMM YYYY, h:mm A');
            $note .= ($note !== '' ? "\n\n" : '') . $timeLine;
            $messageBody .= ($messageBody !== '' ? "\n\n" : '') . $timeLine;
        }

        $attrs = [
            'listing_id' => $listing->id,
            'requested_quantity' => $listing->allow_partial ? ($data['quantity'] ?? 1) : $listing->quantity_available,
            'donor_id' => $listing->donor_id,
            'recipient_id' => $user->id,
            'safe_hub_id' => $data['safe_hub_id'] ?? $listing->preferred_hub_id,
            'coordination_note' => $note !== '' ? $note : null,
            'requested_handover_methods' => $requestedMethods !== [] ? $requestedMethods : null,
            'donor_selected_handover_method' => null,
            'status' => 'pending_acceptance',
            'scheduled_at' => null, // উপহারদাতা সম্মতি দিলে সময় ঠিক হবে
        ];

        // একই লিস্টিং লক করে অনুরোধ তৈরি করি, যাতে চূড়ান্ত সম্মতির সঙ্গে race না হয়।
        $handover = \Illuminate\Support\Facades\DB::transaction(function () use ($listing, $user, $attrs, $messageBody) {
            $lockedListing = Listing::whereKey($listing->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedListing->status === 'approved', 409, __t('এই উপহারটি এখন আর অনুরোধের জন্য খোলা নেই।'));
            $requestedMilli = (int) round((float) ($lockedListing->allow_partial ? ($attrs['requested_quantity'] ?? 1) : $lockedListing->quantity_available) * 1000);
            $availableMilli = (int) round((float) $lockedListing->quantity_available * 1000);
            abort_if($requestedMilli < 1 || $requestedMilli > $availableMilli, 409, __t('চাওয়া পরিমাণটি আর উপলব্ধ নেই। পরিমাণ দেখে আবার চেষ্টা করুন।'));
            $attrs['requested_quantity'] = number_format($requestedMilli / 1000, 3, '.', '');
            abort_if(Handover::where('listing_id', $lockedListing->id)
                ->where('recipient_id', $user->id)
                ->whereNotIn('status', ['cancelled', 'no_show'])->exists(), 409,
                __t('আপনি ইতিমধ্যেই এই উপহারের জন্য অনুরোধ পাঠিয়েছেন।'));

            $handover = Handover::create($attrs);
            if ($messageBody !== '') {
                HandoverMessage::create([
                    'handover_id' => $handover->id,
                    'sender_id' => $user->id,
                    'body' => $messageBody,
                ]);
            }
            return $handover;
        });
        foreach ([$handover->donor_id, $handover->recipient_id] as $userId) {
            \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.' . $userId);
        }

        // v19 — উপহারদাতাকে জানাই: কেউ তাঁর উপহার চেয়েছেন (ইন-অ্যাপ + ইমেইল/SMS)
        \App\Services\Notify\Notifier::send(
            $listing->donor,
            new \App\Notifications\HibaNotice(
                __t('কেউ আপনার উপহার চেয়েছেন'),
                $user->name.__t(' আপনার "').$listing->title.__t('" উপহারটি চেয়েছেন; পরিমাণ ').\App\Support\Locale::number($handover->requested_quantity).' '.$listing->quantity_unit.__t('। রেফারেন্স ').$handover->reference_code.__t(' — সিদ্ধান্ত নিন।'),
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

    /** দাতা অনুরোধটি চূড়ান্ত করলে পণ্য reserve হয় এবং বাকি অনুরোধগুলো বন্ধ হয়। */
    public function accept(Request $request, Handover $handover)
    {
        abort_unless($handover->donor_id === $request->user()->id, 403);
        abort_unless($handover->status === 'pending_acceptance', 403);
        $request->validate([
            'finalization_ack' => ['required', 'accepted'],
        ]);

        $closedRequestIds = [];
        $scheduleBeforeReserve = setting_bool('handovers.gift_schedule_enabled', false);
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $handover, &$closedRequestIds, $scheduleBeforeReserve) {
            abort_unless($handover->listing_id, 409, __t('এই অনুরোধের সঙ্গে উপহারটি যুক্ত নেই।'));

            // Same listing-first lock order as request creation, cancellation and reservation.
            $listing = Listing::whereKey($handover->listing_id)->lockForUpdate()->firstOrFail();
            $locked = Handover::whereKey($handover->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->donor_id === $request->user()->id, 403);
            abort_unless($locked->status === 'pending_acceptance', 409);
            abort_unless($listing->status === 'approved', 409, __t('এই উপহারটি ইতিমধ্যে অন্য অনুরোধকারীর জন্য reserve হয়েছে বা আর খোলা নেই।'));

            if ($scheduleBeforeReserve) {
                // Optional admin mode: agree on place/time first; mutual logistics confirmation will reserve the gift.
                [$pin, $pinDisplay] = Handover::makePin();
                $locked->setPin($pin, $pinDisplay);
                $locked->forceFill([
                    'status' => 'scheduled',
                    'scheduled_at' => null,
                    'date_pending' => setting_bool('handovers.allow_date_pending', true),
                    'logistics_version' => 0,
                    'handover_method' => $locked->donor_selected_handover_method === 'courier' ? 'courier' : 'in_person',
                    'donor_logistics_confirmed_version' => null,
                    'recipient_logistics_confirmed_version' => null,
                    'donor_transfer_confirmed_at' => null,
                    'recipient_transfer_confirmed_at' => null,
                    'verified_at' => null,
                    'pin_attempts' => 0,
                ])->save();

                return;
            }

            // Default mode: chat is final; reserve now and let the recipient confirm receipt later.
            [$pin, $pinDisplay] = Handover::makePin();
            $locked->setPin($pin, $pinDisplay);
            $locked->forceFill([
                'status' => 'scheduled',
                'scheduled_at' => null,
                'date_pending' => false,
                'logistics_version' => 0,
                'handover_method' => $locked->donor_selected_handover_method === 'courier' ? 'courier' : 'in_person',
                'donor_logistics_confirmed_version' => null,
                'recipient_logistics_confirmed_version' => null,
                'donor_transfer_confirmed_at' => null,
                'recipient_transfer_confirmed_at' => null,
                'verified_at' => null,
                'pin_attempts' => 0,
            ])->save();
            $listing->reserveForHandover($locked);
            if (! $listing->allow_partial) {
                $listing->update(['status' => 'reserved']);
            }

            $closeCompetingRequests = ! $listing->allow_partial || (float) $listing->quantity_available <= 0;
            $reason = __t('দাতা অন্য একজন অনুরোধকারীকে বেছে নিয়ে পণ্যটি reserve করেছেন। আপনার অনুরোধটি বন্ধ করা হয়েছে।');
            $competing = $closeCompetingRequests ? Handover::where('listing_id', $listing->id)
                ->whereKeyNot($locked->id)
                ->where('quantity_reserved', false)
                ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])
                ->lockForUpdate()->get() : collect();

            foreach ($competing as $other) {
                $other->forceFill([
                    'status' => 'cancelled',
                    'cancelled_by' => $request->user()->id,
                    'cancelled_at' => now(),
                    'cancellation_reason' => $reason,
                    'pin_hash' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(40)),
                    'pin_plain' => null,
                    'pin_expires_at' => null,
                    'pin_attempts' => 0,
                ])->save();
                $closedRequestIds[] = $other->id;
                \App\Models\AuditLog::record('handover.competing_request_closed', $request->user()->id, 'handover', $other->id, [
                    'finalized_handover' => $locked->id,
                    'reason' => $reason,
                ]);
            }
        });
        $handover->refresh();

        \App\Services\Notify\Notifier::send(
            $handover->recipient,
            new \App\Notifications\HibaNotice(
                $scheduleBeforeReserve ? __t('দাতা সময় ও স্থান নির্ধারণ শুরু করেছেন') : __t('আপনার অনুরোধ চূড়ান্ত হয়েছে'),
                $scheduleBeforeReserve
                    ? __t('চ্যাটে কথা চূড়ান্ত হয়েছে। দাতা এখন সময় ও স্থান প্রস্তাব করবেন; প্রস্তাবটি এই হস্তান্তর পাতায় দেখে সম্মতি দিন। রেফারেন্স ').$handover->reference_code
                    : __t('দাতা উপহারটি আপনার জন্য reserve করেছেন। এই হস্তান্তর পাতায় PIN দেখুন; পণ্য হাতে পাওয়ার পর “আমি পণ্য পেয়েছি” নিশ্চিত করুন। রেফারেন্স ').$handover->reference_code,
                'handshake',
                route('handovers.show', $handover),
                \App\Services\Notify\Notifier::TYPE_REQUEST,
            ),
            \App\Services\Notify\Notifier::TYPE_REQUEST,
        );

        foreach ($closedRequestIds as $closedId) {
            $closed = Handover::with('recipient')->find($closedId);
            if ($closed?->recipient) {
                \App\Services\Notify\Notifier::send(
                    $closed->recipient,
                    new \App\Notifications\HibaNotice(
                        __t('এই পণ্যটি অন্য অনুরোধকারীর জন্য reserve হয়েছে'),
                        (string) $closed->cancellation_reason,
                        'info',
                        route('handovers.show', $closed),
                        \App\Services\Notify\Notifier::TYPE_REQUEST,
                    ),
                    \App\Services\Notify\Notifier::TYPE_REQUEST,
                );
            }
        }

        $remainingGift = $handover->listing_id ? Listing::find($handover->listing_id) : null;
        $message = $scheduleBeforeReserve
            ? __t('কথা চূড়ান্ত হয়েছে। এখন সময় ও স্থান নির্ধারণ করে দুজনের সম্মতি সম্পন্ন করুন; তারপর উপহারটি reserve হবে।')
            : (($remainingGift?->allow_partial && (float) $remainingGift->quantity_available > 0)
                ? __t('আপনার চাওয়া পরিমাণটি reserve হয়েছে। উপহারের অবশিষ্ট পরিমাণ এখনও অন্যদের জন্য উপলব্ধ।')
                : __t('অনুরোধটি চূড়ান্ত হয়েছে। উপহারটি reserve করা হয়েছে এবং অন্য অনুরোধকারীদের জানানো হয়েছে।'));
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'workflow_state' => $handover->workflowStateToken(),
            ]);
        }

        return back()->with('status', $message);
    }

    /** Backward-compatible route; all cancellation policy lives in one endpoint. */
    public function cancel(Request $request, Handover $handover)
    {
        return app(HandoverController::class)->cancel($request, $handover);
    }

    /** Aggregate-only public count; requester identities remain private. */
    public function count(Listing $listing)
    {
        abort_unless($listing->status === 'approved', 404);
        return response()->json(['count' => $this->pendingCount($listing)]);
    }

    private function pendingCount(Listing $listing): int
    {
        return Handover::where('listing_id', $listing->id)
            ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])
            ->count();
    }
}
