@extends('layouts.public')

@section('content')
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
      <a href="{{ route('hubs.index') }}" class="hover:text-primary">{{ __t('সেফ হাব') }}</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface">{{ place($hub) }}</span>
    </nav>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      {{-- v21 — হাবের আসল ছবি থাকলে সেটাই, নাহলে আগের মতো গ্রিড --}}
      <div class="h-52 relative bg-surface-container">
        @if ($hub->coverUrl())
          <img src="{{ $hub->coverUrl() }}" alt="{{ place($hub) }}" class="w-full h-full object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/45 to-transparent"></div>
        @else
          <div class="absolute inset-0 opacity-20"
               style="background-image: linear-gradient(#bec9c3 1px, transparent 1px), linear-gradient(90deg, #bec9c3 1px, transparent 1px); background-size: 28px 28px;"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <span class="material-symbols-outlined text-primary" style="font-size:56px;">location_on</span>
          </div>
        @endif

        <div class="absolute bottom-3 left-4 right-4 flex flex-wrap items-end justify-between gap-2">
          <div>
            <h1 class="font-headline text-headline-lg {{ $hub->coverUrl() ? 'text-white drop-shadow' : 'text-on-surface' }}">{{ place($hub) }}</h1>
            <p class="font-body text-body-sm {{ $hub->coverUrl() ? 'text-white/90' : 'text-on-surface-variant' }}">
              {{ place($hub->district, '') }}{{ $hub->upazila ? ' · '.place($hub->upazila) : '' }}
            </p>
          </div>
          <x-status-chip tone="success" icon="shield_person">{{ __t('যাচাইকৃত হাব') }}</x-status-chip>
        </div>
      </div>

      <div class="p-6 space-y-5">
        @if ($hub->summary_bn || $hub->summary_en ?? null)
          <p class="font-body text-body-md text-on-surface leading-relaxed">{{ content_t(app()->getLocale() === 'en' && ($hub->summary_en ?? null) ? $hub->summary_en : $hub->summary_bn) }}</p>
        @endif

        <div class="flex flex-wrap gap-2">
          <x-status-chip tone="neutral" icon="schedule">{{ $hub->operating_hours ? content_t($hub->operating_hours) : __t('সময় উল্লেখ নেই') }}</x-status-chip>
          @if ($hub->openDayLabels())
            <x-status-chip tone="neutral" icon="calendar_month">{{ implode(' · ', $hub->openDayLabels()) }}</x-status-chip>
          @endif
          @if ($hub->contact_note)
            <x-status-chip tone="warning" icon="info">{{ $hub->contact_note }}</x-status-chip>
          @endif
        </div>

        <p class="font-body text-body-md text-on-surface-variant">{{ content_t($hub->address_bn) }}
          @if ($hub->address_landmark_bn) <span class="text-on-surface">— {{ content_t($hub->address_landmark_bn) }}</span>@endif
        </p>

        <div class="flex flex-wrap gap-2">
          <a href="{{ $hub->mapUrl() }}"
             class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">map</span> {{ __t('ম্যাপে দেখুন') }}
          </a>
          @if ($hub->phone)
            <a href="tel:{{ $hub->phone }}" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">call</span> {{ $hub->phone }}
            </a>
          @endif
          <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]">grid_view</span> {{ __t('এই হাবের সাথে উপহার নিন') }}
          </a>
        </div>

        <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm pt-2 border-t border-outline-variant">
          <div><dt class="text-on-surface-variant">{{ __t('দায়িত্বরত মধ্যস্থতাকারী') }}</dt><dd class="text-on-surface font-medium">{{ $hub->mediator->name ?? 'নির্ধারিত হয়নি' }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দৈনিক ধারণক্ষমতা') }}</dt><dd class="text-on-surface font-medium">{{ \App\Support\Locale::number($hub->max_daily_capacity) }} {{ __t('হস্তান্তর') }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('নিরাপত্তা অডিট স্কোর') }}</dt><dd class="text-on-surface font-medium">{{ number_format($hub->safety_audit_score, 2) }} / ৫</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('দিনের আলো') }}</dt><dd class="text-on-surface font-medium">{{ \App\Support\Locale::number($hub->daylight_rating_pct) }}%</dd></div>
        </dl>

        {{-- v21 — সুবিধা --}}
        @if ($hub->amenityLabels())
          <div class="space-y-2 pt-2 border-t border-outline-variant">
            <h2 class="font-headline text-title-sm text-on-surface font-bold inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-[18px]">verified</span> {{ __t('হাবে যা যা আছে') }}
            </h2>
            <div class="grid sm:grid-cols-2 gap-1.5">
              @foreach ($hub->amenityLabels() as $label)
                <p class="inline-flex items-center gap-1.5 font-body text-body-sm text-on-surface">
                  <span class="material-symbols-outlined text-[16px] text-primary">check_circle</span>{{ $label }}
                </p>
              @endforeach
            </div>
          </div>
        @endif

        <div class="flex flex-wrap gap-2">
          @foreach ($hub->accessibilityTags() as $tag)
            <span class="inline-flex items-center gap-1 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-sm">{{ $tag }}</span>
          @endforeach
        </div>
      </div>
    </div>

    {{-- সাম্প্রতিক হস্তান্তর (আনুমানিক, ব্যক্তিগত তথ্য ছাড়া) --}}
    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">handshake</span> {{ __t('এই হাবে এ পর্যন্ত') }}
      </h2>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 font-body text-body-sm">
        <div class="rounded-lg bg-surface-container-low px-3 py-2">
          <p class="text-on-surface-variant text-[12px]">{{ __t('সফল হস্তান্তর') }}</p>
          <p class="font-label text-label-lg text-on-surface">{{ \App\Support\Locale::number($stats['completed']) }}</p>
        </div>
        <div class="rounded-lg bg-surface-container-low px-3 py-2">
          <p class="text-on-surface-variant text-[12px]">{{ __t('নির্ধারিত') }}</p>
          <p class="font-label text-label-lg text-on-surface">{{ \App\Support\Locale::number($stats['scheduled']) }}</p>
        </div>
        <div class="rounded-lg bg-surface-container-low px-3 py-2">
          <p class="text-on-surface-variant text-[12px]">{{ __t('এই মাসে') }}</p>
          <p class="font-label text-label-lg text-on-surface">{{ \App\Support\Locale::number($stats['this_month']) }}</p>
        </div>
      </div>
      <p class="font-body text-[12px] text-on-surface-variant">
        <span class="material-symbols-outlined text-[14px] align-middle">info</span>
        {{ __t('কার কাছ থেকে কী এসেছে — এসব ব্যক্তিগত তথ্য এখানে দেখানো হয় না।') }}
      </p>
    </section>
  </div>
@endsection
