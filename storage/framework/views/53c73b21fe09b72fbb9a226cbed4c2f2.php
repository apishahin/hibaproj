<header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <a href="<?php echo e(route('admin.dashboard')); ?>" aria-label="<?php echo e(__t('পেছনে যান')); ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-on-surface hover:bg-surface-container"><span class="material-symbols-outlined">arrow_back</span></a>
      <div class="flex flex-col">
        <span class="font-headline text-title-md text-on-surface leading-tight"><?php echo e(__t($heading)); ?></span>
        <span class="font-bilingual text-bilingual-hint text-on-surface-variant"><?php echo e(__t($subheading)); ?></span>
      </div>
    </div>
    <div class="flex items-center gap-2 sm:gap-3">
      <span class="hidden sm:inline-flex items-center gap-1.5 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-md">
        <span class="material-symbols-outlined text-[16px]">admin_panel_settings</span> <?php echo e(__t('প্রশাসক')); ?>

      </span>
      
      <?php echo $__env->make('partials.header-messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php echo $__env->make('partials.locale-switcher', ['context' => 'admin'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-container-low border border-outline-variant text-on-surface hover:bg-surface-container"><span class="material-symbols-outlined">public</span></a>
      <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" aria-label="<?php echo e(__t('বের হন')); ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-container-low border border-outline-variant text-on-surface hover:bg-surface-container"><span class="material-symbols-outlined">logout</span></button>
      </form>
    </div>
  </div>
</header>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/admin-header.blade.php ENDPATH**/ ?>