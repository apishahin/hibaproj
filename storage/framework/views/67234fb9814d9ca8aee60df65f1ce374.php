<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">উপহারের ক্যাটালগ ও অনুসন্ধান</h1>
      <p class="font-body text-body-md text-on-surface-variant">আপনার এলাকার কাছাকাছি যাচাইকৃত উপহার খুঁজুন</p>
    </div>

    <form method="GET" action="<?php echo e(route('listings.explore')); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 sm:p-6 space-y-5">
      <div class="flex flex-col sm:flex-row gap-2.5">
        <div class="flex-1 space-y-1.5">
          <label for="q" class="block font-label text-label-md text-on-surface">কী খুঁজছেন? (Search gifts)</label>
          <input id="q" name="q" type="text" value="<?php echo e($filters['q'] ?? ''); ?>" placeholder="যেমন: কম্বল, সাইকেল, বই"
                 class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        </div>
        <div class="sm:pt-6">
          <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">search</span><span><?php echo e(__t('খুঁজুন')); ?></span>
          </button>
        </div>
      </div>

      <div class="space-y-2">
        <span class="block font-label text-label-md text-on-surface">বিভাগ নির্বাচন করুন</span>
        <div class="flex flex-wrap gap-2">
          <a href="<?php echo e(route('listings.explore', array_filter($filters, fn ($v, $k) => $k !== 'category' && $v !== null, ARRAY_FILTER_USE_BOTH))); ?>"
             class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md border <?php echo e(empty($filters['category']) ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container'); ?>">
            <span class="material-symbols-outlined text-[16px]">apps</span> সব
          </a>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('listings.explore', array_merge($filters, ['category' => $category->slug]))); ?>"
               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md border <?php echo e(($filters['category'] ?? null) === $category->slug ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container'); ?>">
              <span class="material-symbols-outlined text-[16px]"><?php echo e($category->icon); ?></span> <?php echo e(app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn); ?>

            </a>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="space-y-1.5">
          <label for="district" class="block font-label text-label-md text-on-surface"><?php echo e(__t('জেলা')); ?></label>
          <select id="district" name="district" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
            <option value=""><?php echo e(__t('সব জেলা')); ?></option>
            <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($district->id); ?>" <?php if((string) ($filters['district'] ?? '') === (string) $district->id): echo 'selected'; endif; ?>><?php echo e(app()->getLocale() === 'en' && $district->name_en ? $district->name_en : $district->name_bn); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="space-y-1.5">
          <label for="condition" class="block font-label text-label-md text-on-surface"><?php echo e(__t('অবস্থা')); ?></label>
          <select id="condition" name="condition" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
            <option value=""><?php echo e(__t('যেকোনো অবস্থা')); ?></option>
            <?php $__currentLoopData = \App\Models\Listing::CONDITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($key); ?>" <?php if(($filters['condition'] ?? '') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="space-y-1.5">
          <label for="sort" class="block font-label text-label-md text-on-surface"><?php echo e(__t('সাজান')); ?></label>
          <select id="sort" name="sort" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
            <option value="recent" <?php if(($filters['sort'] ?? 'recent') === 'recent'): echo 'selected'; endif; ?>><?php echo e(__t('সাম্প্রতিক')); ?></option>
            <option value="popular" <?php if(($filters['sort'] ?? '') === 'popular'): echo 'selected'; endif; ?>><?php echo e(__t('জনপ্রিয়')); ?></option>
            <option value="nearby" <?php if(($filters['sort'] ?? '') === 'nearby'): echo 'selected'; endif; ?>><?php echo e(__t('এলাকা অনুযায়ী')); ?></option>
          </select>
        </div>
      </div>

      <div class="flex items-center justify-between gap-3 pt-1">
        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">মোট <strong class="text-on-surface"><?php echo e($listings->total()); ?></strong> টি উপহার পাওয়া গেছে</p>
        <div class="flex gap-2">
          <a href="<?php echo e(route('listings.explore')); ?>" class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary font-label text-label-md px-2 py-1">
            <span class="material-symbols-outlined text-[18px]">restart_alt</span> ফিল্টার মুছুন
          </a>
          <button type="submit" class="inline-flex items-center gap-1 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-3 py-1.5 font-label text-label-md">
            প্রয়োগ করুন
          </button>
        </div>
      </div>
    </form>

    <?php if($listings->isEmpty()): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'search_off','title' => 'কোনো উপহার পাওয়া যায়নি','body' => 'ফিল্টার পরিবর্তন করে আবার খুঁজুন, অথবা নতুন একটি উপহার যোগ করুন।','action' => route('listings.create'),'actionLabel' => 'উপহার দিন']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'search_off','title' => 'কোনো উপহার পাওয়া যায়নি','body' => 'ফিল্টার পরিবর্তন করে আবার খুঁজুন, অথবা নতুন একটি উপহার যোগ করুন।','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('listings.create')),'action-label' => 'উপহার দিন']); ?>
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
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        <?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
      <div><?php echo e($listings->links()); ?></div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/explore.blade.php ENDPATH**/ ?>