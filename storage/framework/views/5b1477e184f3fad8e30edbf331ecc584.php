
<?php
  $catDefaultOpen = \App\Support\HomeCategories::initialOpen();
  $catCount = (int) \App\Support\Settings::get('home.categories_count', 12);
  $catStyle = (string) \App\Support\Settings::get('home.categories_style', 'grid');
  $catList = $categories->take($catCount > 0 ? $catCount : $categories->count());
?>
<section class="shell space-y-3" x-data="hibaCategories()" x-init="init()">
  <div class="flex items-center justify-between gap-2">
    <h2 class="font-headline text-title-md sm:text-title-lg text-on-surface font-bold"><?php echo e(__t('কী খুঁজছেন?')); ?></h2>
    <a href="<?php echo e(route('listings.explore')); ?>" class="font-label text-label-sm text-primary inline-flex items-center gap-1">
      <?php echo e(__t('সব দেখুন')); ?> <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>
  <button type="button" @click="open = !open; save()" :aria-expanded="open ? 'true' : 'false'"
          class="w-full flex items-center justify-between gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2.5 hover:bg-surface-container">
    <span class="font-label text-label-md text-on-surface inline-flex items-center gap-2">
      <span class="material-symbols-outlined text-[18px] text-primary">grid_view</span> <?php echo e(\App\Support\Locale::number($catList->count())); ?><?php echo e(__t('টি ক্যাটাগরি')); ?>

    </span>
    <span class="material-symbols-outlined text-[18px] text-primary transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
  </button>
  <div x-show="open" x-collapse x-cloak
       class="<?php echo e($catStyle === 'chips' ? 'flex flex-wrap gap-2' : ($catStyle === 'list' ? 'flex flex-col gap-2' : 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3')); ?>">
    <?php $__currentLoopData = $catList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('listings.explore', ['category' => $category->slug])); ?>"
         class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 text-center space-y-2 hover:border-primary transition-colors">
        <span class="material-symbols-outlined text-primary"><?php echo e($category->icon ?? 'category'); ?></span>
        <p class="font-label text-label-md text-on-surface"><?php echo e(place($category)); ?></p>
      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/categories.blade.php ENDPATH**/ ?>