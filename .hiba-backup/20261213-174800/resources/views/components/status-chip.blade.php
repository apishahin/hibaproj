@props(['tone' => 'neutral', 'icon' => null, 'size' => null])
@php
  $map = [
    'success' => 'bg-primary-container text-on-primary-container',
    'warning' => 'bg-secondary-fixed text-on-secondary-fixed',
    'danger' => 'bg-error-container text-on-error-container',
    'neutral' => 'bg-surface-container text-on-surface-variant',
  ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 '.($map[$tone] ?? $map['neutral']).' rounded-full '.($size === 'sm' ? 'px-2 py-0.5 text-[11px]' : 'px-2.5 py-0.5 text-label-sm').' font-label']) }}>
  @if ($icon)<span class="material-symbols-outlined text-[14px]">{{ $icon }}</span>@endif
  {{ $slot }}
</span>
