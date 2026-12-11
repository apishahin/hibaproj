@extends('layouts.public')

@section('content')
  @php
    $sections = $homeSections ?? [];
    $layout = $homeLayout ?? 'classic';
  @endphp

  <div class="space-y-12 py-8 lg:py-12" data-home-layout="{{ $layout }}">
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
