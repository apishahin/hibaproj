<header class="relative z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm lg:sticky lg:top-0" data-component-id="member-header">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <a href="{{ $back ?? route('dashboard') }}" aria-label="{{ __t('পেছনে যান') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">arrow_back</span>
      </a>

      {{-- v18 — হোমপেজ সব সময় উপরে-বাঁয়ে (পেছনের তীরের পাশে) --}}
      <a href="{{ route('home') }}" aria-label="{{ __t('হোমপেজ') }}" title="{{ __t('হোমপেজ') }}"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-2.5 py-2 text-on-surface-variant hover:bg-surface-container hover:text-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined text-[20px]">home</span>
        <span class="hidden sm:inline font-label text-label-sm">{{ __t('হোমপেজ') }}</span>
      </a>
      <div class="flex flex-col">
        <span class="font-headline text-title-md text-on-surface leading-tight">{{ $heading }}</span>
        <span class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ $subheading }}</span>
      </div>
    </div>

    <div class="flex items-center gap-1 sm:gap-2">
      {{-- v25.2 — মোবাইলে হেডারে বার্তা/ভাষা আইকন নেই; নিচের নেভ ও ড্রয়ারেই আছে --}}
      <span class="hidden lg:inline-flex">@include('partials.header-messages')</span>
      <span class="hidden lg:inline-flex">@include('partials.locale-switcher', ['context' => 'member'])</span>
      <a href="{{ route('notifications.index') }}" aria-label="{{ __t('নোটিফিকেশন') }}" data-bell-count-wrap
         class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">
        <span class="material-symbols-outlined text-[22px]">notifications</span>
        @auth
          @php($unread = \App\Http\Controllers\MessageController::counts(auth()->user())['notifications'] ?? 0)
          <span data-bell-count
                class="{{ $unread ? '' : 'hidden' }} absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-tertiary text-on-tertiary font-label text-[11px] leading-[18px] text-center"></span>
        @endauth
      </a>

      <span class="hidden lg:inline-flex">@include('partials.user-menu')</span>
    </div>
  </div>
</header>
