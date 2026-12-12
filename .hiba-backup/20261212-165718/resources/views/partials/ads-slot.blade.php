{{--
  v16 — অ্যাডমিন-নিয়ন্ত্রিত বিজ্ঞাপন স্লট।
  ব্যবহার: @include('partials.ads-slot', ['slot' => 'sidebar'])
  স্লট: header | sidebar | infeed | article | footer
  Custom HTML/AdSense কোড থাকলে সেটাই দেখাবে; নাহলে পুরোনো টেক্সট-স্লট (ad.title/ad.body/ad.cta_url)।
--}}
@php
  $slot = $slot ?? 'sidebar';
  $code = trim((string) setting('ad.code_' . $slot, ''));
  $label = \App\Support\Locale::text((string) setting('ad.label', ''), __t('বিজ্ঞাপন'));
@endphp

@if ($code !== '')
  <div class="{{ $slot === 'infeed' ? '' : 'shell' }} py-2">
  <aside class="ad-slot ad-slot-{{ $slot }} relative overflow-hidden rounded-2xl border border-outline-variant/60 bg-surface-container-lowest"
         data-ad-slot="{{ $slot }}">
    <span class="absolute top-1.5 left-1.5 z-10 rounded bg-surface-container/90 px-1.5 py-0.5 font-label text-[10px] text-on-surface-variant">{{ $label }}</span>
    <div class="ad-slot-body">{!! $code !!}</div>
  </aside>
  </div>
@elseif (setting_bool('ad.enabled', true) && $slot === 'sidebar')
  <aside class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/60 p-4 space-y-1.5">
    <p class="font-label text-[11px] uppercase tracking-wide text-on-surface-variant">{{ $label }}</p>
    @if ($t = setting('ad.title'))<p class="font-label text-label-lg text-on-surface">{{ \App\Support\Locale::text($t) }}</p>@endif
    @if ($b = setting('ad.body'))<p class="font-body text-body-sm text-on-surface-variant">{{ \App\Support\Locale::text($b) }}</p>@endif
    @if (($u = setting('ad.cta_url')) && ($l = setting('ad.cta_label')))
      <a href="{{ $u }}" rel="nofollow sponsored" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
        {{ \App\Support\Locale::text($l) }}<span class="material-symbols-outlined text-[15px]">arrow_outward</span>
      </a>
    @endif
  </aside>
@endif
