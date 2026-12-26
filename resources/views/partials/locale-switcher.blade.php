{{--
  v22 — ভাষা বদল এখন ছোট একটি আইকন (আগের বড় “বাং/EN” বাটন দুটো সরানো হয়েছে)।
  চাপলে ছোট মেনু: বাংলা / English। লিংকে হোভার করলেই পরের ভাষার পাতাটা
  আগে থেকে এনে রাখা হয় (app.js-এর prefetch), তাই ক্লিক প্রায় সাথে সাথেই সাড়া দেয়।
--}}
@php
  $ctx = $context ?? 'public';
  $showSwitcher = \App\Support\Locale::switcherVisible($ctx);
@endphp
@if ($showSwitcher)
  @php
    $current = app()->getLocale();
    $currentLabel = \App\Support\Locale::SUPPORTED[$current]['native'] ?? strtoupper($current);
  @endphp
  <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
    <button type="button" @click="open = !open" :aria-expanded="open"
            aria-haspopup="menu" aria-label="ভাষা পরিবর্তন — এখন {{ $currentLabel }}"
            title="ভাষা: {{ $currentLabel }}"
            class="inline-flex items-center justify-center min-w-8 h-8 px-1.5 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
      <span class="font-label text-[11px] font-bold tracking-wide">{{ strtoupper($current) }}</span>
    </button>

    <div x-show="open" x-cloak @click.outside="open = false" x-transition.opacity.duration.120ms
         role="menu" class="absolute right-0 mt-2 w-40 rounded-xl bg-surface-container-lowest border border-outline-variant shadow-lg overflow-hidden z-50">
      @foreach (\App\Support\Locale::available() as $code)
        <a href="{{ locale_switch_url($code) }}" data-locale-switch data-locale-code="{{ $code }}" hreflang="{{ $code }}" rel="alternate"
           role="menuitem"
           class="flex items-center justify-between gap-2 px-3.5 py-2.5 font-body text-body-sm hover:bg-surface-container {{ $current === $code ? 'text-primary font-semibold' : 'text-on-surface' }}">
          <span>{{ \App\Support\Locale::SUPPORTED[$code]['native'] ?? $code }}</span>
          @if ($current === $code)
            <span class="material-symbols-outlined text-[16px]">check</span>
          @endif
        </a>
      @endforeach
    </div>
  </div>
@endif
