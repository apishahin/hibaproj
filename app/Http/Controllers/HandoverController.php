<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Notifications\HibaNotice;
use App\Services\Notify\Notifier;
use Illuminate\Http\Request;

class HandoverController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $role = $request->query('role', 'all');

        $query = Handover::with(['listing', 'wish', 'hub', 'donor', 'recipient', 'mediator'])
            ->when($role === 'donor', fn ($q) => $q->where('donor_id', $user->id))
            ->when($role === 'recipient', fn ($q) => $q->where('recipient_id', $user->id))
            ->when($role === 'all', fn ($q) => $q->where(fn ($w) => $w->where('donor_id', $user->id)->orWhere('recipient_id', $user->id)));

        return view('member.handovers', [
            'title' => __t('হস্তান্তর ব্যবস্থাপনা — হীবা'),
            'heading' => __t('হস্তান্তর'),
            'subheading' => __t('আপনার সব হস্তান্তরের অবস্থা'),
            'activeNav' => 'handovers.index',
            'handovers' => $query->latest()->paginate(10),
            'role' => $role,
        ]);
    }

    public function show(Request $request, Handover $handover)
    {
        abort_unless($handover->forUser($request->user()) || $request->user()->isAdmin(), 403);

        return view('member.handover-show', [
            'title' => __t('হস্তান্তর ').$handover->reference_code.__t(' — হীবা'),
            'heading' => __t('হস্তান্তর বিস্তারিত'),
            'subheading' => __t('রেফারেন্স ').$handover->reference_code,
            'handover' => $handover->load(['listing', 'wish', 'hub', 'donor', 'recipient', 'mediator', 'cancelledBy', 'resolver', 'messages.sender']),
        ]);
    }

    public function accept(Request $request, Handover $handover)
    {
        abort_unless($request->user()->id === $handover->recipient_id, 403);
        abort_unless($handover->status === 'pending_acceptance', 403);
        $handover->update([
            'status' => 'scheduled',
            'scheduled_at' => null,
            'date_pending' => setting_bool('handovers.allow_date_pending', true),
            'logistics_version' => 0,
            'donor_logistics_confirmed_version' => null,
            'recipient_logistics_confirmed_version' => null,
        ]);

        Notifier::send(
            $handover->donor,
            new HibaNotice(
                __t('গ্রহীতা হস্তান্তর গ্রহণ করেছেন'),
                __t('রেফারেন্স ').$handover->reference_code.__t(' — গ্রহীতা প্রস্তাব গ্রহণ করেছেন। স্থান/সময়ের প্রস্তাব দিন; দুই পক্ষ সম্মতি দেবেন।'),
                'handshake',
                route('handovers.show', $handover),
                Notifier::TYPE_HANDOVER,
            ),
            Notifier::TYPE_HANDOVER,
        );

        $message = __t('প্রস্তাব গ্রহণ হয়েছে। এখন নিরাপদ স্থান ও সময় ঠিক করুন; দুই পক্ষ আলাদাভাবে সম্মতি দেবেন।');
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'workflow_state' => $handover->workflowStateToken()]);
        }

        return back()->with('status', $message);
    }

    public function schedule(Request $request, Handover $handover)
    {
        abort_unless(in_array($request->user()->id, [$handover->donor_id, $handover->recipient_id], true), 403);
        abort_unless(in_array($handover->status, ['scheduled', 'at_hub'], true), 403);
        abort_unless(! $handover->awaitingRecipientReceipt(), 403, __t('রিজার্ভের পর পরিকল্পনা চ্যাটেই সমন্বয় করুন; অতিরিক্ত পরিকল্পনা-নিশ্চিতকরণ প্রয়োজন নেই।'));

        $handoverOptions = \App\Support\GiftListingForm::handoverOptions();
        $allowCourier = (bool) ($handoverOptions['courier']['enabled'] ?? false)
            && $handover->listing
            && in_array('courier', $handover->listing->handoverModes(), true);
        $handoverMethod = (string) $request->input('handover_method', $handover->handover_method ?: 'in_person');
        $request->merge(['handover_method' => $handoverMethod]);

        // If no date was supplied and deferred scheduling is enabled, treat it as an intentional later-date choice.
        if (! $request->filled('scheduled_at') && setting_bool('handovers.allow_date_pending', true)) {
            $request->merge(['date_pending' => '1']);
        }

        if ($handoverMethod === 'courier') {
            $request->merge(['courier_name' => trim((string) $request->input('courier_name', ''))]);
        } else {
            $allowCustomPublicPlace = (bool) ($handoverOptions['public_landmark']['enabled'] ?? false);
            $customPlaceName = trim((string) $request->input('custom_place_name', ''));
            if ($allowCustomPublicPlace && $customPlaceName !== '') {
                $placeType = 'custom_public';
            } elseif ($request->filled('safe_hub_id')) {
                $placeType = 'safe_hub';
            } elseif (! $allowCustomPublicPlace && $handover->place_type === 'custom_public') {
                // An existing public place may remain unchanged after the admin disables new custom places.
                $placeType = 'custom_public';
                $customPlaceName = (string) $handover->custom_place_name;
            } else {
                $placeType = 'safe_hub';
            }
            $request->merge([
                'place_type' => $placeType,
                'custom_place_name' => $customPlaceName,
            ]);
        }

        $rules = [
            'handover_method' => ['required', 'in:in_person,courier'],
            'courier_name' => ['nullable', 'string', 'max:120'],
            'date_pending' => ['required', 'boolean'],
            'scheduled_at' => ['nullable', 'required_unless:date_pending,1', 'date', 'after:now'],
        ];
        if ($handoverMethod !== 'courier') {
            $rules += [
                'place_type' => ['required', 'in:safe_hub,custom_public'],
                'safe_hub_id' => ['nullable', 'required_if:place_type,safe_hub', 'exists:safe_hubs,id'],
                'custom_place_name' => ['nullable', 'required_if:place_type,custom_public', 'string', 'max:180'],
                'custom_place_details' => ['nullable', 'string', 'max:1000'],
            ];
        }
        $data = $request->validate($rules);

        abort_if($data['date_pending'] && ! setting_bool('handovers.allow_date_pending', true), 422, __t('তারিখ পরে ঠিক করার সুবিধা এখন বন্ধ।'));
        if ($data['handover_method'] === 'courier') {
            abort_if(! $allowCourier && $handover->handover_method !== 'courier', 422, __t('কুরিয়ার পদ্ধতি এখন বন্ধ।'));
        } else {
            abort_if($data['place_type'] === 'safe_hub' && ! SafeHub::active()->whereKey($data['safe_hub_id'] ?? 0)->exists(), 422, __t('সক্রিয় সেফ হাব বেছে নিন।'));
        }

        $handover = \Illuminate\Support\Facades\DB::transaction(function () use ($handover, $request, $data) {
            $locked = Handover::whereKey($handover->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['scheduled', 'at_hub'], true), 409);

            if ($data['handover_method'] === 'courier') {
                if (! ((bool) (\App\Support\GiftListingForm::handoverOptions()['courier']['enabled'] ?? false)
                    && $locked->listing
                    && in_array('courier', $locked->listing->handoverModes(), true))) {
                    abort_unless($locked->handover_method === 'courier'
                        && trim((string) $locked->courier_name) === trim((string) ($data['courier_name'] ?? '')), 422, __t('নতুন কুরিয়ার প্রস্তাব এখন বন্ধ; আগের পদ্ধতি বজায় রাখুন বা অ্যাডমিনের সাথে যোগাযোগ করুন।'));
                }
            } else {
                if ($data['place_type'] === 'safe_hub' && ! (bool) (\App\Support\GiftListingForm::handoverOptions()['safe_hub']['enabled'] ?? false)) {
                    abort_unless($locked->handover_method === 'in_person'
                        && $locked->place_type === 'safe_hub'
                        && (int) $locked->safe_hub_id === (int) $data['safe_hub_id'], 422, __t('নতুন সেফ হাব প্রস্তাব এখন বন্ধ; আগের সম্মত স্থান বজায় রাখুন বা অ্যাডমিনের সাথে যোগাযোগ করুন।'));
                }
                if ($data['place_type'] === 'custom_public' && ! (bool) (\App\Support\GiftListingForm::handoverOptions()['public_landmark']['enabled'] ?? false)) {
                    abort_unless($locked->handover_method === 'in_person'
                        && $locked->place_type === 'custom_public'
                        && $locked->custom_place_name === trim($data['custom_place_name']), 422, __t('কাস্টম স্থান বদলানো এখন বন্ধ; আগের স্থান বজায় রাখুন বা অ্যাডমিনের সাথে যোগাযোগ করুন।'));
                }
            }

            $version = (int) $locked->logistics_version + 1;
            $updates = [
                'handover_method' => $data['handover_method'],
                'courier_name' => $data['handover_method'] === 'courier' ? (trim((string) ($data['courier_name'] ?? '')) ?: null) : null,
                'date_pending' => (bool) $data['date_pending'],
                'scheduled_at' => $data['date_pending'] ? null : $data['scheduled_at'],
                'logistics_version' => $version,
                'logistics_proposed_by' => $request->user()->id,
                'donor_logistics_confirmed_version' => $request->user()->id === $locked->donor_id ? $version : null,
                'recipient_logistics_confirmed_version' => $request->user()->id === $locked->recipient_id ? $version : null,
                'donor_transfer_confirmed_at' => null,
                'recipient_transfer_confirmed_at' => null,
                'status' => 'scheduled',
            ];

            if ($data['handover_method'] === 'in_person') {
                $customName = $data['place_type'] === 'custom_public' ? trim($data['custom_place_name']) : null;
                $sameExistingCustomPlace = $locked->handover_method === 'in_person'
                    && $locked->place_type === 'custom_public'
                    && $customName !== null
                    && $locked->custom_place_name === $customName;
                $updates += [
                    'place_type' => $data['place_type'],
                    'safe_hub_id' => $data['place_type'] === 'safe_hub' ? $data['safe_hub_id'] : null,
                    'custom_place_name' => $customName,
                    'custom_place_details' => $data['place_type'] === 'custom_public'
                        ? ($sameExistingCustomPlace ? $locked->custom_place_details : (trim((string) ($data['custom_place_details'] ?? '')) ?: null))
                        : null,
                ];
            }

            $locked->update($updates);
            return $locked;
        });
        $this->notifyOther($handover, $request->user()->id, __t('হস্তান্তরের পরিকল্পনার প্রস্তাব'), __t('নতুন প্রস্তাবটি দেখে সম্মতি দিন।'));

        $message = __t('প্রস্তাব সংরক্ষিত। অন্য পক্ষ সম্মতি দিলে পরিকল্পনা নিশ্চিত হবে।');
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'workflow_state' => $handover->workflowStateToken()]);
        }

        return back()->with('status', $message);
    }

    /** দুই পক্ষের dated logistics সম্মত হলে লিস্টিং reserve করে competing requests বন্ধ করি। */
    public function confirmLogistics(Request $request, Handover $handover)
    {
        abort_unless(in_array($request->user()->id, [$handover->donor_id, $handover->recipient_id], true), 403);
        $closedRequestIds = [];
        $finalized = false;

        $handover = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $handover, &$closedRequestIds, &$finalized) {
            // Request creation, acceptance, cancellation and finalization all lock listing first.
            $listing = $handover->listing_id
                ? Listing::whereKey($handover->listing_id)->lockForUpdate()->first()
                : null;
            $locked = Handover::whereKey($handover->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['scheduled', 'at_hub'], true) && $locked->logistics_version > 0, 403);

            if ($listing) {
                abort_unless(in_array($listing->status, ['approved', 'reserved'], true), 409, __t('এই উপহারটি অন্য অনুরোধকারীর জন্য ইতিমধ্যে চূড়ান্ত হয়েছে বা আর খোলা নেই।'));
                if ($listing->status === 'reserved' && ! $listing->allow_partial) {
                    $otherActive = Handover::where('listing_id', $listing->id)
                        ->whereKeyNot($locked->id)
                        ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])
                        ->exists();
                    $alreadyCompleted = Handover::where('listing_id', $listing->id)->where('status', 'completed')->exists();
                    abort_if($otherActive || $alreadyCompleted, 409, __t('এই উপহারের জন্য অন্য একটি হস্তান্তর ইতিমধ্যে চূড়ান্ত হয়েছে।'));
                }
            }

            $field = $request->user()->id === $locked->donor_id
                ? 'donor_logistics_confirmed_version'
                : 'recipient_logistics_confirmed_version';
            $locked->update([$field => $locked->logistics_version]);
            $finalized = $locked->logisticsMutuallyConfirmed() && ! $locked->date_pending && $locked->scheduled_at !== null;

            if ($finalized && $listing) {
                $listing->reserveForHandover($locked);
                if (! $listing->allow_partial) {
                    $listing->update(['status' => 'reserved']);
                }
                $when = $locked->scheduled_at->isoFormat('D MMMM YYYY, h:mm A');
                $recipientName = $locked->recipient?->name ?? __t('অন্য অনুরোধকারী');
                $reason = __t('এই উপহারটি ').$recipientName.__t('‑কে ').$when.__t(' সময়ে হস্তান্তরের জন্য চূড়ান্ত হয়েছে।');
                $closeCompetingRequests = ! $listing->allow_partial || (float) $listing->quantity_available <= 0;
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
            }

            return $locked;
        });
        $handover->refresh();

        $this->notifyOther(
            $handover,
            $request->user()->id,
            $finalized ? __t('হস্তান্তর চূড়ান্ত হয়েছে') : __t('হস্তান্তরের পরিকল্পনায় সম্মতি'),
            $finalized
                ? __t('দুই পক্ষ স্থান ও সময় চূড়ান্ত করেছেন। উপহারটি এখন অন্য অনুরোধকারীদের জন্য বন্ধ।')
                : ($handover->logisticsMutuallyConfirmed()
                    ? __t('দুই পক্ষ স্থান ঠিক করেছেন; তারিখ বাকি থাকলে তারিখ দিয়ে আবার দুপক্ষের সম্মতি নিন।')
                    : __t('আপনার সম্মতি নথিভুক্ত হয়েছে; অন্য পক্ষের সম্মতির অপেক্ষায়।')),
        );

        foreach ($closedRequestIds as $closedId) {
            $closed = Handover::find($closedId);
            if ($closed?->recipient) {
                Notifier::send(
                    $closed->recipient,
                    new HibaNotice(
                        __t('এই উপহারটি অন্য অনুরোধকারীর জন্য চূড়ান্ত হয়েছে'),
                        $closed->cancellation_reason,
                        'info',
                        route('handovers.show', $closed),
                        Notifier::TYPE_REQUEST,
                    ),
                    Notifier::TYPE_REQUEST,
                );
            }
        }

        $remainingGift = $handover->listing_id ? Listing::find($handover->listing_id) : null;
        $message = $finalized
            ? (($remainingGift?->allow_partial && (float) $remainingGift->quantity_available > 0)
                ? __t('দুই পক্ষ স্থান ও সময় চূড়ান্ত করেছেন; অনুরোধ করা পরিমাণ reserve হয়েছে এবং অবশিষ্ট উপহার এখনও উপলব্ধ।')
                : __t('দুই পক্ষ স্থান ও সময় চূড়ান্ত করেছেন; উপহারটি সংরক্ষিত এবং অন্য অনুরোধকারীদের জানানো হয়েছে।'))
            : ($handover->logisticsMutuallyConfirmed()
                ? __t('দুই পক্ষ স্থান ঠিক করেছেন। তারিখ বাকি থাকলে তারিখ পরে ঠিক করুন।')
                : __t('আপনার সম্মতি নথিভুক্ত হয়েছে; অন্য পক্ষের সম্মতির অপেক্ষায়।'));
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'workflow_state' => $handover->workflowStateToken()]);
        }

        return back()->with('status', $message);
    }

    /** Each participant separately records that the real-world exchange occurred. */
    public function confirmTransfer(Request $request, Handover $handover)
    {
        abort_unless(in_array($request->user()->id, [$handover->donor_id, $handover->recipient_id], true), 403);

        // New reserved-gift flow: only the recipient can confirm receipt; that action completes the transfer.
        if ($request->user()->id === $handover->recipient_id && $handover->awaitingRecipientReceipt()) {
            $handover = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $handover) {
                $listing = Listing::whereKey($handover->listing_id)->lockForUpdate()->firstOrFail();
                $locked = Handover::whereKey($handover->id)->lockForUpdate()->firstOrFail();
                $directReserveReceipt = (int) $locked->logistics_version === 0
                    && ! $locked->scheduled_at
                    && ! $locked->date_pending;
                $scheduledReceipt = (int) $locked->logistics_version > 0
                    && $locked->logisticsMutuallyConfirmed()
                    && ! $locked->date_pending
                    && (bool) $locked->scheduled_at;
                abort_unless($locked->recipient_id === $request->user()->id
                    && $locked->status === 'scheduled'
                    && ($directReserveReceipt || $scheduledReceipt)
                    && ($listing->status === 'reserved' || ($listing->allow_partial && $locked->quantity_reserved)), 409, __t('এই হস্তান্তরটি এখন আর গ্রহণ নিশ্চিত করার অবস্থায় নেই।'));

                if (! $locked->recipient_transfer_confirmed_at) {
                    $locked->forceFill([
                        'recipient_transfer_confirmed_at' => now(),
                        'status' => 'completed',
                        'completed_at' => now(),
                    ])->save();
                    if ($listing->allow_partial) $listing->syncQuantityStatus();
                    else $listing->update(['status' => 'handed_over']);
                }

                return $locked;
            });

            $message = __t('পণ্য পাওয়ার নিশ্চিতকরণ নথিভুক্ত হয়েছে; হস্তান্তর সম্পন্ন।');
            $this->notifyOther($handover, $request->user()->id, __t('গ্রহীতা পণ্য পেয়েছেন'), $message);
            if ($request->expectsJson()) {
                return response()->json(['ok' => true, 'message' => $message, 'workflow_state' => $handover->workflowStateToken()]);
            }

            return back()->with('status', $message);
        }

        $field = $request->user()->id === $handover->donor_id
            ? 'donor_transfer_confirmed_at'
            : 'recipient_transfer_confirmed_at';
        $handover = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $handover, $field) {
            $locked = Handover::whereKey($handover->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['scheduled', 'at_hub'], true)
                && ! $locked->date_pending && $locked->scheduled_at && $locked->logisticsMutuallyConfirmed(), 403);
            if (! $locked->{$field}) $locked->update([$field => now()]);
            return $locked;
        });
        $handover->completeIfReady();
        $handover->refresh();
        $this->notifyOther($handover, $request->user()->id, __t('বাস্তব হস্তান্তর নিশ্চিতকরণ'), __t('অন্য পক্ষ হস্তান্তর হয়েছে বলে নিশ্চিত করেছেন। PIN যাচাই বাকি থাকলে সেটিও সম্পন্ন করুন।'));

        $message = $handover->status === 'completed'
            ? __t('হস্তান্তর সম্পন্ন হয়েছে।')
            : __t('আপনার বাস্তব হস্তান্তরের নিশ্চিতকরণ নথিভুক্ত হয়েছে।');
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'workflow_state' => $handover->workflowStateToken()]);
        }

        return back()->with('status', $message);
    }

    /** Preserve cancellation/audit details and only republish a still-eligible reserved listing. */
    public function cancel(Request $request, Handover $handover)
    {
        abort_unless(in_array($request->user()->id, [$handover->donor_id, $handover->recipient_id], true), 403);
        abort_unless(in_array($handover->status, ['pending_acceptance', 'scheduled', 'at_hub', 'no_show'], true), 403, __t('সম্পন্ন/আগেই বাতিল হস্তান্তর সাধারণভাবে বাতিল করা যাবে না; সহায়তার জন্য যোগাযোগ করুন।'));
        $data = $request->validate(['reason' => ['nullable', 'string', 'min:5', 'max:1000']]);
        $reason = trim((string) ($data['reason'] ?? ''));

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $handover, $reason) {
            // Lock listing first, matching request acceptance lock order and avoiding a reservation/cancellation deadlock.
            $listing = $handover->listing_id
                ? Listing::whereKey($handover->listing_id)->lockForUpdate()->first()
                : null;
            $locked = Handover::whereKey($handover->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['pending_acceptance', 'scheduled', 'at_hub', 'no_show'], true), 409);
            $locked->forceFill([
                'status' => 'cancelled',
                'cancelled_by' => $request->user()->id,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason !== '' ? $reason : null,
                'pin_hash' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(40)),
                'pin_plain' => null,
                'pin_expires_at' => null,
                'pin_attempts' => 0,
            ])->save();

            if ($listing && $locked->quantity_reserved) {
                $available = (int) round((float) $listing->quantity_available * 1000);
                $reserved = (int) round((float) $locked->requested_quantity * 1000);
                $listing->quantity_available = number_format(min((int) round((float) $listing->quantity_total * 1000), $available + $reserved) / 1000, 3, '.', '');
                $listing->save();
                $locked->forceFill(['quantity_reserved' => false])->save();
                if ($listing->allow_partial) $listing->syncQuantityStatus();
            }

            if ($locked->listing_id) {
                $otherActive = Handover::where('listing_id', $locked->listing_id)
                    ->whereKeyNot($locked->id)
                    ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])
                    ->exists();
                if ($listing && ! $otherActive && $listing->status === 'reserved' && $listing->approved_at) {
                    $listing->update(['status' => 'approved']);
                }
            }
            if ($locked->wish_id) {
                $wish = \App\Models\Wish::whereKey($locked->wish_id)->lockForUpdate()->first();
                if ($wish && $wish->status === 'matched') {
                    $otherActive = Handover::where('wish_id', $locked->wish_id)->whereKeyNot($locked->id)
                        ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])->exists();
                    if (! $otherActive) $wish->update(['status' => 'open']);
                }
            }
            \App\Models\AuditLog::record('handover.cancelled', $request->user()->id, 'handover', $locked->id, [
                'reference' => $locked->reference_code,
                'reason' => $reason !== '' ? $reason : null,
            ]);
        });

        $handover->refresh();
        $cancelNotice = $handover->cancellation_reason
            ? __t('কারণ: ').$handover->cancellation_reason
            : __t('এই হস্তান্তরটি বাতিল করা হয়েছে।');
        $this->notifyOther($handover, $request->user()->id, __t('হস্তান্তর বাতিল হয়েছে'), $cancelNotice);
        return $request->expectsJson()
            ? response()->json(['cancelled' => true, 'message' => __t('হস্তান্তর বাতিল করা হয়েছে।')])
            : back()->with('status', __t('হস্তান্তর বাতিল করা হয়েছে; কারণ দেওয়া থাকলে সেটিও সংরক্ষিত হয়েছে।'));
    }

    /** Donor's reversible, one-click preference from the requester's enabled choices. */
    public function selectRequestedMethod(Request $request, Handover $handover)
    {
        abort_unless($request->user()->id === $handover->donor_id, 403);
        abort_unless($handover->listing_id && ! $handover->wish_id, 404);
        $data = $request->validate([
            'method' => ['required', 'in:safe_hub,public_landmark,courier'],
        ]);

        $selection = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $handover, $data) {
            // Use the same listing-first lock order as request and reservation flows.
            $listing = Listing::whereKey($handover->listing_id)->lockForUpdate()->firstOrFail();
            $locked = Handover::whereKey($handover->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->donor_id === $request->user()->id, 403);
            abort_unless($locked->status === 'pending_acceptance' && $listing->status === 'approved', 409);

            $method = $data['method'];
            abort_unless(in_array($method, $locked->requestedHandoverMethods(), true), 422, __t('অনুরোধকারী যে পদ্ধতিগুলো বেছে নিয়েছেন, শুধু সেগুলোই নির্বাচন করা যাবে।'));
            if ($locked->donor_selected_handover_method === $method) {
                return null;
            }
            abort_unless(in_array($method, array_keys(Listing::enabledHandoverOptions()), true), 422, __t('এই পদ্ধতিটি অ্যাডমিন বন্ধ রেখেছেন।'));

            $previous = $locked->donor_selected_handover_method;
            $locked->update(['donor_selected_handover_method' => $method]);
            $label = __t(Listing::HANDOVER_OPTIONS[$method]['label'] ?? $method);
            $body = $previous
                ? __t('দাতা হস্তান্তরের পছন্দ পরিবর্তন করে ').$label.__t(' বেছে নিয়েছেন। অন্য কোনো পদ্ধতি চাইলে মেসেজে জানান—দাতা পরিবর্তন করতে পারবেন।')
                : __t('দাতা হস্তান্তরের পছন্দ হিসেবে ').$label.__t(' বেছে নিয়েছেন। অন্য কোনো পদ্ধতি চাইলে মেসেজে জানান—দাতা পরিবর্তন করতে পারবেন।');
            HandoverMessage::create([
                'handover_id' => $locked->id,
                'sender_id' => $request->user()->id,
                'body' => $body,
            ]);

            return [$locked, $body];
        });

        if ($selection === null) {
            $message = __t('এই পদ্ধতিটি ইতিমধ্যে নির্বাচিত আছে।');

            return $request->expectsJson()
                ? response()->json(['ok' => true, 'selected' => $handover->donor_selected_handover_method, 'message' => $message, 'unchanged' => true])
                : back()->with('status', $message);
        }

        [$handover, $body] = $selection;
        foreach ([$handover->donor_id, $handover->recipient_id] as $userId) {
            \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.'.$userId);
        }
        Notifier::send(
            $handover->recipient,
            new HibaNotice(
                __t('দাতা হস্তান্তরের পদ্ধতি বেছে নিয়েছেন'),
                $body,
                'handshake',
                route('handovers.show', $handover),
                Notifier::TYPE_HANDOVER,
            ),
            Notifier::TYPE_HANDOVER,
        );

        $message = __t('পদ্ধতিটি মেসেজে জানানো হয়েছে; প্রয়োজনে পরে বদলাতে পারবেন।');

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'selected' => $handover->donor_selected_handover_method, 'message' => $message])
            : back()->with('status', $message);
    }

    private function notifyOther(Handover $handover, int $actorId, string $title, string $body): void
    {
        $other = $handover->donor_id === $actorId ? $handover->recipient : $handover->donor;
        if ($other) {
            Notifier::send($other, new HibaNotice($title, $body, 'handshake', route('handovers.show', $handover), Notifier::TYPE_HANDOVER), Notifier::TYPE_HANDOVER);
        }
    }

    /**
     * বার্তা পাঠানো — সাধারণ ফর্ম ও লাইভ চ্যাট (AJAX) দুটোই এই পথেই আসে।
     * AJAX হলে নতুন বার্তাটা JSON-এ ফেরত যায়, তাই পেজ রিফ্রেশ লাগে না।
     */
    public function message(Request $request, Handover $handover)
    {
        abort_if(! setting_bool('features.chat', true), 423, __t('সমন্বয় চ্যাট এখন বন্ধ।'));
        abort_unless($handover->forUser($request->user()), 403);

        // v21 — ছবি সংযুক্তিও পাঠানো যাবে (লেখা ছাড়াও)
        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:1000'],
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [], ['body' => __t('বার্তা'), 'attachment' => __t('ছবি')]);

        if (blank($data['body'] ?? null) && ! $request->hasFile('attachment')) {
            $message = __t('বার্তা লিখুন অথবা একটি ছবি সংযুক্ত করুন।');

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $message], 422)
                : back()->withErrors(['body' => $message]);
        }

        $attributes = [
            'handover_id' => $handover->id,
            'sender_id' => $request->user()->id,
            'body' => $data['body'] ?? null,
        ];

        if ($file = $request->file('attachment')) {
            [$path, $thumb] = app(\App\Services\Media\ImageOptimizer::class)->store($file, 'chat');
            $attributes += [
                'attachment_path' => $path,
                'attachment_thumb' => $thumb,
                'attachment_name' => mb_substr($file->getClientOriginalName(), 0, 120),
                'attachment_size' => $file->getSize(),
            ];
        }

        $message = HandoverMessage::create($attributes);

        // হেডারের অপঠিত সংখ্যা যেন সাথে সাথে বদলায়
        foreach (array_filter([$handover->donor_id, $handover->recipient_id]) as $uid) {
            \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.'.$uid);
        }

        // নোটিফিকেশনে যা লিখব — ছবি হলে “ছবি পাঠিয়েছেন”
        $preview = filled($attributes['body'])
            ? \Illuminate\Support\Str::limit($attributes['body'], 90)
            : __t('📷 একটি ছবি পাঠিয়েছেন');

        foreach ([$handover->donor, $handover->recipient] as $participant) {
            if ($participant && $participant->id !== $request->user()->id) {
                Notifier::send(
                    $participant,
                    new HibaNotice(
                        __t('নতুন বার্তা — ').$request->user()->name,
                        $preview,
                        'forum',
                        route('handovers.show', $handover),
                        Notifier::TYPE_MESSAGE,
                    ),
                    Notifier::TYPE_MESSAGE,
                );
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $this->messagePayload($message->load('sender'), $request->user()->id),
            ]);
        }

        return back()->with('status', __t('বার্তা পাঠানো হয়েছে।'));
    }

    /** Store a short-lived typing signal for the other handover participant. */
    public function typing(Request $request, Handover $handover)
    {
        abort_if(! setting_bool('features.chat', true), 423, __t('সমন্বয় চ্যাট এখন বন্ধ।'));
        $userId = (int) $request->user()->id;
        abort_unless(in_array($userId, [(int) $handover->donor_id, (int) $handover->recipient_id], true), 403);

        $key = "handover-chat-typing:{$handover->id}:{$userId}";
        if ($request->boolean('typing')) {
            \Illuminate\Support\Facades\Cache::put($key, true, now()->addSeconds(5));
        } else {
            \Illuminate\Support\Facades\Cache::forget($key);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * v20 — লাইভ চ্যাট ফিড: `?after=<id>` এর পরে যত বার্তা এসেছে তা JSON-এ।
     * ক্লায়েন্ট প্রতি ৩ সেকেন্ডে ডাকে (শুধু পেজ দৃশ্যমান থাকলে)।
     */
    public function messages(Handover $handover)
    {
        abort_if(! setting_bool('features.chat', true), 423, __t('সমন্বয় চ্যাট এখন বন্ধ।'));
        $user = request()->user();
        abort_unless($handover->forUser($user), 403);

        $after = max(0, (int) request()->integer('after'));
        $presencePayload = null;
        $counterpartTyping = false;
        $participantIds = [$handover->donor_id, $handover->recipient_id];
        if (in_array($user->id, $participantIds, true)) {
            $now = now();
            $otherUserId = $user->id === $handover->donor_id ? $handover->recipient_id : $handover->donor_id;
            $counterpartTyping = \Illuminate\Support\Facades\Cache::has("handover-chat-typing:{$handover->id}:{$otherUserId}");
            $presenceKey = ['handover_id' => $handover->id, 'user_id' => $user->id];
            $ownPresence = \Illuminate\Support\Facades\DB::table('handover_chat_presence')
                ->where($presenceKey)->first();
            // Record a heartbeat at most every 30 seconds; a visible chat polls the feed every 7 seconds.
            if (! $ownPresence || \Illuminate\Support\Carbon::parse($ownPresence->last_seen_at)->lt($now->copy()->subSeconds(30))) {
                \Illuminate\Support\Facades\DB::table('handover_chat_presence')->upsert([[
                    'handover_id' => $handover->id,
                    'user_id' => $user->id,
                    'last_seen_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]], ['handover_id', 'user_id'], ['last_seen_at', 'updated_at']);
            }

            $otherPresence = \Illuminate\Support\Facades\DB::table('handover_chat_presence')
                ->where('handover_id', $handover->id)
                ->where('user_id', $otherUserId)
                ->value('last_seen_at');
            $lastSeenAt = $otherPresence ? \Illuminate\Support\Carbon::parse($otherPresence) : null;
            $presencePayload = [
                'online' => $lastSeenAt !== null && $lastSeenAt->gte($now->copy()->subMinutes(5)),
                'last_seen_human' => $lastSeenAt?->locale(app()->getLocale())->diffForHumans(),
            ];
        }

        $messages = $handover->messages()
            ->with('sender:id,name')
            ->where('id', '>', $after)
            ->orderBy('id')
            ->limit(60)
            ->get();

        return response()->json([
            'messages' => $messages->map(fn (HandoverMessage $m) => $this->messagePayload($m, $user->id)),
            'last_id' => (int) ($messages->last()->id ?? $after),
            'presence' => $presencePayload,
            'typing' => $counterpartTyping,
            'workflow_state' => $handover->workflowStateToken(),
        ]);
    }

    /** @return array<string, mixed> */
    private function messagePayload(HandoverMessage $message, int $viewerId): array
    {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'sender' => $message->sender->name ?? '—',
            'mine' => $message->sender_id === $viewerId,
            'time' => $message->created_at?->isoFormat('h:mm A'),
            'attachment' => $message->hasAttachment() ? [
                'url' => $message->attachmentUrl(),
                'thumb' => $message->attachmentThumbUrl(),
                'name' => $message->attachment_name,
                'kb' => $message->attachmentKb(),
            ] : null,
        ];
    }

    public function pinForm(Request $request, Handover $handover)
    {
        $user = $request->user();

        $isRecipient = $user->id === $handover->recipient_id;
        $isVerifier = $user->id === $handover->donor_id
            || $user->id === $handover->mediator_id
            || $user->isAdmin();

        // নিরাপত্তা: কেবল পক্ষ এবং mutually agreed/real-transfer-confirmed handover-এ PIN.
        abort_unless($isRecipient || $isVerifier, 403);
        abort_unless(in_array($handover->status, ['scheduled', 'at_hub'], true)
            && $handover->logisticsMutuallyConfirmed()
            && $handover->donor_transfer_confirmed_at
            && $handover->recipient_transfer_confirmed_at, 403, __t('দুই পক্ষের বাস্তব হস্তান্তর নিশ্চিত হওয়ার পর PIN দেখা/যাচাই করা যাবে।'));

        return view('member.handover-pin', [
            'title' => __t('PIN যাচাই — হীবা'),
            'heading' => __t('হস্তান্তর যাচাই'),
            'subheading' => __t('সেফ হাবে নিরাপদ হস্তান্তর'),
            'handover' => $handover->load(['listing', 'hub', 'recipient', 'donor']),
            'isVerifier' => $isVerifier,
            'isRecipient' => $isRecipient,
        ]);
    }

    public function verifyPin(Request $request, Handover $handover)
    {
        $isVerifier = $request->user()->id === $handover->donor_id
            || $request->user()->id === $handover->mediator_id
            || $request->user()->isAdmin();
        abort_unless($isVerifier, 403, __t('গ্রহীতা PIN দেখতে বা যাচাই করতে পারেন না।'));
        abort_unless(in_array($handover->status, ['scheduled', 'at_hub'], true)
            && $handover->logisticsMutuallyConfirmed()
            && $handover->donor_transfer_confirmed_at
            && $handover->recipient_transfer_confirmed_at, 403, __t('দুই পক্ষের বাস্তব হস্তান্তর নিশ্চিত হওয়ার পরই PIN যাচাই করা যাবে।'));

        $data = $request->validate(['pin' => ['required', 'digits:6']]);

        if (! $handover->verifyPin($data['pin'])) {
            $message = __t('PIN সঠিক নয় অথবা চেষ্টার সীমা শেষ।');
            if ($request->expectsJson()) return response()->json(['ok' => false, 'message' => $message], 422);
            return back()->withErrors(['pin' => $message]);
        }

        $message = __t('হস্তান্তর সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!');
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'workflow_state' => $handover->workflowStateToken()]);
        }

        return redirect()->route('handovers.show', $handover)->with('status', $message);
    }

    /** Admin/support-only note path for disputes after a completed transfer; never rewrites history. */
    public function resolve(Request $request, Handover $handover)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($handover->status === 'completed', 409, __t('শুধু সম্পন্ন হস্তান্তরের সহায়তা নোট এখানে যোগ করা যায়।'));
        $data = $request->validate(['resolution_note' => ['required', 'string', 'min:5', 'max:2000']]);
        $handover->update([
            'resolution_note' => trim($data['resolution_note']),
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
        ]);
        \App\Models\AuditLog::record('handover.support_resolution', $request->user()->id, 'handover', $handover->id, ['reference' => $handover->reference_code]);
        return back()->with('status', __t('সহায়তা নোট সংরক্ষিত হয়েছে; সম্পন্ন হস্তান্তরের রেকর্ড অপরিবর্তিত।'));
    }

    public function chatIndex(Request $request)
    {
        $user = $request->user();
        $threads = Handover::with(['listing', 'wish', 'donor', 'recipient', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id)->orWhere('mediator_id', $user->id))
            ->latest('updated_at')->paginate(10);

        return view('member.chat-list', [
            'title' => __t('কোঅর্ডিনেশন চ্যাট — হীবা'),
            'heading' => __t('চ্যাট'),
            'subheading' => __t('সমন্বয়ের বার্তাগুলো'),
            'threads' => $threads,
        ]);
    }
}
