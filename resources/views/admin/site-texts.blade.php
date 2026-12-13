@extends('layouts.admin')

@section('title', __t('সাইটের লেখা'))

@php
  $back = http_build_query(array_filter(['q' => $q, 'only' => $only !== 'all' ? $only : null, 'page' => $page > 1 ? $page : null]));
@endphp

@section('content')
<div class="space-y-4">

  {{-- শিরোনাম --}}
  <div class="flex flex-wrap items-start justify-between gap-3">
    <div>
      <h1 class="font-headline text-headline-md text-on-surface">{{ __t('সাইটের লেখা') }}</h1>
      <p class="font-body text-body-md text-on-surface-variant mt-1 max-w-2xl">
        {{ __t('সাইটে যেসব লেখা দেখা যায়, সেগুলো এখান থেকে নিজের মতো বদলে দিতে পারেন। ডান পাশের ঘরে যা লিখবেন সেটাই সাইটে দেখাবে — খালি রাখলে আগের লেখাই থেকে যাবে।') }}
      </p>
    </div>
    <div class="flex items-center gap-2">
      <span class="rounded-full bg-surface-container px-3 py-1 font-label text-label-md text-on-surface-variant">
        {{ __t('মোট লেখা') }}: {{ \App\Support\Locale::number($total) }}
      </span>
      <span class="rounded-full bg-primary-fixed px-3 py-1 font-label text-label-md text-on-primary-fixed">
        {{ __t('বদলানো') }}: {{ \App\Support\Locale::number($changed) }}
      </span>
    </div>
  </div>

  {{-- সার্চ ও ফিল্টার --}}
  <form method="GET" action="{{ url('/admin/site-texts') }}" class="rounded-2xl border border-outline-variant/60 bg-surface-container-lowest p-3 sm:p-4">
    <div class="flex flex-col sm:flex-row gap-2">
      <label class="flex-1 min-w-0">
        <span class="sr-only">{{ __t('লেখা খুঁজুন') }}</span>
        <input type="search" name="q" value="{{ $q }}" placeholder="{{ __t('লেখা খুঁজুন — যেমন: কম্বল, অনুরোধ, সেফ হাব') }}"
               class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface">
      </label>
      <select name="only" class="rounded-xl border border-outline-variant bg-surface px-3 py-2 font-label text-label-lg text-on-surface">
        <option value="all" @selected($only === 'all')>{{ __t('সব লেখা') }}</option>
        <option value="changed" @selected($only === 'changed')>{{ __t('শুধু বদলানো') }}</option>
        <option value="unchanged" @selected($only === 'unchanged')>{{ __t('শুধু আগের মতো') }}</option>
      </select>
      <button type="submit" class="rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-lg">{{ __t('খুঁজুন') }}</button>
      @if ($q !== '' || $only !== 'all')
        <a href="{{ url('/admin/site-texts') }}" class="rounded-xl border border-outline-variant px-4 py-2 font-label text-label-lg text-on-surface-variant">{{ __t('রিসেট') }}</a>
      @endif
    </div>
    <p class="mt-2 font-body text-body-sm text-on-surface-variant">
      @if ($changed > 0)
        <a href="{{ url('/admin/site-texts?only=changed') }}" class="inline-flex items-center gap-1 rounded-full bg-primary-fixed px-2 py-0.5 text-on-primary-fixed hover:underline">
          <span class="material-symbols-outlined text-[14px]">edit_note</span>
          {{ __t('শুধু বদলানো') }} ({{ \App\Support\Locale::number($changed) }})
        </a>
      @endif
      {{ __t('এই তালিকায় পাওয়া গেছে') }}: <b>{{ \App\Support\Locale::number($matched) }}</b>
      @if ($q !== '') <span class="mx-1">·</span> “{{ $q }}” @endif
    </p>
  </form>

  {{-- সেভ --}}
  <form method="POST" action="{{ route('admin.site-texts.update') }}" class="space-y-3">
    @csrf
    <input type="hidden" name="back" value="{{ $back }}">

    <div class="rounded-2xl border border-outline-variant/60 bg-surface-container-lowest overflow-hidden">
      <div class="hidden md:grid grid-cols-[1fr_1fr_auto] gap-3 px-4 py-2 bg-surface-container font-label text-label-sm text-on-surface-variant uppercase tracking-wide">
        <span>{{ __t('এখন সাইটে যা আছে') }}</span>
        <span>{{ __t('আপনি যা লিখতে চান') }}</span>
        <span></span>
      </div>

      @forelse ($rows as $row)
        @php
          $key = $row['key'];
          $own = $overrides[$key] ?? '';
        @endphp
        <div class="grid md:grid-cols-[1fr_1fr_auto] gap-2 md:gap-3 px-3 sm:px-4 py-3 border-t border-outline-variant/40 {{ $own !== '' ? 'bg-primary-fixed/25' : '' }}">
          <div class="min-w-0">
            <p class="font-body text-body-md text-on-surface break-words">{{ $key }}</p>
            <p class="font-label text-label-sm text-on-surface-variant mt-0.5 truncate" title="{{ $row['file'] }}">
              {{ $row['file'] }}@if ($row['hits'] > 1) · {{ \App\Support\Locale::number($row['hits']) }}× @endif
            </p>
          </div>
          <div class="min-w-0">
            <label class="sr-only">{{ __t('নতুন লেখা') }}</label>
            <textarea name="texts[{{ $key }}]" rows="2" maxlength="2000"
                      placeholder="{{ __t('খালি = আগের লেখাই থাকবে') }}"
                      class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface">{{ $own }}</textarea>
          </div>
          <div class="flex md:items-start">
            @if ($own !== '')
              <button type="submit" form="reset-{{ $loop->index }}" data-reset
                      class="inline-flex items-center gap-1 rounded-full bg-primary text-on-primary px-2 py-1 font-label text-label-sm"
                      title="{{ __t('আগের লেখা ফিরিয়ে আনুন') }}">
                <span class="material-symbols-outlined text-[14px]">undo</span>{{ __t('বদলানো') }}
              </button>
            @endif
          </div>
        </div>
      @empty
        <p class="px-4 py-8 text-center font-body text-body-md text-on-surface-variant">{{ __t('এই খোঁজে কোনো লেখা পাওয়া যায়নি।') }}</p>
      @endforelse
    </div>

    @if ($rows !== [])
      <div class="sticky bottom-16 lg:bottom-4 z-10 flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-outline-variant/60 bg-surface-container-lowest/95 backdrop-blur px-3 py-2 shadow-sm">
        <p class="font-label text-label-md text-on-surface-variant">{{ __t('এই পাতার লেখাগুলো বদলে সেভ করুন — খালি রাখলে আগের লেখাই ফিরে আসবে।') }}</p>
        <button type="submit" data-save class="rounded-xl bg-primary text-on-primary px-5 py-2.5 font-label text-label-lg inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">save</span>{{ __t('সেভ করুন') }}
        </button>
      </div>
    @endif
  </form>

  {{-- প্রতিটি বদলানো লেখার পাশের “আগের মতো” বাটনের ফর্ম — মূল ফর্মের বাইরে, নাহলে nested form বাদ পড়ে যায় --}}
  @foreach ($rows as $row)
    @if (isset($overrides[$row['key']]))
      <form id="reset-{{ $loop->index }}" method="POST" action="{{ route('admin.site-texts.reset') }}" class="hidden">
        @csrf
        <input type="hidden" name="key" value="{{ $row['key'] }}">
      </form>
    @endif
  @endforeach

  {{-- পাতা বদল --}}
  @if ($pages > 1)
    <nav class="flex flex-wrap items-center justify-center gap-1.5">
      @for ($i = 1; $i <= $pages; $i++)
        @continue($pages > 12 && $i > 3 && $i < $pages - 2 && abs($i - $page) > 1)
        <a href="{{ url('/admin/site-texts?' . http_build_query(array_filter(['q' => $q, 'only' => $only !== 'all' ? $only : null, 'page' => $i > 1 ? $i : null]))) }}"
           class="min-w-9 text-center rounded-lg px-2.5 py-1.5 font-label text-label-lg {{ $i === $page ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">
          {{ \App\Support\Locale::number($i) }}
        </a>
      @endfor
    </nav>
  @endif

  {{-- সব লেখা ফিরিয়ে আনা --}}
  <div class="rounded-2xl border border-error/40 bg-error-container/30 p-3 sm:p-4 flex flex-wrap items-center justify-between gap-2">
    <p class="font-body text-body-md text-on-surface">
      {{ __t('সব লেখা আগের অবস্থায় ফিরিয়ে আনতে চান? বদলানো সব লেখা মুছে যাবে, সাইট আবার আগের মতো হবে।') }}
    </p>
    <button type="submit" form="purge-form" data-purge class="rounded-xl border border-error text-error px-4 py-2 font-label text-label-lg">
      {{ __t('সব আগের মতো করুন') }}
    </button>
  </div>
</div>

<form id="purge-form" method="POST" action="{{ route('admin.site-texts.purge') }}" onsubmit="return confirm(@js(__t('সব বদলানো লেখা মুছে যাবে — নিশ্চিত?')));">
  @csrf
</form>
@endsection
