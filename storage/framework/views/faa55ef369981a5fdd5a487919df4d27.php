    
    <section class="shell">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 lg:p-12 shadow-sm">
        <div class="max-w-3xl space-y-6">
          <div class="inline-flex items-center gap-2 bg-primary-fixed text-on-primary-fixed rounded-full px-3.5 py-1.5">
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <span class="font-label text-label-md"><?php echo e(__t('যাচাইকৃত প্রতিবেশী • নিরাপদ হস্তান্তর')); ?></span>
          </div>

          <div class="space-y-3">
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
              <?php echo e(__t('যা প্রয়োজন, তা কাছেই আছে')); ?>

            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
              <?php echo e(__t('ঘরের অব্যবহৃত ও ভালো মানের জিনিস প্রতিবেশীর হাতে তুলে দিন মর্যাদার সাথে—কোনো মূল্য ছাড়াই, নিকটস্থ সেফ হাবের নিরাপদ মাধ্যমে।')); ?>

            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <a href="<?php echo e(route('listings.create')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg shadow-sm transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              <span class="material-symbols-outlined">volunteer_activism</span>
              <span><?php echo e(__t('উপহার দিন')); ?></span>
            </a>
            <a href="<?php echo e(route('listings.explore')); ?>" class="inline-flex items-center gap-2 bg-secondary-fixed hover:bg-surface-container-high text-on-secondary-fixed rounded-xl px-6 py-3 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              <span class="material-symbols-outlined">explore</span>
              <span><?php echo e(__t('কাছের উপহার দেখুন')); ?></span>
            </a>
          </div>

          <form action="<?php echo e(route('listings.explore')); ?>" method="GET" class="pt-2" novalidate>
            <label for="home-search-input" class="block font-label text-label-md text-on-surface mb-1.5">
              <?php echo e(__t('এলাকা বা উপহার খুঁজুন (Search by area or item)')); ?>

            </label>
            <div class="flex flex-col sm:flex-row gap-2.5">
              <div class="flex-1">
                <input id="home-search-input" name="q" type="text" minlength="2" placeholder="<?php echo e(__t('যেমন: ধানমন্ডি, 1205 বা পড়ার টেবিল')); ?>"
                       class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              </div>
              <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
                <span class="material-symbols-outlined">search</span>
                <span><?php echo e(__t('খুঁজুন')); ?></span>
              </button>
            </div>
            <?php $__errorArgs = ['q'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <p class="mt-1.5 font-body text-body-sm text-error flex items-center gap-1">
                <span class="material-symbols-outlined">error</span>
                <span><?php echo e($message); ?></span>
              </p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </form>
        </div>
      </div>
    </section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/hero.blade.php ENDPATH**/ ?>