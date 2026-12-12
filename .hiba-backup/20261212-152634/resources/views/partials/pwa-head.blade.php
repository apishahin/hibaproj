@if (setting_bool('pwa.enabled', true))
  {{-- v21 — ফোনে অ্যাপ হিসেবে বসানো যাবে (PWA)। অ্যাডমিন সেটিংস থেকে বন্ধ করা যায়। --}}
  <link rel="manifest" href="{{ url('/manifest.webmanifest') }}">
  <meta name="theme-color" content="{{ setting('pwa.theme_color') ?: setting('theme.primary', '#005846') }}">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="{{ setting('site.name', 'হীবা') }}">
  <link rel="apple-touch-icon" href="{{ url('/icons/apple-touch-icon.png') }}">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ url('/icons/icon-192.png') }}">
  <meta name="pwa-install-prompt" content="{{ setting_bool('pwa.install_prompt', true) ? '1' : '0' }}">
@endif
