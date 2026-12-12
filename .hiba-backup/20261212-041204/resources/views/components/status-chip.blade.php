@props(['tone' => 'neutral', 'icon' => null])
@php
  $map = [
    'success' => 'bg-primary-container text-on-primary-container',
    'warning' => 'bg-secondary-fixed text-on-secondary-fixed',
    'danger' => 'bg-error-container text-on-error-container',
    'neutral' => 'bg-surface-container text-on-surface-variant',
  ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 '.($map[$tone] ?? $map['neutral']).' rounded-full px-2.5 py-0.5 font-label text-label-sm']) }}>
  @if ($icon)<span class="material-symbols-outlined text-[14px]">{{ $icon }}</span>@endif
  {{ $slot }}
</span>
