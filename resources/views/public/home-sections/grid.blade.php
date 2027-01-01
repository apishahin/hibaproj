{{-- উপহারের গ্রিড — মার্কেটপ্লেস লেআউটের মূল অংশ --}}
<div class="shell">
<section class="space-y-4 space-y-4">
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h2 class="font-headline text-title-lg text-on-surface">{{ __t('সদ্য যোগ হওয়া উপহার') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ \App\Support\Locale::text(\App\Support\HomeLayouts::setting('home.recommended_note', ''), 'আপনার এলাকার কাছাকাছি') }} · {{ \App\Support\Locale::number($feed->count()) }}{{ __t('টি দেখানো হচ্ছে') }}</p>
    </div>
    <a href="{{ route('listings.explore') }}" class="font-label text-label-md text-primary inline-flex items-center gap-1">
      {{ __t('আরও দেখুন') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach ($feed as $listing)
      <x-gift-card :listing="$listing" />
    @endforeach
  </div>
</section>
</div>
