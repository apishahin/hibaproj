@extends('layouts.public')

@section('content')
@php
  $badge = $donor->donorBadge();
  $since = $donor->created_at?->format('Y');
  $area = place($donor->upazila) ?: place($donor->district) ?: null;
  $n = fn ($v) => \App\Support\Locale::number((int) $v);
@endphp

<div class="shell py-5 sm:py-8 space-y-5">

  {{-- ব্রেডক্রাম্ব --}}
  <nav class="flex items-center gap-1 font-body text-bilingual-hint text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
    <a href="{{ route('home') }}" class="hover:text-primary">{{ __t('হোম') }}</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a href="{{ route('listings.explore') }}" class="hover:text-primary">{{ __t('উপহার খুঁজুন') }}</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-on-surface truncate max-w-[12rem]">{{ $donor->name ?? 'দাতা' }}</span>
  </nav>

  {{-- ============ প্রোফাইল শিরোনাম কার্ড ============ --}}
  <section class="relative overflow-hidden rounded-2xl border border-outline-variant/70 bg-surface-container-lowest shadow-[0_1px_2px_rgba(17,28,45,0.04)]">
    @php
      $cover = setting('home.cover_image');
      $coverUrl = $cover ? (str_starts_with($cover, 'http') ? $cover : url('storage/' . $cover)) : null;
    @endphp
    <div class="h-24 sm:h-28 bg-gradient-to-r from-primary-fixed via-surface-container to-tertiary-container/50 bg-cover bg-center"
         @if ($coverUrl) style="background-image:url('{{ $coverUrl }}')" @endif></div>
    <div class="px-4 sm:px-6 pb-5">
      <div class="flex flex-wrap items-end justify-between gap-4 -mt-10 sm:-mt-12">
        <div class="flex items-end gap-4 min-w-0">
          <x-avatar :user="$donor" :size="null" class="w-20 h-20 sm:w-24 sm:h-24 !rounded-2xl border-4 border-surface-container-lowest shadow-sm" />
          <div class="pb-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <h1 class="font-headline text-headline-md text-on-surface font-bold truncate">{{ $donor->name ?? 'হীবা সদস্য' }}</h1>
              @if ($donor->is_verified)
                <span class="material-symbols-outlined text-primary text-[20px]" title="{{ __t('যাচাইকৃত দাতা') }}">verified</span>
              @endif
              @if ($badge)
                <span class="rounded-full bg-secondary-container/60 text-on-secondary-container px-2.5 py-0.5 font-label text-label-sm">{{ $badge }}</span>
              @endif
            </div>
            <p class="font-body text-body-sm text-on-surface-variant inline-flex flex-wrap items-center gap-x-2 gap-y-0.5">
              <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[15px]">workspace_premium</span>{{ $donor->trustLabel() }}
              </span>
              @if ($area)
                <span class="text-on-surface-variant/40">·</span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">location_on</span>{{ $area }}</span>
              @endif
              @if ($since)
                <span class="text-on-surface-variant/40">·</span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">calendar_month</span>{{ $n($since) }} {{ __t('সাল থেকে') }}</span>
              @endif
            </p>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 pb-1">
          <a href="{{ route('listings.explore', ['donor' => $donor->id]) }}"
             class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]">grid_view</span> {{ __t('সব উপহার') }}
          </a>
          @auth
            <a href="{{ route('safety.report') }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[18px]">flag</span> {{ __t('রিপোর্ট') }}
            </a>
          @endauth
        </div>
      </div>

      {{-- পরিসংখ্যান --}}
      <dl class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
        @foreach ([
          [__t('মোট দান'), $totalGiven, 'volunteer_activism', 'text-primary bg-primary-fixed/60'],
          [__t('সম্পন্ন'), $completed, 'task_alt', 'text-secondary bg-secondary-container/50'],
          [__t('পাওয়া দোয়া'), $thanks, 'favorite', 'text-tertiary bg-tertiary-container/40'],
          [__t('সক্রিয় উপহার'), $gifts->total(), 'inventory_2', 'text-on-surface bg-surface-container'],
        ] as [$label, $value, $icon, $tone])
          <div class="rounded-xl border border-outline-variant/60 p-3 {{ $tone }}">
            <dt class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[15px]">{{ $icon }}</span>{{ $label }}
            </dt>
            <dd class="font-headline font-bold text-on-surface leading-none mt-1 text-[24px] sm:text-[26px] tabular-nums">{{ $n($value) }}</dd>
          </div>
        @endforeach
      </dl>

      @if ($donor->bio)
        <p class="mt-4 font-body text-body-md text-on-surface-variant leading-relaxed">{{ $donor->bio }}</p>
      @endif

      @if ($categories->isNotEmpty())
        <div class="mt-4 flex flex-wrap items-center gap-1.5">
          <span class="font-label text-label-sm text-on-surface-variant">{{ __t('যেসব বিভাগে দেন') }}</span>
          @foreach ($categories as $name => $count)
            <span class="rounded-full bg-surface-container px-2.5 py-0.5 font-label text-label-sm text-on-surface">{{ $name }} <span class="text-on-surface-variant">· {{ $n($count) }}</span></span>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- ============ দোয়ার দেয়াল ============ --}}
  @if ($recentThanks->isNotEmpty())
    <section class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest p-4 sm:p-5">
      <div class="flex items-center justify-between gap-3 mb-3">
        <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-tertiary text-[20px]">favorite</span> {{ __t('দোয়ার দেয়াল') }}
        </h2>
        <span class="font-body text-body-sm text-on-surface-variant">{{ $n($thanks) }}{{ __t('টি দোয়া') }}</span>
      </div>
      <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
        @foreach ($recentThanks as $t)
          <li class="rounded-xl bg-surface-container-low/80 border border-outline-variant/50 p-3 space-y-1">
            <p class="font-body text-body-sm text-on-surface">
              {{ $t->note ?: 'দাতার জন্য শুভকামনা ও দোয়া।' }}
            </p>
            <p class="font-body text-[11px] text-on-surface-variant inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[13px]">schedule</span>
              {{ $t->created_at?->locale(app()->getLocale())->diffForHumans() }}
            </p>
          </li>
        @endforeach
      </ul>
    </section>
  @endif

  {{-- ============ দাতার উপহার ============ --}}
  <section class="space-y-3">
    <div class="flex flex-wrap items-end justify-between gap-2">
      <h2 class="font-headline text-title-md text-on-surface font-bold">{{ __t('দাতার দেওয়া উপহার') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ $n($gifts->total()) }}{{ __t('টি প্রকাশিত') }}</p>
    </div>

    @if ($gifts->isEmpty())
      <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest p-8 text-center space-y-2">
        <span class="material-symbols-outlined text-[40px] text-on-surface-variant">inventory_2</span>
        <p class="font-label text-label-lg text-on-surface">{{ __t('এখন কোনো প্রকাশিত উপহার নেই') }}</p>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('দাতা নতুন উপহার যোগ করলে এখানে দেখা যাবে।') }}</p>
        <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-md hover:bg-primary-hover">
          <span class="material-symbols-outlined text-[18px]">search</span> {{ __t('অন্য উপহার দেখুন') }}
        </a>
      </div>
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
        @foreach ($gifts as $listing)
          <x-gift-card :listing="$listing" />
        @endforeach
      </div>
      <div class="pt-2">{{ $gifts->links() }}</div>
    @endif
  </section>
</div>
@endsection
