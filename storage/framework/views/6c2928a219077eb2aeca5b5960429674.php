<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(url('/admin/settings/' . $key)); ?>"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  <?php echo e($key === ($group ?? '') ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container'); ?>">
          <span class="material-symbols-outlined text-[18px]"><?php echo e($g['icon']); ?></span> <?php echo e(__t($g['label'])); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <span class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border bg-primary text-on-primary border-primary">
        <span class="material-symbols-outlined text-[18px]">health_and_safety</span> <?php echo e(__t('সিস্টেম হেলথ')); ?>

      </span>
    </div>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('সিস্টেম হেলথ')); ?></h2>
      <?php $__currentLoopData = $checks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ([$label, $state, $note] = $check); ?>
        <div class="flex flex-wrap items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0 font-body text-body-sm">
          <span class="text-on-surface font-label"><?php echo e($label); ?></span>
          <span class="text-on-surface-variant"><?php echo e($note); ?></span>
          <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $state === 'সবুজ' ? 'success' : 'warning','icon' => $state === 'সবুজ' ? 'check_circle' : 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($state === 'সবুজ' ? 'success' : 'warning'),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($state === 'সবুজ' ? 'check_circle' : 'warning')]); ?><?php echo e($state); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 grid sm:grid-cols-3 gap-4 font-body text-body-sm">
      <div><p class="text-on-surface-variant">Laravel</p><p class="font-label text-on-surface tabular-nums"><?php echo e(app()->version()); ?></p></div>
      <div><p class="text-on-surface-variant">PHP</p><p class="font-label text-on-surface tabular-nums"><?php echo e(PHP_VERSION); ?></p></div>
      <div><p class="text-on-surface-variant"><?php echo e(__t('এনভায়রনমেন্ট')); ?></p><p class="font-label text-on-surface"><?php echo e(app()->environment()); ?></p></div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('রক্ষণাবেক্ষণ')); ?></h2>
      <div class="flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan cache:clear</span>
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan config:cache</span>
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan queue:work</span>
      </div>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/settings-system.blade.php ENDPATH**/ ?>