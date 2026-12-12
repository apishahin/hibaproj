
<?php
  $steps = [
    [
      'n' => '০১', 'icon' => 'photo_camera', 'tone' => 'bg-primary-fixed text-on-primary-fixed',
      'title' => '৬০ সেকেন্ডে পোস্ট করুন',
      'hint' => 'সহজে ছবি তুলুন ও এলাকা উল্লেখ করুন',
      'body' => 'ঘরে পড়ে থাকা ব্যবহারযোগ্য জিনিসের পরিষ্কার ছবি তুলুন, নিকটবর্তী এলাকা বেছে নিন। কোনো টাকা লাগে না — কখনোই।',
      'foot_icon' => 'lock_reset', 'foot' => 'ফোন নম্বর কখনো প্রকাশ্যে যায় না',
    ],
    [
      'n' => '০২', 'icon' => 'forum', 'tone' => 'bg-secondary-fixed text-on-secondary-fixed',
      'title' => 'প্রতিবেশীর অনুরোধ ও ব্যক্তিগত বার্তা',
      'hint' => 'সম্মানজনক বার্তালাপ ও বাছাই',
      'body' => 'আগ্রহী প্রতিবেশী সংক্ষিপ্ত অনুরোধ পাঠান। উপহারদাতা প্রোফাইল ও বিশ্বাস-ব্যাজ দেখে সিদ্ধান্ত নেন — কারও সামনে কোনো লজ্জা নেই।',
      'foot_icon' => 'forum', 'foot' => 'অ্যাপের ভেতরেই ভদ্র বার্তালাপ',
    ],
    [
      'n' => '০৩', 'icon' => 'pin', 'tone' => 'bg-surface-container-high text-primary',
      'title' => '৬-সংখ্যার নিরাপদ হস্তান্তর PIN',
      'hint' => 'গোপন কোডে নিশ্চিত হয় হস্তান্তর',
      'body' => 'যাচাইকৃত সেফ হাবে দেখা হলে গ্রহীতা তাঁর গোপন ৬-সংখ্যার কোড জানান — কোড মিললেই হস্তান্তর সম্পন্ন।',
      'foot_icon' => 'verified_user', 'foot' => 'মধ্যস্থতাকারী কোড যাচাই করেন',
    ],
  ];
?>

<section class="w-full bg-surface-container-low py-6 sm:py-10">
  <div class="shell">

    <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-6 sm:mb-8 gap-2">
      <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-lowest px-3 py-1 shadow-sm">
        <span class="material-symbols-outlined text-[18px] text-primary">security</span>
        <span class="font-label text-label-sm text-primary font-bold uppercase tracking-wider">নিরাপদ ও মর্যাদাপূর্ণ দানের নিয়ম</span>
      </span>
      <h2 class="font-headline text-[clamp(1.25rem,4.5vw,2rem)] leading-snug text-on-surface font-extrabold tracking-tight">
        মর্যাদার সাথে কাজ করে হীবা
      </h2>
      <p class="font-body text-body-sm text-on-surface-variant">কোনো অযাচিত শর্ত বা জটিলতা ছাড়া ৩টি সহজ ধাপে উপহার আদান-প্রদান।</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex flex-col bg-surface-container-lowest p-5 rounded-2xl shadow-sm hover:shadow-md transition-shadow min-w-0">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-12 h-12 rounded-xl <?php echo e($step['tone']); ?> flex items-center justify-center shrink-0 font-title text-title-md font-bold">
              <?php echo e($step['n']); ?>

            </div>
            <span class="material-symbols-outlined text-primary"><?php echo e($step['icon']); ?></span>
          </div>
          <h3 class="font-title text-title-md text-on-surface font-bold"><?php echo e($step['title']); ?></h3>
          <span class="font-body text-bilingual-hint text-primary font-semibold mt-0.5"><?php echo e($step['hint']); ?></span>
          <p class="font-body text-body-sm text-on-surface-variant leading-relaxed mt-2"><?php echo e($step['body']); ?></p>
          <div class="mt-3 pt-3 border-t border-outline-variant/50 flex items-center gap-1.5 text-on-surface-variant font-label text-label-sm">
            <span class="material-symbols-outlined text-primary text-[18px]"><?php echo e($step['foot_icon']); ?></span>
            <span><?php echo e($step['foot']); ?></span>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
      <a href="<?php echo e(route('pages.how')); ?>" class="inline-flex items-center gap-1.5 rounded-xl bg-surface-container-lowest text-primary px-4 py-2.5 font-label text-label-lg font-semibold shadow-sm hover:bg-surface-container-high">
        <span class="material-symbols-outlined text-[18px]">menu_book</span> পুরো নিয়ম পড়ুন
      </a>
      <a href="<?php echo e(route('safety.index')); ?>" class="inline-flex items-center gap-1.5 rounded-xl text-on-surface-variant px-4 py-2.5 font-label text-label-lg hover:text-primary">
        <span class="material-symbols-outlined text-[18px]">shield</span> নিরাপত্তার নিয়ম
      </a>
    </div>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/civic_protocol.blade.php ENDPATH**/ ?>