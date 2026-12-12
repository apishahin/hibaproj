    
    <section class="shell">
      <div class="bg-primary text-on-primary rounded-xl p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h2 class="font-headline text-headline-md text-on-primary"><?php echo e(__t('আমাদের সম্মিলিত প্রভাব')); ?></h2>
          <span class="bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm"><?php echo e(__t('লাইভ')); ?></span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <?php $__currentLoopData = [
            [number_format($stats['gifts']), __t('উপহার হস্তান্তর')],
            [number_format($stats['members']), __t('প্রতিবেশী উপকৃত')],
            [$stats['hubs'], __t('সেফ হাব')],
          ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-primary-container rounded-xl p-5 space-y-1">
              <div class="font-display text-display-lg-mobile text-on-primary tabular-nums"><?php echo e($stat[0]); ?></div>
              <div class="font-body text-body-md text-on-primary-container"><?php echo e($stat[1]); ?></div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/impact.blade.php ENDPATH**/ ?>