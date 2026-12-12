{{-- v16 — AdSense/বিজ্ঞাপন কোড হেডার স্লট (অ্যাডমিন থেকে বসানো) --}}
@php
  $client = trim((string) setting('ad.adsense_client', ''));
  $auto = setting_bool('ad.adsense_auto');
  $headerCode = trim((string) setting('ad.code_header', ''));
@endphp

@if ($client !== '')
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $client }}" crossorigin="anonymous"></script>
  @if ($auto)
    <script>(adsbygoogle = window.adsbygoogle || []).push({ google_ad_client: "{{ $client }}", enable_page_level_ads: true });</script>
  @endif
@endif
@if ($headerCode !== '')
  {!! $headerCode !!}
@endif
