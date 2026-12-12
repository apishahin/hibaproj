<?php if(setting_bool('pwa.enabled', true)): ?>
  
  <link rel="manifest" href="<?php echo e(url('/manifest.webmanifest')); ?>">
  <meta name="theme-color" content="<?php echo e(setting('pwa.theme_color') ?: setting('theme.primary', '#005846')); ?>">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="<?php echo e(setting('site.name', 'হীবা')); ?>">
  <link rel="apple-touch-icon" href="<?php echo e(url('/icons/apple-touch-icon.png')); ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="<?php echo e(url('/icons/icon-192.png')); ?>">
  <meta name="pwa-install-prompt" content="<?php echo e(setting_bool('pwa.install_prompt', true) ? '1' : '0'); ?>">
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/pwa-head.blade.php ENDPATH**/ ?>