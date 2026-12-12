<div class="shell">
<section class="space-y-4 rounded-2xl border border-outline-variant bg-surface-container p-8 text-center space-y-3">
  <h2 class="font-headline text-title-lg text-on-surface"><?php echo e(\App\Support\Locale::text(settings('home.cta_title'), 'আপনার একটি ছোট সিদ্ধান্ত, কারো বড় স্বস্তি')); ?></h2>
  <p class="font-body text-body-md text-on-surface-variant"><?php echo e(\App\Support\Locale::text(settings('home.cta_body'), 'অব্যবহৃত জিনিস কারো কাজে লাগতে পারে — আজই তালিকাভুক্ত করুন।')); ?></p>
  <div class="flex flex-wrap justify-center gap-3 pt-1">
    <a href="<?php echo e(route('listings.create')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-primary text-on-primary px-5 py-3 font-label text-label-lg">
      <span class="material-symbols-outlined">add_circle</span> <?php echo e(__t('উপহার দিন')); ?>

    </a>
    <a href="<?php echo e(route('pages.how')); ?>" class="inline-flex items-center gap-2 rounded-xl border border-outline-variant px-5 py-3 font-label text-label-lg text-on-surface hover:bg-surface-container-lowest">
      <?php echo e(__t('কিভাবে কাজ করে')); ?>

    </a>
  </div>
</section>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/cta.blade.php ENDPATH**/ ?>