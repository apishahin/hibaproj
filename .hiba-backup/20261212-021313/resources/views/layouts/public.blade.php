@php($pageTitle = $title ?? 'হীবা (Hiba)')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  {{-- অ্যাডমিন-নিয়ন্ত্রিত থিম: রঙ, কোণ, ফন্ট স্কেল --}}
  <style id="hiba-theme">{!! \App\Support\Theme::css() !!}</style>
</head>
<body class="bg-surface text-on-surface font-body text-body-md antialiased min-h-screen flex flex-col overflow-x-hidden">
  @include('partials.public-header', ['active' => $activeNav ?? ''])
  @include('partials.mobile-drawer', ['active' => $activeNav ?? ''])

  <main class="flex-1 pb-24 lg:pb-12">
    @include('partials.flash')
    @yield('content')
  </main>

  @include('partials.public-footer')
  @include('partials.location-picker')
  @include('partials.request-modal')
  @include('partials.public-bottom-nav')
</body>
</html>
