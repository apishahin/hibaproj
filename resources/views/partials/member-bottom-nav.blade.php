<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant" aria-label="{{ __t('সদস্য নেভিগেশন') }}">
  <div class="grid grid-cols-5" style="padding-bottom: env(safe-area-inset-bottom)">
    @foreach ([
      ['home', 'home', __t('হোম')],
      ['stories.index', 'volunteer_activism', __t('গল্প')],
      ['listings.create', 'add_circle', __t('উপহার')],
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

    @php($onHandovers = ($activeNav ?? '') !== '' ? ($activeNav === 'handovers.index') : request()->routeIs('handovers.*'))
    <a href="{{ route('handovers.index') }}" class="flex flex-col items-center gap-1 py-2.5 font-label text-label-sm {{ $onHandovers ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" @if ($onHandovers) aria-current="page" @endif>
      <span class="material-symbols-outlined">handshake</span><span>{{ __t('হস্তান্তর') }}</span>
    </a>

    <button type="button" data-mobile-user-menu-toggle aria-expanded="false" aria-controls="hiba-mobile-user-menu"
            class="relative flex flex-col items-center gap-1 py-2.5 font-label text-label-sm text-on-surface-variant no-underline" style="text-decoration:none">
      <span class="material-symbols-outlined">person</span>
      <span>{{ app()->getLocale() === 'en' ? 'Me' : __t('আমি') }}</span>
    </button>
  </div>
</nav>

@include('partials.mobile-user-menu')
