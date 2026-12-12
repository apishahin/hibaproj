<?php $__env->startSection('content'); ?>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface"><?php echo e(__t('হীবা কিভাবে কাজ করে')); ?></h1>
      <p class="font-body text-body-md text-on-surface-variant"><?php echo e(__t('উপহার দেওয়া থেকে নিরাপদ হস্তান্তর — ৩টি ধাপে সম্পূর্ণ প্রক্রিয়া।')); ?></p>
    </div>

    <ol class="space-y-4">
      <?php $__currentLoopData = [
        ['edit_note', __t('উপহার বা চাওয়া প্রকাশ করুন'), __t('উপহারের ছবি, অবস্থা ও এলাকা যোগ করুন — অথবা সম্মানের সাথে একটি চাওয়া জানান। মডারেটর যাচাইয়ের পর তালিকা প্রকাশিত হয়।')],
        ['forum', __t('ইন-অ্যাপ চ্যাটে সমন্বয়'), __t('গ্রহীতা নির্বাচিত হলে ফোন নম্বর গোপন রেখেই চ্যাটে সময় ও সেফ হাব নির্ধারিত হয়।')],
        ['pin', __t('PIN যাচাই ও হস্তান্তর'), __t('মধ্যস্থতাকারীর উপস্থিতিতে ৬-সংখ্যার PIN যাচাই শেষে হস্তান্তর সম্পন্ন হয় এবং কার্মা পয়েন্ট যোগ হয়।')],
        ['insights', __t('স্বচ্ছতা ও প্রভাব প্রতিবেদন'), __t('প্রতিটি হস্তান্তর অডিট লগে হ্যাশ-চেইনসহ সংরক্ষিত হয়, যা প্রভাব পাতায় সর্বজনীনভাবে দেখা যায়।')],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex gap-4">
          <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-lg shrink-0 tabular-nums"><?php echo e($i + 1); ?></div>
          <div class="space-y-1">
            <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-[20px]"><?php echo e($step[0]); ?></span><?php echo e($step[1]); ?>

            </h2>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($step[2]); ?></p>
          </div>
        </li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>

    <div class="flex flex-wrap gap-3">
      <a href="<?php echo e(route('listings.create')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">volunteer_activism</span> <?php echo e(__t('উপহার দিন')); ?>

      </a>
      <a href="<?php echo e(route('volunteer.create')); ?>" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">groups</span> <?php echo e(__t('স্বেচ্ছাসেবী হোন')); ?>

      </a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/how-it-works.blade.php ENDPATH**/ ?>