<?php ($ctx = $context ?? 'public'); ?>
<?php if(\App\Support\Locale::switcherVisible($ctx)): ?>
  <div class="inline-flex items-center gap-1 rounded-full border border-outline-variant bg-surface-container-lowest p-0.5 font-label text-label-sm">
    <span class="material-symbols-outlined text-[16px] px-1.5 text-on-surface-variant" aria-hidden="true">translate</span>
    <?php $__currentLoopData = \App\Support\Locale::available(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(locale_switch_url($code)); ?>" data-locale-switch hreflang="<?php echo e($code); ?>" rel="alternate"
         title="<?php echo e(\App\Support\Locale::SUPPORTED[$code]['native'] ?? $code); ?>"
         class="px-2.5 py-1 rounded-full <?php echo e(app()->getLocale() === $code ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container'); ?>">
        <?php echo e(\App\Support\Locale::SUPPORTED[$code]['short'] ?? strtoupper($code)); ?>

      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/locale-switcher.blade.php ENDPATH**/ ?>