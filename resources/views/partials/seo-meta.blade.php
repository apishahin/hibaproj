{{-- v16 — অ্যাডমিন-নিয়ন্ত্রিত SEO মেটা ট্যাগ --}}
@if (\App\Support\Seo::enabled())
  @php $__seoDesc = \App\Support\Seo::description($metaDescription ?? null); @endphp
  @if ($__seoDesc)<meta name="description" content="{{ $__seoDesc }}">@endif
  @if ($kw = setting('seo.keywords'))<meta name="keywords" content="{{ $kw }}">@endif
  <link rel="canonical" href="{{ url()->current() }}">
  <meta name="robots" content="{{ request()->is('admin*', 'dashboard*') ? 'noindex,nofollow' : 'index,follow,max-image-preview:large' }}">

  {{-- Open Graph --}}
  <meta property="og:type" content="{{ isset($seoListing) ? 'product' : 'website' }}">
  <meta property="og:site_name" content="{{ setting('site.name', 'হীবা') }}">
  <meta property="og:title" content="{{ $pageTitle }}">
  @if ($__seoDesc)<meta property="og:description" content="{{ $__seoDesc }}">@endif
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="{{ \App\Support\Seo::ogImage($seoListing ?? null, $seoDonor ?? null) }}">
  <meta property="og:locale" content="bn_BD">

  {{-- Twitter --}}
  <meta name="twitter:card" content="summary_large_image">
  @if ($tw = setting('seo.twitter_site'))<meta name="twitter:site" content="{{ $tw }}">@endif
  <meta name="twitter:title" content="{{ $pageTitle }}">
  @if ($__seoDesc)<meta name="twitter:description" content="{{ $__seoDesc }}">@endif
  <meta name="twitter:image" content="{{ \App\Support\Seo::ogImage($seoListing ?? null, $seoDonor ?? null) }}">

  @if ($gv = setting('seo.google_verification'))
    <meta name="google-site-verification" content="{{ $gv }}">
  @endif

  @php $__schema = \App\Support\Seo::schema($seoListing ?? null); @endphp
  @if ($__schema)<script type="application/ld+json">{!! $__schema !!}</script>@endif
@endif
