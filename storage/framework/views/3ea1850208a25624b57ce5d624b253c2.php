<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div class="space-y-1">
        <h1 class="font-headline text-headline-lg text-on-surface">কৃতজ্ঞতা ও গল্প</h1>
        <p class="font-bilingual text-bilingual-hint text-on-surface-variant">Gratitude Wall • প্রতিবেশীদের সত্য অভিজ্ঞতা</p>
      </div>
      <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('stories.create')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">edit</span> গল্প শেয়ার করুন
        </a>
      <?php endif; ?>
    </div>

    <?php if($stories->isEmpty()): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'format_quote','title' => 'এখনো কোনো গল্প প্রকাশিত হয়নি','body' => 'প্রথম গল্পটি আপনিই লিখতে পারেন।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'format_quote','title' => 'এখনো কোনো গল্প প্রকাশিত হয়নি','body' => 'প্রথম গল্পটি আপনিই লিখতে পারেন।']); ?>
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
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-primary">format_quote</span>
              <span class="font-body text-body-sm text-on-surface-variant"><?php echo e($story->category->name_bn ?? 'গল্প'); ?></span>
            </div>
            <?php if($story->title): ?><h2 class="font-headline text-title-md text-on-surface"><?php echo e($story->title); ?></h2><?php endif; ?>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(\Illuminate\Support\Str::limit($story->body, 220)); ?></p>
            <div class="mt-auto pt-3 border-t border-outline-variant flex items-center justify-between font-body text-body-sm text-on-surface-variant">
              <span class="inline-flex items-center gap-1.5">
                <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed inline-flex items-center justify-center font-label text-label-sm">
                  <?php echo e(mb_substr($story->displayAuthor(), 0, 1)); ?>

                </span>
                <?php echo e($story->displayAuthor()); ?>

              </span>
              <span class="inline-flex items-center gap-1 tabular-nums"><span class="material-symbols-outlined text-[16px]">favorite</span><?php echo e($story->likes_count); ?></span>
            </div>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <div><?php echo e($stories->links()); ?></div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/stories.blade.php ENDPATH**/ ?>