
<?php
  $client = trim((string) setting('ad.adsense_client', ''));
  $auto = setting_bool('ad.adsense_auto');
  $headerCode = trim((string) setting('ad.code_header', ''));
?>

<?php if($client !== ''): ?>
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php echo e($client); ?>" crossorigin="anonymous"></script>
  <?php if($auto): ?>
    <script>(adsbygoogle = window.adsbygoogle || []).push({ google_ad_client: "<?php echo e($client); ?>", enable_page_level_ads: true });</script>
  <?php endif; ?>
<?php endif; ?>
<?php if($headerCode !== ''): ?>
  <?php echo $headerCode; ?>

<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/ad-head.blade.php ENDPATH**/ ?>