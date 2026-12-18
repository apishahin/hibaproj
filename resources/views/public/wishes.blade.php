@extends('layouts.public')

@section('content')
@php
  $f = $filters ?? [];
  $hasFilters = collect(['q', 'urgency', 'category', 'district'])->contains(fn ($key) => filled($f[$key] ?? null));
@endphp

<div class="shell py-5 sm:py-8 space-y-5">
  <header class="flex flex-wrap items-end justify-between gap-4">
    <div class="space-y-1 min-w-0">
      <nav class="flex items-center gap-1 font-body text-bilingual-hint text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
        <a href="{{ route('home') }}" class="hover:text-primary">{{ __t('হোম') }}</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface">{{ __t('কমিউনিটি উইশলিস্ট') }}</span>
      </nav>
      <p class="font-label text-label-sm text-primary">{{ __t('প্রতিবেশীর চাওয়া') }}</p>
      <h1 class="font-headline text-headline-md sm:text-headline-lg text-on-surface">{{ __t('কমিউনিটি উইশলিস্ট') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('যে জিনিসগুলো প্রতিবেশীরা খুঁজছেন—আপনার কাছে থাকলে উপহার দিয়ে পাশে দাঁড়ান।') }}</p>
    </div>
    <a href="{{ route('wishes.create') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
      <span class="material-symbols-outlined">edit_note</span> {{ __t('চাওয়া জানান') }}
    </a>
  </header>

  <div class="rounded-2xl border border-primary/20 bg-primary-fixed/60 p-4 flex gap-3">
    <span class="material-symbols-outlined text-primary">verified_user</span>
    <p class="font-body text-body-sm text-on-primary-fixed">
      <strong>{{ __t('গোপনীয়তা') }}</strong>
      {{ __t('এই তালিকায় ফোন নম্বর বা সঠিক ঠিকানা দেখানো হয় না। চাওয়া জানানোর সময় পরিচয় গোপন রাখার অপশনও আছে; সহায়তার প্রস্তাব নিরাপদ সমন্বয়ের মাধ্যমে পাঠানো হয়।') }}
    </p>
  </div>

  <form method="GET" action="{{ route('wishes.index') }}" class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest p-3 sm:p-4 space-y-3">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-[minmax(14rem,1.5fr)_1fr_1fr_1fr_auto] gap-2">
      <label class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant">search</span>
        <input type="search" name="q" value="{{ $f['q'] ?? '' }}" maxlength="100" placeholder="{{ __t('কী প্রয়োজন? খুঁজুন…') }}"
               class="w-full rounded-xl border border-outline-variant bg-surface pl-10 pr-3 py-2.5 font-body text-body-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
      </label>
      <select name="category" aria-label="{{ __t('বিভাগ') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-sm">
        <option value="">{{ __t('সব বিভাগ') }}</option>
        @foreach ($categories as $category)
          <option value="{{ $category->slug }}" @selected(($f['category'] ?? '') === $category->slug)>{{ place($category) }}</option>
        @endforeach
      </select>
      <select name="district" aria-label="{{ __t('জেলা') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-sm">
        <option value="">{{ __t('সব জেলা') }}</option>
        @foreach ($districts as $district)
          <option value="{{ $district->id }}" @selected((string) ($f['district'] ?? '') === (string) $district->id)>{{ place($district) }}</option>
        @endforeach
      </select>
      <select name="urgency" aria-label="{{ __t('জরুরিতা') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-sm">
        <option value="">{{ __t('সব জরুরিতা') }}</option>
        @foreach (\App\Models\Wish::URGENCIES as $key => $label)
          <option value="{{ $key }}" @selected(($f['urgency'] ?? '') === $key)>{{ __t($label) }}</option>
        @endforeach
      </select>
      <select name="sort" aria-label="{{ __t('সাজানো') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-sm">
        <option value="recent" @selected(($f['sort'] ?? 'recent') === 'recent')>{{ __t('নতুন আগে') }}</option>
        <option value="urgent" @selected(($f['sort'] ?? '') === 'urgent')>{{ __t('জরুরি আগে') }}</option>
      </select>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-2">
      <p class="font-body text-body-sm text-on-surface-variant">
        <strong class="text-on-surface">{{ \App\Support\Locale::number($wishes->total()) }}</strong> {{ __t('টি সক্রিয় চাওয়া') }}
        <span class="hidden sm:inline">· {{ __t('প্রতি পাতায়') }} {{ \App\Support\Locale::number($wishes->perPage()) }} {{ __t('টি পর্যন্ত') }}</span>
      </p>
      <div class="flex gap-2">
        @if ($hasFilters)
          <a href="{{ route('wishes.index') }}" class="inline-flex items-center gap-1 rounded-xl border border-outline-variant px-3 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
            <span class="material-symbols-outlined text-[16px]">restart_alt</span> {{ __t('ফিল্টার মুছুন') }}
          </a>
        @endif
        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-primary px-4 py-2 font-label text-label-md text-on-primary hover:bg-primary-hover">
          <span class="material-symbols-outlined text-[16px]">filter_alt</span> {{ __t('খুঁজুন') }}
        </button>
      </div>
    </div>
  </form>

  @if ($wishes->isEmpty())
    <div class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-8 sm:p-12 flex flex-col items-center text-center gap-3">
      <span class="material-symbols-outlined text-[44px] text-outline">search_off</span>
      <h2 class="font-headline text-title-lg text-on-surface">{{ __t('এই খোঁজে কোনো সক্রিয় চাওয়া নেই') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('ফিল্টার বদলে দেখুন, অথবা প্রথম চাওয়াটি জানান।') }}</p>
      <div class="flex flex-wrap justify-center gap-2">
        @if ($hasFilters)
          <a href="{{ route('wishes.index') }}" class="rounded-xl border border-outline-variant px-4 py-2 font-label text-label-md">{{ __t('সব চাওয়া দেখুন') }}</a>
        @endif
        <a href="{{ route('wishes.create') }}" class="rounded-xl bg-primary px-4 py-2 font-label text-label-md text-on-primary">{{ __t('চাওয়া জানান') }}</a>
      </div>
    </div>
  @else
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
      @foreach ($wishes as $wish)
        @php
          $tone = match ($wish->urgency) { 'medical' => 'danger', 'urgent' => 'warning', default => 'neutral' };
          $icon = match ($wish->urgency) { 'medical' => 'medical_services', 'urgent' => 'bolt', default => 'favorite' };
        @endphp
        <article class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 flex flex-col gap-3 h-full">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <x-status-chip :tone="$tone" :icon="$icon">{{ $wish->urgencyLabel() }}</x-status-chip>
            @if ($wish->status === 'matched')
              <x-status-chip tone="success" icon="handshake">{{ __t('সহায়তা মিলেছে') }}</x-status-chip>
            @endif
          </div>
          <div class="space-y-1">
            @if ($wish->category)
              <span class="font-label text-label-sm text-primary">{{ place($wish->category) }}</span>
            @endif
            <h2 class="font-headline text-title-md text-on-surface leading-snug">
              <a href="{{ route('wishes.show', $wish) }}" class="hover:text-primary">{{ content_t($wish->title) }}</a>
            </h2>
          </div>
          <p class="font-body text-body-sm text-on-surface-variant line-clamp-3">{{ content_t($wish->story) }}</p>
          <div class="mt-auto pt-3 border-t border-outline-variant flex items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant">
            <span class="inline-flex items-center gap-1 min-w-0"><span class="material-symbols-outlined text-[16px] text-primary">location_on</span>{{ place($wish->district, 'ঢাকা') }}</span>
            <span class="inline-flex items-center gap-1 shrink-0"><span class="material-symbols-outlined text-[16px] text-primary">lock</span>{{ $wish->displayName() }}</span>
          </div>
          <a href="{{ route('wishes.show', $wish) }}" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary hover:bg-primary-hover text-on-primary px-4 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">volunteer_activism</span> {{ __t('সহায়তা করুন') }}
          </a>
        </article>
      @endforeach
    </div>
    <div class="pt-2">{{ $wishes->links() }}</div>
  @endif
</div>
@endsection
