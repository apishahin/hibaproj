{{-- v21 — হীবার নিজের মেইল ডিজাইন (Laravel-এর ডিফল্ট “Laravel” মার্কআপের বদলে) --}}
@php
  $siteName = setting('site.name', __t(__t('হীবা')));
  $siteUrl = url('/');
  $primary = setting('mail.brand_color') ?: setting('theme.primary', '#005846');
  $showLogo = setting_bool('mail.show_logo', true);
  $logo = $showLogo && setting('theme.logo_path') ? \Illuminate\Support\Facades\Storage::disk('public')->url(setting('theme.logo_path')) : null;
  $headerNote = setting('mail.header_note', __t(__t('প্রতিবেশী সহযোগিতা — বিনামূল্যে উপহার দিন ও নিন'))) ?: __t(__t('প্রতিবেশী সহযোগিতা — বিনামূল্যে উপহার দিন ও নিন'));
  $footerNote = setting('mail.footer_note');
  $support = setting('site.support_phone', '');
@endphp
<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title>{{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f3;font-family:'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif;color:#14201a;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f3;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid #dfe7e1;border-radius:16px;overflow:hidden;">

          {{-- হেডার --}}
          <tr>
            <td style="background:{{ $primary }};padding:20px 24px;">
              <a href="{{ $siteUrl }}" style="text-decoration:none;color:#ffffff;display:inline-flex;align-items:center;gap:10px;">
                @if ($logo)
                  <img src="{{ $logo }}" alt="{{ $siteName }}" height="34" style="height:34px;border-radius:8px;display:block;">
                @endif
                <span style="font-size:20px;font-weight:700;letter-spacing:.2px;">{{ $siteName }}</span>
              </a>
              <div style="font-size:12px;color:rgba(255,255,255,.82);padding-top:4px;">{{ $headerNote }}</div>
            </td>
          </tr>

          {{-- মূল অংশ --}}
          <tr>
            <td style="padding:26px 24px 8px;">
              {!! $slot !!}
            </td>
          </tr>

          {{-- ফুটার --}}
          <tr>
            <td style="padding:16px 24px 22px;">
              <div style="border-top:1px solid #e4ece6;padding-top:14px;font-size:12px;color:#6b7a71;line-height:1.7;">
                {{ __t('এই মেইলটি') }} {{ $siteName }}{{ __t('এর একটি স্বয়ংক্রিয় বার্তা — সরাসরি উত্তর দিলে কেউ দেখবে না।') }}<br>
                {{ __t('সাইটে যান') }} <a href="{{ $siteUrl }}" style="color:{{ $primary }};text-decoration:none;">{{ $siteUrl }}</a>
                @if ($support) · সহায়তা: {{ $support }} @endif
                @if ($footerNote)<br>{{ $footerNote }}@endif
                <br><span style="color:#93a29a;">© {{ date('Y') }} {{ $siteName }}</span>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
