<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('ডাইনামিক কনটেন্ট')); ?></h2>
      <form method="POST" action="<?php echo e(route('admin.categories')); ?>" class="grid sm:grid-cols-3 gap-3">
        <?php echo csrf_field(); ?>
        <p class="sm:col-span-3 font-body text-body-sm text-on-surface-variant"><?php echo e(__t('কনটেন্ট এডিটর (হোম ব্যানার, ফুটার টেক্সট) — প্ল্যাটফর্ম সেটিংস কী-ভ্যালু হিসেবে সংরক্ষিত।')); ?></p>
      </form>
      <div class="grid sm:grid-cols-2 gap-3">
        <?php $__empty_1 = true; $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="bg-surface-container rounded-xl p-3">
            <p class="font-label text-label-md text-on-surface"><?php echo e($page->key); ?></p>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(\Illuminate\Support\Str::limit(json_encode($page->value, JSON_UNESCAPED_UNICODE), 120)); ?></p>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('এখনো কোনো কাস্টম কনটেন্ট নেই।')); ?></p>
        <?php endif; ?>
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('গল্প মডারেশন')); ?></h2>
      <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0">
          <p class="font-body text-body-sm text-on-surface truncate"><?php echo e(content_t($story->title, \Illuminate\Support\Str::limit($story->body, 60))); ?></p>
          <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $story->status === 'approved' ? 'success' : 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story->status === 'approved' ? 'success' : 'warning')]); ?><?php echo e($story->status); ?> <?php echo $__env->renderComponent(); ?>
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
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/cms.blade.php ENDPATH**/ ?>