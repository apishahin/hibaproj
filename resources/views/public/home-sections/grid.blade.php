{{-- উপহারের গ্রিড — মার্কেটপ্লেস লেআউটের মূল অংশ --}}
<section class="space-y-4">
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h2 class="font-headline text-title-lg text-on-surface">{{ __t('সদ্য যোগ হওয়া উপহার') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ settings('home.recommended_note') ?: 'আপনার এলাকার কাছাকাছি' }} · {{ \App\Support\Locale::number($feed->count()) }}টি দেখানো হচ্ছে</p>
    </div>
    <a href="{{ route('listings.explore') }}" class="font-label text-label-md text-primary inline-flex items-center gap-1">
      {{ __t('আরও দেখুন') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach ($feed as $listing)
      <a href="{{ route('listings.show', $listing) }}" class="group rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden hover:border-primary transition-colors">
        <div class="relative">
          <x-gift-media :listing="$listing" class="w-full h-36" />
          <span class="absolute top-2 left-2 rounded-full bg-surface-container-lowest/90 px-2 py-0.5 font-label text-label-sm text-primary">১০০% ফ্রি</span>
        </div>
        <div class="p-3 space-y-1">
          <p class="font-label text-label-md text-on-surface line-clamp-1">{{ $listing->title }}</p>
          <p class="font-body text-body-sm text-on-surface-variant line-clamp-1 inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">location_on</span>{{ $listing->district->name_bn ?? '' }}
          </p>
          <p class="font-body text-[12px] text-on-surface-variant">{{ $listing->conditionLabel() ?? '' }}</p>
        </div>
      </a>
    @endforeach
  </div>
</section>
