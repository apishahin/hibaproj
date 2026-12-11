@extends('layouts.public')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">উপহারের ক্যাটালগ ও অনুসন্ধান</h1>
      <p class="font-body text-body-md text-on-surface-variant">আপনার এলাকার কাছাকাছি যাচাইকৃত উপহার খুঁজুন</p>
    </div>

    <form method="GET" action="{{ route('listings.explore') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 sm:p-6 space-y-5">
      <div class="flex flex-col sm:flex-row gap-2.5">
        <div class="flex-1 space-y-1.5">
          <label for="q" class="block font-label text-label-md text-on-surface">কী খুঁজছেন? (Search gifts)</label>
          <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="যেমন: কম্বল, সাইকেল, বই"
                 class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        </div>
        <div class="sm:pt-6">
          <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">search</span><span>{{ __t('খুঁজুন') }}</span>
          </button>
        </div>
      </div>

      <div class="space-y-2">
        <span class="block font-label text-label-md text-on-surface">বিভাগ নির্বাচন করুন</span>
        <div class="flex flex-wrap gap-2">
          <a href="{{ route('listings.explore', array_filter($filters, fn ($v, $k) => $k !== 'category' && $v !== null, ARRAY_FILTER_USE_BOTH)) }}"
             class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md border {{ empty($filters['category']) ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[16px]">apps</span> সব
          </a>
          @foreach ($categories as $category)
            <a href="{{ route('listings.explore', array_merge($filters, ['category' => $category->slug])) }}"
               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md border {{ ($filters['category'] ?? null) === $category->slug ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container' }}">
              <span class="material-symbols-outlined text-[16px]">{{ $category->icon }}</span> {{ app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn }}
            </a>
          @endforeach
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="space-y-1.5">
          <label for="district" class="block font-label text-label-md text-on-surface">{{ __t('জেলা') }}</label>
          <select id="district" name="district" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
            <option value="">{{ __t('সব জেলা') }}</option>
            @foreach ($districts as $district)
              <option value="{{ $district->id }}" @selected((string) ($filters['district'] ?? '') === (string) $district->id)>{{ app()->getLocale() === 'en' && $district->name_en ? $district->name_en : $district->name_bn }}</option>
            @endforeach
          </select>
        </div>
        <div class="space-y-1.5">
          <label for="condition" class="block font-label text-label-md text-on-surface">{{ __t('অবস্থা') }}</label>
          <select id="condition" name="condition" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
            <option value="">{{ __t('যেকোনো অবস্থা') }}</option>
            @foreach (\App\Models\Listing::CONDITIONS as $key => $label)
              <option value="{{ $key }}" @selected(($filters['condition'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="space-y-1.5">
          <label for="sort" class="block font-label text-label-md text-on-surface">{{ __t('সাজান') }}</label>
          <select id="sort" name="sort" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
            <option value="recent" @selected(($filters['sort'] ?? 'recent') === 'recent')>{{ __t('সাম্প্রতিক') }}</option>
            <option value="popular" @selected(($filters['sort'] ?? '') === 'popular')>{{ __t('জনপ্রিয়') }}</option>
            <option value="nearby" @selected(($filters['sort'] ?? '') === 'nearby')>{{ __t('এলাকা অনুযায়ী') }}</option>
          </select>
        </div>
      </div>

      <div class="flex items-center justify-between gap-3 pt-1">
        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">মোট <strong class="text-on-surface">{{ $listings->total() }}</strong> টি উপহার পাওয়া গেছে</p>
        <div class="flex gap-2">
          <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary font-label text-label-md px-2 py-1">
            <span class="material-symbols-outlined text-[18px]">restart_alt</span> ফিল্টার মুছুন
          </a>
          <button type="submit" class="inline-flex items-center gap-1 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-3 py-1.5 font-label text-label-md">
            প্রয়োগ করুন
          </button>
        </div>
      </div>
    </form>

    @if ($listings->isEmpty())
      <x-empty-state icon="search_off" title="কোনো উপহার পাওয়া যায়নি"
                     body="ফিল্টার পরিবর্তন করে আবার খুঁজুন, অথবা নতুন একটি উপহার যোগ করুন।"
                     :action="route('listings.create')" action-label="উপহার দিন" />
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        @foreach ($listings as $listing)
          <x-gift-card :listing="$listing" />
        @endforeach
      </div>
      <div>{{ $listings->links() }}</div>
    @endif
  </div>
@endsection
