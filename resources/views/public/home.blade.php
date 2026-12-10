@extends('layouts.public')

@section('content')
  <div class="space-y-12 py-8 lg:py-12">

    {{-- ১. হিরো --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 lg:p-12 shadow-sm">
        <div class="max-w-3xl space-y-6">
          <div class="inline-flex items-center gap-2 bg-primary-fixed text-on-primary-fixed rounded-full px-3.5 py-1.5">
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <span class="font-label text-label-md">যাচাইকৃত প্রতিবেশী • নিরাপদ হস্তান্তর</span>
          </div>

          <div class="space-y-3">
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
              যা প্রয়োজন, তা কাছেই আছে
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
              ঘরের অব্যবহৃত ও ভালো মানের জিনিস প্রতিবেশীর হাতে তুলে দিন মর্যাদার সাথে—কোনো মূল্য ছাড়াই, নিকটস্থ সেফ হাবের নিরাপদ মাধ্যমে।
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg shadow-sm transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              <span class="material-symbols-outlined">volunteer_activism</span>
              <span>উপহার দিন</span>
            </a>
            <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-2 bg-secondary-fixed hover:bg-surface-container-high text-on-secondary-fixed rounded-xl px-6 py-3 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              <span class="material-symbols-outlined">explore</span>
              <span>কাছের উপহার দেখুন</span>
            </a>
          </div>

          <form action="{{ route('listings.explore') }}" method="GET" class="pt-2" novalidate>
            <label for="home-search-input" class="block font-label text-label-md text-on-surface mb-1.5">
              এলাকা বা উপহার খুঁজুন (Search by area or item)
            </label>
            <div class="flex flex-col sm:flex-row gap-2.5">
              <div class="flex-1">
                <input id="home-search-input" name="q" type="text" minlength="2" placeholder="যেমন: ধানমন্ডি, 1205 বা পড়ার টেবিল"
                       class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              </div>
              <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
                <span class="material-symbols-outlined">search</span>
                <span>খুঁজুন</span>
              </button>
            </div>
            @error('q')
              <p class="mt-1.5 font-body text-body-sm text-error flex items-center gap-1">
                <span class="material-symbols-outlined">error</span>
                <span>{{ $message }}</span>
              </p>
            @enderror
          </form>
        </div>
      </div>
    </section>

    {{-- ২. প্রশাসন নিয়ন্ত্রিত কমিউনিটি তহবিল --}}
    @if ($campaign)
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 sm:p-8 shadow-sm">
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3 flex-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">
                  <span class="material-symbols-outlined">admin_panel_settings</span>
                  <span>প্রশাসন নিয়ন্ত্রিত</span>
                </span>
                <span class="inline-flex items-center gap-1 bg-secondary-fixed text-on-secondary-fixed rounded-full px-2.5 py-0.5 font-label text-label-sm">
                  <span class="material-symbols-outlined">check_circle</span>
                  <span>সক্রিয় তহবিল</span>
                </span>
              </div>
              <h2 class="font-headline text-headline-md text-on-surface">{{ $campaign->title }}</h2>
              <p class="font-body text-body-md text-on-surface-variant">{{ $campaign->summary }}</p>

              <div class="space-y-2 pt-1">
                <div class="flex flex-wrap items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant tabular-nums">
                  <span>সংগৃহীত: <strong class="text-on-surface">৳ {{ number_format((float) $campaign->raised_amount, 0, '.', ',') }}</strong></span>
                  <span>লক্ষ্য: ৳ {{ number_format((float) $campaign->target_amount, 0, '.', ',') }}</span>
                  <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-primary">group</span> {{ $campaign->current_pledges }} প্রতিবেশী উপকৃত</span>
                </div>
                <div class="h-2.5 w-full rounded-full bg-surface-container-high overflow-hidden" role="progressbar"
                     aria-valuenow="{{ $campaign->progressPercent() }}" aria-valuemin="0" aria-valuemax="100">
                  <div class="h-full bg-primary rounded-full" style="width: {{ $campaign->progressPercent() }}%"></div>
                </div>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row lg:flex-col items-stretch sm:items-center lg:items-end gap-3 shrink-0">
              <a href="{{ route('donations.create') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg shadow-sm">
                <span class="material-symbols-outlined">handshake</span>
                <span>সহযোগিতা করুন</span>
              </a>
              <span class="font-bilingual text-bilingual-hint text-on-surface-variant text-center lg:text-right">স্বচ্ছ অডিট ও সেফ হাব যাচাইকৃত</span>
            </div>
          </div>
        </div>
      </section>
    @endif

    {{-- ৩. কাছের উপহার --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <x-section-heading title="কাছের উপহার" subtitle="Nearby verified household gifts"
                        :link="route('listings.explore')" />
      @if ($featured->isEmpty())
        <x-empty-state icon="card_giftcard" title="এখনো কোনো উপহার প্রকাশিত হয়নি"
                       body="প্রথম উপহারটি আপনিই দিতে পারেন — ৬০ সেকেন্ডে তালিকা তৈরি করুন।"
                       :action="route('listings.create')" action-label="উপহার দিন" />
      @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          @foreach ($featured as $listing)
            <x-gift-card :listing="$listing" />
          @endforeach
        </div>
      @endif
    </section>

    {{-- ৪. সেফ হাব --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <x-section-heading title="সেফ হাব" subtitle="নিরাপদ ও যাচাইকৃত হস্তান্তর কেন্দ্র (Safe Hubs)"
                        :link="route('hubs.index')" link-label="সব হাব দেখুন" />
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
        @forelse ($nearbyHubs as $i => $hub)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col justify-between gap-4 h-full">
            <div class="space-y-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-sm">
                  <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shield_person</span>
                  <span>যাচাইকৃত হাব</span>
                </span>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ number_format(1.2 + $i * 2.6, 1) }} km দূরে</span>
              </div>
              <h3 class="font-headline text-title-md text-on-surface">
                <a href="{{ route('hubs.show', $hub) }}" class="hover:text-primary">{{ $hub->name_bn }}</a>
              </h3>
              <p class="font-body text-body-sm text-on-surface-variant">
                {{ $hub->address_landmark_bn ?? 'প্রধান সড়ক সংলগ্ন' }}, {{ $hub->district->name_bn ?? 'ঢাকা' }} • স্বেচ্ছাসেবী মধ্যস্থতাকারী (Mediator) উপস্থিত
              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-outline-variant font-body text-body-sm text-on-surface-variant tabular-nums">
              <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-primary">schedule</span>
                <span>{{ $hub->operating_hours ?? 'সকাল ৯টা – বিকাল ৫টা' }}</span>
              </span>
              <span class="inline-flex items-center gap-1 text-primary font-medium">
                <span class="material-symbols-outlined">check_circle</span>
                <span>খোলা আছে</span>
              </span>
            </div>
          </article>
        @empty
          <x-empty-state icon="location_off" title="কোনো হাব এখনো যোগ হয়নি" body="প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।" />
        @endforelse
      </div>
    </section>

    {{-- ৫. কিভাবে কাজ করে --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <div class="space-y-1">
        <h2 class="font-headline text-headline-md text-on-surface">কিভাবে কাজ করে</h2>
        <p class="font-bilingual text-bilingual-hint text-on-surface-variant">তিনটি সহজ ধাপে মর্যাদাপূর্ণ হস্তান্তর</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
        @foreach ([
          ['উপহার বা প্রয়োজন প্রকাশ করুন', 'মাত্র ৬০ সেকেন্ডে আপনার অব্যবহৃত জিনিসের ছবি ও তথ্য যোগ করুন অথবা সম্মানের সাথে প্রয়োজনীয় জিনিসের উইশ লিখুন।'],
          ['প্রতিবেশীর সাথে সমন্বয় করুন', 'ব্যক্তিগত ফোন নম্বর গোপন রেখেই নিরাপদ ইন-অ্যাপ চ্যাটের মাধ্যমে উপযুক্ত সময় ও সেফ হাব নির্ধারণ করুন।'],
          ['সেফ হাবে নিরাপদ হস্তান্তর', 'স্বেচ্ছাসেবী মধ্যস্থতাকারীর উপস্থিতিতে ৬-সংখ্যার পিন যাচাইয়ের মাধ্যমে নিশ্চিন্তে উপহার হস্তান্তর সম্পন্ন করুন।'],
        ] as $i => $step)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3 h-full">
            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-lg tabular-nums">{{ $i + 1 }}</div>
            <h3 class="font-headline text-title-md text-on-surface">{{ $step[0] }}</h3>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $step[1] }}</p>
          </div>
        @endforeach
      </div>
    </section>

    {{-- ৬. প্রভাব কাউন্টার --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-primary text-on-primary rounded-xl p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h2 class="font-headline text-headline-md text-on-primary">আমাদের সম্মিলিত প্রভাব</h2>
          <span class="bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">লাইভ</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          @foreach ([
            [number_format($stats['gifts']), 'উপহার হস্তান্তর'],
            [number_format($stats['members']), 'প্রতিবেশী উপকৃত'],
            [$stats['hubs'], 'সেফ হাব'],
          ] as $stat)
            <div class="bg-primary-container rounded-xl p-5 space-y-1">
              <div class="font-display text-display-lg-mobile text-on-primary tabular-nums">{{ $stat[0] }}</div>
              <div class="font-body text-body-md text-on-primary-container">{{ $stat[1] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    {{-- ৭. সাম্প্রতিক কৃতজ্ঞতা --}}
    @if ($stories->isNotEmpty())
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-section-heading title="কৃতজ্ঞতার দেয়াল" subtitle="Gratitude wall" :link="route('stories.index')" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach ($stories as $story)
            <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
              <span class="material-symbols-outlined text-primary">format_quote</span>
              <p class="font-body text-body-sm text-on-surface-variant line-clamp-4">{{ \Illuminate\Support\Str::limit($story->body, 160) }}</p>
              <p class="font-label text-label-md text-on-surface">{{ $story->displayAuthor() }}</p>
            </article>
          @endforeach
        </div>
      </section>
    @endif
  </div>
@endsection
