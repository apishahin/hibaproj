<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant" aria-label="সদস্য নেভিগেশন">
  <div class="grid grid-cols-5" style="padding-bottom: env(safe-area-inset-bottom)">
    @foreach ([
      ['dashboard', 'dashboard', 'হোম'],
      ['listings.explore', 'search', 'খুঁজুন'],
      ['listings.create', 'add_circle', 'দিন'],
      ['handovers.index', 'handshake', 'হস্তান্তর'],
      ['notifications.index', 'notifications', 'খবর'],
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
