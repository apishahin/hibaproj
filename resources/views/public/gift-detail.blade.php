@extends('layouts.public')

@section('content')
  @php
    $locationParts = collect([
      $listing->district ? place($listing->district) : null,
      $listing->upazila ? place($listing->upazila) : null,
      $listing->union ? place($listing->union) : null,
    ])->filter()->unique()->values();
    $galleryImages = collect($listing->photos ?? [])->filter()
      ->map(fn ($path) => \App\Support\Media::url($path))->filter()->values()->all();
    $lightboxImage = $galleryImages[0] ?? $listing->thumbUrl();
    if ($lightboxImage && $galleryImages === []) $galleryImages = [$lightboxImage];
    $photoCount = count($galleryImages);
    $donorRole = $listing->donor->hasRole('super-admin') ? 'super-admin'
      : ($listing->donor->hasRole('moderator') ? 'moderator'
      : ($listing->donor->hasRole('mediator') ? 'mediator' : 'member'));
    $donorRoleLabel = match ($donorRole) {
      'super-admin' => __t('প্রশাসক'),
      'moderator' => __t('মডারেটর'),
      'mediator' => __t('মধ্যস্থতাকারী'),
      default => __t('সদস্য'),
    };
    $donorRoleIcon = match ($donorRole) {
      'super-admin' => 'admin_panel_settings',
      'moderator' => 'shield_person',
      'mediator' => 'volunteer_activism',
      default => 'person',
    };
    $canRequest = $listing->status === 'approved' && auth()->id() !== $listing->donor_id;
    $hasPendingRequest = auth()->check() && $canRequest && \App\Support\GiftRequestState::pending($listing, auth()->user());
  @endphp

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-32 lg:pb-8 space-y-8">

    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
      <a href="{{ route('home') }}" class="hover:text-primary">{{ __t('হোম') }}</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <a href="{{ route('listings.explore') }}" class="hover:text-primary">{{ __t('উপহার খুঁজুন') }}</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface">{{ content_t($listing->title) }}</span>
    </nav>

    <div class="grid lg:grid-cols-[1.4fr_1fr] gap-8">
      {{-- বাম পাশ --}}
      <div class="contents lg:block lg:space-y-6">
        <div class="order-1 relative group bg-surface-container-lowest border border-outline-variant rounded-xl p-2.5 sm:p-3.5 shadow-sm" @if ($photoCount > 1) data-gift-gallery data-gallery-images='@json($galleryImages)' data-gallery-index="0" @endif>
          @if ($lightboxImage)
            <div class="relative overflow-hidden rounded-lg bg-surface-container-low">
              <button type="button" data-gift-lightbox-open data-image="{{ $lightboxImage }}" data-alt="{{ content_t($listing->title) }}"
                      class="relative block w-full text-start cursor-zoom-in focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary"
                      aria-label="{{ __t('ছবি বড় করে দেখুন') }}">
                <img data-gallery-main-image src="{{ $listing->thumbUrl() }}" alt="{{ content_t($listing->title) }}" class="w-full h-72 sm:h-96 object-cover" fetchpriority="high">
                <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-surface-container-lowest/95 px-3 py-2 font-label text-label-sm text-on-surface shadow">
                  <span class="material-symbols-outlined text-[18px]">zoom_in</span>{{ __t('বড় করে দেখুন') }}
                </span>
              </button>
              <span data-gallery-counter class="absolute bottom-3 left-3 inline-flex items-center gap-1 bg-inverse-surface/80 text-inverse-on-surface rounded-full px-2.5 py-1 font-label text-label-sm tabular-nums">
                <span class="material-symbols-outlined text-[16px]">photo_camera</span><span data-gallery-count>{{ \App\Support\Locale::number(1) }}/{{ \App\Support\Locale::number($photoCount) }} {{ __t('ছবি') }}</span>
              </span>
              @if ($photoCount > 1)
                <button type="button" data-gallery-prev aria-label="{{ __t('আগের ছবি') }}" class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-surface-container-lowest/90 text-on-surface p-2 shadow"><span class="material-symbols-outlined">chevron_left</span></button>
                <button type="button" data-gallery-next aria-label="{{ __t('পরের ছবি') }}" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-surface-container-lowest/90 text-on-surface p-2 shadow"><span class="material-symbols-outlined">chevron_right</span></button>
              @endif
            </div>
          @else
            <x-gift-media :listing="$listing" class="w-full h-72 sm:h-96 rounded-lg border border-outline-variant" />
          @endif
        </div>

        <div class="order-2 bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex flex-wrap items-center gap-2">
            <x-status-chip tone="warning" icon="auto_awesome">{{ $listing->conditionLabel() }}</x-status-chip>
            <x-status-chip tone="success" icon="menu_book">{{ place($listing->category, 'সাধারণ') }}</x-status-chip>
            @if ($listing->status === 'approved')
              <x-status-chip tone="neutral" icon="check_circle">{{ __t('উপলব্ধ') }}</x-status-chip>
            @endif
            <x-status-chip tone="neutral" icon="schedule">{{ __t('প্রকাশিত') }} {{ \App\Support\Locale::number($listing->approved_at?->locale(app()->getLocale())->diffForHumans() ?? 'সদ্য') }}</x-status-chip>
          </div>

          <h1 class="font-headline text-headline-lg text-on-surface">{{ content_t($listing->title) }}</h1>
          <p class="inline-flex flex-wrap items-center gap-2 rounded-lg bg-primary-fixed/40 px-3 py-2 font-label text-label-md text-on-surface"><span>{{ __t('অবশিষ্ট পরিমাণ') }}:</span><strong>{{ \App\Support\Locale::number($listing->quantity_available) }} {{ $listing->quantity_unit }}</strong>@if($listing->allow_partial)<span class="rounded-full bg-secondary-fixed px-2 py-0.5 text-xs">{{ __t('ভাগ করে নেওয়া যাবে') }}</span>@endif</p>
          @if ($listing->status === 'approved' && (int) ($listing->requesters_count ?? 0) > 0)
            <p class="inline-flex items-center gap-1.5 rounded-full bg-secondary-fixed px-3 py-1 font-body text-body-sm text-on-secondary-fixed" aria-label="{{ __t('এই উপহারের অনুরোধকারী') }}">
              <span class="material-symbols-outlined text-[16px]">groups</span>
              {{ \App\Support\Locale::number($listing->requesters_count) }} {{ __t('জন এই উপহারটি অনুরোধ করেছেন') }}
            </p>
          @endif
          <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line">{{ content_t($listing->description) }}</p>
          @php($publicFields = \App\Support\GiftListingForm::customFields())
          @if(count($publicFields))
            <dl class="grid sm:grid-cols-2 gap-4 pt-3 border-t border-outline-variant font-body text-body-sm">
              @foreach($publicFields as $field)
                @php($value = $listing->custom_fields[$field['key']] ?? null)
                @if($field['enabled'] && $value !== null && $value !== '')
                  <div><dt class="text-on-surface-variant">{{ $field['label'] }}</dt><dd class="text-on-surface whitespace-pre-line">{{ $field['type']==='checkbox' ? ($value ? __t('হ্যাঁ') : __t('না')) : $value }}</dd></div>
                @endif
              @endforeach
            </dl>
          @endif

          @include('partials.ads-slot', ['slot' => 'article'])

          <div class="space-y-3 pt-2 border-t border-outline-variant">
            <div class="space-y-2">
              <div class="font-label text-label-md text-on-surface-variant">{{ __t('দাতা যেভাবে দিতে চান') }}</div>
              <div class="flex flex-wrap gap-1.5">
                @foreach ($listing->handoverModes() as $mode)
                  @php($opt = \App\Support\GiftListingForm::handoverOptions()[$mode] ?? \App\Models\Listing::HANDOVER_OPTIONS[$mode] ?? null)
                  @if ($opt)
                    <span class="inline-flex items-center gap-1 rounded-full bg-primary-fixed/60 text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                      <span class="material-symbols-outlined text-[15px]">{{ $opt['icon'] }}</span>{{ __t($opt['label']) }}
                    </span>
                  @endif
                @endforeach
                @if ($listing->supportsPersonToPerson())
                  <span class="inline-flex items-center gap-1 rounded-full bg-secondary-container/60 text-on-secondary-container px-2.5 py-1 font-label text-label-sm">
                    <span class="material-symbols-outlined text-[15px]">handshake</span>{{ __t('সরাসরি হস্তান্তর') }}
                  </span>
                @endif
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div class="bg-surface-container-low rounded-xl p-3.5 flex items-start gap-2.5">
                <span class="material-symbols-outlined text-primary mt-0.5">location_on</span>
                <div class="space-y-0.5 min-w-0">
                  <div class="font-label text-label-sm text-on-surface-variant">{{ __t('এলাকা') }}</div>
                  <div class="font-headline text-title-sm text-on-surface">{{ $locationParts->implode(', ') ?: '—' }}</div>
                </div>
              </div>
              <div class="bg-surface-container-low rounded-xl p-3.5 flex items-start gap-2.5">
                <span class="material-symbols-outlined text-primary mt-0.5">verified_user</span>
                <div class="space-y-0.5 min-w-0">
                  <div class="font-label text-label-sm text-on-surface-variant">{{ __t('পছন্দের সেফ হাব') }}</div>
                  <div class="font-headline text-title-sm text-on-surface">{{ place($listing->preferredHub, 'যেকোনো নিকটস্থ হাব') }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="order-4 bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">verified_user</span> {{ __t('নিরাপদ হস্তান্তরের অঙ্গীকার') }}
          </h2>
          <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> {{ __t('ফোন নম্বর কখনো প্রকাশ করা হয় না — সব সমন্বয় ইন-অ্যাপ চ্যাটে।') }}</li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> {{ __t('হস্তান্তর হয় যাচাইকৃত সেফ হাবে, মধ্যস্থতাকারীর উপস্থিতিতে।') }}</li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> {{ __t('৬-সংখ্যার PIN শুধু উপহারদাতা ও মধ্যস্থতাকারী যাচাই করেন।') }}</li>
          </ul>
        </div>
      </div>

      {{-- ডান পাশ --}}
      <aside class="contents lg:flex lg:flex-col lg:gap-5">
        <div class="order-3 lg:order-none bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex items-start gap-3">
            <x-avatar :user="$listing->donor" size="12" />
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('donors.show', $listing->donor) }}" class="font-label text-label-lg text-on-surface truncate hover:text-primary inline-flex items-center gap-1">
                  {{ $listing->donor->name }}
                </a>
                <span class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-0.5 font-label text-label-sm">
                  <span class="material-symbols-outlined text-[15px]">{{ $donorRoleIcon }}</span>{{ $donorRoleLabel }}
                </span>
                @if ($listing->donor->donorBadge())
                  <span class="rounded-full bg-secondary-fixed text-on-secondary-fixed px-2 py-0.5 font-label text-label-sm">{{ $listing->donor->donorBadge() }}</span>
                @endif
              </div>
              <p class="mt-0.5 font-body text-body-sm text-on-surface-variant">{{ __t('সদস্য') }} • {{ \App\Support\Locale::number($listing->donor->created_at?->locale(app()->getLocale())->translatedFormat('F Y') ?? '—') }}</p>
            </div>
            <a href="{{ route('donors.show', $listing->donor) }}" class="shrink-0 text-on-surface-variant" aria-label="{{ __t('দাতার প্রোফাইল দেখুন') }}"><span class="material-symbols-outlined">chevron_right</span></a>
          </div>

          {{-- দাতার মোট দান ও দোয়ার সংখ্যা --}}
          <div class="grid grid-cols-2 gap-2">
            <div class="rounded-xl bg-surface-container-low px-3 py-2 text-center">
              <p class="font-display text-title-lg text-primary leading-none">{{ \App\Support\Locale::number($listing->donor->giftsGivenCount()) }}</p>
              <p class="font-body text-[11px] text-on-surface-variant">{{ __t('মোট দান') }}</p>
            </div>
            <div class="rounded-xl bg-surface-container-low px-3 py-2 text-center">
              <p class="font-display text-title-lg text-secondary leading-none">{{ \App\Support\Locale::number($listing->donor->thanksReceivedCount()) }}</p>
              <p class="font-body text-[11px] text-on-surface-variant">{{ __t('দোয়া') }}</p>
            </div>
          </div>

          @auth
            @if (auth()->id() !== $listing->donor_id && $listing->status === 'approved')
              @if ($hasPendingRequest)
                <a href="{{ route('handovers.index') }}" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-secondary-fixed text-on-secondary-fixed px-4 py-3 font-label text-label-lg">
                  <span class="material-symbols-outlined">check</span>{{ __t('অনুরোধ পাঠানো') }}
                </a>
              @else
                <form method="POST" action="{{ route('gifts.request', $listing) }}" class="js-request"
                      data-listing-id="{{ $listing->slug }}" data-title="{{ rawurlencode(content_t($listing->title)) }}"
                      data-giver="{{ rawurlencode($listing->donor->name ?? 'প্রতিবেশী') }}" data-area="{{ rawurlencode($locationParts->first() ?? '') }}" data-image="{{ rawurlencode($listing->thumbUrl()) }}" data-allow-partial="{{ $listing->allow_partial ? '1' : '0' }}" data-quantity-available="{{ $listing->quantity_available }}" data-quantity-unit="{{ rawurlencode($listing->quantity_unit) }}">
                  @csrf
                  <button type="submit" data-request-btn="{{ $listing->slug }}" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-on-primary px-4 py-3 font-label text-label-lg hover:bg-primary-hover">
                    <span class="material-symbols-outlined">volunteer_activism</span>{{ __t('উপহারটি অনুরোধ করুন') }}
                  </button>
                </form>
              @endif
            @elseif (auth()->id() === $listing->donor_id)
              <div role="status" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-surface-container-low text-on-surface-variant px-4 py-3 font-body text-body-sm">
                <span class="material-symbols-outlined text-[18px]">info</span>
                {{ __t('নিজের উপহার নিজে অনুরোধ করা যাবে না।') }}
              </div>
            @endif
          @else
            <a href="{{ route('login') }}" data-guest-open="request" data-guest-listing="{{ $listing->slug }}"
               data-guest-title="{{ rawurlencode(content_t($listing->title)) }}"
               data-guest-giver="{{ rawurlencode(content_t($listing->donor->name ?? '', __t('প্রতিবেশী'))) }}"
               data-guest-area="{{ rawurlencode($locationParts->first() ?? '') }}" data-guest-image="{{ rawurlencode($listing->thumbUrl()) }}"
               class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-on-primary px-4 py-3 font-label text-label-lg">
              <span class="material-symbols-outlined">volunteer_activism</span>{{ __t('উপহারটি অনুরোধ করুন') }}
            </a>
          @endauth

          <div class="grid grid-cols-3 items-stretch gap-2">
            @auth
              <form method="POST" action="{{ route('thanks.toggle', $listing) }}" class="js-thanks h-full min-w-0" data-listing-id="{{ $listing->slug }}">
                @csrf
                <button type="submit" data-thanks-btn class="h-full min-h-[5rem] w-full flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 rounded-xl border px-1.5 sm:px-2 py-2 text-center leading-tight font-label text-[11px] sm:text-label-sm {{ $listing->thankedBy(auth()->user()) ? 'bg-secondary-fixed border-secondary text-on-secondary-fixed' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
                  <span class="material-symbols-outlined text-[18px] shrink-0">volunteer_activism</span>
                  <span data-thanks-label class="max-w-full break-words">{{ $listing->thankedBy(auth()->user()) ? __t('দোয়া পাঠানো হয়েছে') : __t('দোয়া পাঠান') }}</span>
                </button>
              </form>
              <form method="POST" action="{{ route('saved.toggle', $listing) }}" class="js-save h-full min-w-0" data-listing-id="{{ $listing->slug }}">
                @csrf
                <button type="submit" data-save-btn data-saved="{{ $saved ? '1' : '0' }}" class="h-full min-h-[5rem] w-full flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 rounded-xl border border-outline-variant px-1.5 sm:px-2 py-2 text-center leading-tight font-label text-[11px] sm:text-label-sm text-on-surface-variant hover:bg-surface-container">
                  <span class="material-symbols-outlined text-[18px] shrink-0" data-save-icon>{{ $saved ? 'bookmark_remove' : 'bookmark_add' }}</span>
                  <span data-save-label class="max-w-full break-words">{{ $saved ? __t('সেভ করা হয়েছে') : __t('সেভ করুন') }}</span>
                </button>
              </form>
            @else
              <a href="{{ route('login') }}" data-guest-open="thanks" data-guest-listing="{{ $listing->slug }}"
                 class="h-full min-h-[5rem] w-full flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 rounded-xl border border-outline-variant px-1.5 sm:px-2 py-2 text-center leading-tight font-label text-[11px] sm:text-label-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>{{ __t('দোয়া পাঠান') }}
              </a>
              <a href="{{ route('login') }}" data-guest-open="save" data-guest-listing="{{ $listing->slug }}" class="h-full min-h-[5rem] w-full flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 rounded-xl border border-outline-variant px-1.5 sm:px-2 py-2 text-center leading-tight font-label text-[11px] sm:text-label-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px] shrink-0">bookmark_add</span><span data-guest-save-label class="max-w-full break-words">{{ __t('সেভ করুন') }}</span>
              </a>
            @endauth
            <button type="button" data-share-gift data-url="{{ url()->current() }}" class="h-full min-h-[5rem] w-full flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 rounded-xl border border-outline-variant px-1.5 sm:px-2 py-2 text-center leading-tight font-label text-[11px] sm:text-label-sm text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[18px] shrink-0">share</span>{{ __t('শেয়ার') }}
            </button>
          </div>
          <div class="text-center pt-2 border-t border-outline-variant">
            <a href="{{ route('safety.report') }}" class="inline-flex items-center gap-1 text-tertiary hover:underline font-label text-label-sm rounded px-2 py-1">
              <span class="material-symbols-outlined text-[16px]">flag</span>{{ __t('সন্দেহজনক? রিপোর্ট করুন') }}
            </a>
          </div>
        </div>

        <div class="order-5 lg:order-none bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('পছন্দের সেফ হাব') }}</h2>
          @if ($listing->preferredHub)
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ place($listing->preferredHub) }}<br>
              {{ $listing->preferredHub->address_landmark_bn }} • {{ \App\Support\Locale::number($listing->preferredHub->operating_hours ?? '') }}
            </p>
            <a href="{{ route('hubs.show', $listing->preferredHub) }}" class="inline-flex items-center gap-1 text-primary font-label text-label-lg">
              {{ __t('হাবের বিস্তারিত') }} <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          @else
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সমন্বয়ের সময় নিকটস্থ যেকোনো সেফ হাব বেছে নেওয়া যাবে।') }}</p>
          @endif
        </div>
        <div class="order-6 lg:order-none">@include('partials.ads-slot', ['slot' => 'sidebar'])</div>
      </aside>
    </div>

    @if ($similar->isNotEmpty())
      <section class="space-y-4 pt-4">
        <x-section-heading title="{{ __t('একই ধরনের উপহার') }}" :link="route('listings.explore', ['category' => $listing->category->slug ?? null])" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach ($similar as $item)
            <x-gift-card :listing="$item" />
          @endforeach
        </div>
      </section>
    @endif
  </div>

  @if ($lightboxImage)
    <div class="hidden fixed inset-0 z-[90] bg-black/90 p-4 sm:p-8 items-center justify-center" role="dialog" aria-modal="true" aria-label="{{ __t('উপহারের ছবি') }}" data-gift-lightbox>
      <button type="button" data-lightbox-close class="absolute top-4 right-4 rounded-full bg-white/15 text-white p-2" aria-label="{{ __t('বন্ধ করুন') }}"><span class="material-symbols-outlined">close</span></button>
      <img data-lightbox-image src="" alt="" class="max-h-full max-w-full object-contain rounded-lg">
    </div>
  @endif

  @if ($canRequest && !$hasPendingRequest)
    <div class="lg:hidden fixed inset-x-0 z-[41] bg-surface-container-lowest/95 backdrop-blur border-t border-outline-variant px-4 py-3" style="bottom: calc(4rem + env(safe-area-inset-bottom));">
      @auth
        <form method="POST" action="{{ route('gifts.request', $listing) }}" class="js-request max-w-3xl mx-auto"
              data-listing-id="{{ $listing->slug }}" data-title="{{ rawurlencode(content_t($listing->title)) }}"
              data-giver="{{ rawurlencode($listing->donor->name ?? 'প্রতিবেশী') }}" data-area="{{ rawurlencode($locationParts->first() ?? '') }}" data-image="{{ rawurlencode($listing->thumbUrl()) }}" data-allow-partial="{{ $listing->allow_partial ? '1' : '0' }}" data-quantity-available="{{ $listing->quantity_available }}" data-quantity-unit="{{ rawurlencode($listing->quantity_unit) }}">
          @csrf
          <button type="submit" data-request-btn="{{ $listing->slug }}" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-on-primary px-4 py-3 font-label text-label-lg shadow">
            <span class="material-symbols-outlined">volunteer_activism</span>{{ __t('উপহারটি অনুরোধ করুন') }}
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" data-guest-open="request" data-guest-listing="{{ $listing->slug }}"
           data-guest-title="{{ rawurlencode(content_t($listing->title)) }}"
           data-guest-giver="{{ rawurlencode(content_t($listing->donor->name ?? '', __t('প্রতিবেশী'))) }}"
           data-guest-area="{{ rawurlencode($locationParts->first() ?? '') }}" data-guest-image="{{ rawurlencode($listing->thumbUrl()) }}"
           class="max-w-3xl mx-auto w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-on-primary px-4 py-3 font-label text-label-lg shadow">
          <span class="material-symbols-outlined">volunteer_activism</span>{{ __t('উপহারটি অনুরোধ করুন') }}
        </a>
      @endauth
    </div>
  @endif
@endsection
