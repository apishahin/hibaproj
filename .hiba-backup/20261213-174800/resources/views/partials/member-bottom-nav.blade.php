<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant" aria-label="{{ __t('সদস্য নেভিগেশন') }}">
  <div class="grid grid-cols-5" style="padding-bottom: env(safe-area-inset-bottom)">
    @foreach ([
      ['dashboard', 'dashboard', __t('হোম')],
      ['listings.explore', 'search', __t('খুঁজুন')],
      ['listings.create', 'add_circle', __t('উপহার')],
      ['handovers.index', 'handshake', __t('হস্তান্তর')],
    ] as [$r, $icon, $label])
      @php
        // কোন আইটেম চালু: পাতা থেকে দেওয়া $activeNav, নাহলে রুটের নাম
        $isOn = ($activeNav ?? '') !== '' ? ($activeNav === $r) : (request()->routeIs($r) || request()->routeIs(str_replace('.index', '.*', $r)));
      @endphp
      <a href="{{ Route::has($r) ? route($r) : '#' }}" class="flex flex-col items-center gap-1 py-2.5 font-label text-label-sm {{ $isOn ? 'text-primary font-semibold' : 'text-on-surface-variant' }}"
         @if ($isOn) aria-current="page" @endif>
        <span class="material-symbols-outlined">{{ $icon }}</span><span>{{ $label }}</span>
      </a>
    @endforeach

    {{-- v25 — “বার্তা” এখন চ্যাট ডক খোলে, পাতা বদলায় না (পুরো পাতা চাইলে ডকের ভেতরের লিংক) --}}
    @php($onMessages = ($activeNav ?? '') !== '' ? ($activeNav === 'messages.index') : request()->routeIs('messages.*'))
    <button type="button" id="hiba-mobile-messages-btn" data-chat-toggle
            data-messages-button data-unread-url="{{ route('messages.unread') }}"
            onclick="window.dispatchEvent(new CustomEvent('hiba-open-chat'))"
            aria-controls="hiba-chat-dock" aria-label="{{ __t('বার্তা') }}"
            class="relative flex flex-col items-center gap-1 py-2.5 font-label text-label-sm {{ $onMessages ? 'text-primary font-semibold' : 'text-on-surface-variant' }}">
      <span class="relative inline-flex">
        <span class="material-symbols-outlined">forum</span>
        <span data-messages-count class="hidden absolute -top-1 -right-2 min-w-[16px] h-[16px] px-0.5 rounded-full bg-error text-on-error font-label text-[10px] leading-[16px] text-center"></span>
      </span>
      <span>{{ __t('বার্তা') }}</span>
    </button>
  </div>
</nav>
