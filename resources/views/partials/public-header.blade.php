<header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm" data-component-id="public-header">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <button type="button" id="mobile-menu-open" aria-label="নেভিগেশন মেনু খুলুন" aria-expanded="false" aria-controls="mobile-drawer" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <a href="{{ route('home') }}" class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-sm">
          <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline text-title-md text-on-surface leading-none">হীবা</span>
          <span class="font-bilingual text-bilingual-hint text-on-surface-variant">Hiba • প্রতিবেশী সহযোগিতা</span>
        </div>
      </a>
    </div>

    <nav aria-label="প্রধান নেভিগেশন" class="hidden lg:flex items-center gap-6">
      @foreach ([
        ['home', 'হোম'],
        ['listings.explore', 'উপহার খুঁজুন'],
        ['wishes.index', 'উইশলিস্ট'],
        ['hubs.index', 'সেফ হাব'],
        ['pages.how', 'কিভাবে কাজ করে'],
      ] as [$r, $label])
        @if (Route::has($r))
          <a href="{{ route($r) }}" @if ($active === $r) aria-current="page" @endif
             class="font-label text-label-lg py-1 border-b-2 {{ $active === $r ? 'text-primary border-primary' : 'text-on-surface-variant border-transparent hover:text-primary' }}">{{ $label }}</a>
        @endif
      @endforeach
    </nav>

    <div class="flex items-center gap-2 sm:gap-3">
      @auth
        <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
          <span class="material-symbols-outlined">dashboard</span><span>ড্যাশবোর্ড</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
            <span class="material-symbols-outlined">logout</span><span>বের হন</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
          <span class="material-symbols-outlined">login</span><span>প্রবেশ করুন</span>
        </a>
      @endauth
      <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2 font-label text-label-lg shadow-sm transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">add_circle</span><span>উপহার দিন</span>
      </a>
    </div>
  </div>
</header>
