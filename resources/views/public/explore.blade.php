@extends('layouts.public')

@section('content')
@php
  $f = $filters ?? [];
  $activeCount = collect(['q', 'category', 'district', 'condition', 'handover', 'within', 'sort'])
      ->filter(fn ($k) => filled($f[$k] ?? null) && ! in_array($f[$k], ['recent'], true))->count();
  $chip = 'inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 font-label text-label-md transition-colors';
  $chipOn = 'bg-primary text-on-primary border-primary';
  $chipOff = 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container';
@endphp

<div class="shell py-5 sm:py-8 space-y-5">

  {{-- শিরোনাম --}}
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div class="space-y-1 min-w-0">
      <nav class="flex items-center gap-1 font-body text-bilingual-hint text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
        <a href="{{ route('home') }}" class="hover:text-primary">{{ __t('হোম') }}</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface">{{ __t('উপহার খুঁজুন') }}</span>
      </nav>
      <h1 class="font-headline text-headline-md sm:text-headline-lg text-on-surface font-bold tracking-tight">{{ __t('উপহার খুঁজুন') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ \App\Support\Locale::number($listings->total()) }}{{ __t('টি যাচাইকৃত বিনামূল্যের উপহার') }}
        @if (! empty($f['q'])) · {{ __t('এর ফলাফল') }} “{{ $f['q'] }}” @endif
      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="{{ route('map', array_filter(['q' => $f['q'] ?? null, 'category' => $f['category'] ?? null, 'district' => $f['district'] ?? null])) }}"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-lg hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px] text-primary">map</span> {{ __t('ম্যাপে দেখুন') }}
      </a>
      <a href="{{ route('listings.create') }}"
         class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2.5 font-label text-label-lg hover:bg-primary-hover">
        <span class="material-symbols-outlined text-[18px]">add_circle</span> {{ __t('উপহার দিন') }}
      </a>
    </div>
  </div>

  @if ($showWishes ?? false)
    @include('public.home-sections.wishes')
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-[17rem_1fr] gap-5 items-start">

    {{-- ============ বাঁয়ের ফিল্টার প্যানেল ============ --}}
    <aside class="lg:sticky lg:top-20 space-y-3" x-data="{ open: false }">
      @include('partials.ads-slot', ['slot' => 'sidebar'])

      {{-- মোবাইলে ফিল্টার বন্ধ/খোলা — ডেস্কটপে সবসময় খোলা --}}
      <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'"
              class="lg:hidden w-full inline-flex items-center justify-between gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-3 shadow-sm">
        <span class="inline-flex items-center gap-2 font-label text-label-lg text-on-surface">
          <span class="material-symbols-outlined text-[18px] text-primary">tune</span> {{ __t("ফিল্টার") }}
          @if ($activeCount > 0)
            <span class="rounded-full bg-primary text-on-primary px-1.5 py-0.5 font-label text-[10px]">{{ \App\Support\Locale::number($activeCount) }}</span>
          @endif
        </span>
        <span class="material-symbols-outlined text-on-surface-variant text-[20px]" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
      </button>

      <form method="GET" action="{{ route('listings.explore') }}" id="explore-filters"
            :class="open ? 'block' : 'hidden lg:block'"
            class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest shadow-sm overflow-hidden">

        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-outline-variant/60 bg-surface-container-low/60">
          <span class="inline-flex items-center gap-1.5 font-label text-label-lg text-on-surface">
            <span class="material-symbols-outlined text-[18px] text-primary">tune</span> {{ __t("ফিল্টার") }}
            @if ($activeCount > 0)
              <span class="rounded-full bg-primary text-on-primary px-1.5 py-0.5 font-label text-[10px]">{{ \App\Support\Locale::number($activeCount) }}</span>
            @endif
          </span>
          @if ($activeCount > 0)
            <a href="{{ route('listings.explore') }}" class="font-label text-label-sm text-on-surface-variant hover:text-primary">{{ __t('সব মুছুন') }}</a>
          @endif
        </div>

        <div class="p-4 space-y-4">
          {{-- খোঁজা --}}
          <div class="space-y-1.5">
            <label for="q" class="block font-label text-label-md text-on-surface">{{ __t('কী খুঁজছেন?') }}</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
              <input id="q" name="q" value="{{ $f['q'] ?? '' }}" placeholder="{{ __t('কম্বল, বই, সাইকেল…') }}"
                     class="w-full rounded-lg border border-outline-variant bg-surface pl-8 pr-2.5 py-2 font-body text-body-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25">
            </div>
          </div>

          {{-- বিভাগ --}}
          <div class="space-y-1.5">
            <span class="block font-label text-label-md text-on-surface">{{ __t('বিভাগ') }}</span>
            <div class="flex flex-wrap gap-1.5 max-h-44 overflow-y-auto pr-0.5">
              <a href="{{ route('listings.explore', array_filter(array_merge(request()->except(['category', 'page']), []))) }}"
                 class="{{ $chip }} {{ empty($f['category']) ? $chipOn : $chipOff }}">{{ __t('সব') }}</a>
              @foreach ($categories as $category)
                @php $on = ($f['category'] ?? null) === $category->slug; @endphp
                <a href="{{ route('listings.explore', array_filter(array_merge(request()->except(['category', 'page']), ['category' => $category->slug]))) }}"
                   class="{{ $chip }} {{ $on ? $chipOn : $chipOff }}">
                  <span class="material-symbols-outlined text-[15px]">{{ $category->icon }}</span>
                  {{ app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn }}
                </a>
              @endforeach
            </div>
          </div>

          {{-- এলাকা --}}
          <div class="space-y-1.5">
            <label for="district" class="block font-label text-label-md text-on-surface">{{ __t('এলাকা') }}</label>
            <select id="district" name="district"
                    class="w-full rounded-lg border border-outline-variant bg-surface px-2.5 py-2 font-body text-body-sm focus:border-primary focus:outline-none">
              <option value="">{{ __t('সব জেলা') }}</option>
              @foreach ($districts as $district)
                <option value="{{ $district->id }}" @selected((string) ($f['district'] ?? '') === (string) $district->id)>
                  {{ app()->getLocale() === 'en' && $district->name_en ? $district->name_en : $district->name_bn }}
                </option>
              @endforeach
            </select>
          </div>

          {{-- অবস্থা --}}
          <div class="space-y-1.5">
            <span class="block font-label text-label-md text-on-surface">{{ __t('অবস্থা') }}</span>
            <div class="space-y-1">
              <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30 has-[:checked]:text-on-primary-fixed">
                <input type="radio" name="condition" value="" @checked(empty($f['condition'])) class="w-3.5 h-3.5 accent-[var(--color-primary)]"> {{ __t('যেকোনো অবস্থা') }}
              </label>
              @foreach (\App\Support\GiftListingForm::conditionOptions() as $key => $option) @if($option['enabled'])
                <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30 has-[:checked]:text-on-primary-fixed">
                  <input type="radio" name="condition" value="{{ $key }}" @checked(($f['condition'] ?? '') === $key) class="w-3.5 h-3.5 accent-[var(--color-primary)]"> {{ $option['label'] }}
                </label>
              @endif @endforeach
            </div>
          </div>

          {{-- হস্তান্তরের উপায় --}}
          <div class="space-y-1.5">
            <span class="block font-label text-label-md text-on-surface">{{ __t('হস্তান্তর') }}</span>
            <div class="space-y-1">
              @foreach (\App\Support\GiftListingForm::enabledHandoverOptions() as $key => $option)
                <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30">
                  <input type="radio" name="handover" value="{{ $key }}" @checked(($f['handover'] ?? '') === $key) class="w-3.5 h-3.5 accent-[var(--color-primary)]"> {{ $option['label'] }}
                </label>
              @endforeach
              <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30">
                <input type="radio" name="handover" value="" @checked(empty($f['handover'])) class="w-3.5 h-3.5 accent-[var(--color-primary)]"> {{ __t('যেকোনো উপায়') }}
              </label>
            </div>
          </div>

          <div x-data="hibaCoords()" x-init="fill($el)">
            <input type="hidden" name="lat" data-coord="lat">
            <input type="hidden" name="lng" data-coord="lng">
          </div>

          {{-- v17 — আমার কাছের উপহার: অবস্থান আগে থেকেই অনুমতি দেওয়া থাকলে দূরত্ব নিজেই আসে --}}
          @if (setting_bool('geo.distance_enabled', true))
            <div class="space-y-1.5 rounded-xl border border-outline-variant/70 bg-surface-container-low/50 p-2.5">
              <span class="block font-label text-label-md text-on-surface inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-primary">near_me</span> {{ __t('আমার কাছের উপহার') }}
              </span>
              @if (session('geo_latlng.lat'))
                <p class="font-body text-[11px] text-on-surface-variant">{{ __t('এলাকার আনুমানিক অবস্থান ধরে দূরত্ব (কিমি) দেখানো হচ্ছে; চাইলে এলাকা বা GPS বদলাতে পারেন।') }}</p>
              @else
                <p class="font-body text-[11px] text-on-surface-variant">{{ __t('দূরত্ব দেখতে এলাকা বেছে নিন; GPS চাইলে আপনার স্পষ্ট অনুমতি নেওয়া হবে।') }}</p>
              @endif
              <button type="button" data-open-location-picker class="inline-flex min-h-10 w-full items-center justify-center gap-1.5 rounded-lg border border-outline-variant bg-surface px-3 py-2 font-label text-label-sm text-on-surface hover:bg-surface-container">
                <span class="material-symbols-outlined text-[17px]">my_location</span>{{ __t('এলাকা বেছে নিন / GPS') }}
              </button>
              <div class="flex flex-wrap gap-1">
                @foreach (array_filter(array_map('trim', explode(',', (string) setting('geo.distance_radius_options', '5,10,25,50')))) as $km)
                  <label class="cursor-pointer">
                    <input type="radio" name="within" value="{{ (int) $km }}" class="peer sr-only"
                           @checked((string) ($f['within'] ?? '') === (string) (int) $km)>
                    <span class="inline-flex rounded-full border border-outline-variant px-2.5 py-1 font-label text-label-sm peer-checked:bg-primary peer-checked:text-on-primary peer-checked:border-primary">{{ (int) $km }} {{ __t('কিমি') }}</span>
                  </label>
                @endforeach
                <label class="cursor-pointer">
                  <input type="radio" name="within" value="" class="peer sr-only" @checked(empty($f['within']))>
                  <span class="inline-flex rounded-full border border-outline-variant px-2.5 py-1 font-label text-label-sm peer-checked:bg-surface-container peer-checked:border-on-surface-variant">{{ __t('সব') }}</span>
                </label>
              </div>
            </div>
          @endif

          <div class="flex gap-2 pt-1">
            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary text-on-primary px-3 py-2 font-label text-label-lg hover:bg-primary-hover">
              <span class="material-symbols-outlined text-[16px]">filter_alt</span> {{ __t('প্রয়োগ') }}
            </button>
            <a href="{{ route('listings.explore') }}" title="{{ __t('রিসেট') }}"
               class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-3 py-2 text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[16px]">restart_alt</span>
            </a>
          </div>
        </div>
      </form>

      {{-- ছোট সহায়তা কার্ড --}}
      <div class="hidden lg:block rounded-2xl border border-outline-variant/60 bg-surface-container-low p-4 space-y-1.5">
        <p class="font-label text-label-lg text-on-surface inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[18px] text-primary">verified_user</span> {{ __t('নিরাপদ হস্তান্তর') }}
        </p>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('প্রতিটি উপহার যাচাইকৃত সেফ হাবে ৬-সংখ্যার PIN-এ হস্তান্তর হয় — কোনো টাকা লাগে না।') }}</p>
        <a href="{{ route('pages.how') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline">{{ __t('নিয়ম দেখুন →') }}</a>
      </div>
    </aside>

    {{-- ============ ফলাফল ============ --}}
    <section class="min-w-0 space-y-4">

      {{-- টুলবার: সাজানো + সক্রিয় চিপ --}}
      <div class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest px-3 py-2.5 space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <p class="font-body text-body-sm text-on-surface-variant">
            <strong class="text-on-surface tabular-nums">{{ \App\Support\Locale::number($listings->total()) }}</strong>{{ __t('টি উপহার') }}
            <span class="hidden sm:inline">{{ __t('· পৃষ্ঠা') }} {{ \App\Support\Locale::number($listings->currentPage()) }}/{{ \App\Support\Locale::number($listings->lastPage()) }}</span>
          </p>
          <div class="flex items-center gap-2">
            <span class="font-label text-label-sm text-on-surface-variant hidden sm:inline">{{ __t('সাজান') }}</span>
            <form method="GET" action="{{ route('listings.explore') }}" id="explore-sort">
              @foreach (request()->except(['sort', 'page']) as $k => $v)
                @if (is_string($v) && $v !== '')<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
              @endforeach
              <select name="sort" onchange="this.form.submit()"
                      class="rounded-lg border border-outline-variant bg-surface px-2.5 py-1.5 font-label text-label-sm focus:border-primary focus:outline-none">
                <option value="recent" @selected(($f['sort'] ?? 'recent') === 'recent')>{{ __t('সাম্প্রতিক') }}</option>
                <option value="popular" @selected(($f['sort'] ?? '') === 'popular')>{{ __t('জনপ্রিয়') }}</option>
                <option value="thanks" @selected(($f['sort'] ?? '') === 'thanks')>{{ __t('সবচেয়ে বেশি দোয়া') }}</option>
                <option value="distance" @selected(($f['sort'] ?? '') === 'distance')>{{ __t('আমার সবচেয়ে কাছে') }}</option>
                <option value="nearby" @selected(($f['sort'] ?? '') === 'nearby')>{{ __t('এলাকা অনুযায়ী') }}</option>
              </select>
            </form>
          </div>
        </div>

        @if ($activeCount > 0)
          <div class="flex flex-wrap items-center gap-1.5">
            @if (! empty($f['q']))
              <a href="{{ route('listings.explore', array_filter(request()->except(['q', 'page']))) }}"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                “{{ $f['q'] }}” <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            @endif
            @if (! empty($f['category']))
              <a href="{{ route('listings.explore', array_filter(request()->except(['category', 'page']))) }}"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                {{ place($categories->firstWhere('slug', $f['category']), $f['category']) }}
                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            @endif
            @if (! empty($f['district']))
              <a href="{{ route('listings.explore', array_filter(request()->except(['district', 'page']))) }}"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                {{ place($districts->firstWhere('id', (int) $f['district']), __t('এলাকা')) }}
                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            @endif
            @if (! empty($f['condition']))
              <a href="{{ route('listings.explore', array_filter(request()->except(['condition', 'page']))) }}"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                {{ \App\Support\GiftListingForm::conditionOptions()[$f['condition']]['label'] ?? $f['condition'] }}
                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            @endif
            @if (! empty($f['handover']))
              <a href="{{ route('listings.explore', array_filter(request()->except(['handover', 'page']))) }}"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                {{ \App\Support\GiftListingForm::handoverOptions()[$f['handover']]['label'] ?? $f['handover'] }}
                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            @endif
          </div>
        @endif
      </div>

      @if ($listings->isEmpty())
        <div class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest p-8 flex flex-col items-center text-center gap-2">
          <span class="material-symbols-outlined text-[44px] text-outline">search_off</span>
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('কোনো উপহার পাওয়া যায়নি') }}</h2>
          <p class="font-body text-body-sm text-on-surface-variant max-w-md">{{ __t('ফিল্টার একটু শিথিল করে দেখুন — অথবা নিজেই একটি উপহার যোগ করে প্রতিবেশীর কাজে লাগুন।') }}</p>
          <div class="flex flex-wrap justify-center gap-2 pt-1">
            <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-surface-container px-4 py-2 font-label text-label-lg text-on-surface">
              <span class="material-symbols-outlined text-[18px]">restart_alt</span> {{ __t('ফিল্টার মুছুন') }}
            </a>
            <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]">add_circle</span> {{ __t('উপহার দিন') }}
            </a>
          </div>
        </div>
      @else
        @php $adEvery = max(0, (int) setting('ad.grid_every', 6)); @endphp
        <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4 items-stretch">
          @foreach ($listings as $listing)
            <x-gift-card :listing="$listing" />

            {{-- v16 — গ্রিডের মাঝে অ্যাডমিন-নির্ধারিত বিজ্ঞাপন স্লট --}}
            @if ($adEvery > 0 && $loop->iteration % $adEvery === 0 && ! $loop->last)
              <div class="col-span-2 sm:col-span-2 xl:col-span-3">
                @include('partials.ads-slot', ['slot' => 'infeed'])
              </div>
            @endif
          @endforeach
        </div>

        <div class="pt-2">{{ $listings->links() }}</div>
      @endif
    </section>
  </div>
</div>

@once
<script>
  // লোকেশনের কোঅর্ডিনেট ফিল্টার ফর্মে বসিয়ে দিই (থাকলে)
  function hibaCoords() {
    return {
      fill(el) {
        const raw = sessionStorage.getItem('hiba_latlng') || localStorage.getItem('hiba_latlng');
        if (!raw) return;
        try {
          const p = JSON.parse(raw);
          el.querySelectorAll('[data-coord]').forEach(i => i.value = p[i.dataset.coord] || '');
        } catch (e) {}
      }
    }
  }
</script>
@endonce
@endsection
