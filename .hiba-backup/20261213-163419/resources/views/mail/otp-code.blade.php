<!DOCTYPE html>
<html lang="bn">
<head><meta charset="utf-8"><title>{{ __t('যাচাই কোড') }}</title></head>
<body style="margin:0;padding:24px;background:#f4f7f5;font-family:'Hind Siliguri',Arial,sans-serif;color:#14201a;">
  <table role="presentation" width="100%" style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #dfe7e1;">
    <tr><td style="background:#146c52;padding:20px 24px;color:#ffffff;">
      <strong style="font-size:20px;">{{ $siteName }}</strong>
      <div style="font-size:12px;opacity:.85;">{{ __t('Hiba • প্রতিবেশী সহযোগিতা') }}</div>
    </td></tr>
    <tr><td style="padding:24px;">
      <p style="margin:0 0 12px;font-size:16px;">{{ __t('আপনার যাচাই কোড') }}</p>
      <p style="margin:0 0 16px;font-size:34px;letter-spacing:10px;font-weight:700;color:#146c52;">{{ $code }}</p>
      <p style="margin:0 0 8px;font-size:14px;">{{ __t('কোডটি') }} {{ $minutes }} {{ __t('মিনিট পর্যন্ত বৈধ। কাউকে কোডটি দেবেন না।') }}</p>
      @if ($supportPhone)
        <p style="margin:16px 0 0;font-size:13px;color:#5b6b62;">{{ __t('সহায়তা') }} {{ $supportPhone }}</p>
      @endif
    </td></tr>
  </table>
</body>
</html>
