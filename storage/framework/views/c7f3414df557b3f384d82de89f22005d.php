<?php ($pageTitle = $title ?? __t('হীবা প্রশাসন')); ?>
<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo e($pageTitle); ?></title>
  <?php echo $__env->make('partials.pwa-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.t-inline', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
  
  <style id="hiba-theme"><?php echo \App\Support\Theme::css(); ?></style>
</head>
<body class="bg-surface text-on-surface font-body text-body-md antialiased min-h-screen flex flex-col">
  <?php echo $__env->make('partials.admin-header', ['heading' => $heading ?? 'প্রশাসনিক প্যানেল', 'subheading' => $subheading ?? 'হীবা কন্ট্রোল সেন্টার'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 grid lg:grid-cols-[220px_1fr] gap-6">
    <?php echo $__env->make('partials.admin-sidebar', ['active' => $activeNav ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="min-w-0">
      <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php echo $__env->yieldContent('content'); ?>
    </main>
  </div>
  <?php echo $__env->make('partials.pwa-install', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/layouts/admin.blade.php ENDPATH**/ ?>