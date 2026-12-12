
<?php
  $ctx = $context ?? 'public';
  $showSwitcher = \App\Support\Locale::switcherVisible($ctx);
?>
<?php if($showSwitcher): ?>
  <?php
    $current = app()->getLocale();
    $currentLabel = \App\Support\Locale::SUPPORTED[$current]['native'] ?? strtoupper($current);
  ?>
  <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
    <button type="button" @click="open = !open" :aria-expanded="open"
            aria-haspopup="menu" aria-label="ভাষা পরিবর্তন — এখন <?php echo e($currentLabel); ?>"
            title="ভাষা: <?php echo e($currentLabel); ?>"
            class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
      <span class="material-symbols-outlined text-[20px]">translate</span>
    </button>

    <div x-show="open" x-cloak @click.outside="open = false" x-transition.opacity.duration.120ms
         role="menu" class="absolute right-0 mt-2 w-40 rounded-xl bg-surface-container-lowest border border-outline-variant shadow-lg overflow-hidden z-50">
      <?php $__currentLoopData = \App\Support\Locale::available(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(locale_switch_url($code)); ?>" data-locale-switch data-locale-code="<?php echo e($code); ?>" hreflang="<?php echo e($code); ?>" rel="alternate"
           role="menuitem"
           class="flex items-center justify-between gap-2 px-3.5 py-2.5 font-body text-body-sm hover:bg-surface-container <?php echo e($current === $code ? 'text-primary font-semibold' : 'text-on-surface'); ?>">
          <span><?php echo e(\App\Support\Locale::SUPPORTED[$code]['native'] ?? $code); ?></span>
          <?php if($current === $code): ?>
            <span class="material-symbols-outlined text-[16px]">check</span>
          <?php endif; ?>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/locale-switcher.blade.php ENDPATH**/ ?>