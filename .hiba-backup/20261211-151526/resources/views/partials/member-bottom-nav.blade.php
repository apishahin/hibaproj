<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant" aria-label="সদস্য নেভিগেশন">
  <div class="grid grid-cols-5">
    @foreach ([
      ['dashboard', 'dashboard', 'হোম'],
      ['listings.explore', 'search', 'খুঁজুন'],
      ['listings.create', 'add_circle', 'দিন'],
      ['handovers.index', 'handshake', 'হস্তান্তর'],
      ['notifications.index', 'notifications', 'খবর'],
    ] as [$r, $icon, $label])
      <a href="{{ Route::has($r) ? route($r) : '#' }}" class="flex flex-col items-center gap-1 py-2.5 font-label text-label-sm {{ ($activeNav ?? '') === $r ? 'text-primary' : 'text-on-surface-variant' }}">
        <span class="material-symbols-outlined">{{ $icon }}</span><span>{{ $label }}</span>
      </a>
    @endforeach
  </div>
</nav>
