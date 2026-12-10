<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between">
        <h2 class="font-headline text-title-md text-on-surface">অনুমোদনের অপেক্ষায় তালিকা</h2>
        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">মোট <?php echo e($pending->total()); ?></span>
      </div>
      <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="p-5 border-b border-outline-variant/60 last:border-0 space-y-3">
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1">
              <h3 class="font-headline text-title-md text-on-surface"><?php echo e($listing->title); ?></h3>
              <p class="font-body text-body-sm text-on-surface-variant">
                <?php echo e($listing->donor->name); ?> • <?php echo e($listing->category->name_bn); ?> • <?php echo e($listing->district->name_bn ?? '—'); ?>

                • <?php echo e($listing->created_at->diffForHumans()); ?>

              </p>
            </div>
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'warning','icon' => 'schedule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'warning','icon' => 'schedule']); ?>পর্যালোচনার অপেক্ষায় <?php echo $__env->renderComponent(); ?>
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
          <p class="font-body text-body-sm text-on-surface-variant line-clamp-2"><?php echo e($listing->description); ?></p>
          <div class="flex flex-wrap gap-2">
            <form method="POST" action="<?php echo e(route('admin.moderation.approve', $listing)); ?>">
              <?php echo csrf_field(); ?>
              <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> অনুমোদন
              </button>
            </form>
            <form method="POST" action="<?php echo e(route('admin.moderation.reject', $listing)); ?>" class="flex gap-2">
              <?php echo csrf_field(); ?>
              <input name="reason" required maxlength="300" placeholder="প্রত্যাখ্যানের কারণ…"
                     class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm w-56">
              <button class="inline-flex items-center gap-1.5 bg-error text-on-error rounded-lg px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">block</span> প্রত্যাখ্যান
              </button>
            </form>
          </div>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="p-6 font-body text-body-sm text-on-surface-variant">কিউ খালি — সব তালিকা পর্যালোচিত।</p>
      <?php endif; ?>
    </section>

    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-outline-variant">
        <h2 class="font-headline text-title-md text-on-surface">নিরাপত্তা ও অপব্যবহার রিপোর্ট</h2>
      </div>
      <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="p-5 border-b border-outline-variant/60 last:border-0 flex flex-wrap items-start justify-between gap-3">
          <div class="space-y-1 min-w-0">
            <p class="font-label text-label-lg text-on-surface"><?php echo e($report->reasonLabel()); ?></p>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2"><?php echo e($report->description); ?></p>
            <p class="font-body text-body-xs text-on-surface-variant"><?php echo e($report->reporter->name ?? 'নাম গোপন'); ?> • <?php echo e($report->created_at->diffForHumans()); ?></p>
          </div>
          <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $report->severity === 'high' || $report->severity === 'critical' ? 'danger' : 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($report->severity === 'high' || $report->severity === 'critical' ? 'danger' : 'warning')]); ?><?php echo e($report->severity); ?> <?php echo $__env->renderComponent(); ?>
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
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="p-6 font-body text-body-sm text-on-surface-variant">কোনো খোলা রিপোর্ট নেই।</p>
      <?php endif; ?>
    </section>

    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">পর্যালোচনার অপেক্ষায় গল্প</h2>
      <?php $__empty_1 = true; $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0">
          <p class="font-body text-body-sm text-on-surface truncate"><?php echo e($story->title ?? \Illuminate\Support\Str::limit($story->body, 60)); ?></p>
          <span class="font-body text-body-sm text-on-surface-variant tabular-nums shrink-0"><?php echo e($story->created_at->diffForHumans()); ?></span>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="font-body text-body-sm text-on-surface-variant">কোনো অপেক্ষমাণ গল্প নেই।</p>
      <?php endif; ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/moderation.blade.php ENDPATH**/ ?>