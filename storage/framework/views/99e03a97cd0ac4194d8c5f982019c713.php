<header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm" data-component-id="member-header">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <a href="<?php echo e($back ?? route('dashboard')); ?>" aria-label="<?php echo e(__t('পেছনে যান')); ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">arrow_back</span>
      </a>

      
      <a href="<?php echo e(route('home')); ?>" aria-label="<?php echo e(__t('হোমপেজ')); ?>" title="<?php echo e(__t('হোমপেজ')); ?>"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-2.5 py-2 text-on-surface-variant hover:bg-surface-container hover:text-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined text-[20px]">home</span>
        <span class="hidden sm:inline font-label text-label-sm"><?php echo e(__t('হোমপেজ')); ?></span>
      </a>
      <div class="flex flex-col">
        <span class="font-headline text-title-md text-on-surface leading-tight"><?php echo e($heading); ?></span>
        <span class="font-bilingual text-bilingual-hint text-on-surface-variant"><?php echo e($subheading); ?></span>
      </div>
    </div>

    <div class="flex items-center gap-1 sm:gap-2">
      
      <span class="hidden lg:inline-flex"><?php echo $__env->make('partials.header-messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
      <span class="hidden lg:inline-flex"><?php echo $__env->make('partials.locale-switcher', ['context' => 'member'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
      <a href="<?php echo e(route('notifications.index')); ?>" aria-label="<?php echo e(__t('নোটিফিকেশন')); ?>" data-bell-count-wrap
         class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">
        <span class="material-symbols-outlined text-[22px]">notifications</span>
        <?php if(auth()->guard()->check()): ?>
          <?php ($unread = \App\Http\Controllers\MessageController::counts(auth()->user())['notifications'] ?? 0); ?>
          <span data-bell-count
                class="<?php echo e($unread ? '' : 'hidden'); ?> absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-tertiary text-on-tertiary font-label text-[11px] leading-[18px] text-center"></span>
        <?php endif; ?>
      </a>

      <span class="hidden lg:inline-flex"><?php echo $__env->make('partials.user-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
    </div>
  </div>
</header>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/member-header.blade.php ENDPATH**/ ?>