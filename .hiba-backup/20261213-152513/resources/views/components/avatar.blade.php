{{--
  v22 — সদস্যের ছবি (অ্যাভাটার)।
  · ছবি থাকলে সেটাই দেখায়
  · না থাকলে নামের আদ্যক্ষর নয় — সাধারণ “ব্যক্তি” আইকন দেখায় (ইউজারের চাওয়া)
  আকার টেইলউইন্ড ক্লাসে: size="10" → w-10 h-10
--}}
@props(['user' => null, 'size' => '10', 'ring' => false])

@php
  $sizeClass = is_numeric($size) ? "w-{$size} h-{$size}" : $size;
  $url = $user?->avatarUrl();
  $name = content_t($user->name ?? '', __t('সদস্য'));
  $iconSize = is_numeric($size) ? max(14, (int) round($size * 1.7)) : 20;
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-surface-container-high text-on-surface-variant border border-outline-variant {$sizeClass} ".($ring ? 'ring-2 ring-primary/30' : '')]) }}>
  @if ($url)
    <img src="{{ $url }}" alt="{{ $name }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
  @else
    <span class="material-symbols-outlined" style="font-size: {{ $iconSize }}px;" aria-hidden="true">person</span>
    <span class="sr-only">{{ $name }}</span>
  @endif
</span>
