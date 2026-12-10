<?php $__env->startSection('content'); ?>
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">নিরাপত্তা কেন্দ্র</h1>
      <p class="font-body text-body-md text-on-surface-variant">আপনার নিরাপত্তা আমাদের সর্বোচ্চ অগ্রাধিকার। সমস্যা হলে সাথে সাথে জানান।</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
      <a href="<?php echo e(route('safety.report')); ?>" class="bg-primary text-on-primary rounded-xl p-6 space-y-2 hover:bg-primary-hover transition-colors">
        <span class="material-symbols-outlined">report</span>
        <h2 class="font-headline text-title-md">ঘটনা রিপোর্ট করুন</h2>
        <p class="font-body text-body-sm text-on-primary-container">হয়রানি, প্রতারণা বা অসুরক্ষিত স্থান — ২৪ ঘণ্টার মধ্যে সাড়া।</p>
      </a>
      <a href="<?php echo e(route('legal.show', 'charter')); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-2 hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-primary">gavel</span>
        <h2 class="font-headline text-title-md text-on-surface">কমিউনিটি সনদ</h2>
        <p class="font-body text-body-sm text-on-surface-variant">মর্যাদা, সম্মান ও নিরাপত্তার লিখিত অঙ্গীকার।</p>
      </a>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface">আমাদের নিরাপত্তা ব্যবস্থা</h2>
      <ul class="grid sm:grid-cols-2 gap-3 font-body text-body-sm text-on-surface-variant">
        <?php $__currentLoopData = [
          ['shield_person', 'যাচাইকৃত সেফ হাব', 'প্রতিটি হাব নিরাপত্তা অডিট ও সিসিটিভি কভারেজসহ যাচাইকৃত।'],
          ['pin', '৬-সংখ্যার PIN যাচাই', 'হস্তান্তর সম্পন্ন হয় কেবল PIN মিললে — ভুল চেষ্টায় লক।'],
          ['visibility_off', 'ফোন নম্বর গোপন', 'সব সমন্বয় ইন-অ্যাপ চ্যাটে, নম্বর কখনো প্রকাশ পায় না।'],
          ['support_agent', 'মধ্যস্থতাকারী উপস্থিতি', 'স্বেচ্ছাসেবী মধ্যস্থতাকারী হস্তান্তরের সময় উপস্থিত থাকেন।'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $body]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="flex gap-3">
            <span class="material-symbols-outlined text-primary"><?php echo e($icon); ?></span>
            <span><strong class="block text-on-surface"><?php echo e($title); ?></strong><?php echo e($body); ?></span>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/safety.blade.php ENDPATH**/ ?>