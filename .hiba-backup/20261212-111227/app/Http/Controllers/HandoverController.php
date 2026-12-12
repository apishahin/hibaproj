<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\HandoverMessage;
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

        $query = Handover::with(['listing', 'hub', 'donor', 'recipient', 'mediator'])
            ->when($role === 'donor', fn ($q) => $q->where('donor_id', $user->id))
            ->when($role === 'recipient', fn ($q) => $q->where('recipient_id', $user->id))
            ->when($role === 'all', fn ($q) => $q->where(fn ($w) => $w->where('donor_id', $user->id)->orWhere('recipient_id', $user->id)));

        return view('member.handovers', [
            'title' => 'হস্তান্তর ব্যবস্থাপনা — হীবা',
            'heading' => 'হস্তান্তর',
            'subheading' => 'আপনার সব হস্তান্তরের অবস্থা',
            'activeNav' => 'handovers.index',
            'handovers' => $query->latest()->paginate(10),
            'role' => $role,
        ]);
    }

    public function show(Request $request, Handover $handover)
    {
        abort_unless($handover->forUser($request->user()) || $request->user()->isAdmin(), 403);

        return view('member.handover-show', [
            'title' => 'হস্তান্তর '.$handover->reference_code.' — হীবা',
            'heading' => 'হস্তান্তর বিস্তারিত',
            'subheading' => 'রেফারেন্স '.$handover->reference_code,
            'handover' => $handover->load(['listing', 'hub', 'donor', 'recipient', 'mediator', 'messages.sender']),
        ]);
    }

    public function accept(Request $request, Handover $handover)
    {
        abort_unless($request->user()->id === $handover->recipient_id, 403);
        $handover->update(['status' => 'scheduled', 'scheduled_at' => $handover->scheduled_at ?? now()->addDays(2)]);

        Notifier::send(
            $handover->donor,
            new HibaNotice(
                'গ্রহীতা হস্তান্তর গ্রহণ করেছেন',
                'রেফারেন্স '.$handover->reference_code.' — সময় নিশ্চিত করুন।',
                'handshake',
                route('handovers.show', $handover),
                Notifier::TYPE_HANDOVER,
            ),
            Notifier::TYPE_HANDOVER,
        );

        return back()->with('status', 'হস্তান্তর গ্রহণ করা হয়েছে। সময় নির্ধারণ করুন।');
    }

    public function schedule(Request $request, Handover $handover)
    {
        abort_unless($handover->forUser($request->user()), 403);
        $data = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
        ]);

        $handover->update($data + ['status' => 'scheduled']);

        return back()->with('status', 'সময় ও সেফ হাব নির্ধারিত হয়েছে।');
    }

    public function message(Request $request, Handover $handover)
    {
        abort_unless($handover->forUser($request->user()), 403);
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);

        HandoverMessage::create($data + [
            'handover_id' => $handover->id,
            'sender_id' => $request->user()->id,
        ]);

        foreach ([$handover->donor, $handover->recipient] as $participant) {
            if ($participant && $participant->id !== $request->user()->id) {
                Notifier::send(
                    $participant,
                    new HibaNotice(
                        'নতুন বার্তা — '.$request->user()->name,
                        \Illuminate\Support\Str::limit($data['body'], 90),
                        'forum',
                        route('handovers.show', $handover),
                        Notifier::TYPE_MESSAGE,
                    ),
                    Notifier::TYPE_MESSAGE,
                );
            }
        }

        return back()->with('status', 'বার্তা পাঠানো হয়েছে।');
    }

    public function pinForm(Request $request, Handover $handover)
    {
        $user = $request->user();

        $isRecipient = $user->id === $handover->recipient_id;
        $isVerifier = $user->id === $handover->donor_id
            || $user->id === $handover->mediator_id
            || $user->isAdmin();

        // নিরাপত্তা: শুধু পক্ষগুলোই এই পাতাটি দেখতে পারেন
        abort_unless($isRecipient || $isVerifier, 403);

        return view('member.handover-pin', [
            'title' => 'PIN যাচাই — হীবা',
            'heading' => 'হস্তান্তর যাচাই',
            'subheading' => 'সেফ হাবে নিরাপদ হস্তান্তর',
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
        abort_unless($isVerifier, 403, 'গ্রহীতা PIN দেখতে বা যাচাই করতে পারেন না।');

        $data = $request->validate(['pin' => ['required', 'digits:6']]);

        if (! $handover->verifyPin($data['pin'])) {
            return back()->withErrors(['pin' => 'PIN সঠিক নয় অথবা চেষ্টার সীমা শেষ।']);
        }

        return redirect()->route('handovers.show', $handover)
            ->with('status', 'হস্তান্তর সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!');
    }

    public function chatIndex(Request $request)
    {
        $user = $request->user();
        $threads = Handover::with(['listing', 'donor', 'recipient', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id)->orWhere('mediator_id', $user->id))
            ->latest('updated_at')->paginate(10);

        return view('member.chat-list', [
            'title' => 'কোঅর্ডিনেশন চ্যাট — হীবা',
            'heading' => 'চ্যাট',
            'subheading' => 'সমন্বয়ের বার্তাগুলো',
            'threads' => $threads,
        ]);
    }
}
