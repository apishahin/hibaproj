@props(['title', 'subtitle' => null, 'link' => null, 'linkLabel' => 'সব দেখুন'])
<div class="flex items-center justify-between gap-4">
  <div>
    <h2 class="font-headline text-headline-md text-on-surface">{{ $title }}</h2>
    @if ($subtitle)<p class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ $subtitle }}</p>@endif
  </div>
  @if ($link)
    <a href="{{ $link }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-hover font-label text-label-lg rounded-lg px-2 py-1">
      <span>{{ \App\Support\Locale::text($linkLabel) }}</span><span class="material-symbols-outlined">arrow_forward</span>
    </a>
  @endif
</div>
