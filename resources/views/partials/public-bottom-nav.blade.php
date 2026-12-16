{{--
  মোবাইলের নিচের নেভিগেশন বার — hibav2 রিপোর partials/mobile-nav.blade.php থেকে আনা।
  · পাবলিক পেজেও দেখায় (আগে শুধু সদস্য পাতায় ছিল — ফোনে হোমপেজ থেকে বেরোনোর পথই ছিল না)
  · মাঝের উঁচু "দিন" বাটনটি নিজের সেলে থাকে, তাই কখনো কোণায় গিয়ে আটকে যায় না
  · lg (১০২৪px) থেকে উপরে লুকিয়ে যায়, কারণ সেখানে ডেস্কটপ হেডারই নেভিগেশন
--}}
@php
  $route = request()->route()?->getName() ?? '';
  $onHome = $route === 'home';
  $onExplore = in_array($route, ['listings.explore', 'listings.show', 'listings.show.slug'], true);
  $onHandovers = in_array($route, ['handovers.index', 'handovers.show', 'saved.index', 'notifications.index'], true);
  $onMe = in_array($route, ['dashboard', 'settings.profile'], true);

  $cell = 'flex flex-col items-center justify-center gap-0.5 flex-1 h-full transition-colors';
  $idle = 'text-on-surface-variant';
  $active = 'text-primary font-semibold';
@endphp

<nav id="public-bottom-nav"
     class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest/95 backdrop-blur-xl border-t border-outline-variant shadow-[0_-2px_12px_rgba(0,0,0,0.05)]"
     style="padding-bottom: env(safe-area-inset-bottom)"
     aria-label="{{ __t('প্রধান মোবাইল নেভিগেশন') }}">
  <div class="relative flex items-center justify-between h-16 max-w-[520px] mx-auto px-1">

    <a href="{{ route('home') }}" data-prefetch class="{{ $cell }} {{ $onHome ? $active : $idle }}"
       @if ($onHome) aria-current="page" @endif>
      <span class="material-symbols-outlined text-[24px]">home</span>
      <span class="font-label text-label-sm">{{ __t('হোম') }}</span>
    </a>

    @auth
      <a href="{{ route('stories.index') }}" class="{{ $cell }} {{ $route === 'stories.index' ? $active : $idle }}">
        <span class="material-symbols-outlined text-[24px]">volunteer_activism</span>
        <span class="font-label text-label-sm">{{ __t('গল্প') }}</span>
      </a>
    @else
      <a href="{{ route('listings.explore') }}" data-prefetch class="{{ $cell }} {{ $onExplore ? $active : $idle }}"
         @if ($onExplore) aria-current="page" @endif>
        <span class="material-symbols-outlined text-[24px]">explore</span>
        <span class="font-label text-label-sm">{{ __t('খুঁজুন') }}</span>
      </a>
    @endauth

    {{-- মাঝের উঁচু বাটন --}}
    {{-- v25.2 — মাঝের সেল একটু চওড়া, যাতে “উপহার” লেখাটা বাটনের ভেতরেই থাকে --}}
    <div class="flex-[1.35] flex justify-center items-center min-w-0">
      <a href="{{ route('listings.create') }}"
         class="relative -top-4 inline-flex items-center gap-1 rounded-full bg-primary-container text-on-primary px-3 py-2 shadow-[0_6px_16px_rgba(13,114,92,0.3)] active:scale-95 transition-transform whitespace-nowrap max-w-full"
         aria-label="{{ __t('উপহার দিন') }}">
        <span class="material-symbols-outlined text-[20px]">add</span>
        {{-- v25.2 — “দিন” একা अस्पष्ट লাগত, তাই পুরো “উপহার” লেখা --}}
        <span class="font-label text-label-md pr-0.5">{{ __t('উপহার') }}</span>
      </a>
    </div>

    @auth
      <a href="{{ route('handovers.index') }}" class="{{ $cell }} {{ $onHandovers ? $active : $idle }}">
        <span class="material-symbols-outlined text-[24px]">handshake</span>
        <span class="font-label text-label-sm">{{ __t('হস্তান্তর') }}</span>
      </a>

      <button type="button" class="{{ $cell }} {{ $onMe ? $active : $idle }} no-underline" style="text-decoration:none"
              data-mobile-user-menu-toggle aria-expanded="false" aria-controls="hiba-mobile-user-menu">
        <span class="material-symbols-outlined text-[24px]">person</span>
        <span class="font-label text-label-sm">{{ app()->getLocale() === 'en' ? 'Me' : __t('আমি') }}</span>
      </button>
    @else
      <a href="{{ route('stories.index') }}" class="{{ $cell }} {{ $route === 'stories.index' ? $active : $idle }}">
        <span class="material-symbols-outlined text-[24px]">volunteer_activism</span>
        <span class="font-label text-label-sm">{{ __t('গল্প') }}</span>
      </a>

      <a href="{{ route('login') }}" class="{{ $cell }} {{ $route === 'login' ? $active : $idle }}"
         @if ($route === 'login') aria-current="page" @endif>
        <span class="material-symbols-outlined text-[24px]">login</span>
        <span class="font-label text-label-sm">{{ __t('লগইন') }}</span>
      </a>
    @endauth
  </div>
</nav>

@include('partials.mobile-user-menu')
