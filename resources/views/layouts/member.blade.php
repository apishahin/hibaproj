@php($pageTitle = $title ?? __t('হীবা'))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('partials.site-favicon')
  <title>{{ \App\Support\Seo::title($pageTitle ?? null) }}</title>
  @include('partials.seo-meta')
  @include('partials.pwa-head')
  @include('partials.t-inline')
  @include('partials.visibility-guards')
  @include('partials.site-fonts')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  {{-- অ্যাডমিন-নিয়ন্ত্রিত থিম: রঙ, কোণ, ফন্ট স্কেল --}}
  <style id="hiba-theme">{!! \App\Support\Theme::css() !!}</style>
</head>
<body class="bg-surface text-on-surface font-body text-body-md antialiased min-h-screen flex flex-col">
  @include('partials.member-header', ['heading' => $heading ?? ($title ?? 'হীবা'), 'subheading' => $subheading ?? 'হীবা সদস্য কর্মক্ষেত্র', 'back' => $back ?? route('dashboard')])
  @include('partials.mobile-drawer', ['active' => 'member'])
  <main class="flex-1 pb-24 lg:pb-12">
    @include('partials.flash')
    @yield('content')
  </main>
  @include('partials.member-bottom-nav', ['active' => $activeNav ?? ''])
  @include('partials.request-modal')
  @stack('scripts')
  @include('partials.chat-dock')
  @include('partials.pwa-install')
  @include('partials.announcement-popup')
</body>
</html>
