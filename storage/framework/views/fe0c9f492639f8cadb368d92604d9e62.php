
<section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-6 lg:p-8 space-y-5">
  <div class="flex flex-wrap items-center gap-2">
    <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-fixed text-on-primary-fixed px-3 py-1 font-label text-label-sm">
      <span class="material-symbols-outlined text-[14px]">verified</span>
      <?php echo e(settings('home.market_badge') ?: 'প্রতিবেশী-যাচাইকৃত, সম্পূর্ণ ফ্রি'); ?>

    </span>
    <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container px-3 py-1 font-label text-label-sm text-on-surface-variant">
      <span class="material-symbols-outlined text-[14px]">location_on</span>
      <?php echo e(session('geo.district') ?: 'আপনার এলাকা'); ?>

    </span>
  </div>

  <div class="max-w-2xl">
    <h1 class="font-display text-display-md text-on-surface leading-tight">
      <?php echo e(settings('home.market_title') ?: 'আজ কোথায় কী পাওয়া যাচ্ছে?'); ?>

    </h1>
    <p class="mt-2 font-body text-body-lg text-on-surface-variant">
      <?php echo e(settings('home.market_body') ?: 'কাছের প্রতিবেশীরা তাদের অব্যবহৃত জিনিস বিনামূল্যে দিচ্ছেন — খুঁজে নিন, একটি অনুরোধ পাঠান।'); ?>

    </p>
  </div>

  <form method="GET" action="<?php echo e(route('listings.explore')); ?>" class="flex flex-col sm:flex-row gap-2 max-w-2xl">
    <div class="relative flex-1">
      <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
      <input name="q" placeholder="<?php echo e(__t('যেমন: চেয়ার, বই, সাইকেল')); ?>"
             class="w-full rounded-xl border border-outline-variant bg-surface pl-10 pr-3 py-3 font-body text-body-md">
    </div>
    <button type="submit" class="rounded-xl bg-primary text-on-primary px-6 py-3 font-label text-label-lg inline-flex items-center justify-center gap-2">
      <span class="material-symbols-outlined text-[18px]">travel_explore</span> <?php echo e(__t('খুঁজুন')); ?>

    </button>
  </form>

  <div class="flex flex-wrap gap-2">
    <?php $__currentLoopData = ($categories ?? collect())->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('listings.explore', ['category' => $category->slug])); ?>"
         class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant px-3 py-1.5 font-label text-label-md text-on-surface-variant hover:border-primary hover:text-primary">
        <span class="material-symbols-outlined text-[16px]"><?php echo e($category->icon ?: 'category'); ?></span>
        <?php echo e(app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn); ?>

      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/search_hero.blade.php ENDPATH**/ ?>