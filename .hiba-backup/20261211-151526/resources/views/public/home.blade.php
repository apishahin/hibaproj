@extends('layouts.public')

@section('content')
  @php
    // অ্যাডমিন-নিয়ন্ত্রিত হোম সেকশন: কোনটি দেখাবে, কোন ক্রমে
    $sections = collect(settings('home.sections') ?? [])
        ->filter(fn ($s) => ($s['visible'] ?? true) && isset($s['key']))
        ->sortBy('order')
        ->pluck('key')
        ->all();
    if ($sections === []) {
        $sections = ['hero', 'campaign', 'featured', 'hubs', 'how', 'impact', 'stories'];
    }
    $extraPages = $cmsPages ?? collect();
  @endphp
  <div class="space-y-12 py-8 lg:py-12">
    @foreach ($sections as $section)
      @switch($section)
        @case('hero')      @include('public.home-sections.hero') @break
        @case('campaign')  @include('public.home-sections.campaign') @break
        @case('featured')  @include('public.home-sections.featured') @break
        @case('hubs')      @include('public.home-sections.hubs') @break
        @case('how')       @include('public.home-sections.how') @break
        @case('impact')    @include('public.home-sections.impact') @break
        @case('stories')   @include('public.home-sections.stories') @break
        @case('categories')@include('public.home-sections.categories') @break
        @case('ad')        @include('partials.ad-slot') @break
        @case('cta')       @include('public.home-sections.cta') @break
        @case('pages')
          @if ($extraPages->isNotEmpty())
            @include('public.home-sections.pages')
          @endif
          @break
      @endswitch
    @endforeach
  </div>
@endsection
