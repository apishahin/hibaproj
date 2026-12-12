<?php $__env->startSection('content'); ?>
<?php
  $badge = $donor->donorBadge();
  $since = $donor->created_at?->format('Y');
  $area = place($donor->upazila) ?: place($donor->district) ?: null;
  $n = fn ($v) => \App\Support\Locale::number((int) $v);
?>

<div class="shell py-5 sm:py-8 space-y-5">

  
  <nav class="flex items-center gap-1 font-body text-bilingual-hint text-on-surface-variant" aria-label="<?php echo e(__t('ব্রেডক্রাম্ব')); ?>">
    <a href="<?php echo e(route('home')); ?>" class="hover:text-primary"><?php echo e(__t('হোম')); ?></a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a href="<?php echo e(route('listings.explore')); ?>" class="hover:text-primary"><?php echo e(__t('উপহার খুঁজুন')); ?></a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-on-surface truncate max-w-[12rem]"><?php echo e($donor->name ?? 'দাতা'); ?></span>
  </nav>

  
  <section class="relative overflow-hidden rounded-2xl border border-outline-variant/70 bg-surface-container-lowest shadow-[0_1px_2px_rgba(17,28,45,0.04)]">
    <?php
      $cover = setting('home.cover_image');
      $coverUrl = $cover ? (str_starts_with($cover, 'http') ? $cover : url('storage/' . $cover)) : null;
    ?>
    <div class="h-24 sm:h-28 bg-gradient-to-r from-primary-fixed via-surface-container to-tertiary-container/50 bg-cover bg-center"
         <?php if($coverUrl): ?> style="background-image:url('<?php echo e($coverUrl); ?>')" <?php endif; ?>></div>
    <div class="px-4 sm:px-6 pb-5">
      <div class="flex flex-wrap items-end justify-between gap-4 -mt-10 sm:-mt-12">
        <div class="flex items-end gap-4 min-w-0">
          <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $donor,'size' => null,'class' => 'w-20 h-20 sm:w-24 sm:h-24 !rounded-2xl border-4 border-surface-container-lowest shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($donor),'size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(null),'class' => 'w-20 h-20 sm:w-24 sm:h-24 !rounded-2xl border-4 border-surface-container-lowest shadow-sm']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
          <div class="pb-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <h1 class="font-headline text-headline-md text-on-surface font-bold truncate"><?php echo e($donor->name ?? 'হীবা সদস্য'); ?></h1>
              <?php if($donor->is_verified): ?>
                <span class="material-symbols-outlined text-primary text-[20px]" title="<?php echo e(__t('যাচাইকৃত দাতা')); ?>">verified</span>
              <?php endif; ?>
              <?php if($badge): ?>
                <span class="rounded-full bg-secondary-container/60 text-on-secondary-container px-2.5 py-0.5 font-label text-label-sm"><?php echo e($badge); ?></span>
              <?php endif; ?>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant inline-flex flex-wrap items-center gap-x-2 gap-y-0.5">
              <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[15px]">workspace_premium</span><?php echo e($donor->trustLabel()); ?>

              </span>
              <?php if($area): ?>
                <span class="text-on-surface-variant/40">·</span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">location_on</span><?php echo e($area); ?></span>
              <?php endif; ?>
              <?php if($since): ?>
                <span class="text-on-surface-variant/40">·</span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">calendar_month</span><?php echo e($n($since)); ?> <?php echo e(__t('সাল থেকে')); ?></span>
              <?php endif; ?>
            </p>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 pb-1">
          <a href="<?php echo e(route('listings.explore', ['donor' => $donor->id])); ?>"
             class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]">grid_view</span> <?php echo e(__t('সব উপহার')); ?>

          </a>
          <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('safety.report')); ?>"
               class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[18px]">flag</span> <?php echo e(__t('রিপোর্ট')); ?>

            </a>
          <?php endif; ?>
        </div>
      </div>

      
      <dl class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
        <?php $__currentLoopData = [
          [__t('মোট দান'), $totalGiven, 'volunteer_activism', 'text-primary bg-primary-fixed/60'],
          [__t('সম্পন্ন'), $completed, 'task_alt', 'text-secondary bg-secondary-container/50'],
          [__t('পাওয়া দোয়া'), $thanks, 'favorite', 'text-tertiary bg-tertiary-container/40'],
          [__t('সক্রিয় উপহার'), $gifts->total(), 'inventory_2', 'text-on-surface bg-surface-container'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $tone]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="rounded-xl border border-outline-variant/60 p-3 <?php echo e($tone); ?>">
            <dt class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[15px]"><?php echo e($icon); ?></span><?php echo e($label); ?>

            </dt>
            <dd class="font-headline font-bold text-on-surface leading-none mt-1 text-[24px] sm:text-[26px] tabular-nums"><?php echo e($n($value)); ?></dd>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </dl>

      <?php if($donor->bio): ?>
        <p class="mt-4 font-body text-body-md text-on-surface-variant leading-relaxed"><?php echo e($donor->bio); ?></p>
      <?php endif; ?>

      <?php if($categories->isNotEmpty()): ?>
        <div class="mt-4 flex flex-wrap items-center gap-1.5">
          <span class="font-label text-label-sm text-on-surface-variant"><?php echo e(__t('যেসব বিভাগে দেন')); ?></span>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="rounded-full bg-surface-container px-2.5 py-0.5 font-label text-label-sm text-on-surface"><?php echo e($name); ?> <span class="text-on-surface-variant">· <?php echo e($n($count)); ?></span></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  
  <?php if($recentThanks->isNotEmpty()): ?>
    <section class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest p-4 sm:p-5">
      <div class="flex items-center justify-between gap-3 mb-3">
        <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-tertiary text-[20px]">favorite</span> <?php echo e(__t('দোয়ার দেয়াল')); ?>

        </h2>
        <span class="font-body text-body-sm text-on-surface-variant"><?php echo e($n($thanks)); ?><?php echo e(__t('টি দোয়া')); ?></span>
      </div>
      <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
        <?php $__currentLoopData = $recentThanks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="rounded-xl bg-surface-container-low/80 border border-outline-variant/50 p-3 space-y-1">
            <p class="font-body text-body-sm text-on-surface">
              <?php echo e($t->note ?: 'দাতার জন্য শুভকামনা ও দোয়া।'); ?>

            </p>
            <p class="font-body text-[11px] text-on-surface-variant inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[13px]">schedule</span>
              <?php echo e($t->created_at?->locale(app()->getLocale())->diffForHumans()); ?>

            </p>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </section>
  <?php endif; ?>

  
  <section class="space-y-3">
    <div class="flex flex-wrap items-end justify-between gap-2">
      <h2 class="font-headline text-title-md text-on-surface font-bold"><?php echo e(__t('দাতার দেওয়া উপহার')); ?></h2>
      <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($n($gifts->total())); ?><?php echo e(__t('টি প্রকাশিত')); ?></p>
    </div>

    <?php if($gifts->isEmpty()): ?>
      <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest p-8 text-center space-y-2">
        <span class="material-symbols-outlined text-[40px] text-on-surface-variant">inventory_2</span>
        <p class="font-label text-label-lg text-on-surface"><?php echo e(__t('এখন কোনো প্রকাশিত উপহার নেই')); ?></p>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('দাতা নতুন উপহার যোগ করলে এখানে দেখা যাবে।')); ?></p>
        <a href="<?php echo e(route('listings.explore')); ?>" class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-md hover:bg-primary-hover">
          <span class="material-symbols-outlined text-[18px]">search</span> <?php echo e(__t('অন্য উপহার দেখুন')); ?>

        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
        <?php $__currentLoopData = $gifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
      <div class="pt-2"><?php echo e($gifts->links()); ?></div>
    <?php endif; ?>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/donor.blade.php ENDPATH**/ ?>