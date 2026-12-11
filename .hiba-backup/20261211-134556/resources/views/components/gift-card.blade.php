@props(['listing'])
@php
  $condBadge = match ($listing->condition) {
    'new', 'like_new' => 'bg-secondary-fixed text-on-secondary-fixed',
    default => 'bg-surface-container text-on-surface',
  };
@endphp
<article class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col h-full shadow-sm">
  <a href="{{ route('listings.show', $listing) }}" aria-label="{{ $listing->title }}">
    <x-gift-media :listing="$listing" />
  </a>
  <div class="p-5 flex-1 flex flex-col justify-between gap-4">
    <div class="space-y-2.5">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <span class="inline-flex items-center gap-1 {{ $condBadge }} rounded-full px-2.5 py-0.5 font-label text-label-sm">
          <span class="material-symbols-outlined">auto_awesome</span>
          <span>{{ $listing->conditionLabel() }}</span>
        </span>
        <span class="inline-flex items-center gap-1 bg-primary-container text-on-primary-container rounded-full px-2.5 py-0.5 font-label text-label-sm">
          <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">verified</span>
          <span>যাচাইকৃত উপহারদাতা</span>
        </span>
      </div>
      <h3 class="font-headline text-title-md text-on-surface">
        <a href="{{ route('listings.show', $listing) }}" class="hover:text-primary">{{ $listing->title }}</a>
      </h3>
      <p class="font-body text-body-sm text-on-surface-variant flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary">location_on</span>
        <span>{{ $listing->district->name_bn ?? 'ঢাকা' }}{{ $listing->upazila ? ', '.$listing->upazila->name_bn : '' }}</span>
      </p>
    </div>
    <a href="{{ route('listings.show', $listing) }}" class="w-full inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
      <span>যোগাযোগের অনুরোধ পাঠান</span>
    </a>
  </div>
</article>
