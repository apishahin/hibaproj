@props(['listing', 'compact' => false, 'wide' => false])
@php
  $donor = $listing->donor;
  $given = $donor?->giftsGivenCount() ?? 0;
  $badge = $donor?->donorBadge();
  $thanks = (int) ($listing->thanks_count ?: $listing->thanks()->count());
  $donorThanks = $donor?->thanksReceivedCount() ?? 0;
  /** @var float|null $distanceKm */ $distanceKm = $listing->distance_km ?? null;
  $saved = auth()->check() && auth()->user()->savedListings()->whereKey($listing->id)->exists();
  $requested = \App\Support\GiftRequestState::pending($listing, auth()->user());
  $lang = app()->getLocale();
  $catName = $lang === 'en' && ($listing->category->name_en ?? null) ? $listing->category->name_en : ($listing->category->name_bn ?? '');
  $distName = $lang === 'en' && ($listing->district->name_en ?? null) ? $listing->district->name_en : ($listing->district->name_bn ?? '');
  $isNew = $listing->created_at && $listing->created_at->diffInDays() < 3;
@endphp

{{--
  উপহার কার্ড — সব জায়গায় একটাই কম্পোনেন্ট।
  · ছবি স্থির ৪:৩ অনুপাতে (নিচে বাড়তি ফাঁকা জায়গা নেই)
  · দাতার সারি এক লাইনে — ছবি, নাম, ব্যাজ, দানের সংখ্যা
  · নিচে দুটি বাটন: অনুরোধ (পপআপ) ও দোয়া (AJAX), আর ছোট করে-দেখব আইকন
--}}
<article {{ $attributes->merge(['class' => 'group flex flex-col h-full rounded-2xl border border-outline-variant/70 bg-surface-container-lowest overflow-hidden shadow-[0_1px_2px_rgba(17,28,45,0.04)] hover:shadow-[0_8px_24px_-12px_rgba(17,28,45,0.25)] hover:border-primary/40 transition-all']) }}>

  {{-- ছবি --}}
  <a href="{{ route('listings.show', $listing) }}" class="relative block gift-media shrink-0">
    <x-gift-media :listing="$listing" class="w-full h-full" />
    <span class="absolute top-2 left-2 rounded-full bg-surface-container-lowest/95 backdrop-blur px-2 py-0.5 font-label text-label-sm text-primary shadow-sm">
      {{ $listing->is_free ?? true ? __t('১০০% ফ্রি') : __t('ফ্রি') }}
    </span>
    @if ($isNew)
      <span class="absolute top-2 right-2 rounded-full bg-tertiary text-on-tertiary px-2 py-0.5 font-label text-label-sm">{{ __t('নতুন') }}</span>
    @endif
    {{-- v25 — দূরত্ব: সার্ভারে হিসাব থাকলে সেটাই, নাহলে ব্রাউজার localStorage থেকে সঙ্গে সঙ্গে --}}
    <span @if ($distanceKm === null && $listing->lat && $listing->lng) data-distance-lat="{{ $listing->lat }}" data-distance-lng="{{ $listing->lng }}" @endif
          class="absolute bottom-2 right-2 inline-flex {{ $distanceKm === null ? 'hidden' : '' }} items-center gap-1 rounded-full bg-surface-container-lowest/95 text-on-surface backdrop-blur px-2 py-0.5 font-label text-label-sm shadow-sm"
          title="{{ __t('আপনার অবস্থান থেকে আনুমানিক দূরত্ব') }}">
      <span class="material-symbols-outlined text-[13px] text-primary">near_me</span>
      <span data-distance-value>{{ $distanceKm !== null ? \App\Support\Locale::number($distanceKm) : '' }}</span> {{ __t('কিমি') }}
    </span>
    @if ($thanks > 0)
      <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-full bg-inverse-surface/70 text-white backdrop-blur px-2 py-0.5 font-label text-label-sm">
        <span class="material-symbols-outlined text-[13px]">volunteer_activism</span>
        <span data-thanks-count="{{ $listing->slug }}">{{ \App\Support\Locale::number($thanks) }}</span>
      </span>
    @endif
  </a>

  {{-- তথ্য --}}
  <div class="flex flex-col flex-1 gap-2 p-3">
    <div class="space-y-0.5">
      <a href="{{ route('listings.show', $listing) }}"
         class="block font-label text-label-lg text-on-surface leading-snug line-clamp-2 hover:text-primary">{{ content_t($listing->title) }}</a>
      <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1 min-w-0">
        <span class="material-symbols-outlined text-[14px] shrink-0">location_on</span>
        <span class="truncate">{{ $distName }}</span>
        @if ($listing->upazila)
          <span class="text-on-surface-variant/40 shrink-0">·</span>
          <span class="truncate">{{ place($listing->upazila) }}</span>
        @endif
      </p>
    </div>

    {{-- দাতা: কে দিচ্ছে, তার মোট দান ও পাওয়া দোয়া — নামে ক্লিক করলে পাবলিক প্রোফাইল --}}
    @if ($donor)
      <a href="{{ route('donors.show', $donor) }}"
         class="group/donor flex items-center gap-2 rounded-xl bg-surface-container-low/80 px-2 py-1.5 min-w-0 hover:bg-surface-container transition-colors"
         title="{{ content_t($donor->name ?? '', __t('দাতা')) }}{{ __t(' — প্রোফাইল ও সব দান') }}">
        <x-avatar :user="$donor" size="6" />
        <div class="min-w-0 flex-1">
          <p class="font-label text-label-sm text-on-surface truncate leading-tight group-hover/donor:text-primary">{{ content_t($donor->name ?? '', __t('হীবা সদস্য')) }}</p>
          <p class="font-body text-[11px] text-on-surface-variant truncate leading-tight">
            @if ($badge)<span class="text-secondary">{{ $badge }}</span> · @endif{{ \App\Support\Locale::number($given) }}{{ __t('টি দান') }}
            @if ($donorThanks > 0)
              · <span class="text-tertiary">{{ \App\Support\Locale::number($donorThanks) }} {{ __t('দোয়া') }}</span>
            @endif
          </p>
        </div>
        @if ($donor->is_verified ?? false)
          <span class="material-symbols-outlined text-primary text-[16px] shrink-0" title="{{ __t('যাচাইকৃত') }}">verified</span>
        @endif
        <span class="material-symbols-outlined text-on-surface-variant/60 text-[15px] shrink-0 group-hover/donor:text-primary">chevron_right</span>
      </a>
    @endif

    {{-- অ্যাকশন --}}
    <div class="mt-auto flex items-center gap-1.5">
      @if ($listing->status === 'approved')
        @auth
          @if ($requested)
            <a href="{{ route('handovers.index') }}"
               class="flex-1 inline-flex items-center justify-center gap-1 rounded-lg bg-secondary-fixed text-on-secondary-fixed px-2 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[15px]">check</span> {{ __t('অনুরোধ পাঠানো') }}
            </a>
          @else
            <form method="POST" action="{{ route('gifts.request', $listing) }}" class="contents js-request"
                  data-listing-id="{{ $listing->slug }}" data-title="{{ rawurlencode(content_t($listing->title)) }}"
                  data-giver="{{ rawurlencode(content_t($donor->name ?? '', __t('প্রতিবেশী'))) }}" data-area="{{ rawurlencode($distName) }}">
              @csrf
              <button type="submit" data-request-btn="{{ $listing->slug }}"
                      class="flex-1 inline-flex items-center justify-center gap-1 rounded-lg bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover transition-colors">
                <span class="material-symbols-outlined text-[15px]">pan_tool_alt</span> {{ __t('অনুরোধ') }}
              </button>
            </form>
          @endif
        @else
          <a href="{{ route('login') }}"
             class="flex-1 inline-flex items-center justify-center gap-1 rounded-lg bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover">
            <span class="material-symbols-outlined text-[15px]">pan_tool_alt</span> {{ __t('অনুরোধ') }}
          </a>
        @endauth
      @else
        <a href="{{ route('listings.show', $listing) }}"
           class="flex-1 inline-flex items-center justify-center gap-1 rounded-lg bg-surface-container text-on-surface-variant px-2 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[15px]">visibility</span> {{ __t('দেখুন') }}
        </a>
      @endif

      @auth
        <form method="POST" action="{{ route('thanks.toggle', $listing) }}" class="contents js-thanks"
              data-listing-id="{{ $listing->slug }}">
          @csrf
          <button type="submit" data-thanks-btn title="{{ __t('দোয়া পাঠান') }}"
                  class="inline-flex items-center justify-center gap-1 rounded-lg border px-2 py-2 font-label text-label-md transition-colors
                         {{ $listing->thankedBy(auth()->user()) ? 'bg-secondary-fixed border-secondary text-on-secondary-fixed' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[15px]">volunteer_activism</span>
            <span data-thanks-label class="hidden sm:inline">{{ $listing->thankedBy(auth()->user()) ? __t('দোয়া হয়েছে') : __t('দোয়া') }}</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" title="{{ __t('দোয়া পাঠান') }}"
           class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-2 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-[15px]">volunteer_activism</span>
        </a>
      @endauth

      @auth
        <form method="POST" action="{{ route('saved.toggle', $listing) }}" class="contents js-save" data-listing-id="{{ $listing->slug }}">
          @csrf
          <button type="submit" data-save-btn data-saved="{{ $saved ? '1' : '0' }}" title="{{ $saved ? __t('সংরক্ষিত') : __t('পরে দেখব') }}"
                  class="inline-flex items-center justify-center rounded-lg border px-2 py-2 transition-colors
                         {{ $saved ? 'border-primary text-primary bg-primary-fixed/40' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[15px]" data-save-icon>{{ $saved ? 'bookmark_added' : 'bookmark_border' }}</span>
            <span data-save-label class="hidden">{{ $saved ? __t('সংরক্ষিত') : __t('পরে দেখব') }}</span>
          </button>
        </form>
      @endauth
    </div>
  </div>
</article>
