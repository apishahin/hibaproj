<?php $__env->startSection('content'); ?>
  <div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('মডারেশন কিউ')); ?></h2>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('প্রতিটি উপহার যাচাই করে অনুমোদন, সংশোধন বা প্রত্যাখ্যান করুন।')); ?></p>
      </div>
    </div>

    <div class="flex flex-wrap gap-2">
      <?php $__currentLoopData = ['pending' => __t('অপেক্ষমাণ'), 'changes' => __t('সংশোধন চাওয়া'), 'approved' => __t('অনুমোদিত'), 'rejected' => __t('প্রত্যাখ্যাত'), 'all' => __t('সব')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.review.queue', ['tab' => $key])); ?>"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border
                  <?php echo e($tab === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container'); ?>">
          <?php echo e($label); ?>

          <?php if(isset($counts[$key])): ?><span class="rounded-full bg-black/10 px-1.5 text-[11px]"><?php echo e($counts[$key]); ?></span><?php endif; ?>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="space-y-3">
      <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-col lg:flex-row lg:items-center gap-4">
          <div class="w-full lg:w-24 h-24 rounded-xl bg-surface-container-high overflow-hidden shrink-0">
            <?php if (isset($component)) { $__componentOriginal729355f646ded5ada96a87427493f8e6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal729355f646ded5ada96a87427493f8e6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-media','data' => ['listing' => $listing,'class' => 'w-full h-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing),'class' => 'w-full h-full']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $attributes = $__attributesOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__attributesOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $component = $__componentOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__componentOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>
          </div>
          <div class="min-w-0 flex-1 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <h3 class="font-headline text-title-sm text-on-surface"><?php echo e(content_t($listing->title)); ?></h3>
              <?php if($listing->is_featured): ?>
                <span class="rounded-full bg-tertiary-container text-on-tertiary-container px-2 py-0.5 font-label text-label-sm"><?php echo e(__t('নির্বাচিত')); ?></span>
              <?php endif; ?>
              <span class="rounded-full bg-surface-container-high text-on-surface-variant px-2 py-0.5 font-label text-label-sm"><?php echo e($listing->statusLabel()); ?></span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2"><?php echo e(Str::limit($listing->description, 140)); ?></p>
            <p class="font-body text-body-sm text-on-surface-variant">
              <?php echo e(__t('দাতা')); ?> <?php echo e($listing->donor?->name); ?> • <?php echo e(place($listing->category)); ?> • <?php echo e(place($listing->hub)); ?>

            </p>
          </div>
          <div class="flex flex-wrap gap-2 shrink-0">
            <a href="<?php echo e(route('admin.review.show', $listing)); ?>"
               class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">rate_review</span> <?php echo e(__t('পর্যালোচনা')); ?>

            </a>
            <a href="<?php echo e(route('listings.show', $listing)); ?>" target="_blank"
               class="inline-flex items-center gap-1.5 bg-surface-container text-on-surface rounded-lg px-3 py-2 font-label text-label-md"><?php echo e(__t('দেখুন')); ?></a>
          </div>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-10 text-center">
          <span class="material-symbols-outlined text-[40px] text-primary">task_alt</span>
          <p class="font-body text-body-md text-on-surface mt-2"><?php echo e(__t('এই তালিকায় কিছু নেই — সব পরিষ্কার!')); ?></p>
        </div>
      <?php endif; ?>
    </div>

    <?php echo e($listings->links()); ?>

  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/review-queue.blade.php ENDPATH**/ ?>