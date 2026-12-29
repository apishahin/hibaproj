@php
  $adminSiteName = setting('site.name', 'ফ্রি শেয়ার বিডি · FreeShareBD');
  $pageTitle = $title ?? ($adminSiteName . ' — Admin');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('partials.site-favicon')
  <title>{{ \App\Support\Seo::title($pageTitle) }}</title>
  @include('partials.pwa-head')
  @include('partials.t-inline')
  @include('partials.visibility-guards')
  @include('partials.site-fonts')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  {{-- অ্যাডমিন-নিয়ন্ত্রিত থিম: রঙ, কোণ, ফন্ট স্কেল --}}
  <style id="hiba-theme">{!! \App\Support\Theme::css() !!}</style>
</head>
<body class="bg-surface text-on-surface font-body text-body-md antialiased min-h-screen flex flex-col">
  @include('partials.admin-header', ['heading' => $heading ?? 'প্রশাসনিক প্যানেল', 'subheading' => $subheading ?? ($adminSiteName . ' ' . __t('কন্ট্রোল সেন্টার'))])
  @include('partials.admin-sidebar', ['active' => $activeNav ?? '', 'mobileNav' => true])
  <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 grid lg:grid-cols-[220px_1fr] gap-6">
    @include('partials.admin-sidebar', ['active' => $activeNav ?? ''])
    <main class="min-w-0">
      @include('partials.flash')
      @yield('content')
    </main>
  </div>
  @include('partials.pwa-install')
  @stack('scripts')
</body>
</html>
