@extends('layouts.member')

@section('content')
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid lg:grid-cols-[1.5fr_1fr] gap-6">
    <div class="space-y-5">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h1 class="font-headline text-headline-sm text-on-surface">{{ $handover->listing->title ?? 'উপহার' }}</h1>
          <x-status-chip :tone="$handover->status === 'completed' ? 'success' : 'warning'">{{ $handover->statusLabel() }}</x-status-chip>
        </div>
        <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
          <div><dt class="text-on-surface-variant">রেফারেন্স</dt><dd class="text-on-surface font-label tabular-nums">{{ $handover->reference_code }}</dd></div>
          <div><dt class="text-on-surface-variant">সেফ হাব</dt><dd class="text-on-surface">{{ $handover->hub->name_bn ?? '—' }}</dd></div>
          <div><dt class="text-on-surface-variant">সময়</dt><dd class="text-on-surface tabular-nums">{{ $handover->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A') ?? 'নির্ধারিত হয়নি' }}</dd></div>
          <div><dt class="text-on-surface-variant">টেবিল</dt><dd class="text-on-surface">{{ $handover->allocated_table ?? '—' }}</dd></div>
          <div><dt class="text-on-surface-variant">দাতা</dt><dd class="text-on-surface">{{ $handover->donor->name }}</dd></div>
          <div><dt class="text-on-surface-variant">গ্রহীতা</dt><dd class="text-on-surface">{{ $handover->recipient->name }}</dd></div>
        </dl>

        @if ($handover->isOpen())
          <div class="flex flex-wrap gap-2 pt-2">
            @if (auth()->id() === $handover->recipient_id && $handover->status === 'pending_acceptance')
              <form method="POST" action="{{ route('handovers.accept', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">check_circle</span> হস্তান্তর গ্রহণ করুন
                </button>
              </form>
            @endif
            @if (auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance')
              <form method="POST" action="{{ route('gifts.request.accept', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">volunteer_activism</span> অনুরোধ গ্রহণ করুন
                </button>
              </form>
              <form method="POST" action="{{ route('gifts.request.cancel', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 border border-outline-variant text-on-surface-variant rounded-xl px-5 py-2.5 font-label text-label-lg hover:bg-surface-container">
                  <span class="material-symbols-outlined">close</span> প্রত্যাখ্যান
                </button>
              </form>
            @endif
            <a href="{{ route('handovers.pin', $handover) }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined">pin</span> PIN যাচাই পাতায় যান
            </a>
          </div>
        @endif
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">forum</span> সমন্বয় চ্যাট
        </h2>
        <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
          @forelse ($handover->messages as $message)
            <div class="flex gap-2 {{ $message->sender_id === auth()->id() ? 'flex-row-reverse' : '' }}">
              <div class="w-8 h-8 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-label text-label-sm shrink-0">{{ mb_substr($message->sender->name, 0, 1) }}</div>
              <div class="max-w-md bg-surface-container rounded-xl px-3 py-2 space-y-1">
                <p class="font-label text-label-sm text-on-surface-variant">{{ $message->sender->name }} • {{ $message->created_at->isoFormat('h:mm A') }}</p>
                <p class="font-body text-body-sm text-on-surface">{{ $message->body }}</p>
              </div>
            </div>
          @empty
            <p class="font-body text-body-sm text-on-surface-variant">এখনো কোনো বার্তা নেই — প্রথম বার্তাটি আপনিই পাঠান।</p>
          @endforelse
        </div>
        <form method="POST" action="{{ route('handovers.message', $handover) }}" class="flex gap-2">
          @csrf
          <input name="body" required maxlength="1000" placeholder="বার্তা লিখুন… ফোন নম্বর শেয়ার করবেন না"
                 class="flex-1 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
          <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">send</span> পাঠান
          </button>
        </form>
        <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">lock</span> নিরাপত্তার জন্য ফোন নম্বর বা ঠিকানা চ্যাটে শেয়ার করা নিষিদ্ধ।
        </p>
      </section>
    </div>

    <aside class="space-y-5">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface">সময় ও হাব নির্ধারণ</h2>
        <form method="POST" action="{{ route('handovers.schedule', $handover) }}" class="space-y-3">
          @csrf
          <x-form.field name="safe_hub_id" label="সেফ হাব" type="select" required>
            @foreach (\App\Models\SafeHub::active()->get() as $hub)
              <option value="{{ $hub->id }}" @selected($handover->safe_hub_id === $hub->id)>{{ $hub->name_bn }}</option>
            @endforeach
          </x-form.field>
          <x-form.field name="scheduled_at" label="সময়" type="datetime-local" required
                        :value="$handover->scheduled_at?->format('Y-m-d\TH:i')" />
          <button class="w-full bg-primary text-on-primary rounded-xl py-2.5 font-label text-label-lg">সংরক্ষণ করুন</button>
        </form>
      </section>

      <section class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-2">
        <h2 class="font-headline text-title-md text-on-surface">মধ্যস্থতাকারী</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $handover->mediator->name ?? 'শীঘ্রই নির্ধারিত হবে' }}</p>
        <p class="font-body text-body-sm text-on-surface-variant">মধ্যস্থতাকারী PIN যাচাই ও হস্তান্তর নিশ্চিত করেন।</p>
      </section>
    </aside>
  </div>
@endsection
