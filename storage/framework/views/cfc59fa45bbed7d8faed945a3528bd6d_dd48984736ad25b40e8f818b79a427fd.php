
<?php
  $siteName = setting('site.name', __t(__t('হীবা')));
  $siteUrl = url('/');
  $primary = setting('mail.brand_color') ?: setting('theme.primary', '#005846');
  $showLogo = setting_bool('mail.show_logo', true);
  $logo = $showLogo && setting('theme.logo_path') ? \Illuminate\Support\Facades\Storage::disk('public')->url(setting('theme.logo_path')) : null;
  $headerNote = setting('mail.header_note', __t(__t('প্রতিবেশী সহযোগিতা — বিনামূল্যে উপহার দিন ও নিন'))) ?: __t(__t('প্রতিবেশী সহযোগিতা — বিনামূল্যে উপহার দিন ও নিন'));
  $footerNote = setting('mail.footer_note');
  $support = setting('site.support_phone', '');
?>
<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title><?php echo new \Illuminate\Support\EncodedHtmlString($siteName); ?></title>
</head>
<body style="margin:0;padding:0;background:#f1f5f3;font-family:'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif;color:#14201a;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f3;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid #dfe7e1;border-radius:16px;overflow:hidden;">

          
          <tr>
            <td style="background:<?php echo new \Illuminate\Support\EncodedHtmlString($primary); ?>;padding:20px 24px;">
              <a href="<?php echo new \Illuminate\Support\EncodedHtmlString($siteUrl); ?>" style="text-decoration:none;color:#ffffff;display:inline-flex;align-items:center;gap:10px;">
                <?php if($logo): ?>
                  <img src="<?php echo new \Illuminate\Support\EncodedHtmlString($logo); ?>" alt="<?php echo new \Illuminate\Support\EncodedHtmlString($siteName); ?>" height="34" style="height:34px;border-radius:8px;display:block;">
                <?php endif; ?>
                <span style="font-size:20px;font-weight:700;letter-spacing:.2px;"><?php echo new \Illuminate\Support\EncodedHtmlString($siteName); ?></span>
              </a>
              <div style="font-size:12px;color:rgba(255,255,255,.82);padding-top:4px;"><?php echo new \Illuminate\Support\EncodedHtmlString($headerNote); ?></div>
            </td>
          </tr>

          
          <tr>
            <td style="padding:26px 24px 8px;">
              <?php echo $slot; ?>

            </td>
          </tr>

          
          <tr>
            <td style="padding:16px 24px 22px;">
              <div style="border-top:1px solid #e4ece6;padding-top:14px;font-size:12px;color:#6b7a71;line-height:1.7;">
                <?php echo new \Illuminate\Support\EncodedHtmlString(__t('এই মেইলটি')); ?> <?php echo new \Illuminate\Support\EncodedHtmlString($siteName); ?><?php echo new \Illuminate\Support\EncodedHtmlString(__t('এর একটি স্বয়ংক্রিয় বার্তা — সরাসরি উত্তর দিলে কেউ দেখবে না।')); ?><br>
                <?php echo new \Illuminate\Support\EncodedHtmlString(__t('সাইটে যান')); ?> <a href="<?php echo new \Illuminate\Support\EncodedHtmlString($siteUrl); ?>" style="color:<?php echo new \Illuminate\Support\EncodedHtmlString($primary); ?>;text-decoration:none;"><?php echo new \Illuminate\Support\EncodedHtmlString($siteUrl); ?></a>
                <?php if($support): ?> · সহায়তা: <?php echo new \Illuminate\Support\EncodedHtmlString($support); ?> <?php endif; ?>
                <?php if($footerNote): ?><br><?php echo new \Illuminate\Support\EncodedHtmlString($footerNote); ?><?php endif; ?>
                <br><span style="color:#93a29a;">© <?php echo new \Illuminate\Support\EncodedHtmlString(date('Y')); ?> <?php echo new \Illuminate\Support\EncodedHtmlString($siteName); ?></span>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/vendor/mail/html/layout.blade.php ENDPATH**/ ?>