
<?php
  $items = $civicListings ?? $feed ?? collect();
  $total = $civicTotal ?? $items->count();
?>

<section class="w-full bg-surface py-5 sm:py-7">
  <div class="shell space-y-4">

    <div class="flex flex-wrap items-end justify-between gap-2">
      <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5 min-w-0">
        <h2 class="font-headline text-title-md sm:text-headline-sm text-on-surface font-bold tracking-tight">ঢাকায় এখন পাওয়া যাচ্ছে</h2>
        <span class="font-body text-bilingual-hint text-on-surface-variant hidden sm:inline">• ঢাকা ও আশেপাশের এলাকার সচল উপহার</span>
      </div>
      <span class="font-label text-label-sm text-primary font-semibold tabular-nums">
        <?php echo e(\App\Support\Locale::number($items->count())); ?> / <?php echo e(\App\Support\Locale::number($total)); ?>টি দেখানো হচ্ছে
      </span>
    </div>

    <?php if($items->isEmpty()): ?>
      <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-8 flex flex-col items-center text-center gap-2">
        <span class="material-symbols-outlined text-[40px] text-outline">search_off</span>
        <h3 class="font-title text-title-md text-on-surface font-bold">এই ফিল্টারে এখন কোনো উপহার নেই</h3>
        <p class="font-body text-body-sm text-on-surface-variant">ফিল্টার বদলে দেখুন, অথবা সব উপহারে ফিরে যান।</p>
        <a href="<?php echo e(route('listings.explore')); ?>" class="mt-1 inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">refresh</span> সব উপহার দেখুন
        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if (isset($component)) { $__componentOriginald684c727e1db1de662ef6b9113f3ace2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald684c727e1db1de662ef6b9113f3ace2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-card','data' => ['listing' => $listing]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $attributes = $__attributesOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $component = $__componentOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__componentOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>

    <div class="flex justify-center pt-2">
      <a href="<?php echo e(route('listings.explore')); ?>"
         class="inline-flex items-center gap-2 rounded-full bg-surface-container-lowest text-primary px-5 py-2.5 font-label text-label-lg font-semibold shadow-sm hover:bg-surface-container-high">
        আরও উপহার দেখুন
        <span class="material-symbols-outlined text-[18px]">expand_more</span>
      </a>
    </div>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/civic_grid.blade.php ENDPATH**/ ?>