
<?php if(setting_bool('ad.enabled')): ?>
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="border border-dashed border-outline-variant rounded-xl p-5 bg-surface-container-low flex flex-col sm:flex-row sm:items-center gap-4">
      <span class="inline-flex items-center gap-1.5 bg-surface-container-high text-on-surface-variant rounded-full px-3 py-1 font-label text-label-sm shrink-0">
        <span class="material-symbols-outlined text-[16px]">campaign</span> <?php echo e(settings('ad.label') ?: 'বিজ্ঞাপন'); ?>

      </span>
      <div class="flex-1 min-w-0">
        <p class="font-headline text-title-sm text-on-surface"><?php echo e(settings('ad.title')); ?></p>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(settings('ad.body')); ?></p>
      </div>
      <?php if(settings('ad.cta_url')): ?>
        <a href="<?php echo e(settings('ad.cta_url')); ?>" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2 font-label text-label-md shrink-0">
          <?php echo e(settings('ad.cta_label') ?: 'বিস্তারিত'); ?> <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/ad-slot.blade.php ENDPATH**/ ?>