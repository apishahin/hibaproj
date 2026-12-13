
<?php
  // v25.2 — চালু লেআউটের নিজের মান আগে, না থাকলে সাধারণ মান
  $catCount = (int) \App\Support\HomeLayouts::setting('home.categories_count', 12);
  $catStyle = (string) \App\Support\HomeLayouts::setting('home.categories_style', 'grid');
  $catList = $categories->take($catCount > 0 ? $catCount : $categories->count());
  $catActive = (string) request()->query('category', (string) \App\Support\HomeLayouts::setting('home.categories_default', ''));
  $railSvg = 'M3 6h18M3 12h18M3 18h18';
  $wrapClass = $catStyle === 'chips'
      ? 'flex flex-wrap gap-2'
      : ($catStyle === 'list' ? 'flex flex-col gap-2' : 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3');
?>
<section class="shell space-y-3" id="home-categories">
  <div class="flex items-center justify-between gap-2">
    <h2 class="font-headline text-title-md sm:text-title-lg text-on-surface font-bold"><?php echo e(__t('কী খুঁজছেন?')); ?></h2>
    <a href="<?php echo e(route('listings.explore')); ?>" class="font-label text-label-sm text-primary inline-flex items-center gap-1">
      <?php echo e(__t('সব দেখুন')); ?> <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>

  
  <div class="rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2.5 flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px] text-primary">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="<?php echo e($railSvg); ?>"/></svg>
    </span>
    <span class="font-label text-label-md text-on-surface">
      <?php echo e(\App\Support\Locale::number($catList->count())); ?><?php echo e(__t('টি ক্যাটাগরি')); ?>

    </span>
    <?php if($catActive !== ''): ?>
      <a href="<?php echo e(route('home')); ?>" class="ml-auto font-label text-label-sm text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">close</span><?php echo e(__t('ফিল্টার মুছুন')); ?>

      </a>
    <?php endif; ?>
  </div>

  
  <div class="<?php echo e($wrapClass); ?>">
    <?php $__currentLoopData = $catList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('listings.explore', ['category' => $category->slug])); ?>"
         data-home-category="<?php echo e($category->slug); ?>"
         <?php if($catActive === $category->slug): ?> aria-current="true" <?php endif; ?>
         class="bg-surface-container-lowest border rounded-xl p-4 text-center space-y-2 transition-colors
                <?php echo e($catActive === $category->slug ? 'border-primary ring-1 ring-primary' : 'border-outline-variant hover:border-primary'); ?>">
        <span class="material-symbols-outlined text-primary"><?php echo e($category->icon ?? 'category'); ?></span>
        <p class="font-label text-label-md text-on-surface"><?php echo e(place($category)); ?></p>
      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/categories.blade.php ENDPATH**/ ?>