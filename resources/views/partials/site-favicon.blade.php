@php
  $__siteFaviconPath = trim((string) setting('site.favicon', ''));
  $__siteFaviconUrl = $__siteFaviconPath !== ''
      ? (\App\Support\Media::url($__siteFaviconPath) ?: url('/icons/icon-192.png'))
      : url('/icons/icon-192.png');
@endphp
<link rel="icon" href="{{ $__siteFaviconUrl }}">
<link rel="apple-touch-icon" href="{{ $__siteFaviconUrl }}">
