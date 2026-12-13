<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <?php $__currentLoopData = ['divisions' => __t('বিভাগ'), 'districts' => __t('জেলা'), 'upazilas' => __t('উপজেলা'), 'unions' => __t('ইউনিয়ন')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($label); ?></p>
          <p class="font-display text-headline-md text-on-surface tabular-nums"><?php echo e(number_format($counts[$key])); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form method="POST" action="<?php echo e(route('admin.locations.settings')); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <?php echo csrf_field(); ?>
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('ফিল্ড দৃশ্যমানতা ও বাধ্যতামূলক নিয়ম')); ?></h2>
      <div class="overflow-x-auto">
        <table class="w-full text-left font-body text-body-sm">
          <thead class="text-on-surface-variant">
            <tr><th class="py-2"><?php echo e(__t('স্তর')); ?></th><th class="py-2"><?php echo e(__t('দেখানো হবে')); ?></th><th class="py-2"><?php echo e(__t('বাধ্যতামূলক')); ?></th></tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = ['division' => __t('বিভাগ'), 'district' => __t('জেলা'), 'upazila' => __t('উপজেলা'), 'union' => __t('ইউনিয়ন')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $setting = $settings[$level] ?? null; ?>
              <tr class="border-t border-outline-variant/60">
                <td class="py-2 font-label text-on-surface"><?php echo e($label); ?></td>
                <td class="py-2"><input type="checkbox" name="visible_<?php echo e($level); ?>" value="1" <?php if($setting?->is_visible): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary"></td>
                <td class="py-2"><input type="checkbox" name="mandatory_<?php echo e($level); ?>" value="1" <?php if($setting?->is_mandatory): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary"></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      </div>
      <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">save</span> <?php echo e(__t('সংরক্ষণ')); ?>

      </button>
    </form>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-2">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('বিভাগসমূহ')); ?></h2>
        <a href="<?php echo e(route('admin.locations.manage')); ?>" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">edit_location_alt</span> <?php echo e(__t('লোকেশন যোগ/সম্পাদনা')); ?>

        </a>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-2">
        <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="bg-surface-container rounded-lg p-3">
            <p class="font-label text-label-lg text-on-surface"><?php echo e(place($division)); ?></p>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($division->districts_count); ?> <?php echo e(__t('জেলা')); ?></p>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/locations.blade.php ENDPATH**/ ?>