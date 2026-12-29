@if (setting_bool('font.load_google', true))
  @php
    $siteFontFamily = trim((string) setting('font.family', 'Noto Sans Bengali')) ?: 'Noto Sans Bengali';
    $headingFontFamily = trim((string) setting('font.heading_family', '')) ?: $siteFontFamily;
  @endphp
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $siteFontFamily) }}:wght@400;500;600;700&family={{ str_replace(' ', '+', $headingFontFamily) }}:wght@600;700&display=swap">
@endif
