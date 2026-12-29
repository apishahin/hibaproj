@extends('layouts.member')

@section('content')
<div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 space-y-4 sm:space-y-5">
  @php
    $handoverProduct = $handover->listing;
    $handoverProductTitle = content_t($handoverProduct?->title ?? $handover->wish?->title ?? __t('উপহার'));
    $handoverProductImage = $handoverProduct?->thumbUrl();
    $handoverChatEnabled = setting_bool('features.chat', true);
    $handoverOptions = \App\Support\GiftListingForm::handoverOptions();
    $allowSafeHub = (bool) ($handoverOptions['safe_hub']['enabled'] ?? false);
    $allowDatePending = setting_bool('handovers.allow_date_pending', true);
    $allowCustomPublicPlace = (bool) ($handoverOptions['public_landmark']['enabled'] ?? false);
    $allowCourier = (bool) ($handoverOptions['courier']['enabled'] ?? false)
      && $handoverProduct
      && in_array('courier', $handoverProduct->handoverModes(), true);
  @endphp
  <header class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <a href="{{ route('handovers.index') }}" class="inline-flex min-h-8 items-center gap-1 font-label text-label-sm text-primary hover:underline">{{ __t('সব হস্তান্তর') }}</a>
      <h1 class="font-headline text-headline-sm text-on-surface">{{ __t('হস্তান্তর বিস্তারিত') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('রেফারেন্স') }} {{ $handover->reference_code }}</p>
    </div>
    <x-status-chip :tone="$handover->status === 'completed' ? 'success' : (in_array($handover->status, ['cancelled', 'no_show'], true) ? 'danger' : 'warning')">{{ $handover->statusLabel() }}</x-status-chip>
  </header>

  <section class="flex flex-col gap-3 rounded-2xl border border-outline-variant bg-surface-container-lowest p-3 shadow-sm sm:flex-row sm:items-center sm:gap-4 sm:p-4" aria-label="{{ __t('এই হস্তান্তরের উপহার') }}" data-handover-product-card>
    <div class="flex min-w-0 items-center gap-3 sm:gap-4">
      @if ($handoverProductImage)
        <img data-handover-product-image src="{{ $handoverProductImage }}" alt="{{ $handoverProductTitle }}" loading="lazy" class="h-16 w-16 shrink-0 rounded-xl border border-outline-variant/60 bg-surface-container object-cover sm:h-20 sm:w-20 lg:h-[5.5rem] lg:w-[5.5rem]">
      @else
        <div data-handover-product-placeholder role="img" aria-label="{{ $handoverProductTitle }}" class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-xl border border-outline-variant/60 bg-surface-container-low text-primary sm:h-20 sm:w-20 lg:h-[5.5rem] lg:w-[5.5rem]">
          <span class="material-symbols-outlined text-[30px] sm:text-[34px]">{{ $handoverProduct?->category?->icon ?? 'card_giftcard' }}</span>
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
      <a href="{{ route('listings.show', $handoverProduct) }}" class="inline-flex min-h-9 items-center justify-center gap-1 self-end rounded-lg border border-primary/25 bg-primary-fixed/30 px-3 py-1.5 font-label text-label-sm text-primary hover:bg-primary-fixed/60 sm:ml-auto sm:self-center">{{ __t('উপহারটি দেখুন') }} <span aria-hidden="true">↗</span></a>
    @elseif ($handover->wish)
      <a href="{{ route('wishes.show', $handover->wish) }}" class="inline-flex min-h-9 items-center justify-center gap-1 self-end rounded-lg border border-primary/25 bg-primary-fixed/30 px-3 py-1.5 font-label text-label-sm text-primary hover:bg-primary-fixed/60 sm:ml-auto sm:self-center">{{ __t('উইশটি দেখুন') }} <span aria-hidden="true">↗</span></a>
    @endif
  </section>
  @if (! in_array($handover->status, ['cancelled', 'no_show'], true) && ! ($handover->listing_id && ! $handover->wish_id && auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance'))
    @php
      $progressStep = match (true) {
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

  @if ($handover->status === 'pending_acceptance' && auth()->id() === $handover->recipient_id && $handover->wish_id)
    <section class="flex flex-col gap-3 rounded-2xl border border-primary/25 bg-primary-fixed/20 p-4 sm:flex-row sm:items-center sm:justify-between" aria-label="{{ __t('আপনার পরের কাজ') }}">
      <div><p class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('আপনার পরের কাজ') }}</p><h2 class="mt-1 font-headline text-title-sm text-on-surface">{{ __t('প্রস্তাবটি দেখে গ্রহণ করুন') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('গ্রহণের পর দুজন মিলে নিরাপদ স্থান ও সময় ঠিক করবেন।') }}</p></div>
      <a href="#handover-actions" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-primary px-4 py-2 font-label text-label-sm text-on-primary">{{ __t('প্রস্তাব দেখুন') }} ↓</a>
    </section>
  @elseif ($handover->status === 'pending_acceptance' && $handover->listing_id && auth()->id() === $handover->donor_id)
    <section class="rounded-2xl border border-amber-300 bg-amber-50 p-4" aria-label="{{ __t('আপনার পরের কাজ') }}"><p class="font-label text-[10px] font-semibold uppercase tracking-wide text-amber-900">{{ __t('আপনার পরের কাজ') }}</p><h2 class="mt-1 font-headline text-title-sm text-amber-950">{{ __t('চ্যাটে শর্ত চূড়ান্ত করুন, তারপর রিজার্ভ করুন') }}</h2><p class="mt-1 font-body text-body-sm text-amber-950/90">{{ __t('নিশ্চিত না হওয়া পর্যন্ত রিজার্ভ করবেন না।') }}</p><a href="#chat-box-card" class="mt-3 inline-flex min-h-9 items-center justify-center rounded-lg border border-amber-800/30 bg-white px-3 font-label text-label-sm text-amber-950">{{ __t('চ্যাটে যান') }} ↓</a></section>
  @elseif (in_array($handover->status, ['scheduled', 'at_hub'], true) && in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true))
    @php $viewerLogisticsConfirmed = $handover->logisticsConfirmedBy(auth()->user()); @endphp
    <section class="flex flex-col gap-3 rounded-2xl border border-primary/25 bg-primary-fixed/20 p-4 sm:flex-row sm:items-center sm:justify-between" aria-label="{{ __t('আপনার পরের কাজ') }}">
      <div><p class="font-label text-[10px] font-semibold uppercase tracking-wide text-primary">{{ __t('আপনার পরের কাজ') }}</p>
        @if ((int) $handover->logistics_version === 0)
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
      @if ((int) $handover->logistics_version === 0)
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

  <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3 sm:gap-6">
    <main class="min-w-0 space-y-4 sm:space-y-5 lg:col-span-2">
      @if ($handover->listing_id && ! $handover->wish_id && auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance')
        <section class="min-w-0 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-6 space-y-4 sm:space-y-5" aria-labelledby="finalize-heading">
          <div class="flex items-start gap-3 rounded-2xl border border-amber-300 bg-amber-50 p-3 sm:p-4" role="status">
            <span class="material-symbols-outlined mt-0.5 shrink-0 rounded-full bg-amber-100 p-2 text-amber-800" aria-hidden="true">warning_amber</span>
            <div class="min-w-0">
              <h2 id="finalize-heading" class="font-headline text-title-md sm:text-headline-sm text-amber-950">{{ __t('চূড়ান্ত করার আগে নিশ্চিত হোন') }}</h2>
              <p class="mt-1 font-body text-body-sm text-amber-950/90">{{ __t('এখনো রিজার্ভ করা হয়নি। শুধু চ্যাট শুরু হয়েছে বলে চূড়ান্ত করবেন না—দাতা ও গ্রহীতার সব আলোচনা, পণ্য নেওয়ার সম্মতি এবং প্রয়োজনীয় শর্ত ঠিক হওয়ার পরেই রিজার্ভ করুন।') }}</p>
            </div>
          </div>

          <div class="rounded-xl border border-outline-variant p-3 sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
              <div class="min-w-0">
                <p class="font-label text-label-sm text-on-surface-variant">{{ __t('এই অনুরোধটি চূড়ান্ত করবেন?') }}</p>
                <h2 class="mt-1 break-words font-headline text-title-lg sm:text-headline-sm text-on-surface">{{ content_t($handover->listing->title ?? 'উপহার') }}</h2>
              </div>
              <span class="inline-flex shrink-0 rounded-full bg-amber-100 px-3 py-1 font-label text-label-sm text-amber-900">{{ __t('সিদ্ধান্ত বাকি') }}</span>
            </div>

            <div class="mt-4 flex min-w-0 items-center gap-3 rounded-xl bg-surface-container-low p-3">
              <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary-fixed text-primary font-label text-title-sm" aria-hidden="true">{{ mb_strtoupper(mb_substr((string) $handover->recipient->name, 0, 1)) }}</span>
              <div class="min-w-0">
                <p class="break-words font-label text-label-lg text-on-surface">{{ $handover->recipient->name }}</p>
                <p class="font-body text-body-sm text-on-surface-variant">{{ __t('গ্রহীতা · আপনার উপহারটি নেওয়ার অনুরোধ করেছেন') }}</p>
              </div>
            </div>

            @if ($handover->coordination_note)
              <div class="mt-3 rounded-xl border border-primary/20 bg-primary-fixed/30 p-3 font-body text-body-sm text-on-surface whitespace-pre-line break-words"><strong>{{ __t('অনুরোধ/সমঝোতার নোট') }}:</strong> {{ content_t($handover->coordination_note) }}</div>
            @endif

            <ol class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-3" aria-label="{{ __t('হস্তান্তরের ধাপ') }}">
              <li class="flex items-center gap-2 rounded-lg bg-primary-fixed/30 p-2.5 sm:block">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary-fixed text-primary font-label text-label-sm">✓</span>
                <span><span class="block font-label text-label-sm text-on-surface">{{ __t('অনুরোধ এসেছে') }}</span><span class="block font-body text-[11px] text-on-surface-variant">{{ __t('চ্যাটে কথা বলুন') }}</span></span>
              </li>
              <li class="flex items-center gap-2 rounded-lg border border-amber-300 bg-amber-50 p-2.5 sm:block">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-900 font-label text-label-sm">২</span>
                <span><span class="block font-label text-label-sm text-on-surface">{{ __t('সমঝোতা চূড়ান্ত') }}</span><span class="block font-body text-[11px] text-on-surface-variant">{{ __t('দাতা সিদ্ধান্ত নেবেন') }}</span></span>
              </li>
              <li class="flex items-center gap-2 rounded-lg bg-surface-container-low p-2.5 sm:block">
                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-surface-container-high text-on-surface-variant font-label text-label-sm">৩</span>
                <span><span class="block font-label text-label-sm text-on-surface">{{ __t('রিজার্ভ ও হস্তান্তর') }}</span><span class="block font-body text-[11px] text-on-surface-variant">{{ __t('এরপর স্থান/সময় সমন্বয়') }}</span></span>
              </li>
            </ol>
          </div>

          <div class="rounded-xl border border-outline-variant p-3 sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h2 class="font-headline text-title-sm sm:text-title-md text-on-surface">{{ __t('চূড়ান্ত করার আগে তথ্য মিলিয়ে নিন') }}</h2>
              <span class="rounded-full bg-blue-50 px-3 py-1 font-label text-label-sm text-blue-900">{{ __t('চ্যাটে যাচাই করুন') }}</span>
            </div>
            <dl class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-3">
              <div class="min-w-0 rounded-lg border border-outline-variant/70 bg-surface-container-low/50 p-3"><dt class="font-body text-xs text-on-surface-variant">{{ __t('পণ্য') }}</dt><dd class="mt-1 break-words font-label text-label-md text-on-surface">{{ content_t($handover->listing->title ?? 'উপহার') }}</dd></div>
              <div class="min-w-0 rounded-lg border border-outline-variant/70 bg-surface-container-low/50 p-3"><dt class="font-body text-xs text-on-surface-variant">{{ __t('গ্রহীতা') }}</dt><dd class="mt-1 break-words font-label text-label-md text-on-surface">{{ $handover->recipient->name }}</dd></div>
              <div class="min-w-0 rounded-lg border border-outline-variant/70 bg-surface-container-low/50 p-3"><dt class="font-body text-xs text-on-surface-variant">{{ __t('হস্তান্তরের স্থান') }}</dt><dd class="mt-1 break-words font-label text-label-md {{ $handover->place_type === 'custom_public' || $handover->safe_hub_id ? 'text-on-surface' : 'text-amber-800' }}">{{ $handover->place_type === 'custom_public' ? $handover->custom_place_name : ($handover->safe_hub_id ? place($handover->hub) : __t('এখনো ঠিক হয়নি')) }}</dd></div>
              <div class="min-w-0 rounded-lg border border-outline-variant/70 bg-surface-container-low/50 p-3"><dt class="font-body text-xs text-on-surface-variant">{{ __t('নির্দিষ্ট সময়') }}</dt><dd class="mt-1 break-words font-label text-label-md {{ $handover->scheduled_at ? 'text-on-surface' : 'text-amber-800' }}">{{ $handover->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A') ?? __t('এখনো ঠিক হয়নি') }}</dd></div>
            </dl>
            <p class="mt-3 rounded-lg bg-secondary-container/40 p-3 font-body text-body-sm text-on-surface-variant">{{ __t('স্থান বা সময় পরে সমন্বয় করা গেলেও, রিজার্ভের আগে গ্রহীতার সঙ্গে পণ্য নেওয়ার বিষয়ে সব প্রয়োজনীয় কথা ও শর্ত চূড়ান্ত হয়েছে নিশ্চিত করুন।') }}</p>
          </div>

          <div class="rounded-xl border border-error/30 bg-error/5 p-3 sm:p-4">
            <h2 class="font-headline text-title-sm text-error">{{ __t('রিজার্ভ করলে যা হবে') }}</h2>
            <ul class="mt-2 space-y-2 font-body text-body-sm text-on-surface">
              <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 text-primary" aria-hidden="true">check_circle</span><span>{{ __t('পণ্যটি এই গ্রহীতার জন্য রিজার্ভ হবে; এরপর নতুন অনুরোধ বন্ধ হবে।') }}</span></li>
              <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 text-primary" aria-hidden="true">notifications_active</span><span>{{ __t('অন্য সক্রিয় অনুরোধগুলো বন্ধ হবে। প্রত্যেক অনুরোধকারী notification এবং নিজের অনুরোধের তালিকায় কারণটি দেখবেন।') }}</span></li>
            </ul>
          </div>

          <form method="POST" action="{{ route('gifts.request.accept', $handover) }}" class="rounded-xl border border-primary/30 bg-primary-fixed/20 p-3 sm:p-5" data-finalize-reservation>
            @csrf
            <h2 class="font-headline text-title-sm sm:text-title-md text-on-surface">{{ __t('চূড়ান্ত confirmation') }}</h2>
            <label class="mt-3 flex cursor-pointer items-start gap-3 rounded-xl border border-primary/20 bg-surface-container-lowest p-3 sm:p-4">
              <input type="checkbox" name="finalization_ack" value="1" required data-finalization-ack class="mt-1 h-5 w-5 shrink-0 accent-primary">
              <span class="font-label text-label-md text-on-surface">{{ __t('আমি নিশ্চিত—গ্রহীতার সঙ্গে সব কথা ও শর্ত চূড়ান্ত হয়েছে। এখন এই পণ্যটি তাঁর জন্য রিজার্ভ করতে চাই।') }}</span>
            </label>
            @error('finalization_ack')<p class="mt-2 font-body text-body-sm text-error">{{ $message }}</p>@enderror
            <p class="mt-2 pl-8 font-body text-xs text-on-surface-variant">{{ __t('এই বাক্সে টিক না দিলে রিজার্ভ করার বাটন সক্রিয় হবে না।') }}</p>
            <div class="mt-4 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
              <a href="#chat-box" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2.5 font-label text-label-md text-on-surface hover:bg-surface-container">{{ __t('এখন নয়—চ্যাট চালিয়ে যাব') }}</a>
              <button type="submit" data-finalization-submit disabled class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 font-label text-label-md text-on-primary hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-50"><span class="material-symbols-outlined" aria-hidden="true">task_alt</span>{{ __t('চূড়ান্ত করুন ও রিজার্ভ করুন') }}</button>
            </div>
            <p class="mt-3 text-center font-body text-[11px] text-on-surface-variant">{{ __t('Confirmation-এর আগে পণ্য বা অন্য অনুরোধে কোনো পরিবর্তন হবে না।') }}</p>
          </form>
        </section>
        <script>
          (() => {
            const form = document.querySelector('[data-finalize-reservation]');
            if (!form) return;
            const checkbox = form.querySelector('[data-finalization-ack]');
            const button = form.querySelector('[data-finalization-submit]');
            const sync = () => { button.disabled = !checkbox.checked; };
            checkbox.addEventListener('change', sync);
            sync();
          })();
        </script>
      @else
      @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && in_array($handover->status, ['scheduled', 'at_hub'], true))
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
          <form method="POST" action="{{ route('handovers.schedule', $handover) }}" class="space-y-4" data-handover-schedule data-initial-place="{{ $initialPlace }}" data-initial-method="{{ $initialMethod }}" data-can-in-person="{{ $canProposeInPerson ? '1' : '0' }}">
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
      @endif

      @if ($handoverChatEnabled)
      <section class="scroll-mt-24 bg-surface-container-lowest border border-outline-variant rounded-xl p-4 sm:p-6 space-y-4" id="chat-box-card">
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
        <div class="flex flex-wrap gap-2" aria-label="{{ __t('দ্রুত বার্তার নমুনা') }}">
          <button type="button" data-chat-quick="{{ __t('কখন আপনার সুবিধা হবে?') }}" class="min-h-9 rounded-full border border-outline-variant px-3 py-1.5 font-body text-xs text-on-surface-variant hover:bg-surface-container">{{ __t('কখন আপনার সুবিধা হবে?') }}</button>
          <button type="button" data-chat-quick="{{ __t('কোন সেফ হাব কাছে হয়?') }}" class="min-h-9 rounded-full border border-outline-variant px-3 py-1.5 font-body text-xs text-on-surface-variant hover:bg-surface-container">{{ __t('কোন সেফ হাব কাছে হয়?') }}</button>
          <button type="button" data-chat-quick="{{ __t('আমি পৌঁছে গেছি।') }}" class="min-h-9 rounded-full border border-outline-variant px-3 py-1.5 font-body text-xs text-on-surface-variant hover:bg-surface-container">{{ __t('আমি পৌঁছে গেছি।') }}</button>
          <button type="button" data-chat-quick="{{ __t('এই সময়টি কি আপনার জন্য ঠিক আছে?') }}" class="min-h-9 rounded-full border border-outline-variant px-3 py-1.5 font-body text-xs text-on-surface-variant hover:bg-surface-container">{{ __t('এই সময়টি কি আপনার জন্য ঠিক আছে?') }}</button>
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
          <div class="flex min-w-0 items-center gap-2">
            <input type="file" name="attachment" accept="image/*" class="hidden" id="chat-attach-input" data-chat-attach>
            <button type="button" data-chat-attach-open aria-label="{{ __t('ছবি সংযুক্ত করুন') }}"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[20px]">add_photo_alternate</span>
            </button>
            <input name="body" maxlength="1000" placeholder="{{ __t('বার্তা লিখুন… ফোন নম্বর শেয়ার করবেন না') }}"
                   data-chat-input autocomplete="off"
                   class="min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md">
            <button class="inline-flex min-h-11 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap bg-primary text-on-primary rounded-xl px-3 py-2.5 font-label text-label-sm">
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
      @else
        <section id="chat-box-card" class="rounded-xl border border-outline-variant bg-surface-container-low p-4" role="status"><h2 class="font-headline text-title-sm text-on-surface">{{ __t('সমন্বয় চ্যাট এখন বন্ধ') }}</h2><p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('অ্যাডমিন চ্যাট সুবিধা বন্ধ রেখেছেন। হস্তান্তরের নিরাপদ স্থান ও সময়ের প্রস্তাব/সম্মতি এখানকার আলাদা controls দিয়ে চলবে।') }}</p></section>
      @endif
    </main>

    <aside class="min-w-0 space-y-4 sm:space-y-5 lg:sticky" style="top:1rem">
      <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('আপনাদের পরিকল্পনা') }}</h2>
        @if ($handover->wish)
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('উইশলিস্টের চাওয়া') }}: <a href="{{ route('wishes.show', $handover->wish) }}" class="text-primary hover:underline">{{ content_t($handover->wish->title) }}</a></p>
        @endif
        @if ($handover->coordination_note)
          <div class="rounded-xl border border-primary/20 bg-primary-fixed/40 p-3 font-body text-body-sm text-on-surface"><strong>{{ __t('প্রস্তাব/অনুরোধের বার্তা') }}:</strong> {{ content_t($handover->coordination_note) }}</div>
        @endif
        <dl class="grid grid-cols-1 gap-3 font-body text-body-sm">
          <div><dt class="text-on-surface-variant">{{ __t('পণ্য') }}</dt><dd class="text-on-surface font-label">{{ content_t($handover->listing->title ?? $handover->wish->title ?? 'উপহার') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('রেফারেন্স') }}</dt><dd class="text-on-surface font-label tabular-nums">{{ $handover->reference_code }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('হস্তান্তরের পদ্ধতি') }}</dt><dd class="text-on-surface">{{ ($handover->handover_method ?? 'in_person') === 'courier' ? __t('কুরিয়ার') : __t('সরাসরি হস্তান্তর') }}@if (($handover->handover_method ?? 'in_person') === 'courier') · {{ $handover->courier_name ?: __t('কুরিয়ারের নাম উল্লেখ করা হয়নি') }}@endif</dd></div>
          @if (($handover->handover_method ?? 'in_person') !== 'courier')
          <div><dt class="text-on-surface-variant">{{ __t('হস্তান্তরের স্থান') }}</dt><dd class="text-on-surface">{{ $handover->place_type === 'custom_public' ? $handover->custom_place_name : place($handover->hub, '—') }}</dd>
            @if ($handover->place_type === 'custom_public' && $handover->custom_place_details)<p class="mt-1 text-on-surface-variant">{{ $handover->custom_place_details }}</p>@endif
          </div>
          @endif
          <div><dt class="text-on-surface-variant">{{ __t('সময়') }}</dt><dd class="text-on-surface tabular-nums">{{ (int) $handover->logistics_version === 0 && $handover->scheduled_at ? __t('পুরনো, পুনরায় নিশ্চিত করতে হবে: ').$handover->scheduled_at->isoFormat('D MMMM YYYY, h:mm A') : ($handover->date_pending ? __t('তারিখ পরে ঠিক হবে') : ($handover->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A') ?? __t('এখনো প্রস্তাব করা হয়নি'))) }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('পরিকল্পনার সম্মতি') }}</dt><dd class="text-on-surface">{{ $handover->logisticsMutuallyConfirmed() ? __t('দুই পক্ষ সম্মত') : __t('দুই পক্ষের সম্মতি বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দাতার বাস্তব হস্তান্তর নিশ্চিতকরণ') }}</dt><dd class="text-on-surface">{{ $handover->donor_transfer_confirmed_at ? __t('নিশ্চিত') : __t('বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতার বাস্তব হস্তান্তর নিশ্চিতকরণ') }}</dt><dd class="text-on-surface">{{ $handover->recipient_transfer_confirmed_at ? __t('নিশ্চিত') : __t('বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('শেষ PIN যাচাই') }}</dt><dd class="text-on-surface">{{ $handover->verified_at ? __t('যাচাই হয়েছে') : __t('বাকি') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('টেবিল') }}</dt><dd class="text-on-surface">{{ $handover->allocated_table ?? '—' }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দাতা') }}</dt><dd class="text-on-surface">{{ $handover->donor->name }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('গ্রহীতা') }}</dt><dd class="text-on-surface">{{ $handover->recipient->name }}</dd></div>
        </dl>
        @if (in_array($handover->status, ['scheduled', 'at_hub'], true))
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
            @if ($handover->wish_id && auth()->id() === $handover->recipient_id && $handover->status === 'pending_acceptance')
              <form method="POST" action="{{ route('handovers.accept', $handover) }}">
                @csrf
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">check_circle</span> {{ __t('প্রস্তাব গ্রহণ করুন') }}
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
              @if (!(auth()->id() === $handover->donor_id ? $handover->donor_transfer_confirmed_at : $handover->recipient_transfer_confirmed_at))
                <form method="POST" action="{{ route('handovers.transfer.confirm', $handover) }}" onsubmit="return confirm('{{ __t(($handover->handover_method ?? 'in_person') === 'courier' ? (auth()->id() === $handover->donor_id ? 'কুরিয়ারে পণ্য জমা দেওয়ার পর নিশ্চিত করুন।' : 'পণ্য হাতে পাওয়ার পর নিশ্চিত করুন।') : 'শুধু বাস্তবে হস্তান্তর সম্পন্ন হলে নিশ্চিত করুন।') }}')">
                  @csrf
                  <button class="inline-flex items-center gap-2 border border-primary text-primary rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">inventory</span>{{ ($handover->handover_method ?? 'in_person') === 'courier' ? __t(auth()->id() === $handover->donor_id ? 'কুরিয়ারে পাঠানো হয়েছে' : 'কুরিয়ার থেকে পেয়েছি') : __t('বাস্তবে হস্তান্তর হয়েছে') }}</button>
                </form>
              @endif
            @endif
            @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at)
              <a href="{{ route('handovers.pin', $handover) }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg"><span class="material-symbols-outlined">pin</span>{{ __t('শেষ PIN যাচাই') }}</a>
            @endif
          </div>
        @endif

      </section>
      @if ($handover->listing_id && ! $handover->wish_id && auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance')
        <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('রিজার্ভের আগে') }}</h2>
          <div class="flex items-start gap-3 rounded-xl bg-surface-container-low p-3">
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary-fixed text-primary font-label">১</span>
            <p class="font-body text-body-sm text-on-surface">{{ __t('চ্যাটে পণ্য নেওয়া ও হস্তান্তরের সব প্রয়োজনীয় শর্ত মিলিয়ে নিন।') }}</p>
          </div>
          <div class="flex items-start gap-3 rounded-xl bg-surface-container-low p-3">
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary-fixed text-primary font-label">২</span>
            <p class="font-body text-body-sm text-on-surface">{{ __t('নিশ্চিত না হলে রিজার্ভ করবেন না—চ্যাট চালিয়ে যান।') }}</p>
          </div>
        </section>
        <section class="rounded-2xl border border-error/30 bg-error/5 p-4 sm:p-5 space-y-3">
          <h2 class="font-headline text-title-md text-error">{{ __t('এটি চূড়ান্ত পদক্ষেপ') }}</h2>
          <p class="font-body text-body-sm text-on-surface">{{ __t('রিজার্ভ করলে অন্য সক্রিয় অনুরোধ বন্ধ হবে এবং তাঁদের notification যাবে। পরে নির্বাচিত হস্তান্তর বাতিল হলে পণ্য আবার উপলভ্য হতে পারে, কিন্তু আগের অনুরোধগুলো নিজে থেকে চালু হবে না।') }}</p>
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

      @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true) && (in_array($handover->status, ['pending_acceptance', 'scheduled', 'at_hub'], true) || $handover->status === 'no_show'))
        <details class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
          <summary class="cursor-pointer font-label text-label-md text-on-surface">{{ __t('হস্তান্তর বাতিলের বিকল্প') }}</summary>
          <form method="POST" action="{{ route('handovers.cancel', $handover) }}" class="mt-3 flex flex-col gap-3">
            @csrf
            <label class="block"><span class="mb-1 block font-label text-label-sm text-on-surface-variant">{{ __t('বাতিলের কারণ') }}</span><input name="reason" required minlength="5" maxlength="1000" class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3" placeholder="{{ __t('সংক্ষেপে কারণ লিখুন') }}"></label>
            <button class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 font-label text-label-sm text-on-surface hover:bg-surface-container">{{ $handover->status === 'no_show' ? __t('বাতিল হিসেবে নথিভুক্ত করুন') : __t('হস্তান্তর বাতিল') }}</button>
          </form>
        </details>
      @endif
    </aside>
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
  const form = document.querySelector('[data-handover-schedule]');
  const dialog = document.getElementById('handover-proposal-dialog');
  if (form) {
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
      dialog.showModal();
    });
  }
  if (dialog && form) {
    dialog.querySelector('[data-proposal-back]')?.addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-proposal-confirm]')?.addEventListener('click', () => {
      dialog.close();
      HTMLFormElement.prototype.submit.call(form);
    });
  }
  document.querySelectorAll('[data-chat-quick]').forEach((button) => button.addEventListener('click', () => {
    const input = button.closest('section')?.querySelector('[data-chat-input]');
    if (!input) return;
    input.value = button.dataset.chatQuick;
    input.focus();
  }));
})();
</script>
@endsection
