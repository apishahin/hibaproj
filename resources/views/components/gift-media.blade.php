@props(['listing' => null, 'class' => 'w-full h-48', 'icon' => null, 'hint' => true])
{{-- v25.4 — `hint="false"` দিলে “ছবি শীঘ্রই” ব্যাজ বসে না; কার্ডের নিচ-ডানে দূরত্বের ব্যাজের সাথে
     আর ওভারল্যাপ করে না (আগে দুটোই একই কোণে বসত)। --}}
@php
  $icon = $icon ?: ($listing->category->icon ?? 'card_giftcard');
  $seed = crc32((string) ($listing->slug ?? 'hiba'));
  $hue = [160, 145, 28, 200, 120][$seed % 5];
@endphp
@if ($listing && $listing->thumbUrl())
  <img {{ $attributes->merge(['class' => $class.' object-cover']) }} src="{{ $listing->thumbUrl() }}" alt="{{ content_t($listing->title) }}" loading="lazy">
@else
<div {{ $attributes->merge(['class' => $class.' relative overflow-hidden bg-surface-container flex items-center justify-center']) }}
     style="background-image: linear-gradient(135deg, hsl({{ $hue }} 28% 92%), hsl({{ $hue }} 30% 82%));" role="img"
     aria-label="{{ $listing->title ? content_t($listing->title) : __t('উপহারের ছবি') }}">
  <span class="material-symbols-outlined text-on-surface-variant/60" style="font-size: 64px;">{{ $icon }}</span>
  @if ($listing && $hint)
    <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 bg-surface-container-lowest/85 rounded-full px-2 py-0.5 font-label text-label-sm text-on-surface-variant">
      <span class="material-symbols-outlined text-[14px]">photo_camera</span> {{ __t('ছবি শীঘ্রই') }}
    </span>
  @endif
</div>
@endif
