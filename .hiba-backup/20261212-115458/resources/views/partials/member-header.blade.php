<header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm" data-component-id="member-header">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <a href="{{ $back ?? route('dashboard') }}" aria-label="পেছনে যান" class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">arrow_back</span>
      </a>

      {{-- v18 — হোমপেজ সব সময় উপরে-বাঁয়ে (পেছনের তীরের পাশে) --}}
      <a href="{{ route('home') }}" aria-label="হোমপেজ" title="হোমপেজ"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-2.5 py-2 text-on-surface-variant hover:bg-surface-container hover:text-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined text-[20px]">home</span>
        <span class="hidden sm:inline font-label text-label-sm">হোমপেজ</span>
      </a>
      <div class="flex flex-col">
        <span class="font-headline text-title-md text-on-surface leading-tight">{{ $heading }}</span>
        <span class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ $subheading }}</span>
      </div>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
      <div class="inline-flex items-center bg-surface-container rounded-xl p-1 border border-outline-variant" role="group" aria-label="ভাষা পরিবর্তন করুন">
        <button type="button" data-lang="bn" aria-pressed="true" class="bg-surface-container-lowest text-on-surface shadow-sm rounded-lg px-2.5 py-1 font-label text-label-sm">বাং</button>
        <button type="button" data-lang="en" aria-pressed="false" class="text-on-surface-variant hover:text-on-surface rounded-lg px-2.5 py-1 font-label text-label-sm">EN</button>
      </div>
      <a href="{{ route('notifications.index') }}" aria-label="নোটিফিকেশন" class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-container-low border border-outline-variant text-on-surface hover:bg-surface-container">
        <span class="material-symbols-outlined">notifications</span>
        @auth
          @php($unread = auth()->user()->unreadNotifications->count())
          @if ($unread)
            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-tertiary" aria-hidden="true"></span>
          @endif
        @endauth
      </a>

      @include('partials.user-menu')
    </div>
  </div>
</header>
