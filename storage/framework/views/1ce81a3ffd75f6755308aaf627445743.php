<?php $__env->startSection('content'); ?>
  <div class="grid md:grid-cols-2 gap-4">
    <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-2">
        <div class="flex items-center justify-between gap-2">
          <h2 class="font-headline text-title-md text-on-surface"><?php echo e(content_t($partner->name)); ?></h2>
          <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $partner->is_verified ? 'success' : 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($partner->is_verified ? 'success' : 'warning')]); ?><?php echo e($partner->is_verified ? 'যাচাইকৃত' : 'অযাচাইকৃত'); ?> <?php echo $__env->renderComponent(); ?>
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
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(content_t($partner->description)); ?></p>
        <p class="font-body text-body-sm text-on-surface-variant">
          <?php echo e(__t('ধরন')); ?> <?php echo e($partner->type); ?> <?php echo e(__t('• জেলা')); ?> <?php echo e(implode(', ', $partner->districts ?? [])); ?>

        </p>
      </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <div class="pt-4"><?php echo e($partners->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/partners.blade.php ENDPATH**/ ?>