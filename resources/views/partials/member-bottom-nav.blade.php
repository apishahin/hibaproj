<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant" aria-label="{{ __t('সদস্য নেভিগেশন') }}">
  <div class="grid grid-cols-5" style="padding-bottom: env(safe-area-inset-bottom)">
    @foreach ([
      ['dashboard', 'dashboard', __t('হোম')],
      ['listings.explore', 'search', __t('খুঁজুন')],
      ['listings.create', 'add_circle', __t('দিন')],
      ['handovers.index', 'handshake', __t('হস্তান্তর')],
      ['messages.index', 'forum', __t('বার্তা')],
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
  </div>
</nav>
