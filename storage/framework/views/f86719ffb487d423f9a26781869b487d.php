<?php $__env->startSection('content'); ?>
  <div class="max-w-lg mx-auto px-4 sm:px-6 py-16 text-center space-y-5">
    <div class="w-20 h-20 mx-auto rounded-full bg-surface-container flex items-center justify-center">
      <span class="material-symbols-outlined text-primary" style="font-size:44px;">search_off</span>
    </div>
    <h1 class="font-display text-display-lg-mobile text-on-surface"><?php echo e(__t('৪০৪ — পাতাটি খুঁজে পাওয়া যায়নি')); ?></h1>
    <p class="font-body text-body-md text-on-surface-variant"><?php echo e(__t('আপনি যে পাতাটি খুঁজছেন সেটি সরানো হয়েছে অথবা কখনো ছিল না। নিচের বাটন থেকে হোমে ফিরে যান।')); ?></p>
    <div class="flex flex-wrap justify-center gap-3 pt-2">
      <a href="<?php echo e(url('/')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">home</span> <?php echo e(__t('হোমে ফিরুন')); ?>

      </a>
      <a href="<?php echo e(url('/explore')); ?>" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">explore</span> <?php echo e(__t('উপহার খুঁজুন')); ?>

      </a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/errors/404.blade.php ENDPATH**/ ?>