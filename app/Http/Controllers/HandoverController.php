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
            'handover' => $handover->load(['listing', 'wish', 'hub', 'donor', 'recipient', 'mediator', 'messages.sender']),
        ]);
    }

    public function accept(Request $request, Handover $handover)
    {
        abort_unless($request->user()->id === $handover->recipient_id, 403);
        $handover->update(['status' => 'scheduled', 'scheduled_at' => $handover->scheduled_at ?? now()->addDays(2)]);

        Notifier::send(
            $handover->donor,
            new HibaNotice(
                __t('গ্রহীতা হস্তান্তর গ্রহণ করেছেন'),
                __t('রেফারেন্স ').$handover->reference_code.__t(' — সময় নিশ্চিত করুন।'),
                'handshake',
                route('handovers.show', $handover),
                Notifier::TYPE_HANDOVER,
            ),
            Notifier::TYPE_HANDOVER,
        );

        return back()->with('status', __t('হস্তান্তর গ্রহণ করা হয়েছে। সময় নির্ধারণ করুন।'));
    }

    public function schedule(Request $request, Handover $handover)
    {
        abort_unless($handover->forUser($request->user()), 403);
        $data = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
        ]);

        $handover->update($data + ['status' => 'scheduled']);

        return back()->with('status', __t('সময় ও সেফ হাব নির্ধারিত হয়েছে।'));
    }

    /**
     * বার্তা পাঠানো — সাধারণ ফর্ম ও লাইভ চ্যাট (AJAX) দুটোই এই পথেই আসে।
     * AJAX হলে নতুন বার্তাটা JSON-এ ফেরত যায়, তাই পেজ রিফ্রেশ লাগে না।
     */
    public function message(Request $request, Handover $handover)
    {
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

    /**
     * v20 — লাইভ চ্যাট ফিড: `?after=<id>` এর পরে যত বার্তা এসেছে তা JSON-এ।
     * ক্লায়েন্ট প্রতি ৭ সেকেন্ডে ডাকে (শুধু পেজ দৃশ্যমান থাকলে)।
     */
    public function messages(Handover $handover)
    {
        $user = request()->user();
        abort_unless($handover->forUser($user), 403);

        $after = max(0, (int) request()->integer('after'));

        $messages = $handover->messages()
            ->with('sender:id,name')
            ->where('id', '>', $after)
            ->orderBy('id')
            ->limit(60)
            ->get();

        return response()->json([
            'messages' => $messages->map(fn (HandoverMessage $m) => $this->messagePayload($m, $user->id)),
            'last_id' => (int) ($messages->last()->id ?? $after),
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

        // নিরাপত্তা: শুধু পক্ষগুলোই এই পাতাটি দেখতে পারেন
        abort_unless($isRecipient || $isVerifier, 403);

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

        $data = $request->validate(['pin' => ['required', 'digits:6']]);

        if (! $handover->verifyPin($data['pin'])) {
            return back()->withErrors(['pin' => __t('PIN সঠিক নয় অথবা চেষ্টার সীমা শেষ।')]);
        }

        return redirect()->route('handovers.show', $handover)
            ->with('status', __t('হস্তান্তর সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!'));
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
