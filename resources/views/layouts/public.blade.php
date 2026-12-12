@php($pageTitle = $title ?? __t('হীবা (Hiba)'))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ \App\Support\Seo::title($pageTitle ?? null) }}</title>
  @include('partials.seo-meta')
  @include('partials.pwa-head')
  @include('partials.geo-instant')
  {{-- v25 — ইনলাইন স্ক্রিপ্টে __t(...) ব্যবহারের জন্য (আগে এটা ডিফাইনই ছিল না) --}}
  <script>
    window.__t = function (s) {
      if (typeof s !== 'string') return s;
      var map = @json(app()->getLocale() === 'en' ? (\Illuminate\Support\Facades\Lang::get('ui') ?? []) : []);
      return Object.prototype.hasOwnProperty.call(map, s) ? map[s] : s;
    };
  </script>
  @if (setting_bool('font.load_google', true))
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', setting('font.family', 'Noto Sans Bengali')) }}:wght@400;500;600;700&family={{ str_replace(' ', '+', setting('font.heading_family') ?: setting('font.family', 'Noto Sans Bengali')) }}:wght@600;700&display=swap">
  @endif
  @include('partials.ad-head')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  {{-- অ্যাডমিন-নিয়ন্ত্রিত থিম: রঙ, কোণ, ফন্ট স্কেল --}}
  <style id="hiba-theme">{!! \App\Support\Theme::css() !!}</style>
</head>
<body class="bg-surface text-on-surface font-body text-body-md antialiased min-h-screen flex flex-col overflow-x-hidden {{ request()->routeIs('home') ? 'home-page' : '' }}">
  @include('partials.public-header', ['active' => $activeNav ?? ''])
  @include('partials.mobile-drawer', ['active' => $activeNav ?? ''])
  @include('partials.geo-access')

  <main class="flex-1 pb-24 lg:pb-12 {{ request()->routeIs('home') ? 'home-canvas' : '' }}">
    @include('partials.flash')
    @yield('content')
  </main>

  @include('partials.ads-slot', ['slot' => 'footer'])
  @include('partials.public-footer')
  {{-- v17 — লোকেশন পপআপ/আইকন হোমপেজে নেই; শুধু দরকারি জায়গায় ক্যাসকেড (আপলোড/ফিল্টার) --}}
  @unless (request()->routeIs('home'))
    @include('partials.location-picker')
  @endunless

  @include('partials.request-modal')
  @include('partials.public-bottom-nav')
  @stack('scripts')
  @include('partials.chat-dock')
  @include('partials.pwa-install')
</body>
</html>
