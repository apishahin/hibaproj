@extends('layouts.public')

@section('content')
  @php
    $sections = $homeSections ?? [];
    $layout = $homeLayout ?? 'classic';
  @endphp

  {{-- v16 — অ্যাডমিন-নির্ধারিত হিরো/কভার ছবি (থাকলে সেকশনের পেছনে হালকা ওভারলেসহ) --}}
  @php
    // v25.3 — এই থিমের হিরো ছবি: আপলোড করা ফাইল (path) বা এক্সটার্নাল লিংক (https://…), দুটোই চলে
    $heroImg = (string) \App\Support\HomeLayouts::setting('home.hero_image', '');
    $heroUrl = $heroImg === '' ? null : (preg_match('#^https?://#', $heroImg) ? $heroImg : url('storage/' . ltrim($heroImg, '/')));
    $heroAlpha = (float) \App\Support\HomeLayouts::setting('home.hero_overlay_alpha', 0.55);
    $heroAlpha = max(0.0, min(0.95, $heroAlpha));
  @endphp
  @if ($heroUrl)
    <div class="relative w-full" data-hero-image>
      <div class="absolute inset-x-0 top-0 h-80 sm:h-[26rem] bg-cover bg-center" style="background-image:url('{{ $heroUrl }}')"></div>
      {{-- ওভারলে — লেখা যেন পড়া যায়; অ্যাডমিন সেটিংস থেকে মাত্রা বদলানো যায় --}}
      <div class="absolute inset-x-0 top-0 h-80 sm:h-[26rem]" style="background:linear-gradient(to bottom, rgba(255,255,255,{{ max(0, $heroAlpha - 0.25) }}), rgba(255,255,255,{{ $heroAlpha }}), var(--color-surface))"></div>
    </div>
  @endif

  <div class="relative space-y-12 py-8 lg:py-12 {{ $heroUrl ? '' : '' }}" data-home-layout="{{ $layout }}">
    @foreach ($sections as $section)
      @includeIf('public.home-sections.' . $section['key'])
    @endforeach

    {{-- পুরোনো ক্লাসিক সেকশনগুলো (settings-এ থাকলে) --}}
    @if (empty($sections))
      @php
        $legacy = collect(settings('home.sections') ?? [])
            ->filter(fn ($s) => ($s['visible'] ?? true) && isset($s['key']))
            ->sortBy('order')->pluck('key')->all();
        if ($legacy === []) {
            $legacy = ['hero', 'campaign', 'featured', 'hubs', 'how', 'impact', 'stories'];
        }
      @endphp
      @foreach ($legacy as $key)
        @switch($key)
          @case('hero')      @include('public.home-sections.hero') @break
          @case('campaign')  @include('public.home-sections.campaign') @break
          @case('featured')  @include('public.home-sections.featured') @break
          @case('wishes')    @include('public.home-sections.wishes') @break
          @case('hubs')      @include('public.home-sections.hubs') @break
          @case('how')       @include('public.home-sections.how') @break
          @case('impact')    @include('public.home-sections.impact') @break
          @case('stories')   @include('public.home-sections.stories') @break
          @case('categories')@include('public.home-sections.categories') @break
          @case('cta')       @include('public.home-sections.cta') @break
        @endswitch
      @endforeach
    @endif
  </div>
@endsection
