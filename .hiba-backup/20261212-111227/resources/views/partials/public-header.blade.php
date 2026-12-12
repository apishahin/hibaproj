<header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm" data-component-id="public-header">
  <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">
    <div class="flex items-center gap-1.5 sm:gap-3 min-w-0">
      <button type="button" id="mobile-menu-open" aria-label="নেভিগেশন মেনু খুলুন" aria-expanded="false" aria-controls="mobile-drawer" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 min-w-0">
        @if (\App\Support\Theme::logoSvg())
          <img src="{{ \App\Support\Theme::logoSvg() }}" alt="{{ settings('site.name') ?: 'হীবা' }}" class="w-9 h-9 rounded-xl object-contain bg-white border border-outline-variant p-0.5 shadow-sm">
        @else
          <div class="w-9 h-9 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">{{ settings('site.logo_icon') ?: 'volunteer_activism' }}</span>
          </div>
        @endif
        <div class="hidden sm:flex flex-col min-w-0">
          <span class="font-headline text-title-md text-on-surface leading-none">{{ settings('site.name') ?: 'হীবা' }}</span>
          <span class="hidden sm:block font-bilingual text-bilingual-hint text-on-surface-variant truncate max-w-[9rem] sm:max-w-none">{{ settings('site.tagline_en') ?: 'Hiba • প্রতিবেশী সহযোগিতা' }}</span>
        </div>
      </a>
    </div>

    <nav aria-label="প্রধান নেভিগেশন" class="hidden lg:flex items-center gap-6">
      @php
        $navLinks = collect(settings('nav.links') ?? [])
            ->filter(fn ($l) => ($l['visible'] ?? true) && Route::has($l['route'] ?? ''))
            ->values();
        if ($navLinks->isEmpty()) {
            $navLinks = collect([
                ['route' => 'home', 'label' => 'হোম'],
                ['route' => 'listings.explore', 'label' => 'উপহার খুঁজুন'],
                ['route' => 'wishes.index', 'label' => 'উইশলিস্ট'],
                ['route' => 'hubs.index', 'label' => 'সেফ হাব'],
                ['route' => 'pages.how', 'label' => 'কিভাবে কাজ করে'],
            ]);
        }
        $menuPages = \App\Models\CmsPage::inMenu();
      @endphp
      @foreach ($navLinks as $link)
        @php([$r, $label] = [$link['route'], $link['label']])
        @if (Route::has($r))
          <a href="{{ route($r) }}" @if ($active === $r) aria-current="page" @endif
             class="font-label text-label-lg py-1 border-b-2 {{ $active === $r ? 'text-primary border-primary' : 'text-on-surface-variant border-transparent hover:text-primary' }}">{{ __t($label) }}</a>
        @endif
      @endforeach
      @foreach ($menuPages as $menuPage)
        <a href="{{ route('cms.show', $menuPage->slug) }}"
           class="font-label text-label-lg py-1 border-b-2 {{ request()->is('p/'.$menuPage->slug) ? 'text-primary border-primary' : 'text-on-surface-variant border-transparent hover:text-primary' }}">{{ __t($menuPage->menuLabel()) }}</a>
      @endforeach
    </nav>

    <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
      @include('partials.locale-switcher', ['context' => 'public'])
      {{-- v17 — হোমপেজে লোকেশন আইকন নেই; অন্য পাতায় থাকলে হালকা লেখা, কোনো পপআপ নয় --}}
      @unless (request()->routeIs('home'))
        <a href="{{ route('listings.explore') }}" id="hiba-loc-btn"
           class="hidden md:inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container"
           title="{{ __('আপনার এলাকা') }}">
          <span class="material-symbols-outlined text-[18px]">my_location</span>
          <span data-geo-label>{{ session('geo.district') ?? 'আমার এলাকা' }}</span>
        </a>
      @endunless
      @auth
        <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
          <span class="material-symbols-outlined">dashboard</span><span>{{ __t('ড্যাশবোর্ড') }}</span>
        </a>
        @include('partials.user-menu')
      @else
        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
          <span class="material-symbols-outlined">login</span><span>{{ __t('লগইন') }}</span>
        </a>
      @endauth
      <a href="{{ route('listings.create') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2 font-label text-label-lg shadow-sm transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">add_circle</span><span>{{ __t('উপহার দিন') }}</span>
      </a>
    </div>
  </div>
</header>
