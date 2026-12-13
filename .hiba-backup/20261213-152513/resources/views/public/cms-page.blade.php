@extends('layouts.public')

@section('content')
  @php
    $layout = $page->layout ?? 'page';
    $width = match ($page->theme['width'] ?? null) {
        'wide' => 'max-w-7xl',
        'narrow' => 'max-w-2xl',
        default => $layout === 'wide' ? 'max-w-7xl' : ($layout === 'landing' ? 'max-w-5xl' : 'max-w-4xl'),
    };
    $useBlocks = ! empty($page->blocks);
  @endphp

  @if ($page->heroUrl() && ! $useBlocks && ! ($page->theme['hide_hero'] ?? false))
    <div class="relative w-full h-56 sm:h-72 lg:h-80 overflow-hidden bg-surface-container">
      <img src="{{ $page->heroUrl() }}" alt="{{ $page->title_bn }}" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-t from-black/55 to-black/10"></div>
      <div class="{{ $width }} mx-auto px-4 sm:px-6 lg:px-8 absolute inset-x-0 bottom-0 pb-6">
        <h1 class="font-headline text-headline-lg text-white drop-shadow">{{ $page->title_bn }}</h1>
        @if ($page->title_en)
          <p class="font-bilingual text-bilingual-hint text-white/85">{{ $page->title_en }}</p>
        @endif
      </div>
    </div>
  @endif

  <div class="{{ $width }} mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14 space-y-6">
    <nav class="font-body text-body-sm text-on-surface-variant">
      <a href="{{ route('home') }}" class="hover:text-primary">{{ __t('হোম') }}</a> <span>/</span> <span>{{ $page->title_bn }}</span>
    </nav>

    @unless ($page->heroUrl() || $useBlocks)
      <header class="space-y-2 border-b border-outline-variant pb-5 {{ $layout === 'landing' ? 'text-center' : '' }}">
        <h1 class="font-headline text-headline-lg text-on-surface">{{ $page->title_bn }}</h1>
        @if ($page->title_en)
          <p class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ $page->title_en }}</p>
        @endif
        @if ($page->excerpt)
          <p class="font-body text-body-md text-on-surface-variant {{ $layout === 'landing' ? 'mx-auto max-w-2xl' : '' }}">{{ $page->excerpt }}</p>
        @endif
      </header>
    @endunless

    @if ($useBlocks)
      @include('public.cms-blocks')
    @else
      <article class="prose-hiba space-y-4 font-body text-body-md text-on-surface leading-relaxed {{ $layout === 'landing' ? 'text-center' : '' }}">
        {!! $page->bodyHtml() !!}
      </article>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-outline-variant">
      <p class="font-body text-body-sm text-on-surface-variant">
        @if ($page->updated_at) সর্বশেষ হালনাগাদ: {{ $page->updated_at->isoFormat('D MMM YYYY') }} @endif
      </p>
      <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> {{ __t('হোমে ফিরুন') }}
      </a>
    </div>
  </div>
@endsection
