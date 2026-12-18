<header class="relative z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm lg:sticky lg:top-0">
  <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">
    <div class="flex min-w-0 flex-1 items-center gap-1.5 sm:gap-3">
      <button type="button" data-admin-nav-open aria-expanded="false" aria-controls="admin-mobile-nav" aria-label="{{ __t('অ্যাডমিন মেনু খুলুন') }}" class="inline-flex lg:hidden h-10 w-10 shrink-0 items-center justify-center rounded-xl text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <a href="{{ route('admin.dashboard') }}" aria-label="{{ __t('ওভারভিউতে ফিরুন') }}" class="hidden lg:inline-flex items-center justify-center w-10 h-10 rounded-xl text-on-surface hover:bg-surface-container"><span class="material-symbols-outlined">arrow_back</span></a>
      <div class="flex min-w-0 flex-col">
        <span class="truncate font-headline text-title-md text-on-surface leading-tight">{{ __t($heading) }}</span>
        <span class="hidden sm:block truncate font-bilingual text-bilingual-hint text-on-surface-variant">{{ __t($subheading) }}</span>
      </div>
    </div>
    <div class="flex shrink-0 items-center gap-1 sm:gap-3">
      <span class="hidden sm:inline-flex items-center gap-1.5 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-md">
        <span class="material-symbols-outlined text-[16px]">admin_panel_settings</span> {{ __t('প্রশাসক') }}
      </span>
      {{-- v22 — অ্যাডমিনও সহজে বার্তা দেখতে পারেন --}}
      @include('partials.header-messages')
      @include('partials.header-notifications')
      <span class="hidden sm:inline-flex">@include('partials.locale-switcher', ['context' => 'admin'])</span>
      <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-container-low border border-outline-variant text-on-surface hover:bg-surface-container"><span class="material-symbols-outlined">public</span></a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" aria-label="{{ __t('বের হন') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-container-low border border-outline-variant text-on-surface hover:bg-surface-container"><span class="material-symbols-outlined">logout</span></button>
      </form>
    </div>
  </div>
</header>
