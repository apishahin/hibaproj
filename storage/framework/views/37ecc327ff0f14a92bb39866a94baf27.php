<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('হস্তান্তর ফানেল')); ?></h2>
      <?php $top = max(1, collect($funnel)->max()); ?>
      <?php $__currentLoopData = $funnel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="space-y-1">
          <div class="flex items-center justify-between font-body text-body-sm">
            <span class="text-on-surface"><?php echo e($label); ?></span>
            <span class="tabular-nums text-on-surface-variant"><?php echo e(number_format($value)); ?></span>
          </div>
          <div class="h-3 rounded-full bg-surface-container-high overflow-hidden">
            <div class="h-full bg-primary" style="width: <?php echo e(round($value / $top * 100)); ?>%"></div>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <div class="grid lg:grid-cols-2 gap-6">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('শীর্ষ বিভাগ')); ?></h2>
        <?php $__currentLoopData = $topCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="flex items-center justify-between font-body text-body-sm py-1.5 border-b border-outline-variant/60 last:border-0">
            <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]"><?php echo e($category->icon); ?></span><?php echo e(place($category)); ?></span>
            <span class="tabular-nums text-on-surface-variant"><?php echo e($category->listings_count); ?> <?php echo e(__t('উপহার')); ?></span>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('গেটওয়ে অনুযায়ী অনুদান')); ?></h2>
        <?php $__empty_1 = true; $__currentLoopData = $gateways; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gateway => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="flex items-center justify-between font-body text-body-sm py-1.5 border-b border-outline-variant/60 last:border-0">
            <span class="text-on-surface"><?php echo e(ucfirst($gateway)); ?></span>
            <span class="tabular-nums text-on-surface-variant"><?php echo e($total); ?> <?php echo e(__t('টি লেনদেন')); ?></span>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('কোনো তথ্য নেই।')); ?></p>
        <?php endif; ?>
      </section>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('জেলা অনুযায়ী হাব')); ?></h2>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <?php $__currentLoopData = $byDistrict; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="bg-surface-container rounded-xl p-3">
            <p class="font-label text-label-lg text-on-surface"><?php echo e(place($district)); ?></p>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($district->hubs_count); ?> <?php echo e(__t('হাব')); ?></p>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/analytics.blade.php ENDPATH**/ ?>