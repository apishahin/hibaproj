
<section class="space-y-3">
  <div class="flex items-center justify-between">
    <h2 class="font-headline text-title-lg text-on-surface"><?php echo e(__t('ক্যাটাগরি')); ?></h2>
    <a href="<?php echo e(route('listings.explore')); ?>" class="font-label text-label-md text-primary inline-flex items-center gap-1">
      <?php echo e(__t('সব')); ?> <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>
  <div class="flex gap-3 overflow-x-auto pb-2 -mx-1 px-1">
    <?php $__currentLoopData = $categories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('listings.explore', ['category' => $category->slug])); ?>"
         class="shrink-0 w-32 rounded-xl border border-outline-variant bg-surface-container-lowest p-3 text-center hover:border-primary hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-primary text-[28px]"><?php echo e($category->icon ?: 'category'); ?></span>
        <p class="mt-1 font-label text-label-md text-on-surface leading-tight"><?php echo e(app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn); ?></p>
      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/category_rail.blade.php ENDPATH**/ ?>