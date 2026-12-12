@if ($paginator->hasPages())
  <nav role="navigation" aria-label="{{ __t('পৃষ্ঠা নেভিগেশন') }}" class="flex flex-wrap items-center justify-between gap-3 pt-4">
    <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
      {{ __t('দেখানো হচ্ছে') }} {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}{{ __t('মোট') }} {{ $paginator->total() }} {{ __t('টি') }}
    </p>
    <div class="flex items-center gap-1.5">
      @if ($paginator->onFirstPage())
        <span class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant text-on-surface-variant/50 font-label text-label-md cursor-not-allowed">
          <span class="material-symbols-outlined text-[18px]">chevron_left</span> {{ __t('পূর্ববর্তী') }}
        </span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">chevron_left</span> {{ __t('পূর্ববর্তী') }}
        </a>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <span class="px-3 py-2 font-label text-label-md text-on-surface-variant">{{ $element }}</span>
        @endif
        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <span aria-current="page" class="px-3.5 py-2 rounded-lg bg-primary text-on-primary font-label text-label-md tabular-nums">{{ $page }}</span>
            @else
              <a href="{{ $url }}" class="px-3.5 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label text-label-md tabular-nums">{{ $page }}</a>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label text-label-md">
          {{ __t('পরবর্তী') }} <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </a>
      @else
        <span class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant text-on-surface-variant/50 font-label text-label-md cursor-not-allowed">
          {{ __t('পরবর্তী') }} <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </span>
      @endif
    </div>
  </nav>
@endif
