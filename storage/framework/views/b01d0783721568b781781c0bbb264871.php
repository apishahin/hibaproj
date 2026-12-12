
<section class="w-full bg-surface-container-high py-6 sm:py-10">
  <div class="shell">
    <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-primary via-primary-container to-on-surface text-on-primary p-6 sm:p-10 shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div class="pointer-events-none absolute -right-16 -bottom-16 w-64 h-64 rounded-full bg-surface-container-lowest/10 blur-2xl"></div>

      <div class="relative z-10 space-y-2 max-w-xl min-w-0">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-lowest/15 backdrop-blur px-3 py-1 font-label text-label-sm font-semibold text-secondary-fixed">
          <span class="material-symbols-outlined text-[16px]">home_pin</span> ঢাকাকেন্দ্রিক ও সারাদেশে প্রতিবেশী সহায়তা
        </span>
        <h2 class="font-headline text-[clamp(1.375rem,4.5vw,2.25rem)] leading-tight font-bold tracking-tight">
          <?php echo e(($civicTexts['cta_title'] ?? null) ?: 'আলমারিতে পড়ে থাকা জিনিসটি কি কারও জরুরি প্রয়োজন?'); ?>

        </h2>
        <p class="font-title text-title-md text-primary-fixed">আপনার অব্যবহৃত জিনিসটি হতে পারে অন্য কারও আজকের ভরসা।</p>
        <p class="font-body text-body-sm text-primary-fixed-dim leading-relaxed">
          <?php echo e(($civicTexts['cta_body'] ?? null) ?: 'এক মিনিটেরও কম সময়ে একটি বিনামূল্যের উপহার পোস্ট করুন — সরাসরি প্রতিবেশীর হাতে পৌঁছে দিন।'); ?>

        </p>
      </div>

      <div class="relative z-10 flex flex-col sm:flex-row md:flex-col gap-3 w-full md:w-auto shrink-0">
        <a href="<?php echo e(route('listings.create')); ?>"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-secondary-container text-on-secondary px-6 py-3 font-label text-label-lg shadow-lg hover:brightness-105">
          <span class="material-symbols-outlined text-[22px]">add_circle</span> এখনই উপহার দিন
        </a>
        <a href="<?php echo e(route('safety.index')); ?>"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-surface-container-lowest/15 backdrop-blur text-on-primary px-5 py-3 font-label text-label-lg hover:bg-surface-container-lowest/25">
          <span class="material-symbols-outlined text-[20px]">shield</span> নিরাপত্তার নিয়ম
        </a>
      </div>
    </div>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/civic_cta.blade.php ENDPATH**/ ?>