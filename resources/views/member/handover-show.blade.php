@extends('layouts.member')

@section('content')
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid lg:grid-cols-[1.5fr_1fr] gap-6">
    <div class="space-y-5">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h1 class="font-headline text-headline-sm text-on-surface">{{ content_t($handover->listing->title ?? $handover->wish->title ?? 'উপহার') }}</h1>
          <x-status-chip :tone="$handover->status === 'completed' ? 'success' : 'warning'">{{ $handover->statusLabel() }}</x-status-chip>
        </div>
        @if ($handover->wish)
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('উইশলিস্টের চাওয়া') }}: <a href="{{ route('wishes.show', $handover->wish) }}" class="text-primary hover:underline">{{ content_t($handover->wish->title) }}</a></p>
        @endif
        @if ($handover->coordination_note)
          <div class="rounded-xl border border-primary/20 bg-primary-fixed/40 p-3 font-body text-body-sm text-on-surface"><strong>{{ __t('প্রস্তাব/অনুরোধের বার্তা') }}:</strong> {{ content_t($handover->coordination_note) }}</div>
        @endif
        <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
          <div><dt class="text-on-surface-variant">{{ __t('রেফারেন্স') }}</dt><dd class="text-on-surface font-label tabular-nums">{{ $handover->reference_code }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('সেফ হাব') }}</dt><dd class="text-on-surface">{{ place($handover->hub, '—') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('সময়') }}</dt><dd class="text-on-surface tabular-nums">{{ $handover->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A') ?? 'নির্ধারিত হয়নি' }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('টেবিল') }}</dt><dd class="text-on-surface">{{ $handover->allocated_table ?? '—' }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দাতা') }}</dt><dd class="text-on-surface">{{ $handover->donor->name }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতা') }}</dt><dd class="text-on-surface">{{ $handover->recipient->name }}</dd></div>
        </dl>

        @if ($handover->isOpen())
          <div class="flex flex-wrap gap-2 pt-2">
            @if ($handover->wish_id && auth()->id() === $handover->recipient_id && $handover->status === 'pending_acceptance')
              <form method="POST" action="{{ route('handovers.accept', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">check_circle</span> {{ __t('প্রস্তাব গ্রহণ করুন') }}
                </button>
              </form>
            @endif
            @if (! $handover->wish_id && $handover->listing_id && auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance')
              <form method="POST" action="{{ route('gifts.request.accept', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">volunteer_activism</span> {{ __t('অনুরোধ গ্রহণ করুন') }}
                </button>
              </form>
            @endif
            @if ($handover->status === 'pending_acceptance' && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true))
              <form method="POST" action="{{ route('gifts.request.cancel', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 border border-outline-variant text-on-surface-variant rounded-xl px-5 py-2.5 font-label text-label-lg hover:bg-surface-container">
                  <span class="material-symbols-outlined">close</span> {{ __t('প্রত্যাখ্যান / বাতিল') }}
                </button>
              </form>
            @endif
            <a href="{{ route('handovers.pin', $handover) }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined">pin</span> {{ __t('PIN যাচাই পাতায় যান') }}
            </a>
          </div>
        @endif
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">forum</span> {{ __t('সমন্বয় চ্যাট') }}
        </h2>
        {{-- v20 — লাইভ চ্যাট: ৭ সেকেন্ডে নিজে নিজে নতুন বার্তা এসে যায়, পেজ রিফ্রেশ লাগে না --}}
        <div id="chat-box" class="space-y-3 max-h-80 overflow-y-auto pr-1"
             data-chat-endpoint="{{ route('handovers.messages.feed', $handover) }}"
             data-read-url="{{ route('handovers.messages.read', $handover) }}"
             data-chat-last="{{ $handover->messages->max('id') ?? 0 }}">
          @forelse ($handover->messages as $message)
            @include('member.partials.chat-message', ['message' => $message])
          @empty
            <p class="font-body text-body-sm text-on-surface-variant" data-chat-empty>{{ __t('এখনো কোনো বার্তা নেই — প্রথম বার্তাটি আপনিই পাঠান।') }}</p>
          @endforelse
        </div>
        <form method="POST" action="{{ route('handovers.message', $handover) }}" class="space-y-2"
              enctype="multipart/form-data" data-chat-form>
          @csrf
          <div id="chat-attach-preview" class="hidden items-center gap-2 rounded-xl border border-outline-variant bg-surface-container px-3 py-2">
            <img id="chat-attach-thumb" src="" alt="" class="h-12 w-12 rounded-lg object-cover border border-outline-variant">
            <span id="chat-attach-name" class="flex-1 min-w-0 truncate font-body text-body-sm text-on-surface-variant"></span>
            <button type="button" data-chat-attach-clear class="text-on-surface-variant hover:text-error" aria-label="{{ __t('সংযুক্তি বাদ দিন') }}">
              <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
          </div>
          <div class="flex gap-2">
            <input type="file" name="attachment" accept="image/*" class="hidden" id="chat-attach-input" data-chat-attach>
            <button type="button" data-chat-attach-open aria-label="{{ __t('ছবি সংযুক্ত করুন') }}"
                    class="inline-flex items-center justify-center w-11 shrink-0 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[20px]">add_photo_alternate</span>
            </button>
            <input name="body" maxlength="1000" placeholder="{{ __t('বার্তা লিখুন… ফোন নম্বর শেয়ার করবেন না') }}"
                   data-chat-input autocomplete="off"
                   class="flex-1 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined">send</span> {{ __t('পাঠান') }}
            </button>
          </div>
        </form>
        <p class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1" data-chat-status>
          <span class="material-symbols-outlined text-[14px]">bolt</span> {{ __t('লাইভ — নতুন বার্তা নিজে নিজেই দেখা যাবে') }}
        </p>
        <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">lock</span> {{ __t('নিরাপত্তার জন্য ফোন নম্বর বা ঠিকানা চ্যাটে শেয়ার করা নিষিদ্ধ।') }}
        </p>
      </section>
    </div>

    <aside class="space-y-5">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('সময় ও হাব নির্ধারণ') }}</h2>
        <form method="POST" action="{{ route('handovers.schedule', $handover) }}" class="space-y-3">
          @csrf
          <x-form.field name="safe_hub_id" label="{{ __t('সেফ হাব') }}" type="select" required>
            @foreach (\App\Models\SafeHub::active()->get() as $hub)
              <option value="{{ $hub->id }}" @selected($handover->safe_hub_id === $hub->id)>{{ place($hub) }}</option>
            @endforeach
          </x-form.field>
          <x-form.field name="scheduled_at" label="{{ __t('সময়') }}" type="datetime-local" required
                        :value="$handover->scheduled_at?->format('Y-m-d\TH:i')" />
          <button class="w-full bg-primary text-on-primary rounded-xl py-2.5 font-label text-label-lg">{{ __t('সংরক্ষণ করুন') }}</button>
        </form>
      </section>

      <section class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-2">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('মধ্যস্থতাকারী') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $handover->mediator->name ?? 'শীঘ্রই নির্ধারিত হবে' }}</p>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('মধ্যস্থতাকারী PIN যাচাই ও হস্তান্তর নিশ্চিত করেন।') }}</p>
      </section>
    </aside>
  </div>
@endsection
