<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-outline-variant">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('মধ্যস্থতাকারী')); ?></h2>
      </div>
      <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr><th class="px-4 py-3"><?php echo e(__t('নাম')); ?></th><th class="px-4 py-3"><?php echo e(__t('হস্তান্তর')); ?></th><th class="px-4 py-3"><?php echo e(__t('ট্রাস্ট')); ?></th><th class="px-4 py-3"><?php echo e(__t('অবস্থা')); ?></th></tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $mediators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mediator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3 font-label text-on-surface"><?php echo e(content_t($mediator->name)); ?></td>
              <td class="px-4 py-3 tabular-nums"><?php echo e($mediator->mediated_handovers_count); ?></td>
              <td class="px-4 py-3"><?php echo e($mediator->trustLabel()); ?></td>
              <td class="px-4 py-3"><?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $mediator->is_verified ? 'success' : 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($mediator->is_verified ? 'success' : 'warning')]); ?><?php echo e($mediator->is_verified ? 'যাচাইকৃত' : 'অযাচাইকৃত'); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('হাব অনুযায়ী অ্যাসাইনমেন্ট')); ?></h2>
      <?php $__currentLoopData = $hubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex flex-wrap items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0 font-body text-body-sm">
          <span class="text-on-surface"><?php echo e(place($hub)); ?></span>
          <span class="text-on-surface-variant"><?php echo e($hub->mediator->name ?? 'মধ্যস্থতাকারী নির্ধারিত হয়নি'); ?></span>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/volunteers.blade.php ENDPATH**/ ?>