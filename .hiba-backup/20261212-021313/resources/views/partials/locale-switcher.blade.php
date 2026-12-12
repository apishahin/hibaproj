@php($ctx = $context ?? 'public')
@if (\App\Support\Locale::switcherVisible($ctx))
  <div class="inline-flex items-center gap-1 rounded-full border border-outline-variant bg-surface-container-lowest p-0.5 font-label text-label-sm">
    <span class="material-symbols-outlined text-[16px] px-1.5 text-on-surface-variant" aria-hidden="true">translate</span>
    @foreach (\App\Support\Locale::available() as $code)
      <a href="{{ locale_switch_url($code) }}" data-locale-switch hreflang="{{ $code }}" rel="alternate"
         title="{{ \App\Support\Locale::SUPPORTED[$code]['native'] ?? $code }}"
         class="px-2.5 py-1 rounded-full {{ app()->getLocale() === $code ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
        {{ \App\Support\Locale::SUPPORTED[$code]['short'] ?? strtoupper($code) }}
      </a>
    @endforeach
  </div>
@endif
