    
    <section class="shell space-y-6">
      <div class="space-y-1">
        <h2 class="font-headline text-headline-md text-on-surface"><?php echo e(__t('কিভাবে কাজ করে')); ?></h2>
        <p class="font-bilingual text-bilingual-hint text-on-surface-variant"><?php echo e(__t('তিনটি সহজ ধাপে মর্যাদাপূর্ণ হস্তান্তর')); ?></p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
        <?php $__currentLoopData = [
          [__t('উপহার বা প্রয়োজন প্রকাশ করুন'), __t('মাত্র ৬০ সেকেন্ডে আপনার অব্যবহৃত জিনিসের ছবি ও তথ্য যোগ করুন অথবা সম্মানের সাথে প্রয়োজনীয় জিনিসের উইশ লিখুন।')],
          [__t('প্রতিবেশীর সাথে সমন্বয় করুন'), __t('ব্যক্তিগত ফোন নম্বর গোপন রেখেই নিরাপদ ইন-অ্যাপ চ্যাটের মাধ্যমে উপযুক্ত সময় ও সেফ হাব নির্ধারণ করুন।')],
          [__t('সেফ হাবে নিরাপদ হস্তান্তর'), __t('স্বেচ্ছাসেবী মধ্যস্থতাকারীর উপস্থিতিতে ৬-সংখ্যার পিন যাচাইয়ের মাধ্যমে নিশ্চিন্তে উপহার হস্তান্তর সম্পন্ন করুন।')],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3 h-full">
            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-lg tabular-nums"><?php echo e($i + 1); ?></div>
            <h3 class="font-headline text-title-md text-on-surface"><?php echo e($step[0]); ?></h3>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($step[1]); ?></p>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/how.blade.php ENDPATH**/ ?>