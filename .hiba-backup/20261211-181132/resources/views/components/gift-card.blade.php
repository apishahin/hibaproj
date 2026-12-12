@props(['listing', 'compact' => false])
@php
  $donor = $listing->donor;
  $given = $donor?->giftsGivenCount() ?? 0;
  $badge = $donor?->donorBadge();
  $thanks = $listing->thanks_count ?? $listing->thanks()->count();
  $saved = auth()->check() && auth()->user()->savedListings()->whereKey($listing->id)->exists();
  $requested = \App\Support\GiftRequestState::pending($listing, auth()->user());
  $lang = app()->getLocale();
  $catName = $lang === 'en' && ($listing->category->name_en ?? null) ? $listing->category->name_en : ($listing->category->name_bn ?? '');
  $distName = $lang === 'en' && ($listing->district->name_en ?? null) ? $listing->district->name_en : ($listing->district->name_bn ?? '');
@endphp

<article {{ $attributes->merge(['class' => 'flex flex-col rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden hover:border-primary transition-colors']) }}>
  <a href="{{ route('listings.show', $listing) }}" class="relative block">
    <x-gift-media :listing="$listing" class="{{ $compact ? 'w-full h-32' : 'w-full h-44' }}" />
    <span class="absolute top-2 left-2 rounded-full bg-surface-container-lowest/95 px-2 py-0.5 font-label text-label-sm text-primary">
      {{ $listing->is_free ?? true ? '১০০% ফ্রি' : 'ফ্রি' }}
    </span>
    @if ($listing->created_at && $listing->created_at->diffInDays() < 3)
      <span class="absolute top-2 right-2 rounded-full bg-tertiary text-on-tertiary px-2 py-0.5 font-label text-label-sm">নতুন</span>
    @endif
  </a>

  <div class="p-3 flex-1 flex flex-col gap-2">
    {{-- শিরোনাম ও এলাকা --}}
    <div class="space-y-0.5">
      <a href="{{ route('listings.show', $listing) }}" class="block font-label text-label-lg text-on-surface leading-snug line-clamp-2 hover:text-primary">{{ $listing->title }}</a>
      <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[14px]">location_on</span>{{ $distName }}
        @if ($catName)<span class="text-on-surface-variant/50">·</span>{{ $catName }}@endif
      </p>
    </div>

    {{-- দাতা: কে দিচ্ছে, মোট কত দান --}}
    <div class="flex items-center gap-2 rounded-lg bg-surface-container-low px-2 py-1.5">
      <img src="{{ $donor?->avatarUrl() }}" alt="{{ $donor->name ?? 'দাতা' }}"
           class="w-7 h-7 rounded-full object-cover border border-outline-variant shrink-0">
      <div class="min-w-0 flex-1">
        <p class="font-label text-label-sm text-on-surface truncate">{{ $donor->name ?? 'হীবা সদস্য' }}</p>
        <p class="font-body text-[11px] text-on-surface-variant truncate">
          {{ $badge ? $badge . ' · ' : '' }}{{ \App\Support\Locale::number($given) }}টি দান
          @if ($thanks > 0) · <span class="text-secondary" data-thanks-count="{{ $listing->slug }}">☾ {{ \App\Support\Locale::number($thanks) }} দোয়া</span>@endif
        </p>
      </div>
      @if ($donor?->is_verified ?? false)
        <span class="material-symbols-outlined text-primary text-[18px]" title="যাচাইকৃত">verified</span>
      @endif
    </div>

    {{-- অ্যাকশন: অনুরোধ ও দোয়া --}}
    <div class="grid grid-cols-2 gap-2 mt-auto">
      @if ($listing->status === 'approved')
        @auth
          @if ($requested)
            <a href="{{ route('handovers.index') }}"
               class="inline-flex items-center justify-center gap-1 rounded-lg bg-secondary-fixed text-on-secondary-fixed px-2 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[16px]">check</span> অনুরোধ পাঠানো
            </a>
          @else
            <form method="POST" action="{{ route('gifts.request', $listing) }}" class="contents js-request"
                  data-listing-id="{{ $listing->slug }}" data-title="{{ rawurlencode($listing->title) }}"
                  data-giver="{{ rawurlencode($donor->name ?? 'প্রতিবেশী') }}" data-area="{{ rawurlencode($distName) }}">
              @csrf
              <button type="submit" data-request-btn="{{ $listing->slug }}"
                      class="inline-flex items-center justify-center gap-1 rounded-lg bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[16px]">pan_tool_alt</span> অনুরোধ
              </button>
            </form>
          @endif
        @else
          <a href="{{ route('login') }}"
             class="inline-flex items-center justify-center gap-1 rounded-lg bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover">
            <span class="material-symbols-outlined text-[16px]">pan_tool_alt</span> অনুরোধ
          </a>
        @endauth
      @else
        <a href="{{ route('listings.show', $listing) }}"
           class="inline-flex items-center justify-center gap-1 rounded-lg bg-surface-container text-on-surface-variant px-2 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[16px]">visibility</span> দেখুন
        </a>
      @endif

      @auth
        <form method="POST" action="{{ route('thanks.toggle', $listing) }}" class="contents js-thanks"
              data-listing-id="{{ $listing->slug }}">
          @csrf
          <button type="submit" data-thanks-btn
                  class="inline-flex items-center justify-center gap-1 rounded-lg border px-2 py-2 font-label text-label-md transition-colors
                         {{ $listing->thankedBy(auth()->user()) ? 'bg-secondary-fixed border-secondary text-on-secondary-fixed' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[16px]">volunteer_activism</span>
            <span data-thanks-label>{{ $listing->thankedBy(auth()->user()) ? 'দোয়া হয়েছে' : 'দোয়া' }}</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}"
           class="inline-flex items-center justify-center gap-1 rounded-lg border border-outline-variant px-2 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-[16px]">volunteer_activism</span> দোয়া
        </a>
      @endauth
    </div>

    {{-- সেভ (ছোট, আইকন-অনলি) --}}
    @auth
      <form method="POST" action="{{ route('saved.toggle', $listing) }}" class="js-save" data-listing-id="{{ $listing->slug }}">
        @csrf
        <button type="submit" title="সংরক্ষণ" data-save-btn data-saved="{{ $saved ? '1' : '0' }}"
                class="w-full inline-flex items-center justify-center gap-1 rounded-lg px-2 py-1 font-label text-label-sm {{ $saved ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }}">
          <span class="material-symbols-outlined text-[16px]" data-save-icon>{{ $saved ? 'bookmark_added' : 'bookmark_border' }}</span>
          <span data-save-label>{{ $saved ? 'সংরক্ষিত' : 'পরে দেখব' }}</span>
        </button>
      </form>
    @endauth
  </div>
</article>
