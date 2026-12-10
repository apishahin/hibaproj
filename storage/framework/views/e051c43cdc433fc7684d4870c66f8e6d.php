<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">palette</span>
      <p class="font-body text-body-sm text-on-surface-variant">সব রঙ DESIGN.md থেকেই আসে — পরিবর্তন করতে <code>resources/css/app.css</code> এর <code>@theme</code> ব্লক সম্পাদনা করুন। নিচে বর্তমান pallet দেখানো হচ্ছে।</p>
    </div>

    <section class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
      <?php $__currentLoopData = $palette; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $hex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
          <div class="h-16" style="background-color: <?php echo e($hex); ?>"></div>
          <div class="p-3">
            <p class="font-label text-label-md text-on-surface"><?php echo e($name); ?></p>
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums"><?php echo e($hex); ?></p>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/branding.blade.php ENDPATH**/ ?>