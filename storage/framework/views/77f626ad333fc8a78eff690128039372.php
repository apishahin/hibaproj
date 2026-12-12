<?php $__env->startSection('content'); ?>
  <div class="space-y-4">
    <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div class="space-y-1">
            <h2 class="font-headline text-title-md text-on-surface"><?php echo e($application->full_name); ?></h2>
            <p class="font-body text-body-sm text-on-surface-variant">
              <?php echo e($application->roleLabel()); ?> • <?php echo e($application->phone); ?> • <?php echo e(place($application->district, 'এলাকা নেই')); ?>

            </p>
          </div>
          <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $application->status === 'approved' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'warning')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($application->status === 'approved' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'warning'))]); ?>
            <?php echo e(__t(\App\Models\VolunteerApplication::STATUSES[$application->status])); ?>

           <?php echo $__env->renderComponent(); ?>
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
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($application->motivation); ?></p>
        <?php if($application->status === 'pending'): ?>
          <div class="flex flex-wrap gap-2">
            <form method="POST" action="<?php echo e(route('admin.applications.approve', $application)); ?>">
              <?php echo csrf_field(); ?>
              <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> <?php echo e(__t('অনুমোদন')); ?>

              </button>
            </form>
            <form method="POST" action="<?php echo e(route('admin.applications.reject', $application)); ?>" class="flex gap-2">
              <?php echo csrf_field(); ?>
              <input name="review_note" maxlength="300" placeholder="<?php echo e(__t('কারণ (ঐচ্ছিক)')); ?>" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm w-48">
              <button class="inline-flex items-center gap-1.5 bg-error text-on-error rounded-lg px-4 py-2 font-label text-label-md"><?php echo e(__t('প্রত্যাখ্যান')); ?></button>
            </form>
          </div>
        <?php endif; ?>
      </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'assignment_ind','title' => ''.e(__t('কোনো আবেদন নেই')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'assignment_ind','title' => ''.e(__t('কোনো আবেদন নেই')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
    <?php endif; ?>
    <div><?php echo e($applications->links()); ?></div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/volunteer-applications.blade.php ENDPATH**/ ?>