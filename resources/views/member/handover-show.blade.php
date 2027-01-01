@extends('layouts.member')

@section('content')
<div class="mx-auto w-full max-w-[1080px] px-3 py-4 space-y-4 sm:px-5 sm:py-6 sm:space-y-5 lg:px-6">
  @php
    $handoverProduct = $handover->listing;
    $handoverWorkflowState = $handover->workflowStateToken();
    $isHandoverRecipient = auth()->id() === $handover->recipient_id;
    $isReservedAwaitingRecipient = $handover->awaitingRecipientReceipt();
    $isDonorPendingListing = $handover->listing_id && ! $handover->wish_id
      && auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance';
    $requestedHandoverMethods = $handover->requestedHandoverMethods();
    $enabledRequestMethodKeys = array_keys(\App\Models\Listing::enabledHandoverOptions());
    $initialRequestMessageId = $handover->messages->firstWhere('sender_id', $handover->recipient_id)?->id;
    $handoverProductTitle = content_t($handoverProduct?->title ?? $handover->wish?->title ?? __t('উপহার'));
    $handoverProductImage = $handoverProduct?->thumbUrl();
    $handoverChatEnabled = setting_bool('features.chat', true);
    $giftScheduleEnabled = setting_bool('handovers.gift_schedule_enabled', false);
    $handoverOptions = \App\Support\GiftListingForm::handoverOptions();
    $allowSafeHub = (bool) ($handoverOptions['safe_hub']['enabled'] ?? false);
    $allowDatePending = setting_bool('handovers.allow_date_pending', true);
    $allowCustomPublicPlace = (bool) ($handoverOptions['public_landmark']['enabled'] ?? false);
    $allowCourier = (bool) ($handoverOptions['courier']['enabled'] ?? false)
      && $handoverProduct
      && in_array('courier', $handoverProduct->handoverModes(), true);
  @endphp
  <header class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
    <div>
      <a href="{{ route('handovers.index') }}" class="inline-flex min-h-8 items-center gap-1 font-label text-label-sm text-primary hover:underline">{{ __t('সব হস্তান্তর') }}</a>
      <h1 class="font-headline text-title-lg text-on-surface sm:text-headline-sm">{{ __t('হস্তান্তর বিস্তারিত') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('রেফারেন্স') }} {{ $handover->reference_code }}</p>
    </div>
    <div id="handover-status-chip"><x-status-chip :tone="$handover->status === 'completed' ? 'success' : (in_array($handover->status, ['cancelled', 'no_show'], true) ? 'danger' : 'warning')">{{ $handover->statusLabel() }}</x-status-chip></div>
  </header>

  <section class="flex min-w-0 items-center gap-3 rounded-2xl border border-outline-variant bg-surface-container-lowest p-3 shadow-sm sm:gap-4 sm:p-4" aria-label="{{ __t('এই হস্তান্তরের উপহার') }}" data-handover-product-card>
    <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">
      @if ($handoverProductImage)
        <img data-handover-product-image src="{{ $handoverProductImage }}" alt="{{ $handoverProductTitle }}" loading="lazy" class="h-14 w-14 shrink-0 rounded-xl border border-outline-variant/60 bg-surface-container object-cover sm:h-16 sm:w-16">
      @else
        <div data-handover-product-placeholder role="img" aria-label="{{ $handoverProductTitle }}" class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-outline-variant/60 bg-surface-container-low text-primary sm:h-16 sm:w-16">
          <span class="material-symbols-outlined text-[26px] sm:text-[30px]">{{ $handoverProduct?->category?->icon ?? 'card_giftcard' }}</span>
        </div>
      @endif
      <div class="min-w-0 flex-1">
        <p class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('এই হস্তান্তরের উপহার') }}</p>
        <h2 class="mt-0.5 break-words font-headline text-title-sm text-on-surface sm:text-title-md">{{ $handoverProductTitle }}</h2>
        <p class="mt-1 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 font-body text-[11px] text-on-surface-variant">
          <span>{{ $handoverProduct?->category ? content_t($handoverProduct->category->name_bn) : ($handover->wish ? __t('উইশলিস্টের চাওয়া') : __t('উপহার')) }}</span>
          @if ($handoverProduct)<span aria-hidden="true">·</span><span>{{ $handoverProduct->conditionLabel() }}</span>@endif
        </p>
        <p class="mt-1 break-words font-body text-[11px] text-on-surface-variant">{{ $handover->donor->name }} → {{ $handover->recipient->name }}</p>
      </div>
    </div>
    @if ($handoverProduct)
      <a href="{{ route('listings.show', $handoverProduct) }}" aria-label="{{ __t('উপহারটি দেখুন') }}" class="inline-flex h-8 shrink-0 items-center justify-center gap-1 rounded-lg border border-primary/25 bg-primary-fixed/30 px-2.5 font-label text-xs text-primary hover:bg-primary-fixed/60"><span class="hidden sm:inline">{{ __t('উপহারটি দেখুন') }}</span><span aria-hidden="true">↗</span></a>
    @elseif ($handover->wish)
      <a href="{{ route('wishes.show', $handover->wish) }}" aria-label="{{ __t('উইশটি দেখুন') }}" class="inline-flex h-8 shrink-0 items-center justify-center gap-1 rounded-lg border border-primary/25 bg-primary-fixed/30 px-2.5 font-label text-xs text-primary hover:bg-primary-fixed/60"><span class="hidden sm:inline">{{ __t('উইশটি দেখুন') }}</span><span aria-hidden="true">↗</span></a>
    @endif
  </section>
  <div id="handover-progress-slot">
  @if (auth()->id() !== $handover->recipient_id && ! $isReservedAwaitingRecipient && ! in_array($handover->status, ['cancelled', 'no_show', 'completed'], true) && ! ($handover->listing_id && ! $handover->wish_id && auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance'))
    @php
      $progressStep = match (true) {
          $isReservedAwaitingRecipient => 4,
          $handover->status === 'completed' => 4,
          $handover->status === 'pending_acceptance' => 1,
          in_array($handover->status, ['scheduled', 'at_hub'], true)
              && $handover->logistics_version > 0
              && $handover->logisticsMutuallyConfirmed()
              && ! $handover->date_pending
              && $handover->scheduled_at => 4,
          in_array($handover->status, ['scheduled', 'at_hub'], true)
              && $handover->logistics_version > 0 => 3,
          default => 2,
      };
    @endphp
    <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-3 sm:p-4" aria-label="{{ __t('হস্তান্তরের অগ্রগতি') }}">
      <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-sm text-on-surface">{{ __t('হস্তান্তরের ধাপ') }}</h2>
        <span class="font-label text-label-sm text-on-surface-variant">{{ $handover->statusLabel() }} <span aria-hidden="true">·</span> {{ __t('রেফারেন্স') }} {{ $handover->reference_code }}</span>
      </div>
      <ol class="grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">
        @foreach ([__t('অনুরোধ'), __t('স্থান ও সময়'), __t('দুজনের সম্মতি'), __t('হস্তান্তর ও PIN')] as $index => $label)
          @php
            $step = $index + 1;
            $done = $handover->status === 'completed' || $step < $progressStep;
            $current = $handover->status !== 'completed' && $step === $progressStep;
          @endphp
          <li class="flex min-w-0 items-center gap-2 rounded-xl p-2 {{ $done ? 'bg-primary-fixed/30' : ($current ? 'border border-amber-300 bg-amber-50' : 'bg-surface-container-low') }}" @if ($current) aria-current="step" @endif>
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $done ? 'bg-primary-fixed text-primary' : ($current ? 'bg-amber-100 text-amber-900' : 'bg-surface-container-high text-on-surface-variant') }} font-label text-label-sm">{{ $done ? '✓' : $step }}</span>
            <span class="min-w-0 font-label text-label-sm text-on-surface">{{ $label }}</span>
          </li>
        @endforeach
      </ol>
    </section>
  @endif

  </div>
  <div id="handover-next-slot">
  @if (auth()->id() !== $handover->recipient_id && ! $isReservedAwaitingRecipient && in_array($handover->status, ['scheduled', 'at_hub'], true) && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true))
    @php $viewerLogisticsConfirmed = $handover->logisticsConfirmedBy(auth()->user()); @endphp
    <section class="flex flex-col gap-3 rounded-2xl border border-primary/25 bg-primary-fixed/20 p-4 sm:flex-row sm:items-center sm:justify-between" aria-label="{{ __t('আপনার পরের কাজ') }}">
      <div><p class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('আপনার পরের কাজ') }}</p>
        @if ($isReservedAwaitingRecipient)
          <h2 class="mt-1 font-headline text-title-sm text-on-surface">{{ __t('গ্রহীতার পণ্য পাওয়ার নিশ্চিতকরণের অপেক্ষায়') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('চ্যাটে ঠিক করা পরিকল্পনা অনুযায়ী পণ্যটি দিন। গ্রহীতা হাতে পাওয়ার পর নিজের পেজ থেকে নিশ্চিত করবেন; সেটিই হস্তান্তর সম্পন্ন করবে।') }}</p>
        @elseif ((int) $handover->logistics_version === 0)
          <h2 class="mt-1 font-headline text-title-sm text-on-surface">{{ __t('হস্তান্তরের পদ্ধতি ও সময় প্রস্তাব করুন') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('প্রস্তাবের সঙ্গে আপনার সম্মতি নথিভুক্ত হবে; অপর পক্ষ আলাদাভাবে সম্মতি দেবেন।') }}</p>
        @elseif (! $handover->logisticsMutuallyConfirmed() && $viewerLogisticsConfirmed)
          <h2 class="mt-1 font-headline text-title-sm text-on-surface">{{ __t('অপর পক্ষের সম্মতির অপেক্ষায়') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('অপর পক্ষ সম্মতি দিলে পরিকল্পনা নিশ্চিত হবে।') }}</p>
        @elseif (! $handover->logisticsMutuallyConfirmed())
          <h2 class="mt-1 font-headline text-title-sm text-on-surface">{{ __t('প্রস্তাবটি দেখে সম্মতি দিন বা নতুন প্রস্তাব করুন') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('পরিকল্পনা বদলালে দুজনের সম্মতি নতুন করে লাগবে।') }}</p>
        @elseif (! ($handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at))
          <h2 class="mt-1 font-headline text-title-sm text-on-surface">{{ ($handover->handover_method ?? 'in_person') === 'courier' ? __t('পরিকল্পনা নিশ্চিত—কুরিয়ারে পাঠানো/পাওয়ার পর নিশ্চিত করুন') : __t('পরিকল্পনা নিশ্চিত—সাক্ষাতের পর হস্তান্তর নিশ্চিত করুন') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ ($handover->handover_method ?? 'in_person') === 'courier' ? __t('দাতা কুরিয়ারে জমা দেওয়ার পর এবং প্রাপক পণ্য হাতে পাওয়ার পরই নিশ্চিত করবেন।') : __t('বাস্তবে উপহার হস্তান্তর না হওয়া পর্যন্ত নিশ্চিত করবেন না।') }}</p>
        @else
          <h2 class="mt-1 font-headline text-title-sm text-on-surface">{{ __t('হস্তান্তরের সময় PIN যাচাই করুন') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('PIN চ্যাটে পাঠাবেন না; সরাসরি দেখা করার সময় যাচাই করুন।') }}</p>
        @endif
      </div>
      @if ($isReservedAwaitingRecipient)
        <span class="inline-flex min-h-10 items-center justify-center rounded-xl bg-surface-container px-4 py-2 font-label text-label-sm text-on-surface-variant">{{ __t('গ্রহীতার নিশ্চিতকরণের অপেক্ষায়') }}</span>
      @elseif ((int) $handover->logistics_version === 0)
        <a href="#schedule-form" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-primary px-4 py-2 font-label text-label-sm text-on-primary">{{ __t('পদ্ধতি ও সময় বাছুন') }} ↓</a>
      @elseif (! $handover->logisticsMutuallyConfirmed() && ! $viewerLogisticsConfirmed)
        <a href="#handover-actions" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-primary px-4 py-2 font-label text-label-sm text-on-primary">{{ __t('প্রস্তাব দেখুন') }} ↓</a>
      @elseif ($handover->logisticsMutuallyConfirmed() && $handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at)
        <a href="#handover-actions" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-primary px-4 py-2 font-label text-label-sm text-on-primary">{{ __t('PIN যাচাই') }} ↓</a>
      @else
        <a href="#handover-actions" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-primary px-4 py-2 font-label text-label-sm text-primary">{{ __t('পরিকল্পনা দেখুন') }} ↓</a>
      @endif
    </section>
  @endif

  </div>
  <div id="handover-content-grid" class="grid grid-cols-1 items-start gap-4 sm:gap-5 lg:gap-6 {{ ($isDonorPendingListing || $isHandoverRecipient || $isReservedAwaitingRecipient || in_array($handover->status, ['cancelled', 'completed'], true)) ? 'lg:grid-cols-1' : 'lg:grid-cols-3' }}">
    <main id="handover-main-column" class="min-w-0 space-y-4 sm:space-y-5 {{ ($isDonorPendingListing || $isHandoverRecipient || $isReservedAwaitingRecipient || in_array($handover->status, ['cancelled', 'completed'], true)) ? 'lg:col-span-1' : 'lg:col-span-2' }}">
      <div id="handover-before-chat" class="space-y-4 sm:space-y-5">
      @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && in_array($handover->status, ['scheduled', 'at_hub'], true) && ! $isReservedAwaitingRecipient)
        @php
          $initialPlace = old('place_choice', old('custom_place_name') ? 'custom_public' : ($handover->place_type === 'custom_public' ? 'custom_public' : 'safe_hub'));
          $hasExistingSafeHub = ($handover->handover_method !== 'courier') && $handover->place_type === 'safe_hub' && $handover->safe_hub_id;
          $hasExistingCustomPlace = ($handover->handover_method !== 'courier') && $handover->place_type === 'custom_public' && filled($handover->custom_place_name);
          $hasExistingHandoverPlace = $hasExistingSafeHub || $hasExistingCustomPlace;
          $canProposeInPerson = $allowSafeHub || $allowCustomPublicPlace || $hasExistingHandoverPlace;
          $initialMethod = old('handover_method', $handover->handover_method ?? 'in_person');
          if (! in_array($initialMethod, ['in_person', 'courier'], true)) $initialMethod = 'in_person';
          if ($initialMethod === 'courier' && ! $allowCourier && $handover->handover_method !== 'courier') $initialMethod = 'in_person';
          if ($initialMethod === 'in_person' && ! $canProposeInPerson && $allowCourier) $initialMethod = 'courier';
          if (! in_array($initialPlace, ['safe_hub', 'custom_public'], true)) $initialPlace = 'safe_hub';
          if ($initialPlace === 'safe_hub' && ! $allowSafeHub && $allowCustomPublicPlace) $initialPlace = 'custom_public';
          if ($initialPlace === 'custom_public' && ! $allowCustomPublicPlace && $allowSafeHub) $initialPlace = 'safe_hub';
        @endphp
        <section id="schedule-form" class="scroll-mt-24 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-4">
          <div>
            <p class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('আপনার পরের কাজ') }}</p>
            <h2 class="font-headline text-title-md text-on-surface">{{ __t('কীভাবে ও কখন হস্তান্তর করবেন?') }}</h2>
            <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('সরাসরি হস্তান্তর বা কুরিয়ার বেছে নিন। প্রস্তাব পাঠালে আপনার সম্মতি নথিভুক্ত হবে; অপর পক্ষ আলাদাভাবে সম্মতি দেবেন।') }}</p>
          </div>
          @if ($allowSafeHub || $allowCustomPublicPlace || $hasExistingHandoverPlace || $allowCourier || $handover->handover_method === 'courier')
          <form method="POST" action="{{ route('handovers.schedule', $handover) }}" class="space-y-4" data-handover-schedule data-handover-ajax data-initial-place="{{ $initialPlace }}" data-initial-method="{{ $initialMethod }}" data-can-in-person="{{ $canProposeInPerson ? '1' : '0' }}">
            @csrf
              <input type="hidden" name="handover_method" value="{{ $initialMethod }}" data-handover-method-value>
            @if ($allowCourier)
              <fieldset>
                <legend class="mb-2 font-label text-label-md text-on-surface">{{ __t('হস্তান্তরের পদ্ধতি ও স্থান বেছে নিন') }}</legend>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                  @if ($allowSafeHub)
                    <label data-handover-choice-card class="flex min-h-12 cursor-pointer items-center gap-2 rounded-xl border px-2.5 py-2 transition-colors hover:border-primary/60 focus-within:ring-2 focus-within:ring-primary/25 {{ $initialMethod === 'in_person' && $initialPlace === 'safe_hub' ? 'border-primary bg-primary-fixed/30' : 'border-outline-variant bg-surface' }}">
                      <input type="radio" name="handover_choice" value="safe_hub" data-handover-choice @checked($initialMethod === 'in_person' && $initialPlace === 'safe_hub') class="h-4 w-4 shrink-0 accent-primary">
                      <span><strong class="block font-label text-xs leading-4 text-on-surface">{{ __t('নিকটস্থ সেফ হাব') }}</strong><small class="font-body text-[10px] leading-4 text-on-surface-variant">{{ __t('নিরাপদ, যাচাইকৃত স্থান') }}</small></span>
                    </label>
                  @endif
                  @if ($allowCustomPublicPlace)
                    <label data-handover-choice-card class="flex min-h-12 cursor-pointer items-center gap-2 rounded-xl border px-2.5 py-2 transition-colors hover:border-primary/60 focus-within:ring-2 focus-within:ring-primary/25 {{ $initialMethod === 'in_person' && $initialPlace === 'custom_public' ? 'border-primary bg-primary-fixed/30' : 'border-outline-variant bg-surface' }}">
                      <input type="radio" name="handover_choice" value="custom_public" data-handover-choice @checked($initialMethod === 'in_person' && $initialPlace === 'custom_public') class="h-4 w-4 shrink-0 accent-primary">
                      <span><strong class="block font-label text-xs leading-4 text-on-surface">{{ __t('পাবলিক স্থান') }}</strong><small class="font-body text-[10px] leading-4 text-on-surface-variant">{{ __t('পরিচিত জনসমাগমের স্থান') }}</small></span>
                    </label>
                  @endif
                  <label data-handover-choice-card class="flex min-h-12 cursor-pointer items-center gap-2 rounded-xl border px-2.5 py-2 transition-colors hover:border-primary/60 focus-within:ring-2 focus-within:ring-primary/25 {{ $initialMethod === 'courier' ? 'border-primary bg-primary-fixed/30' : 'border-outline-variant bg-surface' }}">
                    <input type="radio" name="handover_choice" value="courier" data-handover-choice @checked($initialMethod === 'courier') class="h-4 w-4 shrink-0 accent-primary">
                    <span><strong class="block font-label text-xs leading-4 text-on-surface">{{ __t('কুরিয়ার') }}</strong><small class="font-body text-[10px] leading-4 text-on-surface-variant">{{ __t('পছন্দের কুরিয়ার সেবা') }}</small></span>
                  </label>
                </div>
              </fieldset>
            @else
              <p class="rounded-xl bg-surface-container-low p-3 font-body text-body-sm text-on-surface-variant">{{ __t('হস্তান্তরের পদ্ধতি') }}: <strong>{{ $initialMethod === 'courier' ? __t('কুরিয়ার') : __t('সরাসরি হস্তান্তর') }}</strong>@if ($initialMethod === 'courier') · {{ __t('অ্যাডমিন নতুন কুরিয়ার প্রস্তাব বন্ধ রেখেছেন; এই চলমান প্রস্তাবটি অপরিবর্তিত রাখা যাবে।') }}@endif</p>
              @if ($canProposeInPerson && $initialMethod !== 'courier')
                <fieldset>
                  <legend class="mb-2 font-label text-label-md text-on-surface">{{ __t('নিরাপদ স্থান বেছে নিন') }}</legend>
                  <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @if ($allowSafeHub)
                      <label data-handover-choice-card class="flex min-h-12 cursor-pointer items-center gap-2 rounded-xl border px-2.5 py-2 transition-colors hover:border-primary/60 focus-within:ring-2 focus-within:ring-primary/25 {{ $initialPlace === 'safe_hub' ? 'border-primary bg-primary-fixed/30' : 'border-outline-variant bg-surface' }}"><input type="radio" name="handover_choice" value="safe_hub" data-handover-choice @checked($initialPlace === 'safe_hub') class="h-4 w-4 shrink-0 accent-primary"><span><strong class="block font-label text-xs leading-4 text-on-surface">{{ __t('নিকটস্থ সেফ হাব') }}</strong><small class="font-body text-[10px] leading-4 text-on-surface-variant">{{ __t('নিরাপদ, যাচাইকৃত স্থান') }}</small></span></label>
                    @endif
                    @if ($allowCustomPublicPlace)
                      <label data-handover-choice-card class="flex min-h-12 cursor-pointer items-center gap-2 rounded-xl border px-2.5 py-2 transition-colors hover:border-primary/60 focus-within:ring-2 focus-within:ring-primary/25 {{ $initialPlace === 'custom_public' ? 'border-primary bg-primary-fixed/30' : 'border-outline-variant bg-surface' }}"><input type="radio" name="handover_choice" value="custom_public" data-handover-choice @checked($initialPlace === 'custom_public') class="h-4 w-4 shrink-0 accent-primary"><span><strong class="block font-label text-xs leading-4 text-on-surface">{{ __t('পাবলিক স্থান') }}</strong><small class="font-body text-[10px] leading-4 text-on-surface-variant">{{ __t('পরিচিত জনসমাগমের স্থান') }}</small></span></label>
                    @endif
                  </div>
                </fieldset>
              @endif
            @endif

            @if ($canProposeInPerson || $allowCourier || $handover->handover_method === 'courier')
              @if ($canProposeInPerson)
                @if ($allowSafeHub)
                  <div data-place-panel="safe_hub" @if ($initialMethod === 'courier' || $initialPlace !== 'safe_hub') hidden @endif>
                    <label class="block font-label text-label-sm text-on-surface">{{ __t('সেফ হাব বেছে নিন') }}
                      <select name="safe_hub_id" data-place-control="safe_hub" @if ($initialMethod !== 'in_person' || $initialPlace !== 'safe_hub') disabled @else required @endif class="mt-1 min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
                        <option value="">{{ __t('একটি সেফ হাব বেছে নিন') }}</option>
                        @foreach (\App\Models\SafeHub::active()->get() as $hub)
                          <option value="{{ $hub->id }}" @selected((int) old('safe_hub_id', $handover->place_type === 'safe_hub' ? $handover->safe_hub_id : 0) === (int) $hub->id)>{{ place($hub) }}</option>
                        @endforeach
                      </select>
                    </label>
                  </div>
                @elseif ($hasExistingSafeHub)
                  <div data-place-panel="safe_hub" @if ($initialMethod === 'courier' || $initialPlace !== 'safe_hub') hidden @endif>
                    <input type="hidden" name="safe_hub_id" value="{{ $handover->safe_hub_id }}">
                    <p class="rounded-xl bg-surface-container-low p-3 font-body text-body-sm text-on-surface-variant" data-existing-place>{{ __t('বর্তমান সেফ হাব') }}: {{ place($handover->hub) }}</p>
                  </div>
                @endif

                @if ($allowCustomPublicPlace)
                  <div data-place-panel="custom_public" @if ($initialMethod === 'courier' || $initialPlace !== 'custom_public') hidden @endif>
                    <label class="block font-label text-label-sm text-on-surface">{{ __t('পাবলিক স্থানের নাম') }}
                      <input name="custom_place_name" data-place-control="custom_public" @if ($initialMethod !== 'in_person' || $initialPlace !== 'custom_public') disabled @else required @endif maxlength="180" value="{{ old('custom_place_name', $handover->place_type === 'custom_public' ? $handover->custom_place_name : '') }}" class="mt-1 min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5" placeholder="{{ __t('যেমন: পরিচিত মেট্রো স্টেশন বা জনসমাগমের স্থান') }}">
                    </label>
                  </div>
                @elseif ($hasExistingCustomPlace)
                  <div data-place-panel="custom_public" @if ($initialMethod === 'courier' || $initialPlace !== 'custom_public') hidden @endif>
                    <p class="rounded-xl bg-surface-container-low p-3 font-body text-body-sm text-on-surface-variant" data-existing-place>{{ __t('বর্তমান পাবলিক স্থান') }}: {{ $handover->custom_place_name }}</p>
                  </div>
                @endif
                @error('safe_hub_id')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
                @error('custom_place_name')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
              @elseif ($allowCourier)
                <div class="rounded-xl border border-amber-300 bg-amber-50 p-3 font-body text-body-sm text-amber-950" role="status">{{ __t('অ্যাডমিন সেফ হাব ও কাস্টম পাবলিক স্থান বন্ধ রেখেছেন। কুরিয়ার পদ্ধতি বেছে নিন, অথবা অ্যাডমিনের সঙ্গে যোগাযোগ করুন।') }}</div>
              @endif
            @endif

            @if ($allowCourier || $handover->handover_method === 'courier')
              <div data-courier-panel @if ($initialMethod !== 'courier') hidden @endif>
                <label class="block font-label text-label-sm text-on-surface">{{ __t('কুরিয়ার প্রতিষ্ঠান') }} <span class="font-body text-xs text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>
                  @php
                    $courierProviders = ['Pathao Courier', 'Sundarban Courier Service', 'RedX', 'Steadfast Courier', 'eCourier', 'Paperfly', 'SA Paribahan'];
                    $selectedCourier = old('courier_name', $handover->handover_method === 'courier' ? $handover->courier_name : '');
                  @endphp
                  @if (! $allowCourier)<input type="hidden" name="courier_name" value="{{ $selectedCourier }}">@endif
                  <select @if ($allowCourier) name="courier_name" @endif data-courier-name @if (! $allowCourier) disabled @endif class="mt-1 min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
                    <option value="">{{ __t('এখনো ঠিক করিনি / পরে ঠিক করব') }}</option>
                    @if (filled($selectedCourier) && ! in_array($selectedCourier, $courierProviders, true))
                      <option value="{{ $selectedCourier }}" selected>{{ $selectedCourier }}</option>
                    @endif
                    @foreach ($courierProviders as $provider)
                      <option value="{{ $provider }}" @selected($selectedCourier === $provider)>{{ $provider }}</option>
                    @endforeach
                    <option value="অন্যান্য" @selected($selectedCourier === 'অন্যান্য')>{{ __t('অন্যান্য') }}</option>
                  </select>
                </label>
                <p class="mt-2 rounded-xl bg-primary-fixed/30 p-3 font-body text-body-sm text-on-surface-variant">{{ __t('দাতা ও প্রাপক প্রস্তাব দেখে একই কুরিয়ার প্রতিষ্ঠান নিশ্চিত করতে পারবেন। নাম না জানলে ফাঁকা রাখুন; ঠিকানা, ফোন নম্বর বা tracking তথ্য এখানে চাওয়া হবে না।') }}</p>
              </div>
            @endif

            <fieldset>
              <legend class="mb-2 font-label text-label-md text-on-surface"><span data-date-label-in-person @if ($initialMethod === 'courier') hidden @endif>{{ __t('২. সুবিধাজনক সময়') }}</span><span data-date-label-courier @if ($initialMethod !== 'courier') hidden @endif>{{ __t('২. সম্ভাব্য পাঠানোর সময়') }}</span></legend>
              <div class="flex flex-wrap gap-2">
                @foreach ([[1, 11, __t('আগামীকাল ১১টা')], [1, 17, __t('আগামীকাল বিকেল ৫টা')], [2, 17, __t('পরশু বিকেল ৫টা')]] as [$days, $hour, $text])
                  <button type="button" data-quick-day="{{ $days }}" data-quick-hour="{{ $hour }}" class="min-h-10 rounded-xl border border-outline-variant px-3 py-2 font-label text-label-sm text-on-surface hover:border-primary hover:bg-primary-fixed/20">{{ $text }}</button>
                @endforeach
              </div>
              <label class="mt-3 block font-label text-label-sm text-on-surface">{{ __t('তারিখ ও সময়') }}
                <input type="datetime-local" name="scheduled_at" data-scheduled-at @if (! old('date_pending', $handover->date_pending)) required @endif value="{{ old('scheduled_at', $handover->logistics_version > 0 ? $handover->scheduled_at?->format('Y-m-d\TH:i') : '') }}" class="mt-1 min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
              </label>
              @error('scheduled_at')<p class="mt-1 font-body text-body-sm text-error">{{ $message }}</p>@enderror
              @if ($allowDatePending)
                <label class="mt-3 flex cursor-pointer items-start gap-2 font-body text-body-sm text-on-surface"><input type="hidden" name="date_pending" value="0"><input type="checkbox" name="date_pending" value="1" data-date-pending @checked(old('date_pending', $handover->date_pending)) class="mt-0.5 h-4 w-4 accent-primary"><span><span data-later-label-in-person @if ($initialMethod === 'courier') hidden @endif>{{ __t('সময় পরে ঠিক করব') }}</span><span data-later-label-courier @if ($initialMethod !== 'courier') hidden @endif>{{ __t('পাঠানোর সময় পরে ঠিক করব') }}</span></span></label>
              @else
                <input type="hidden" name="date_pending" value="0">
              @endif
              @error('date_pending')<p class="mt-1 font-body text-body-sm text-error">{{ $message }}</p>@enderror
            </fieldset>
            <p data-safety-in-person @if ($initialMethod === 'courier') hidden @endif class="rounded-xl bg-primary-fixed/30 p-3 font-body text-body-sm text-on-surface-variant">{{ __t('বাসার ঠিকানা বা ফোন নম্বর দেবেন না। দিনের আলোতে, জনসমাগমে দেখা করুন।') }}</p>
            <button type="submit" data-handover-schedule-submit @disabled(! $canProposeInPerson && ! $allowCourier && $handover->handover_method !== 'courier') class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-primary px-4 py-2.5 font-label text-label-md text-on-primary hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-50">{{ __t('প্রস্তাব পাঠান ও সম্মতি দিন') }}</button>
          </form>
          @else
            <div class="rounded-xl border border-amber-300 bg-amber-50 p-3 font-body text-body-sm text-amber-950" role="status">{{ __t('অ্যাডমিন সেফ হাব, কাস্টম পাবলিক স্থান ও কুরিয়ার—সব পদ্ধতি বন্ধ রেখেছেন। নতুন প্রস্তাব দিতে অ্যাডমিনের সঙ্গে যোগাযোগ করুন।') }}</div>
          @endif
        </section>
      @endif

        @if ($requestedHandoverMethods !== [] && ! in_array($handover->status, ['cancelled', 'completed'], true))
          @php
            $methodLabels = [
              'safe_hub' => __t('সেফ হাব'),
              'public_landmark' => __t('পাবলিক ল্যান্ডমার্ক'),
              'courier' => __t('কুরিয়ার'),
              'self_drop' => __t('দাতা পৌঁছে দেবেন'),
              'pickup' => __t('গ্রহীতা এসে নেবেন'),
            ];
          @endphp
          <div class="flex flex-wrap items-center gap-1.5" aria-label="{{ __t('অনুরোধকৃত হস্তান্তর পদ্ধতি') }}" data-request-method-row data-current-label="{{ __t('দাতার বর্তমান পছন্দ:') }}" data-empty-label="{{ __t('পছন্দ বেছে নিন:') }}">
            <span data-method-row-label class="mr-0.5 font-label text-xs text-on-surface-variant">{{ $handover->donor_selected_handover_method ? __t('দাতার বর্তমান পছন্দ:') : __t('পছন্দ বেছে নিন:') }}</span>
            @foreach ($requestedHandoverMethods as $method)
              @php($methodLabel = $methodLabels[$method] ?? $method)
              @if ($isDonorPendingListing && in_array($method, ['safe_hub', 'public_landmark', 'courier'], true) && in_array($method, $enabledRequestMethodKeys, true))
                <form method="POST" action="{{ route('handovers.request-method.select', $handover) }}" class="inline-flex" data-request-method-form>
                  @csrf
                  <input type="hidden" name="method" value="{{ $method }}">
                  <button type="submit" data-request-method-choice="{{ $method }}"
                          aria-label="{{ __t('পছন্দ করুন: ') . $methodLabel }}"
                          aria-pressed="{{ $handover->donor_selected_handover_method === $method ? 'true' : 'false' }}"
                          class="inline-flex min-h-8 items-center gap-1 rounded-full border px-2.5 py-1 font-label text-xs transition-colors {{ $handover->donor_selected_handover_method === $method ? 'border-primary bg-primary-fixed/60 text-primary' : 'border-outline-variant bg-white text-on-surface hover:border-primary/50' }}">
                    <span data-method-check aria-hidden="true" style="display:{{ $handover->donor_selected_handover_method === $method ? 'inline-flex' : 'none' }}" class="material-symbols-outlined text-[14px]">check</span>
                    {{ $methodLabel }}
                  </button>
                </form>
              @else
                <span class="inline-flex min-h-8 items-center gap-1 rounded-full border px-2.5 py-1 font-label text-xs {{ $handover->donor_selected_handover_method === $method ? 'border-primary bg-primary-fixed/60 text-primary' : 'border-outline-variant bg-white text-on-surface-variant' }}">
                  @if ($handover->donor_selected_handover_method === $method)<span class="material-symbols-outlined text-[14px]">check</span>@endif
                  {{ $methodLabel }}
                  @if ($handover->donor_selected_handover_method === $method)<span class="text-[10px]">· {{ __t('নির্বাচিত') }}</span>@elseif (! in_array($method, $enabledRequestMethodKeys, true))<span class="text-[10px]">· {{ __t('বন্ধ') }}</span>@endif
                </span>
              @endif
            @endforeach
          </div>
        @endif

      </div>
      @includeWhen($handoverChatEnabled, 'member.partials.handover-chat-enabled')
      @includeUnless($handoverChatEnabled, 'member.partials.handover-chat-disabled')

      @if ($isHandoverRecipient && $handover->listing_id && ! $handover->wish_id && $handover->status === 'pending_acceptance')
        <section class="rounded-2xl border border-amber-300 bg-amber-50/70 p-3 sm:p-4" role="status" aria-labelledby="recipient-handover-progress-title" data-recipient-handover-pending>
          <div class="flex flex-wrap items-start justify-between gap-2">
            <div>
              <p class="font-label text-[10px] font-semibold uppercase tracking-wide text-amber-900">{{ __t('আপনার অনুরোধ') }}</p>
              <h2 id="recipient-handover-progress-title" class="mt-0.5 font-headline text-title-sm text-on-surface">{{ $giftScheduleEnabled ? __t('দাতার পরের ধাপের অপেক্ষায়') : __t('দাতার রিজার্ভ করার অপেক্ষায়') }}</h2>
              <p class="mt-1 max-w-3xl font-body text-body-sm text-on-surface-variant">{{ $giftScheduleEnabled ? __t('আপনি অনুরোধ পাঠিয়েছেন। দাতা চ্যাটে কথা চূড়ান্ত করে সময় ও স্থান প্রস্তাব করবেন; দুজনের সম্মতির পর উপহারটি reserve হবে।') : __t('আপনি অনুরোধ পাঠিয়েছেন। চ্যাটে কথা চূড়ান্ত হলে দাতা উপহারটি reserve করবেন; এখন আপনার পক্ষ থেকে আর কোনো ধাপ বাকি নেই।') }}</p>
            </div>
            <span class="inline-flex min-h-8 shrink-0 items-center gap-1 rounded-full border border-amber-300 bg-white px-2.5 py-1 font-label text-xs text-amber-900"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">hourglass_top</span>{{ $giftScheduleEnabled ? __t('পরবর্তী ধাপ অপেক্ষমাণ') : __t('দাতার কাজ বাকি') }}</span>
          </div>
          <ol class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3" aria-label="{{ __t('হস্তান্তরের পরের ধাপগুলো') }}">
            <li class="flex min-w-0 items-center gap-2 rounded-xl border border-primary/20 bg-white/80 p-2.5">
              <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary-fixed text-primary font-label text-label-sm" aria-hidden="true">✓</span>
              <span class="min-w-0"><strong class="block font-label text-xs text-on-surface">{{ __t('অনুরোধ পাঠানো') }}</strong><small class="font-body text-[11px] text-primary">{{ __t('সম্পন্ন') }}</small></span>
            </li>
            @if ($giftScheduleEnabled)
              <li class="flex min-w-0 items-center gap-2 rounded-xl border border-amber-300 bg-white p-2.5" aria-current="step">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-900 font-label text-label-sm" aria-hidden="true">২</span>
                <span class="min-w-0"><strong class="block font-label text-xs text-on-surface">{{ __t('দাতা সময় ও স্থান প্রস্তাব করবেন') }}</strong><small class="font-body text-[11px] text-amber-900">{{ __t('এখন অপেক্ষমাণ') }}</small></span>
              </li>
              <li class="flex min-w-0 items-center gap-2 rounded-xl bg-white/60 p-2.5 text-on-surface-variant">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-surface-container text-on-surface-variant font-label text-label-sm" aria-hidden="true">৩</span>
                <span class="min-w-0"><strong class="block font-label text-xs">{{ __t('দুজনের সম্মতি ও রিজার্ভ') }}</strong><small class="font-body text-[11px]">{{ __t('প্রস্তাবের পর') }}</small></span>
              </li>
              <li class="flex min-w-0 items-center gap-2 rounded-xl bg-white/60 p-2.5 text-on-surface-variant">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-surface-container text-on-surface-variant font-label text-label-sm" aria-hidden="true">৪</span>
                <span class="min-w-0"><strong class="block font-label text-xs">{{ __t('পণ্য হাতে পাওয়া') }}</strong><small class="font-body text-[11px]">{{ __t('পাওয়ার পর আপনি নিশ্চিত করবেন') }}</small></span>
              </li>
            @else
              <li class="flex min-w-0 items-center gap-2 rounded-xl border border-amber-300 bg-white p-2.5" aria-current="step">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-900 font-label text-label-sm" aria-hidden="true">২</span>
                <span class="min-w-0"><strong class="block font-label text-xs text-on-surface">{{ __t('দাতা উপহার reserve করবেন') }}</strong><small class="font-body text-[11px] text-amber-900">{{ __t('এখন অপেক্ষমাণ') }}</small></span>
              </li>
              <li class="flex min-w-0 items-center gap-2 rounded-xl bg-white/60 p-2.5 text-on-surface-variant">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-surface-container text-on-surface-variant font-label text-label-sm" aria-hidden="true">৩</span>
                <span class="min-w-0"><strong class="block font-label text-xs">{{ __t('পণ্য হাতে পাওয়া') }}</strong><small class="font-body text-[11px]">{{ __t('পাওয়ার পর আপনি নিশ্চিত করবেন') }}</small></span>
              </li>
            @endif
          </ol>
        </section>
      @endif

      @if ($handover->status === 'cancelled')
        <section class="rounded-2xl border border-error/30 bg-error/5 p-4 sm:p-5" role="status" aria-label="{{ __t('হস্তান্তর বাতিল') }}">
          <h2 class="font-headline text-title-sm text-on-surface">{{ __t('এই হস্তান্তর বাতিল হয়েছে') }}</h2>
          @if ($handover->cancellation_reason)
            <p class="mt-2 font-body text-body-sm text-on-surface"><strong>{{ __t('বাতিলের কারণ') }}:</strong> {{ $handover->cancellation_reason }}</p>
          @else
            <p class="mt-2 font-body text-body-sm text-on-surface-variant">{{ __t('কোনো কারণ উল্লেখ করা হয়নি।') }}</p>
          @endif
          <p class="mt-1 font-body text-xs text-on-surface-variant">{{ __t('বাতিল করেছেন') }}: {{ $handover->cancelledBy?->name ?? '—' }}@if ($handover->cancelled_at) · {{ $handover->cancelled_at->isoFormat('D MMM YYYY, h:mm A') }}@endif</p>
        </section>
      @endif

      <div id="handover-finalize-slot">
      @if ($handover->status === 'completed')
        <section class="overflow-hidden rounded-2xl border-2 border-emerald-300 bg-gradient-to-r from-emerald-50 via-surface-container-lowest to-primary-fixed/30 shadow-md" role="status" aria-label="{{ __t('হস্তান্তরের শেষ ধাপ সম্পন্ন') }}">
          <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-emerald-300 bg-white text-emerald-700 shadow-sm">
              <span class="material-symbols-outlined text-[30px]" aria-hidden="true">task_alt</span>
            </div>
            <div class="min-w-0 flex-1">
              <div class="mb-1 flex flex-wrap items-center gap-2">
                <span class="font-label text-[10px] font-semibold uppercase tracking-wide text-emerald-800">{{ __t('হস্তান্তরের শেষ ধাপ') }}</span>
                <span class="inline-flex items-center rounded-full border border-emerald-300 bg-white/80 px-2.5 py-1 font-label text-xs text-emerald-800">{{ __t('শেষ ধাপ সম্পন্ন') }}</span>
              </div>
              <h2 class="font-headline text-title-sm text-on-surface sm:text-title-md">{{ __t('হস্তান্তর সম্পন্ন হয়েছে') }}</h2>
              <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('গ্রহীতা পণ্য হাতে পাওয়ার বিষয়টি নিশ্চিত করেছেন।') }}@if ($handover->listing_id) {{ __t('পণ্যটি এখন আর পাবলিক তালিকায় নেই।') }}@endif</p>
            </div>
            <span class="inline-flex min-h-9 shrink-0 items-center justify-center gap-1.5 rounded-full bg-emerald-100 px-3 font-label text-label-sm text-emerald-800"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">check_circle</span>{{ __t('সম্পন্ন') }}</span>
          </div>
        </section>
        @if (auth()->user()->isAdmin())
          <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 shadow-sm sm:p-5">
            <h2 class="font-headline text-title-md text-on-surface">{{ __t('সহায়তা / বিরোধ নিষ্পত্তি') }}</h2>
            @if ($handover->resolution_note)<p class="mt-2 font-body text-body-sm text-on-surface-variant">{{ $handover->resolution_note }}</p>@endif
            <form method="POST" action="{{ route('admin.handovers.resolve', $handover) }}" class="mt-3 space-y-2">
              @csrf
              <textarea name="resolution_note" required minlength="5" maxlength="2000" rows="3" class="w-full rounded-xl border border-outline-variant px-3 py-2" placeholder="{{ __t('সহায়তা নোট লিখুন; এটি handover বাতিল করবে না।') }}"></textarea>
              <button class="bg-primary text-on-primary rounded-xl px-4 py-2 font-label">{{ __t('সহায়তা নোট সংরক্ষণ') }}</button>
            </form>
          </section>
        @endif
      @endif
      @if ($isReservedAwaitingRecipient && auth()->id() === $handover->donor_id)
        <section class="overflow-hidden rounded-2xl border-2 border-primary/30 bg-gradient-to-r from-primary-fixed/70 via-primary-fixed/35 to-surface-container-lowest shadow-md" role="status" aria-label="{{ __t('হস্তান্তরের শেষ ধাপ') }}">
          <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-primary/25 bg-white text-primary shadow-sm">
              <span class="material-symbols-outlined text-[30px]" aria-hidden="true">hourglass_top</span>
            </div>
            <div class="min-w-0 flex-1">
              <div class="mb-1 flex flex-wrap items-center gap-2">
                <span class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('হস্তান্তরের শেষ ধাপ') }}</span>
                <span class="inline-flex items-center rounded-full border border-primary/25 bg-white/80 px-2.5 py-1 font-label text-xs text-primary">{{ __t('আর মাত্র ১টি ধাপ বাকি') }}</span>
              </div>
              <h2 class="font-headline text-title-sm text-on-surface sm:text-title-md">{{ __t('গ্রহীতার পণ্য পাওয়ার নিশ্চিতকরণের অপেক্ষায়') }}</h2>
              <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('চ্যাটে ঠিক করা পরিকল্পনা অনুযায়ী পণ্যটি দিন। গ্রহীতা পণ্য হাতে পেয়ে নিজের পেজে নিশ্চিত করলেই হস্তান্তর সম্পন্ন হবে।') }}</p>
            </div>
            <span class="inline-flex min-h-9 shrink-0 items-center justify-center gap-1.5 rounded-full bg-amber-100 px-3 font-label text-label-sm text-amber-900"><span class="material-symbols-outlined text-[17px]" aria-hidden="true">schedule</span>{{ __t('নিশ্চিতকরণ বাকি') }}</span>
          </div>
        </section>
      @endif
      @if ($isDonorPendingListing)
        <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 shadow-sm sm:flex sm:items-center sm:justify-between sm:gap-5" aria-labelledby="finalize-heading">
          <div class="min-w-0">
            <p class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('শেষ ধাপ') }}</p>
            <h2 id="finalize-heading" class="mt-0.5 font-headline text-title-sm text-on-surface sm:text-title-md">{{ $giftScheduleEnabled ? __t('কথা চূড়ান্ত হলে সময় ও স্থান নির্ধারণ করুন') : __t('কথা চূড়ান্ত হলে পণ্যটি রিজার্ভ করুন') }}</h2>
            <p class="mt-1 font-body text-xs text-on-surface-variant">{{ $giftScheduleEnabled ? __t('সময় ও স্থান প্রস্তাব করুন; দুজন সম্মতি দিলে পণ্যটি reserve হবে।') : __t('সব কথা ঠিক হলে পণ্যটি রিজার্ভ করুন।') }} <span class="sr-only">{{ $giftScheduleEnabled ? __t('সময় ও স্থান প্রস্তাবের পর অপর পক্ষের সম্মতিতে চাওয়া পরিমাণ reserve হবে।') : (($handover->listing?->allow_partial && (float) $handover->requested_quantity < (float) $handover->listing->quantity_available) ? __t('নিশ্চিত করলে চাওয়া পরিমাণ reserve হবে; অবশিষ্ট পরিমাণের জন্য অন্য অনুরোধ চলতে পারে।') : __t('নিশ্চিত করলে পণ্যটি এই গ্রহীতার জন্য সংরক্ষিত হবে এবং অন্য সক্রিয় অনুরোধগুলো বন্ধ হবে। বাতিলের কারণ ঐচ্ছিক।')) }}</span></p>
          </div>
          <div class="mt-3 flex items-center gap-2 sm:mt-0 sm:shrink-0">
            <form method="POST" action="{{ route('gifts.request.accept', $handover) }}" class="min-w-0 flex-1 sm:flex-none" data-handover-ajax>
              @csrf
              <input type="hidden" name="finalization_ack" value="1">
              <button type="submit" class="inline-flex min-h-9 w-full items-center justify-center gap-1.5 rounded-lg bg-primary px-3 py-2 font-label text-xs text-on-primary transition-colors hover:bg-primary/90 sm:w-auto sm:px-3.5">{{ $giftScheduleEnabled ? __t('সময় ও স্থান নির্ধারণ শুরু করুন') : __t('কথা চূড়ান্ত—পণ্য রিজার্ভ করুন') }}</button>
            </form>
            <details class="relative shrink-0">
              <summary class="inline-flex min-h-9 cursor-pointer list-none items-center justify-center rounded-lg border border-outline-variant bg-surface px-3 py-2 font-label text-xs text-on-surface-variant transition-colors hover:bg-surface-container">{{ __t('বাতিল') }}</summary>
              <form method="POST" action="{{ route('handovers.cancel', $handover) }}" class="absolute right-0 top-full z-20 mt-2 w-[min(84vw,22rem)] rounded-xl border border-outline-variant bg-surface-container-lowest p-3 shadow-xl">
                @csrf
                <label class="block font-label text-xs text-on-surface">{{ __t('বাতিলের কারণ') }} <span class="font-body text-[10px] text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>
                  <input name="reason" maxlength="1000" class="mt-1 min-h-9 w-full rounded-lg border border-outline-variant bg-white px-3 font-body text-sm" placeholder="{{ __t('কারণ লিখতে পারেন') }}">
                </label>
                <button type="submit" class="mt-2 inline-flex min-h-9 w-full items-center justify-center rounded-lg border border-error/30 px-3 py-1.5 font-label text-xs text-error transition-colors hover:bg-error/5">{{ __t('অনুরোধ বাতিল করুন') }}</button>
              </form>
            </details>
          </div>
        </section>
      @endif
      </div>
    </main>

    <div id="handover-actions-slot">
    @unless ($isDonorPendingListing)
      @if ($isHandoverRecipient)
        @if ($isReservedAwaitingRecipient)
          <section class="overflow-hidden rounded-2xl border-2 border-amber-300 bg-gradient-to-r from-amber-50 via-surface-container-lowest to-primary-fixed/30 p-4 shadow-md sm:p-5">
            <div class="flex items-start gap-3">
              <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-amber-300 bg-white text-amber-800 shadow-sm"><span class="material-symbols-outlined text-[25px]" aria-hidden="true">hourglass_top</span></span>
              <div class="min-w-0 flex-1">
                <div class="mb-1 flex flex-wrap items-center gap-2">
                  <span class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('হস্তান্তরের শেষ ধাপ') }}</span>
                  <span class="inline-flex items-center rounded-full border border-amber-300 bg-white px-2.5 py-1 font-label text-xs text-amber-900">{{ __t('আপনার নিশ্চিতকরণ বাকি') }}</span>
                </div>
                <h2 class="font-headline text-title-sm text-on-surface">{{ __t('পণ্য হাতে পেলে নিশ্চিত করুন') }}</h2>
                <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('দাতা চ্যাটে ঠিক করা পরিকল্পনা অনুযায়ী পণ্য দেবেন। হাতে পাওয়ার আগে নিশ্চিত করবেন না।') }}</p>
              </div>
            </div>
            <div class="mt-3 rounded-xl border border-primary/25 bg-primary-fixed/30 p-3 font-body text-body-sm text-on-surface">
              <strong>{{ __t('আপনার হস্তান্তর PIN') }}:</strong> <span class="font-headline text-title-md tracking-widest">{{ $handover->pin_plain }}</span>
              <p class="mt-1 text-xs text-on-surface-variant">{{ __t('প্রয়োজনে দাতাকে সরাসরি দেখান; চ্যাটে PIN পাঠাবেন না।') }}</p>
            </div>
            <form method="POST" action="{{ route('handovers.transfer.confirm', $handover) }}" class="mt-3" data-handover-ajax onsubmit="return confirm('{{ __t('পণ্যটি হাতে পেয়েছেন নিশ্চিত? নিশ্চিত করলে হস্তান্তর সম্পন্ন হবে এবং উপহারটি আর পাবলিক পেজে থাকবে না।') }}')">
              @csrf
              <button class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 font-label text-label-md text-on-primary"><span class="material-symbols-outlined">check_circle</span>{{ __t('আমি পণ্যটি হাতে পেয়েছি') }}</button>
            </form>
          </section>
        @endif
        @if ($handover->isOpen() && (
          ($handover->wish_id && $handover->status === 'pending_acceptance')
          || (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->logistics_version > 0 && ! $handover->logisticsConfirmedBy(auth()->user()))
          || ($handover->logisticsMutuallyConfirmed() && ! $handover->date_pending && $handover->scheduled_at && ! $handover->recipient_transfer_confirmed_at)
          || (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at)
        ))
          <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
            <h2 class="mb-3 font-headline text-title-sm text-on-surface">{{ __t('আপনার করণীয়') }}</h2>
          @if ($handover->isOpen())
            <div id="handover-actions" class="scroll-mt-24 flex flex-wrap gap-2 pt-2">
              @if ($handover->wish_id && auth()->id() === $handover->recipient_id && $handover->status === 'pending_acceptance')
                <form method="POST" action="{{ route('handovers.accept', $handover) }}" data-handover-ajax>
                  @csrf
                  <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                    <span class="material-symbols-outlined">check_circle</span> {{ __t('প্রস্তাব গ্রহণ করুন') }}
                  </button>
                </form>
              @endif
              @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->logistics_version > 0 && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && ! $handover->logisticsConfirmedBy(auth()->user()))
                <form method="POST" action="{{ route('handovers.logistics.confirm', $handover) }}" data-handover-ajax>
                  @csrf
                  <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">task_alt</span>{{ __t('পরিকল্পনায় সম্মতি দিন') }}</button>
                </form>
              @endif
              @if ($handover->logisticsMutuallyConfirmed() && ! $handover->date_pending && $handover->scheduled_at && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true))
                @if (!(auth()->id() === $handover->donor_id ? $handover->donor_transfer_confirmed_at : $handover->recipient_transfer_confirmed_at))
                  <form method="POST" action="{{ route('handovers.transfer.confirm', $handover) }}" data-handover-ajax onsubmit="return confirm('{{ __t(($handover->handover_method ?? 'in_person') === 'courier' ? (auth()->id() === $handover->donor_id ? 'কুরিয়ারে পণ্য জমা দেওয়ার পর নিশ্চিত করুন।' : 'পণ্য হাতে পাওয়ার পর নিশ্চিত করুন।') : 'শুধু বাস্তবে হস্তান্তর সম্পন্ন হলে নিশ্চিত করুন।') }}')">
                    @csrf
                    <button class="inline-flex items-center gap-2 border border-primary text-primary rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">inventory</span>{{ ($handover->handover_method ?? 'in_person') === 'courier' ? __t(auth()->id() === $handover->donor_id ? 'কুরিয়ারে পাঠানো হয়েছে' : 'কুরিয়ার থেকে পেয়েছি') : __t('বাস্তবে হস্তান্তর হয়েছে') }}</button>
                  </form>
                @endif
              @endif
              @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at)
                @if (auth()->id() === $handover->recipient_id)
                <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-3 font-body text-body-sm text-on-surface">
                  <strong>{{ __t('আপনার যাচাই কোড') }}:</strong> <span class="font-headline text-title-md tracking-widest">{{ $handover->pin_plain }}</span>
                  <p class="mt-1 text-xs text-on-surface-variant">{{ __t('দাতাকে সরাসরি দেখান; চ্যাটে পাঠাবেন না।') }}</p>
                </div>
              @elseif (auth()->id() === $handover->donor_id || auth()->id() === $handover->mediator_id || auth()->user()->isAdmin())
                <form method="POST" action="{{ route('handovers.pin.verify', $handover) }}" class="flex flex-wrap items-end gap-2" data-handover-ajax>
                  @csrf
                  <label class="font-label text-label-sm text-on-surface">{{ __t('গ্রহীতার PIN') }}
                    <input name="pin" required minlength="6" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code" class="mt-1 min-h-10 w-32 rounded-lg border border-outline-variant bg-surface px-3 font-body text-sm tracking-widest">
                  </label>
                  <button class="inline-flex min-h-10 items-center gap-1 rounded-xl bg-primary px-4 py-2 font-label text-label-sm text-on-primary"><span class="material-symbols-outlined">pin</span>{{ __t('যাচাই সম্পন্ন করুন') }}</button>
                </form>
              @endif
              @endif
            </div>
          @endif
          </section>
        @endif

        @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && (in_array($handover->status, ['pending_acceptance', 'scheduled', 'at_hub'], true) || $handover->status === 'no_show'))
          <details class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
            <summary class="cursor-pointer font-label text-label-md text-on-surface">{{ __t('হস্তান্তর বাতিলের বিকল্প') }}</summary>
            <form method="POST" action="{{ route('handovers.cancel', $handover) }}" class="mt-3 flex flex-col gap-3">
              @csrf
              <label class="block"><span class="mb-1 block font-label text-label-sm text-on-surface-variant">{{ __t('বাতিলের কারণ') }}</span><input name="reason" maxlength="1000" class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3" placeholder="{{ __t('কারণ (ঐচ্ছিক)') }}"></label>
              <button class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 font-label text-label-sm text-on-surface hover:bg-surface-container">{{ $handover->status === 'no_show' ? __t('বাতিল হিসেবে নথিভুক্ত করুন') : __t('হস্তান্তর বাতিল') }}</button>
            </form>
          </details>
        @endif
      @endif
      @if (! $isHandoverRecipient && ! $isReservedAwaitingRecipient && ! in_array($handover->status, ['cancelled', 'completed'], true))
        <aside class="min-w-0 space-y-4 sm:space-y-5 lg:sticky" style="top:1rem">
      <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('আপনাদের পরিকল্পনা') }}</h2>
        @if ($handover->wish)
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('উইশলিস্টের চাওয়া') }}: <a href="{{ route('wishes.show', $handover->wish) }}" class="text-primary hover:underline">{{ content_t($handover->wish->title) }}</a></p>
        @endif
        <dl class="grid grid-cols-1 gap-3 font-body text-body-sm">
          <div><dt class="text-on-surface-variant">{{ __t('পণ্য') }}</dt><dd class="text-on-surface font-label">{{ content_t($handover->listing->title ?? $handover->wish->title ?? 'উপহার') }}</dd></div>
          @if($handover->listing)<div><dt class="text-on-surface-variant">{{ __t('অনুরোধ করা পরিমাণ') }}</dt><dd class="text-on-surface font-label">{{ \App\Support\Locale::number($handover->requested_quantity) }} {{ $handover->listing->quantity_unit }}</dd></div>@endif
          <div><dt class="text-on-surface-variant">{{ __t('রেফারেন্স') }}</dt><dd class="text-on-surface font-label tabular-nums">{{ $handover->reference_code }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('হস্তান্তরের পদ্ধতি') }}</dt><dd class="text-on-surface">{{ ($handover->handover_method ?? 'in_person') === 'courier' ? __t('কুরিয়ার') : __t('সরাসরি হস্তান্তর') }}@if (($handover->handover_method ?? 'in_person') === 'courier') · {{ $handover->courier_name ?: __t('কুরিয়ারের নাম উল্লেখ করা হয়নি') }}@endif</dd></div>
          @if (($handover->handover_method ?? 'in_person') !== 'courier')
          <div><dt class="text-on-surface-variant">{{ __t('হস্তান্তরের স্থান') }}</dt><dd class="text-on-surface">{{ $handover->place_type === 'custom_public' ? $handover->custom_place_name : place($handover->hub, '—') }}</dd>
            @if ($handover->place_type === 'custom_public' && $handover->custom_place_details)<p class="mt-1 text-on-surface-variant">{{ $handover->custom_place_details }}</p>@endif
          </div>
          @endif
          <div><dt class="text-on-surface-variant">{{ __t('সময়') }}</dt><dd class="text-on-surface tabular-nums">@if ($handover->listing_id && in_array($handover->status, ['scheduled', 'completed'], true) && (int) $handover->logistics_version === 0){{ __t('চ্যাটে সমন্বয় করা হয়েছে') }}@else{{ (int) $handover->logistics_version === 0 && $handover->scheduled_at ? __t('পুরনো, পুনরায় নিশ্চিত করতে হবে: ').$handover->scheduled_at->isoFormat('D MMMM YYYY, h:mm A') : ($handover->date_pending ? __t('তারিখ পরে ঠিক হবে') : ($handover->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A') ?? __t('এখনো প্রস্তাব করা হয়নি'))) }}@endif</dd></div>
          @if ((int) $handover->logistics_version > 0)
            <div><dt class="text-on-surface-variant">{{ __t('পরিকল্পনার সম্মতি') }}</dt><dd class="text-on-surface">{{ $handover->logisticsMutuallyConfirmed() ? __t('দুই পক্ষ সম্মত') : __t('দুই পক্ষের সম্মতি বাকি') }}</dd></div>
            <div><dt class="text-on-surface-variant">{{ __t('দাতার বাস্তব হস্তান্তর নিশ্চিতকরণ') }}</dt><dd class="text-on-surface">{{ $handover->donor_transfer_confirmed_at ? __t('নিশ্চিত') : __t('বাকি') }}</dd></div>
            <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতার বাস্তব হস্তান্তর নিশ্চিতকরণ') }}</dt><dd class="text-on-surface">{{ $handover->recipient_transfer_confirmed_at ? __t('নিশ্চিত') : __t('বাকি') }}</dd></div>
            <div><dt class="text-on-surface-variant">{{ __t('শেষ PIN যাচাই') }}</dt><dd class="text-on-surface">{{ $handover->verified_at ? __t('যাচাই হয়েছে') : __t('বাকি') }}</dd></div>
          @else
            <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতার পণ্য গ্রহণ') }}</dt><dd class="text-on-surface">{{ $handover->recipient_transfer_confirmed_at ? __t('নিশ্চিত') : __t('নিশ্চিতকরণের অপেক্ষায়') }}</dd></div>
          @endif
          <div><dt class="text-on-surface-variant">{{ __t('টেবিল') }}</dt><dd class="text-on-surface">{{ $handover->allocated_table ?? '—' }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দাতা') }}</dt><dd class="text-on-surface">{{ $handover->donor->name }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতা') }}</dt><dd class="text-on-surface">{{ $handover->recipient->name }}</dd></div>
        </dl>
        @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && (int) $handover->logistics_version > 0)
          <div class="border-t border-outline-variant pt-3">
            <h3 class="font-label text-label-md text-on-surface">{{ __t('দুই পক্ষের সম্মতি') }}</h3>
            <div class="mt-2 space-y-2">
              <p class="flex items-center justify-between gap-3 rounded-xl bg-surface-container-low p-3 font-body text-body-sm"><span>{{ $handover->donor->name }} · {{ __t('দাতা') }}</span><span class="font-label {{ $handover->logisticsConfirmedBy($handover->donor) ? 'text-primary' : 'text-amber-800' }}">{{ $handover->logisticsConfirmedBy($handover->donor) ? __t('সম্মতি দিয়েছেন') : __t('অপেক্ষায়') }}</span></p>
              <p class="flex items-center justify-between gap-3 rounded-xl bg-surface-container-low p-3 font-body text-body-sm"><span>{{ $handover->recipient->name }} · {{ __t('প্রাপক') }}</span><span class="font-label {{ $handover->logisticsConfirmedBy($handover->recipient) ? 'text-primary' : 'text-amber-800' }}">{{ $handover->logisticsConfirmedBy($handover->recipient) ? __t('সম্মতি দিয়েছেন') : __t('অপেক্ষায়') }}</span></p>
            </div>
          </div>
        @endif

        @if ($handover->status === 'cancelled')
          <div class="rounded-xl border border-error/30 bg-error/5 p-4 font-body text-body-sm text-on-surface"><strong>{{ __t('বাতিলের কারণ') }}:</strong> {{ $handover->cancellation_reason }}<p class="mt-1 text-on-surface-variant">{{ __t('বাতিল করেছেন') }}: {{ $handover->cancelledBy?->name ?? '—' }} · {{ $handover->cancelled_at?->isoFormat('D MMM YYYY, h:mm A') }}</p></div>
        @elseif ($handover->status === 'completed')
          <p class="rounded-xl bg-secondary-container/40 p-3 font-body text-body-sm text-on-surface-variant">{{ __t('হস্তান্তর সম্পন্ন। সাধারণ বাতিল প্রযোজ্য নয়; সমস্যা হলে সহায়তা/বিরোধ নিষ্পত্তির জন্য যোগাযোগ করুন।') }}</p>
        @endif

        @if ($handover->isOpen())
          <div id="handover-actions" class="scroll-mt-24 flex flex-wrap gap-2 pt-2">
            @if ($isHandoverRecipient && $isReservedAwaitingRecipient)
              <div class="w-full rounded-xl border border-primary/25 bg-primary-fixed/20 p-4">
                <p class="font-body text-body-sm text-on-surface-variant">{{ __t('আপনার PIN') }}: <strong class="tracking-widest">{{ $handover->pin_plain }}</strong></p>
                <form method="POST" action="{{ route('handovers.transfer.confirm', $handover) }}" class="mt-3" data-handover-ajax onsubmit="return confirm('{{ __t('পণ্যটি হাতে পেয়েছেন নিশ্চিত?') }}')">
                  @csrf
                  <button class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 font-label text-label-md text-on-primary"><span class="material-symbols-outlined">check_circle</span>{{ __t('পণ্য হাতে পেয়েছি') }}</button>
                </form>
              </div>
            @endif
            @if ($handover->wish_id && auth()->id() === $handover->recipient_id && $handover->status === 'pending_acceptance')
              <form method="POST" action="{{ route('handovers.accept', $handover) }}" data-handover-ajax>
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">check_circle</span> {{ __t('প্রস্তাব গ্রহণ করুন') }}
                </button>
              </form>
            @endif
            @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->logistics_version > 0 && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && ! $handover->logisticsConfirmedBy(auth()->user()))
              <form method="POST" action="{{ route('handovers.logistics.confirm', $handover) }}" data-handover-ajax>
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">task_alt</span>{{ __t('পরিকল্পনায় সম্মতি দিন') }}</button>
              </form>
            @endif
            @if ($handover->logisticsMutuallyConfirmed() && ! $handover->date_pending && $handover->scheduled_at && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true))
              @if (!(auth()->id() === $handover->donor_id ? $handover->donor_transfer_confirmed_at : $handover->recipient_transfer_confirmed_at))
                <form method="POST" action="{{ route('handovers.transfer.confirm', $handover) }}" data-handover-ajax onsubmit="return confirm('{{ __t(($handover->handover_method ?? 'in_person') === 'courier' ? (auth()->id() === $handover->donor_id ? 'কুরিয়ারে পণ্য জমা দেওয়ার পর নিশ্চিত করুন।' : 'পণ্য হাতে পাওয়ার পর নিশ্চিত করুন।') : 'শুধু বাস্তবে হস্তান্তর সম্পন্ন হলে নিশ্চিত করুন।') }}')">
                  @csrf
                  <button class="inline-flex items-center gap-2 border border-primary text-primary rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">inventory</span>{{ ($handover->handover_method ?? 'in_person') === 'courier' ? __t(auth()->id() === $handover->donor_id ? 'কুরিয়ারে পাঠানো হয়েছে' : 'কুরিয়ার থেকে পেয়েছি') : __t('বাস্তবে হস্তান্তর হয়েছে') }}</button>
                </form>
              @endif
            @endif
            @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at)
              @if (auth()->id() === $handover->recipient_id)
                <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-3 font-body text-body-sm text-on-surface">
                  <strong>{{ __t('আপনার যাচাই কোড') }}:</strong> <span class="font-headline text-title-md tracking-widest">{{ $handover->pin_plain }}</span>
                  <p class="mt-1 text-xs text-on-surface-variant">{{ __t('দাতাকে সরাসরি দেখান; চ্যাটে পাঠাবেন না।') }}</p>
                </div>
              @elseif (auth()->id() === $handover->donor_id || auth()->id() === $handover->mediator_id || auth()->user()->isAdmin())
                <form method="POST" action="{{ route('handovers.pin.verify', $handover) }}" class="flex flex-wrap items-end gap-2" data-handover-ajax>
                  @csrf
                  <label class="font-label text-label-sm text-on-surface">{{ __t('গ্রহীতার PIN') }}
                    <input name="pin" required minlength="6" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code" class="mt-1 min-h-10 w-32 rounded-lg border border-outline-variant bg-surface px-3 font-body text-sm tracking-widest">
                  </label>
                  <button class="inline-flex min-h-10 items-center gap-1 rounded-xl bg-primary px-4 py-2 font-label text-label-sm text-on-primary"><span class="material-symbols-outlined">pin</span>{{ __t('যাচাই সম্পন্ন করুন') }}</button>
                </form>
              @endif
            @endif
          </div>
        @endif

      </section>
      <section class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-2">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('মধ্যস্থতাকারী') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $handover->mediator->name ?? 'শীঘ্রই নির্ধারিত হবে' }}</p>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('মধ্যস্থতাকারী PIN যাচাই ও হস্তান্তর নিশ্চিত করেন।') }}</p>
      </section>

      @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && (in_array($handover->status, ['pending_acceptance', 'scheduled', 'at_hub'], true) || $handover->status === 'no_show'))
        <details class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
          <summary class="cursor-pointer font-label text-label-md text-on-surface">{{ __t('হস্তান্তর বাতিলের বিকল্প') }}</summary>
          <form method="POST" action="{{ route('handovers.cancel', $handover) }}" class="mt-3 flex flex-col gap-3">
            @csrf
            <label class="block"><span class="mb-1 block font-label text-label-sm text-on-surface-variant">{{ __t('বাতিলের কারণ') }}</span><input name="reason" maxlength="1000" class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3" placeholder="{{ __t('কারণ (ঐচ্ছিক)') }}"></label>
            <button class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 font-label text-label-sm text-on-surface hover:bg-surface-container">{{ $handover->status === 'no_show' ? __t('বাতিল হিসেবে নথিভুক্ত করুন') : __t('হস্তান্তর বাতিল') }}</button>
          </form>
        </details>
      @endif
        </aside>
      @endif
    @endunless
    </div>
  </div>

</div>

<dialog id="handover-proposal-dialog" data-later-text="{{ __t('সময় পরে ঠিক হবে') }}" data-courier-text="{{ __t('কুরিয়ার') }}" class="w-full max-w-md rounded-2xl border-0 bg-surface-container-lowest p-5 text-on-surface shadow-xl" style="position:fixed; inset:0; margin:auto; width:min(28rem, calc(100vw - 2rem)); max-width:calc(100vw - 2rem);">
  <h2 class="font-headline text-title-md text-on-surface">{{ __t('প্রস্তাবটি পাঠাবেন?') }}</h2>
  <p class="mt-2 font-body text-body-sm text-on-surface-variant" data-proposal-review></p>
  <p class="mt-2 font-body text-body-sm text-on-surface-variant">{{ __t('পরে বদলালে দুজনের সম্মতি আবার লাগবে।') }}</p>
  <div class="mt-4 flex justify-end gap-2">
    <button type="button" data-proposal-back class="min-h-11 rounded-xl border border-outline-variant px-4 font-label text-label-sm text-on-surface">{{ __t('ফিরে যান') }}</button>
    <button type="button" data-proposal-confirm class="min-h-11 rounded-xl bg-primary px-4 font-label text-label-sm text-on-primary">{{ __t('পাঠান ও সম্মতি দিন') }}</button>
  </div>
</dialog>

<script>
(() => {
  const dialog = document.getElementById('handover-proposal-dialog');

  function initScheduleForm() {
    const form = document.querySelector('[data-handover-schedule]');
    if (!form || form.dataset.workflowInitialized === '1') return;
    form.dataset.workflowInitialized = '1';

    const choices = [...form.querySelectorAll('[data-handover-choice]')];
    const placePanels = [...form.querySelectorAll('[data-place-panel]')];
    const methodInput = form.querySelector('[data-handover-method-value]');
    const courierPanel = form.querySelector('[data-courier-panel]');
    const scheduleSubmit = form.querySelector('[data-handover-schedule-submit]');
    const syncChoice = (choice) => {
      const courier = choice === 'courier';
      if (methodInput) methodInput.value = courier ? 'courier' : 'in_person';
      choices.forEach((radio) => {
        radio.checked = radio.value === choice;
        const label = radio.closest('[data-handover-choice-card]');
        if (label) {
          label.classList.toggle('border-primary', radio.checked);
          label.classList.toggle('bg-primary-fixed/30', radio.checked);
          label.classList.toggle('border-outline-variant', !radio.checked);
          label.classList.toggle('bg-surface', !radio.checked);
        }
      });
      placePanels.forEach((panel) => {
        const active = !courier && panel.dataset.placePanel === choice;
        panel.hidden = !active;
        panel.querySelectorAll('[data-place-control]').forEach((control) => {
          control.disabled = !active;
          control.required = active;
        });
      });
      if (courierPanel) {
        courierPanel.hidden = !courier;
        courierPanel.querySelectorAll('[data-courier-name]').forEach((control) => {
          if (control.dataset.courierLocked === undefined) control.dataset.courierLocked = control.disabled ? '1' : '0';
          control.disabled = !courier || control.dataset.courierLocked === '1';
        });
      }
      const inPersonDateLabel = form.querySelector('[data-date-label-in-person]');
      const courierDateLabel = form.querySelector('[data-date-label-courier]');
      const inPersonSafety = form.querySelector('[data-safety-in-person]');
      const inPersonLaterLabel = form.querySelector('[data-later-label-in-person]');
      const courierLaterLabel = form.querySelector('[data-later-label-courier]');
      if (inPersonSafety) inPersonSafety.hidden = courier;
      if (inPersonDateLabel) inPersonDateLabel.hidden = courier;
      if (courierDateLabel) courierDateLabel.hidden = !courier;
      if (inPersonLaterLabel) inPersonLaterLabel.hidden = courier;
      if (courierLaterLabel) courierLaterLabel.hidden = !courier;
      if (scheduleSubmit) scheduleSubmit.disabled = !courier && form.dataset.canInPerson !== '1';
    };
    if (choices.length) {
      const initialChoice = choices.find((radio) => radio.checked)?.value || (form.dataset.initialMethod === 'courier' ? 'courier' : form.dataset.initialPlace);
      syncChoice(initialChoice);
      choices.forEach((radio) => radio.addEventListener('change', () => syncChoice(radio.value)));
    } else {
      const currentMethod = methodInput?.value || form.dataset.initialMethod || 'in_person';
      if (courierPanel) courierPanel.hidden = currentMethod !== 'courier';
      const inPersonDateLabel = form.querySelector('[data-date-label-in-person]');
      const courierDateLabel = form.querySelector('[data-date-label-courier]');
      const inPersonSafety = form.querySelector('[data-safety-in-person]');
      const inPersonLaterLabel = form.querySelector('[data-later-label-in-person]');
      const courierLaterLabel = form.querySelector('[data-later-label-courier]');
      const courier = currentMethod === 'courier';
      if (inPersonSafety) inPersonSafety.hidden = courier;
      if (inPersonDateLabel) inPersonDateLabel.hidden = courier;
      if (courierDateLabel) courierDateLabel.hidden = !courier;
      if (inPersonLaterLabel) inPersonLaterLabel.hidden = courier;
      if (courierLaterLabel) courierLaterLabel.hidden = !courier;
      if (scheduleSubmit) scheduleSubmit.disabled = !courier && form.dataset.canInPerson !== '1';
    }

    const date = form.querySelector('[data-scheduled-at]');
    const later = form.querySelector('[data-date-pending]');
    const syncDate = () => {
      if (!date) return;
      date.disabled = Boolean(later?.checked);
      date.required = !later?.checked;
      if (date.disabled) date.value = '';
    };
    if (date) {
      const localNow = new Date();
      localNow.setMinutes(localNow.getMinutes() - localNow.getTimezoneOffset());
      date.min = localNow.toISOString().slice(0, 16);
    }
    later?.addEventListener('change', syncDate);
    syncDate();
    form.addEventListener('input', () => { form.dataset.workflowDirty = '1'; });
    form.addEventListener('change', () => { form.dataset.workflowDirty = '1'; });
    form.querySelectorAll('[data-quick-day]').forEach((button) => button.addEventListener('click', () => {
      if (!date) return;
      const localTime = new Date();
      localTime.setDate(localTime.getDate() + Number(button.dataset.quickDay));
      localTime.setHours(Number(button.dataset.quickHour), 0, 0, 0);
      const localValue = new Date(localTime.getTime() - localTime.getTimezoneOffset() * 60000);
      date.value = localValue.toISOString().slice(0, 16);
      if (later) later.checked = false;
      syncDate();
      date.dispatchEvent(new Event('change', { bubbles: true }));
    }));
    form.addEventListener('submit', (event) => {
      if (form.dataset.scheduleConfirmed === '1') {
        form.dataset.scheduleConfirmed = '0';
        return;
      }
      if (!dialog || typeof dialog.showModal !== 'function') return;
      event.preventDefault();
      if (!form.reportValidity()) return;
      const method = form.querySelector('[name="handover_method"]')?.value || 'in_person';
      const selected = form.querySelector('[data-handover-choice]:checked')?.value;
      const custom = form.querySelector('[name="custom_place_name"]');
      const hub = form.querySelector('[name="safe_hub_id"]');
      const courierControl = form.querySelector('[data-courier-name]');
      const courierName = courierControl?.value ? courierControl.selectedOptions?.[0]?.textContent.trim() : '';
      const placeLabel = method === 'courier'
        ? [dialog.dataset.courierText, courierName].filter(Boolean).join(' · ')
        : (selected === 'custom_public' || (custom && !custom.disabled && custom.value.trim())
          ? (custom?.value.trim() || form.querySelector('[data-existing-place]')?.textContent.trim() || '')
          : (hub?.selectedOptions?.[0]?.textContent.trim() || form.querySelector('[data-existing-place]')?.textContent.trim() || ''));
      const timeLabel = later?.checked ? dialog.dataset.laterText : (date?.value ? new Date(date.value).toLocaleString(document.documentElement.lang || 'bn-BD', { dateStyle: 'medium', timeStyle: 'short' }) : '');
      dialog.querySelector('[data-proposal-review]').textContent = [placeLabel, timeLabel].filter(Boolean).join(' · ');
      dialog._handoverForm = form;
      dialog.showModal();
    });
  }

  initScheduleForm();
  document.addEventListener('handover:workflow-updated', initScheduleForm);

  if (dialog && dialog.dataset.workflowBound !== '1') {
    dialog.dataset.workflowBound = '1';
    dialog.querySelector('[data-proposal-back]')?.addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-proposal-confirm]')?.addEventListener('click', () => {
      const form = dialog._handoverForm;
      dialog.close();
      if (!form) return;
      form.dataset.scheduleConfirmed = '1';
      form.requestSubmit();
    });
  }

  document.querySelectorAll('[data-chat-quick]').forEach((button) => {
    if (button.dataset.quickBound === '1') return;
    button.dataset.quickBound = '1';
    button.addEventListener('click', () => {
      const input = button.closest('section')?.querySelector('[data-chat-input]');
      if (!input) return;
      input.value = button.dataset.chatQuick;
      input.focus();
      input.dispatchEvent(new Event('input', { bubbles: true }));
    });
  });
})();
</script>
@endsection
