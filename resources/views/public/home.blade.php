@extends('layouts.public')

@section('content')
  @php
    $sections = $homeSections ?? [];
    $layout = $homeLayout ?? 'classic';
  @endphp

  {{-- v16 — অ্যাডমিন-নির্ধারিত হিরো/কভার ছবি (থাকলে সেকশনের পেছনে হালকা ওভারলেসহ) --}}
  @php
    $heroImg = setting('home.hero_image');
    $heroUrl = $heroImg ? (str_starts_with($heroImg, 'http') ? $heroImg : url('storage/' . $heroImg)) : null;
    $heroAlpha = (float) setting('home.hero_overlay_alpha', 0.55);
  @endphp
  @if ($heroUrl)
    <div class="relative w-full">
      <div class="absolute inset-x-0 top-0 h-72 sm:h-96 bg-cover bg-center" style="background-image:url('{{ $heroUrl }}')"></div>
      <div class="absolute inset-x-0 top-0 h-72 sm:h-96 bg-gradient-to-b from-surface/40 via-surface/70 to-surface"></div>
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
