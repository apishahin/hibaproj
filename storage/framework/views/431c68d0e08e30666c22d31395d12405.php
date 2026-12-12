<?php ($pageTitle = $title ?? __t('হীবা (Hiba)')); ?>
<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo e(\App\Support\Seo::title($pageTitle ?? null)); ?></title>
  <?php echo $__env->make('partials.seo-meta', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.pwa-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.geo-instant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  
  <script>
    window.__t = function (s) {
      if (typeof s !== 'string') return s;
      var map = <?php echo json_encode(app()->getLocale() === 'en' ? (\Illuminate\Support\Facades\Lang::get('ui') ?? []) : [], 15, 512) ?>;
      return Object.prototype.hasOwnProperty.call(map, s) ? map[s] : s;
    };
  </script>
  <?php if(setting_bool('font.load_google', true)): ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=<?php echo e(str_replace(' ', '+', setting('font.family', 'Noto Sans Bengali'))); ?>:wght@400;500;600;700&family=<?php echo e(str_replace(' ', '+', setting('font.heading_family') ?: setting('font.family', 'Noto Sans Bengali'))); ?>:wght@600;700&display=swap">
  <?php endif; ?>
  <?php echo $__env->make('partials.ad-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
  
  <style id="hiba-theme"><?php echo \App\Support\Theme::css(); ?></style>
</head>
<body class="bg-surface text-on-surface font-body text-body-md antialiased min-h-screen flex flex-col overflow-x-hidden <?php echo e(request()->routeIs('home') ? 'home-page' : ''); ?>">
  <?php echo $__env->make('partials.public-header', ['active' => $activeNav ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.mobile-drawer', ['active' => $activeNav ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.geo-access', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <main class="flex-1 pb-24 lg:pb-12 <?php echo e(request()->routeIs('home') ? 'home-canvas' : ''); ?>">
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <?php echo $__env->make('partials.ads-slot', ['slot' => 'footer'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.public-footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  
  <?php if (! (request()->routeIs('home'))): ?>
    <?php echo $__env->make('partials.location-picker', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php endif; ?>

  <?php echo $__env->make('partials.request-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.public-bottom-nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->yieldPushContent('scripts'); ?>
  <?php echo $__env->make('partials.chat-dock', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.pwa-install', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/layouts/public.blade.php ENDPATH**/ ?>