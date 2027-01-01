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

  // v25.4 — হোমপেজে কোন কোন অংশ দেখাবে (অ্যাডমিন ঠিক করেন)। অন্য পাতায় আগের মতোই সব।
  // শুধু হোমপেজে প্রযোজ্য — explore/হাব/সেভ করা পাতা সবসময় সব দেখাবে
  $cfg = (($compact ?? false) || ! request()->routeIs('home')) ? [] : \App\Support\HomeLayouts::cardFlags();
  $show = fn (string $part) => $cfg === [] ? true : ! empty($cfg[$part]);
@endphp

{{--
  উপহার কার্ড — সব জায়গায় একটাই কম্পোনেন্ট।
  · ছবি স্থির ৪:৩ অনুপাতে (নিচে বাড়তি ফাঁকা জায়গা নেই)
  · দাতার সারি এক লাইনে — ছবি, নাম, ব্যাজ, দানের সংখ্যা
  · নিচে দুটি বাটন: অনুরোধ (পপআপ) ও দোয়া (AJAX), আর ছোট করে-দেখব আইকন
--}}
<article {{ $attributes->merge(['class' => 'group relative flex flex-col h-full rounded-2xl border border-outline-variant/70 bg-surface-container-lowest overflow-hidden shadow-[0_1px_2px_rgba(17,28,45,0.04)] hover:shadow-[0_8px_24px_-12px_rgba(17,28,45,0.25)] hover:border-primary/40 transition-all']) }}>

  {{-- ছবি --}}
  <a href="{{ route('listings.show', $listing) }}" class="relative block gift-media shrink-0 gift-card-media">
    <x-gift-media :listing="$listing" class="w-full h-full" :hint="false" />
    @if ($show('card_price_badge'))
      <span class="absolute {{ auth()->check() ? 'top-12' : 'top-2' }} left-2 rounded-full bg-surface-container-lowest/95 backdrop-blur px-2 py-0.5 font-label text-label-sm text-primary shadow-sm">
        {{ $listing->is_free ?? true ? __t('১০০% ফ্রি') : __t('ফ্রি') }}
      </span>
    @endif

    @if ($isNew && $show('card_new_badge'))
      <span class="absolute top-2 right-2 rounded-full bg-tertiary text-on-tertiary px-2 py-0.5 font-label text-label-sm">{{ __t('নতুন') }}</span>
    @endif
    {{-- v25 — দূরত্ব: সার্ভারে হিসাব থাকলে সেটাই, নাহলে ব্রাউজার localStorage থেকে সঙ্গে সঙ্গে --}}
    @if ($show('card_distance'))
    {{-- v25.4 — ব্যাজের ক্লাস All-or-Nothing: হয় পুরোটা দেখা যায়, নাহয় পুরোপুরি লুকানো।
         (lazy-loader / “flex > * { min-width:0 }” জাতীয় নিয়ম ব্লকওভাররাইড করতে পারে,
         তাই display ক্লাস আলাদা করে বসাই না — JS-ই `hidden` তুলে দেয়।) --}}
    @php $dText = $distanceKm !== null ? \App\Support\Locale::number($distanceKm) . ' ' . __t('কিমি') : ''; @endphp
    <span class="distance-badge absolute bottom-2 right-2 {{ $distanceKm === null ? 'hidden' : 'inline-flex' }} items-center gap-1 rounded-full bg-surface-container-lowest/95 text-on-surface backdrop-blur px-2 py-0.5 font-label text-label-sm shadow-sm"
          @if ($distanceKm === null && $listing->lat && $listing->lng) data-distance-lat="{{ $listing->lat }}" data-distance-lng="{{ $listing->lng }}" @endif
          data-km-label="{{ __t('কিমি') }}" 
          title="{{ __t('আপনার অবস্থান থেকে আনুমানিক দূরত্ব') }}">
      <span data-distance-value>{{ $dText }}</span>
    </span>
    @endif
    @if ($thanks > 0 && $show('card_thanks'))
      <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-full bg-inverse-surface/70 text-white backdrop-blur px-2 py-0.5 font-label text-label-sm">
        <span class="material-symbols-outlined text-[13px]">volunteer_activism</span>
        <span data-thanks-count="{{ $listing->slug }}">{{ \App\Support\Locale::number($thanks) }}</span>
      </span>
    @endif
  </a>

  {{-- v25.7 — বুকমার্ক ছবির উপরে, বাঁ কোণায় (বাটন-সারিতে জায়গা নেয় না; তাই মোবাইলে “অনুরোধ” পুরো চওড়া থাকে) --}}
  @auth
    @if ($show('card_actions'))
      <form method="POST" action="{{ route('saved.toggle', $listing) }}" class="contents js-save" data-listing-id="{{ $listing->slug }}">
        @csrf
        <button type="submit" data-save-btn data-saved="{{ $saved ? '1' : '0' }}"
                title="{{ $saved ? __t('সংরক্ষিত') : __t('পরে দেখব') }}" aria-label="{{ $saved ? __t('সংরক্ষিত') : __t('পরে দেখব') }}"
                class="absolute top-2 left-2 z-10 inline-flex items-center justify-center h-8 w-8 rounded-full shadow-sm backdrop-blur transition-colors
                       {{ $saved ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest/95 text-on-surface-variant hover:text-primary' }}">
          <span class="material-symbols-outlined text-[17px]" data-save-icon>{{ $saved ? 'bookmark_added' : 'bookmark_border' }}</span>
          <span data-save-label class="hidden">{{ $saved ? __t('সংরক্ষিত') : __t('পরে দেখব') }}</span>
        </button>
      </form>
    @endif
  @endauth

  {{-- তথ্য --}}
  <div class="flex flex-col flex-1 gap-1.5 p-2.5">
    <div class="space-y-1">
  @if ($show('card_title'))
    <a href="{{ route('listings.show', $listing) }}"
       class="block font-label text-label-lg text-on-surface leading-snug line-clamp-2 hover:text-primary">{{ content_t($listing->title) }}</a>
  @endif

  {{-- gift-card-two-row-info-v1: request + stock + partial mode in row one --}}
  <div class="flex min-w-0 items-center gap-1.5 overflow-hidden whitespace-nowrap font-body text-[11px] leading-tight text-on-surface-variant">
    @if ($listing->status === 'approved')
      @php($requesterCount = (int) ($listing->requesters_count ?? \App\Models\Handover::where('listing_id', $listing->id)->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])->count()))
      @if ($requesterCount > 0)
        <span class="inline-flex shrink-0 items-center gap-0.5" aria-label="{{ \App\Support\Locale::number($requesterCount) }} {{ __t('জন অনুরোধ করেছেন') }}" title="{{ \App\Support\Locale::number($requesterCount) }} {{ __t('জন অনুরোধ করেছেন') }}">
          <span class="material-symbols-outlined text-[13px]">groups</span>{{ \App\Support\Locale::number($requesterCount) }} {{ __t('অনুরোধ') }}
        </span>
        <span aria-hidden="true">·</span>
      @endif
    @endif
    <span class="shrink-0">{{ __t('অবশিষ্ট') }} {{ \App\Support\Locale::number($listing->quantity_available) }} {{ $listing->quantity_unit }}</span>
    @if ($listing->allow_partial)
      <span class="shrink-0 rounded-full bg-secondary-fixed px-1.5 py-0.5 text-[10px] text-on-secondary-fixed" title="{{ __t('ভাগ করে দেওয়া যাবে') }}">{{ __t('ভাগ করা যাবে') }}</span>
    @endif
  </div>

  {{-- Location and donor profile share one compact second row. --}}
  <div class="flex min-w-0 items-center gap-1.5">
    @if ($show('card_location'))
      <span class="inline-flex min-w-0 shrink items-center gap-0.5 font-body text-[11px] leading-tight text-on-surface-variant">
        <span class="material-symbols-outlined shrink-0 text-[14px]">location_on</span>
        <span class="truncate">{{ $distName }}@if ($listing->upazila) · {{ place($listing->upazila) }}@endif</span>
      </span>
    @endif
    @if ($donor && $show('card_donor'))
      <a href="{{ route('donors.show', $donor) }}"
         class="group/donor flex min-w-0 flex-1 items-center gap-1 rounded-lg bg-surface-container-low/80 px-1.5 py-1 hover:bg-surface-container transition-colors"
         title="{{ content_t($donor->name ?? '', __t('দাতা')) }}{{ __t(' — প্রোফাইল ও সব দান') }}">
        <x-avatar :user="$donor" size="5" />
        <span class="min-w-0 flex-1 truncate font-label text-[11px] leading-tight text-on-surface group-hover/donor:text-primary">{{ content_t($donor->name ?? '', __t('হীবা সদস্য')) }}</span>
        <span class="max-w-[5rem] shrink-0 truncate font-body text-[10px] leading-tight text-on-surface-variant">
          @if ($badge)<span class="text-secondary">{{ $badge }} · </span>@endif{{ \App\Support\Locale::number($given) }}{{ __t('টি দান') }}@if ($donorThanks > 0) · {{ \App\Support\Locale::number($donorThanks) }} {{ __t('দোয়া') }}@endif
        </span>
        @if ($donor->is_verified ?? false)
          <span class="material-symbols-outlined shrink-0 text-[14px] text-primary" title="{{ __t('যাচাইকৃত') }}">verified</span>
        @endif
        <span class="material-symbols-outlined shrink-0 text-[14px] text-on-surface-variant/60 group-hover/donor:text-primary">chevron_right</span>
      </a>
    @endif
  </div>
</div>{{-- অ্যাকশন — v25.4: “অনুরোধ” কখনো ভাঙবে না; দোয়া/বুকমার্ক মোবাইলে ছোট আইকন-বাটন --}}
    @if ($show('card_actions'))
    <div class="mt-auto flex items-stretch gap-1.5 min-w-0">
      @if ($listing->status === 'approved')
        @auth
          @if ($requested)
            <a href="{{ route('handovers.index') }}"
               class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-secondary-fixed text-on-secondary-fixed px-2 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[15px] shrink-0">check</span><span class="truncate">{{ __t('অনুরোধ পাঠানো') }}</span>
            </a>
          @else
            <form method="POST" action="{{ route('gifts.request', $listing) }}" class="contents js-request"
                  data-listing-id="{{ $listing->slug }}" data-title="{{ rawurlencode(content_t($listing->title)) }}"
                  data-giver="{{ rawurlencode(content_t($donor->name ?? '', __t('প্রতিবেশী'))) }}" data-area="{{ rawurlencode($distName) }}" data-image="{{ rawurlencode($listing->thumbUrl()) }}" data-allow-partial="{{ $listing->allow_partial ? '1' : '0' }}" data-quantity-available="{{ $listing->quantity_available }}" data-quantity-unit="{{ rawurlencode($listing->quantity_unit) }}">
              @csrf
              <button type="submit" data-request-btn="{{ $listing->slug }}"
                      class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover transition-colors">
                <span class="material-symbols-outlined text-[15px] shrink-0">pan_tool_alt</span><span class="truncate">{{ __t('অনুরোধ') }}</span>
              </button>
            </form>
          @endif
        @else
          {{-- v25.8 — অতিথি: লগইন পাতায় নয়, পপআপ খুলবে; লগইনের পরে এই কার্ডেই অনুরোধ চলবে --}}
          <a href="{{ route('login') }}" data-guest-open="request" data-guest-listing="{{ $listing->slug }}"
             data-guest-title="{{ rawurlencode(content_t($listing->title)) }}"
             data-guest-giver="{{ rawurlencode(content_t($donor->name ?? '', __t('প্রতিবেশী'))) }}"
             data-guest-area="{{ rawurlencode($distName) }}" data-guest-image="{{ rawurlencode($listing->thumbUrl()) }}"
             class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover">
            <span class="material-symbols-outlined text-[15px] shrink-0">pan_tool_alt</span><span class="truncate">{{ __t('অনুরোধ') }}</span>
          </a>
        @endauth
      @else
        <a href="{{ route('listings.show', $listing) }}"
           class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-surface-container text-on-surface-variant px-2 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[15px] shrink-0">visibility</span><span class="truncate">{{ __t('দেখুন') }}</span>
        </a>
      @endif

      @auth
        <form method="POST" action="{{ route('thanks.toggle', $listing) }}" class="contents js-thanks"
              data-listing-id="{{ $listing->slug }}">
          @csrf
          <button type="submit" data-thanks-btn title="{{ __t('দোয়া পাঠান') }}"
                  class="shrink-0 inline-flex items-center justify-center gap-1 rounded-lg border w-9 sm:w-auto px-0 sm:px-2 py-2 font-label text-label-md transition-colors
                         {{ $listing->thankedBy(auth()->user()) ? 'bg-secondary-fixed border-secondary text-on-secondary-fixed' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[15px]">volunteer_activism</span>
            <span data-thanks-label class="hidden lg:inline">{{ $listing->thankedBy(auth()->user()) ? __t('দোয়া হয়েছে') : __t('দোয়া') }}</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" title="{{ __t('দোয়া পাঠান') }}" data-guest-open="thanks" data-guest-listing="{{ $listing->slug }}"
           class="shrink-0 inline-flex items-center justify-center rounded-lg border border-outline-variant w-9 sm:w-auto px-0 sm:px-2 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-[15px]">volunteer_activism</span>
        </a>
      @endauth

    </div>
    @endif
  </div>
</article>
