<?php if(session('status') || session('success') || $errors->any()): ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2">
    <?php if(session('status') || session('success')): ?>
      <div class="flex items-start gap-2 bg-primary-fixed border border-primary/30 text-on-primary-fixed rounded-xl px-4 py-3" role="status">
        <span class="material-symbols-outlined">check_circle</span>
        <p class="font-body text-body-sm"><?php echo e(session('status') ?? session('success')); ?></p>
      </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
      <div class="flex items-start gap-2 bg-error-container/40 border border-error/40 text-on-error-container rounded-xl px-4 py-3" role="alert">
        <span class="material-symbols-outlined text-error">error</span>
        <ul class="font-body text-body-sm space-y-1">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/flash.blade.php ENDPATH**/ ?>