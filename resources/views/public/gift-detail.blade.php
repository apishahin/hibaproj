@extends('layouts.public')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
      <a href="{{ route('home') }}" class="hover:text-primary">{{ __t('হোম') }}</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <a href="{{ route('listings.explore') }}" class="hover:text-primary">{{ __t('উপহার খুঁজুন') }}</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface">{{ content_t($listing->title) }}</span>
    </nav>

    <div class="grid lg:grid-cols-[1.4fr_1fr] gap-8">
      {{-- বাম পাশ --}}
      <div class="space-y-6">
        <x-gift-media :listing="$listing" class="w-full h-72 sm:h-96 rounded-xl border border-outline-variant" />

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex flex-wrap items-center gap-2">
            <x-status-chip tone="warning" icon="auto_awesome">{{ $listing->conditionLabel() }}</x-status-chip>
            <x-status-chip tone="success" icon="menu_book">{{ place($listing->category, 'সাধারণ') }}</x-status-chip>
            <x-status-chip tone="neutral" icon="schedule">{{ __t('প্রকাশিত') }} {{ $listing->approved_at?->locale(app()->getLocale())->diffForHumans() ?? 'সদ্য' }}</x-status-chip>
          </div>

          <h1 class="font-headline text-headline-lg text-on-surface">{{ content_t($listing->title) }}</h1>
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

          <dl class="grid grid-cols-2 gap-4 pt-2 border-t border-outline-variant font-body text-body-sm">
            <div class="col-span-2">
              <dt class="text-on-surface-variant">{{ __t('দাতা যেভাবে দিতে চান') }}</dt>
              <dd class="flex flex-wrap gap-1.5 mt-1">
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
                    <span class="material-symbols-outlined text-[15px]">handshake</span>{{ __t('ব্যক্তি-থেকে-ব্যক্তি') }}
                  </span>
                @endif
              </dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">{{ __t('এলাকা') }}</dt>
              <dd class="text-on-surface font-medium">
                {{ place($listing->district, '—') }}{{ $listing->upazila ? ', '.place($listing->upazila) : '' }}{{ $listing->union ? ', '.place($listing->union) : '' }}
              </dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">{{ __t('পছন্দের সেফ হাব') }}</dt>
              <dd class="text-on-surface font-medium">{{ place($listing->preferredHub, 'যেকোনো নিকটস্থ হাব') }}</dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">{{ __t('অবস্থা') }}</dt>
              <dd class="text-on-surface font-medium">{{ $listing->statusLabel() }}</dd>
            </div>
          </dl>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-3">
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
      <aside class="space-y-5">
        @include('partials.ads-slot', ['slot' => 'sidebar'])
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex items-start gap-3">
            <x-avatar :user="$listing->donor" size="12" />
            <div class="min-w-0">
              <a href="{{ route('donors.show', $listing->donor) }}" class="font-label text-label-lg text-on-surface truncate hover:text-primary inline-flex items-center gap-1">
                {{ $listing->donor->name }}
                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">chevron_right</span>
              </a>
              <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1 flex-wrap">
                <span class="material-symbols-outlined text-[16px] text-primary">verified</span>
                {{ $listing->donor->trustLabel() }}
                @if ($listing->donor->donorBadge())
                  · <span class="rounded-full bg-secondary-fixed text-on-secondary-fixed px-2 py-0.5 font-label text-label-sm">{{ $listing->donor->donorBadge() }}</span>
                @endif
              </p>
            </div>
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

          {{-- অনুরোধ + দোয়া --}}
          <div class="grid grid-cols-2 gap-2">
            @auth
              @if (auth()->id() === $listing->donor_id)
                <a href="{{ route('listings.edit', $listing) }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-surface-container text-on-surface px-3 py-2.5 font-label text-label-md">
                  <span class="material-symbols-outlined text-[18px]">edit</span> {{ __t('সম্পাদনা') }}
                </a>
              @elseif ($listing->status === 'approved')
                @if (\App\Support\GiftRequestState::pending($listing, auth()->user()))
                  <a href="{{ route('handovers.index') }}"
                     class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-secondary-fixed text-on-secondary-fixed px-3 py-2.5 font-label text-label-md">
                    <span class="material-symbols-outlined text-[18px]">check</span> {{ __t('অনুরোধ পাঠানো') }}
                  </a>
                @else
                  <form method="POST" action="{{ route('gifts.request', $listing) }}" class="contents js-request"
                        data-listing-id="{{ $listing->slug }}" data-title="{{ rawurlencode(content_t($listing->title)) }}"
                        data-giver="{{ rawurlencode($listing->donor->name ?? 'প্রতিবেশী') }}"
                        data-area="{{ rawurlencode(place($listing->district)) }}">
                    @csrf
                    <button type="submit" data-request-btn="{{ $listing->slug }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary text-on-primary px-3 py-2.5 font-label text-label-md hover:bg-primary-hover">
                      <span class="material-symbols-outlined text-[18px]">pan_tool_alt</span> {{ __t('অনুরোধ') }}
                    </button>
                  </form>
                @endif
              @else
                <span class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-surface-container text-on-surface-variant px-3 py-2.5 font-label text-label-md">
                  <span class="material-symbols-outlined text-[18px]">info</span> {{ $listing->statusLabel() }}
                </span>
              @endif
            @else
              {{-- v25.8 — অতিথি: লগইন পাতায় নয়, পপআপ --}}
              <a href="{{ route('login') }}" data-guest-open="request" data-guest-listing="{{ $listing->slug }}"
                 data-guest-title="{{ rawurlencode(content_t($listing->title)) }}"
                 data-guest-giver="{{ rawurlencode(content_t($listing->donor->name ?? '', __t('প্রতিবেশী'))) }}"
                 data-guest-area="{{ rawurlencode($listing->district->name_bn ?? '') }}"
                 class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary text-on-primary px-3 py-2.5 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">pan_tool_alt</span> {{ __t('অনুরোধ') }}
              </a>
            @endauth
            @auth
              <form method="POST" action="{{ route('thanks.toggle', $listing) }}" class="contents js-thanks"
                    data-listing-id="{{ $listing->slug }}">
                @csrf
                <button type="submit" data-thanks-btn class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2.5 font-label text-label-md
                        {{ $listing->thankedBy(auth()->user()) ? 'bg-secondary-fixed border-secondary text-on-secondary-fixed' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
                  <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                  <span data-thanks-label>{{ $listing->thankedBy(auth()->user()) ? 'দোয়া হয়েছে' : 'দোয়া' }}</span>
                </button>
              </form>
            @else
              <a href="{{ route('login') }}" data-guest-open="thanks" data-guest-listing="{{ $listing->slug }}"
                 class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-outline-variant px-3 py-2.5 font-label text-label-md text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px]">volunteer_activism</span> {{ __t('দোয়া') }}
              </a>
            @endauth
          </div>

          @auth
            <form method="POST" action="{{ route('saved.toggle', $listing) }}" class="js-save" data-listing-id="{{ $listing->slug }}">
              @csrf
              <button type="submit" data-save-btn data-saved="{{ $saved ? '1' : '0' }}" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
                <span class="material-symbols-outlined" data-save-icon>{{ $saved ? 'bookmark_remove' : 'bookmark_add' }}</span>
                <span data-save-label>{{ $saved ? 'সংরক্ষণ থেকে সরান' : 'সংরক্ষণ করুন' }}</span>
              </button>
            </form>
            @if (auth()->id() === $listing->donor_id)
              <a href="{{ route('listings.edit', $listing) }}" class="w-full inline-flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2.5 font-label text-label-lg">
                <span class="material-symbols-outlined">edit</span> {{ __t('তালিকা সম্পাদনা') }}
              </a>
            @endif
          @else
            <a href="{{ route('login') }}" data-guest-open="request" data-guest-listing="{{ $listing->slug }}"
               data-guest-title="{{ rawurlencode(content_t($listing->title)) }}"
               data-guest-giver="{{ rawurlencode(content_t($listing->donor->name ?? '', __t('প্রতিবেশী'))) }}"
               data-guest-area="{{ rawurlencode($listing->district->name_bn ?? '') }}"
               class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
              <span class="material-symbols-outlined">login</span> {{ __t('যোগাযোগের অনুরোধ পাঠান') }}
            </a>
            <p class="font-body text-body-sm text-on-surface-variant text-center">{{ __t('যোগাযোগের অনুরোধ পাঠাতে লগইন প্রয়োজন — আপনার ফোন নম্বর গোপন থাকবে।') }}</p>
          @endauth
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('পছন্দের সেফ হাব') }}</h2>
          @if ($listing->preferredHub)
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ place($listing->preferredHub) }}<br>
              {{ $listing->preferredHub->address_landmark_bn }} • {{ $listing->preferredHub->operating_hours }}
            </p>
            <a href="{{ route('hubs.show', $listing->preferredHub) }}" class="inline-flex items-center gap-1 text-primary font-label text-label-lg">
              {{ __t('হাবের বিস্তারিত') }} <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          @else
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সমন্বয়ের সময় নিকটস্থ যেকোনো সেফ হাব বেছে নেওয়া যাবে।') }}</p>
          @endif
        </div>
      </aside>
    </div>

    @if ($similar->isNotEmpty())
      <section class="space-y-4 pt-4">
        <x-section-heading title="{{ __t('একই ধরনের উপহার') }}" subtitle="Similar gifts" :link="route('listings.explore', ['category' => $listing->category->slug ?? null])" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach ($similar as $item)
            <x-gift-card :listing="$item" />
          @endforeach
        </div>
      </section>
    @endif
  </div>
@endsection
