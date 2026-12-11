<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">পেজ দৃশ্যমানতা</h2>
      <p class="font-body text-body-sm text-on-surface-variant">হোম, এক্সপ্লোর, উইশলিস্ট, ক্যাম্পেইন, স্টোরি — কোন পেজ পাবলিকভাবে দেখানো হবে তা নিয়ন্ত্রণ করুন।</p>
      <div class="grid sm:grid-cols-2 gap-2">
        <?php $__currentLoopData = ['হোম', 'এক্সপ্লোর', 'উইশলিস্ট', 'ক্যাম্পেইন', 'গল্প', 'প্রভাব ও স্বচ্ছতা']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <label class="flex items-center justify-between border border-outline-variant rounded-xl px-4 py-3 font-body text-body-sm">
            <span><?php echo e($page); ?></span>
            <input type="checkbox" checked class="w-4 h-4 rounded border-outline text-primary">
          </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">বিজ্ঞাপন ও স্পনসর</h2>
      <?php $__empty_1 = true; $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $setting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-surface-container rounded-xl p-3">
          <p class="font-label text-label-md text-on-surface"><?php echo e($setting->key); ?></p>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(json_encode($setting->value, JSON_UNESCAPED_UNICODE)); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="font-body text-body-sm text-on-surface-variant">কোনো বিজ্ঞাপন কনফিগার করা নেই — প্ল্যাটফর্ম বিজ্ঞাপনমুক্ত।</p>
      <?php endif; ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/pages-ads.blade.php ENDPATH**/ ?>