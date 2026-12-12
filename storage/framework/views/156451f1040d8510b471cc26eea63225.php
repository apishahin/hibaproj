<?php $__env->startSection('content'); ?>
<div class="shell py-10">
  <div class="max-w-xl mx-auto text-center space-y-4">
    <div class="w-20 h-20 rounded-full bg-surface-container mx-auto flex items-center justify-center">
      <span class="material-symbols-outlined text-primary" style="font-size:40px;">wifi_off</span>
    </div>
    <h1 class="font-headline text-headline-md text-on-surface font-bold"><?php echo e(__t('ইন্টারনেট নেই')); ?></h1>
    <p class="font-body text-body-md text-on-surface-variant">
      <?php echo e(__t('আপনি অফলাইনে আছেন — সংযোগ ফিরে এলে এই পাতাটি নিজেই আবার কাজ করবে। ইতিমধ্যে আগে দেখা উপহারের পাতা খুলতে পারবেন।')); ?>

    </p>
    <div class="flex flex-wrap justify-center gap-2 pt-2">
      <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">refresh</span> <?php echo e(__t('আবার চেষ্টা করুন')); ?>

      </a>
      <a href="<?php echo e(route('listings.explore')); ?>" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-lg">
        <?php echo e(__t('উপহার খুঁজুন')); ?>

      </a>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant">
      <?php echo e(__t('জরুরি সহায়তা')); ?> <?php echo e(setting('site.support_phone', '') ?: '০৯৬১১-২৩৪৫৬৭'); ?>

    </p>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/offline.blade.php ENDPATH**/ ?>