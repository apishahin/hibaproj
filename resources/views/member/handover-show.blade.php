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
          <div><dt class="text-on-surface-variant">{{ __t('হস্তান্তরের স্থান') }}</dt><dd class="text-on-surface">{{ $handover->place_type === 'custom_public' ? $handover->custom_place_name : place($handover->hub, '—') }}</dd>
            @if ($handover->place_type === 'custom_public' && $handover->custom_place_details)<p class="mt-1 text-on-surface-variant">{{ $handover->custom_place_details }}</p>@endif
          </div>
          <div><dt class="text-on-surface-variant">{{ __t('সময়') }}</dt><dd class="text-on-surface tabular-nums">{{ (int) $handover->logistics_version === 0 && $handover->scheduled_at ? __t('পুরনো, পুনরায় নিশ্চিত করতে হবে: ').$handover->scheduled_at->isoFormat('D MMMM YYYY, h:mm A') : ($handover->date_pending ? __t('তারিখ পরে ঠিক হবে') : ($handover->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A') ?? __t('এখনো প্রস্তাব করা হয়নি'))) }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('পরিকল্পনার সম্মতি') }}</dt><dd class="text-on-surface">{{ $handover->logisticsMutuallyConfirmed() ? __t('দুই পক্ষ সম্মত') : __t('দুই পক্ষের সম্মতি বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দাতার বাস্তব হস্তান্তর নিশ্চিতকরণ') }}</dt><dd class="text-on-surface">{{ $handover->donor_transfer_confirmed_at ? __t('নিশ্চিত') : __t('বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতার বাস্তব হস্তান্তর নিশ্চিতকরণ') }}</dt><dd class="text-on-surface">{{ $handover->recipient_transfer_confirmed_at ? __t('নিশ্চিত') : __t('বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('শেষ PIN যাচাই') }}</dt><dd class="text-on-surface">{{ $handover->verified_at ? __t('যাচাই হয়েছে') : __t('বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('টেবিল') }}</dt><dd class="text-on-surface">{{ $handover->allocated_table ?? '—' }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দাতা') }}</dt><dd class="text-on-surface">{{ $handover->donor->name }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতা') }}</dt><dd class="text-on-surface">{{ $handover->recipient->name }}</dd></div>
        </dl>
        @if ($handover->status === 'cancelled')
          <div class="rounded-xl border border-error/30 bg-error/5 p-4 font-body text-body-sm text-on-surface"><strong>{{ __t('বাতিলের কারণ') }}:</strong> {{ $handover->cancellation_reason }}<p class="mt-1 text-on-surface-variant">{{ __t('বাতিল করেছেন') }}: {{ $handover->cancelledBy?->name ?? '—' }} · {{ $handover->cancelled_at?->isoFormat('D MMM YYYY, h:mm A') }}</p></div>
        @elseif ($handover->status === 'completed')
          <p class="rounded-xl bg-secondary-container/40 p-3 font-body text-body-sm text-on-surface-variant">{{ __t('হস্তান্তর সম্পন্ন। সাধারণ বাতিল প্রযোজ্য নয়; সমস্যা হলে সহায়তা/বিরোধ নিষ্পত্তির জন্য যোগাযোগ করুন।') }}</p>
        @endif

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
              <form method="POST" action="{{ route('gifts.request.accept', $handover) }}"
                    onsubmit="return confirm('{{ __t('এই অনুরোধটি চূড়ান্ত করে উপহারটি রিজার্ভ করবেন? অন্য সব সক্রিয় অনুরোধ বন্ধ হবে এবং অনুরোধকারীদের জানানো হবে।') }}')">
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">task_alt</span> {{ __t('চূড়ান্ত করুন ও রিজার্ভ করুন') }}
                </button>
              </form>
            @endif
            @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->logistics_version > 0 && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && ! $handover->logisticsConfirmedBy(auth()->user()))
              <form method="POST" action="{{ route('handovers.logistics.confirm', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">task_alt</span>{{ __t('পরিকল্পনায় সম্মতি দিন') }}</button>
              </form>
            @endif
            @if ($handover->logisticsMutuallyConfirmed() && ! $handover->date_pending && $handover->scheduled_at && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true))
              @php
                $transferField = auth()->id() === $handover->donor_id
                    ? 'donor_transfer_confirmed_at'
                    : 'recipient_transfer_confirmed_at';
              @endphp
              @if (! $handover->{$transferField})
                <form method="POST" action="{{ route('handovers.transfer.confirm', $handover) }}" onsubmit="return confirm('{{ __t('শুধু বাস্তবে হস্তান্তর সম্পন্ন হলে নিশ্চিত করুন।') }}')">
                  @csrf
                  <button class="inline-flex items-center gap-2 border border-primary text-primary rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">inventory</span>{{ __t('বাস্তবে হস্তান্তর হয়েছে') }}</button>
                </form>
              @endif
            @endif
            @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at)
              <a href="{{ route('handovers.pin', $handover) }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">pin</span>{{ __t('শেষ PIN যাচাই') }}</a>
            @endif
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
      @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && in_array($handover->status, ['scheduled', 'at_hub'], true))
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('স্থান ও সময়ের প্রস্তাব') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('প্রস্তাব জমা দিলে আপনি সম্মতি দেবেন; অপর পক্ষকেও আলাদাভাবে সম্মতি জানাতে হবে। নতুন প্রস্তাব আগের সম্মতিগুলো বাতিল করবে।') }}</p>
        <form method="POST" action="{{ route('handovers.schedule', $handover) }}" class="space-y-3">
          @csrf
          @php
            $allowSafeHub = setting_bool('handovers.allow_safe_hub', true);
            $allowCustomPublicPlace = setting_bool('handovers.allow_custom_public_place', true);
          @endphp
          @if ($allowSafeHub && $allowCustomPublicPlace)
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সেফ হাব বেছে নিন অথবা আপনার পছন্দের পাবলিক জায়গার নাম লিখুন।') }}</p>
          @elseif ($allowSafeHub)
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সেফ হাবের তালিকা থেকে একটি বেছে নিন।') }}</p>
          @elseif ($allowCustomPublicPlace)
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('আপনার পছন্দের পাবলিক জায়গার নাম লিখুন।') }}</p>
          @endif
          @if ($allowSafeHub)
            <label class="block font-label text-label-md text-on-surface">{{ __t('সেফ হাব') }}
              <select name="safe_hub_id" class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
                <option value="">{{ __t('সেফ হাব ব্যবহার করলে একটি বেছে নিন') }}</option>
                @foreach (\App\Models\SafeHub::active()->get() as $hub)
                  @if ($allowSafeHub || ((int) $handover->safe_hub_id === (int) $hub->id && $handover->place_type === 'safe_hub'))
                    <option value="{{ $hub->id }}" @selected((int) old('safe_hub_id', $handover->place_type === 'safe_hub' ? $handover->safe_hub_id : 0) === (int) $hub->id)>{{ place($hub) }}</option>
                  @endif
                @endforeach
              </select>
            </label>
          @elseif ($handover->place_type === 'safe_hub' && $handover->safe_hub_id)
            <input type="hidden" name="safe_hub_id" value="{{ $handover->safe_hub_id }}">
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('বর্তমান সেফ হাব') }}: {{ place($handover->hub) }}</p>
          @endif
          @if ($allowCustomPublicPlace)
            <label class="block font-label text-label-md text-on-surface">{{ __t('পাবলিক স্থানের নাম') }}
              <input name="custom_place_name" maxlength="180" value="{{ old('custom_place_name', $handover->place_type === 'custom_public' ? $handover->custom_place_name : '') }}" class="mt-1 w-full rounded-xl border border-outline-variant px-3 py-2.5" placeholder="{{ __t('কাস্টম পাবলিক স্থান চাইলে নাম লিখুন') }}">
            </label>
          @elseif ($handover->place_type === 'custom_public')
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('বর্তমান পাবলিক স্থান') }}: {{ $handover->custom_place_name }}</p>
          @endif
          <div class="space-y-2">
            @if (setting_bool('handovers.allow_date_pending', true))
              <label class="flex items-center gap-2 font-body text-body-sm text-on-surface"><input type="hidden" name="date_pending" value="0"><input type="checkbox" name="date_pending" value="1" @checked($handover->date_pending)>{{ __t('তারিখ পরে ঠিক করব') }}</label>
            @else<input type="hidden" name="date_pending" value="0">@endif
            <label class="block font-label text-label-md text-on-surface">{{ __t('তারিখ ও সময়') }}
              <input type="datetime-local" name="scheduled_at" value="{{ $handover->logistics_version > 0 ? $handover->scheduled_at?->format('Y-m-d\TH:i') : '' }}" class="mt-1 w-full rounded-xl border border-outline-variant px-3 py-2.5">
            </label>
          </div>
          <p class="rounded-lg bg-secondary-container/40 p-3 font-body text-xs text-on-surface-variant">{{ __t('ব্যক্তিগত বাসার ঠিকানা দেবেন না। কাস্টম স্থানটি প্রকাশ্য, নিরাপদ মিলনস্থল হতে হবে।') }}</p>
          <button class="w-full bg-primary text-on-primary rounded-xl py-2.5 font-label text-label-lg hover:bg-primary/90">{{ __t('প্রস্তাব পাঠান ও নিজের সম্মতি দিন') }}</button>
        </form>
      </section>
      @endif

      @if ($handover->status === 'completed' && auth()->user()->isAdmin())
        <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('সহায়তা / বিরোধ নিষ্পত্তি') }}</h2>
          @if ($handover->resolution_note)<p class="font-body text-body-sm text-on-surface-variant">{{ $handover->resolution_note }}</p>@endif
          <form method="POST" action="{{ route('admin.handovers.resolve', $handover) }}" class="space-y-2">
            @csrf
            <textarea name="resolution_note" required minlength="5" maxlength="2000" rows="3" class="w-full rounded-xl border border-outline-variant px-3 py-2" placeholder="{{ __t('সহায়তা নোট লিখুন; এটি handover বাতিল করবে না।') }}"></textarea>
            <button class="bg-primary text-on-primary rounded-xl px-4 py-2 font-label">{{ __t('সহায়তা নোট সংরক্ষণ') }}</button>
          </form>
        </section>
      @endif

      <section class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-2">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('মধ্যস্থতাকারী') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $handover->mediator->name ?? 'শীঘ্রই নির্ধারিত হবে' }}</p>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('মধ্যস্থতাকারী PIN যাচাই ও হস্তান্তর নিশ্চিত করেন।') }}</p>
      </section>
    </aside>

    @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && (in_array($handover->status, ['pending_acceptance', 'scheduled', 'at_hub'], true) || $handover->status === 'no_show'))
      <section class="lg:col-span-2 border-t border-outline-variant pt-3">
        <details class="text-sm text-on-surface-variant">
          <summary class="cursor-pointer w-fit">{{ __t('হস্তান্তর বাতিলের বিকল্প') }}</summary>
          <form method="POST" action="{{ route('handovers.cancel', $handover) }}" class="mt-3 flex flex-wrap items-end gap-2">
            @csrf
            <label class="block"><span class="block text-xs text-on-surface-variant">{{ __t('বাতিলের কারণ') }}</span><input name="reason" required minlength="5" maxlength="1000" class="rounded-xl border border-outline-variant px-3 py-2" placeholder="{{ __t('সংক্ষেপে কারণ লিখুন') }}"></label>
            <button class="rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md text-on-surface-variant hover:bg-surface-container">{{ $handover->status === 'no_show' ? __t('বাতিল হিসেবে নথিভুক্ত করুন') : __t('হস্তান্তর বাতিল') }}</button>
          </form>
        </details>
      </section>
    @endif
  </div>
@endsection
