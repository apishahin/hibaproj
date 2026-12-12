
<?php
  $m = $civicMetrics ?? ['gifts' => 0, 'handovers' => 0, 'members' => 0, 'hubs' => 0];
  $note = $civicNewestStory ?? null;
  $photo = $civicPhoto ?? null;
  $t = fn ($key, $fallback) => ($civicTexts[$key] ?? null) ?: $fallback;
?>

<section class="relative w-full overflow-hidden bg-gradient-to-b from-surface-container-low via-surface to-surface border-b border-outline-variant/40">
  <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-primary-fixed/25 blur-3xl"></div>
  <div class="pointer-events-none absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-secondary-fixed/20 blur-3xl"></div>

  <div class="relative shell py-6 sm:py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

      
      <div class="lg:col-span-7 min-w-0 space-y-4">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-lowest px-2.5 py-1 shadow-sm border border-outline-variant/50">
            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
            <span class="font-label text-label-sm font-semibold uppercase tracking-wide text-primary"><?php echo e($t('eyebrow', 'নাগরিক পারস্পরিক সহায়তা নেটওয়ার্ক')); ?></span>
          </span>
          <span class="inline-flex items-center gap-1 rounded-full bg-surface-container-high/70 px-2.5 py-1">
            <span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
            <span class="font-label text-label-sm text-on-surface"><?php echo e(session('geo.district') ?? 'ঢাকা'); ?></span>
            <span class="font-label text-label-sm text-on-surface-variant">· <?php echo e(\App\Support\Locale::number($m['gifts'] ?? 0)); ?> উপহার প্রস্তুত</span>
          </span>
        </div>

        <div class="space-y-1.5">
          <h1 class="font-headline text-[clamp(1.6rem,4.2vw,2.6rem)] leading-[1.15] text-on-surface font-bold tracking-tight">
            <?php echo e($t('title', 'যা প্রয়োজন, তা কাছেই আছে')); ?>

          </h1>
          <p class="font-title text-title-md text-primary-container font-medium">
            <?php echo e($t('subtitle', 'সম্মান ও ভালোবাসায় মুক্ত উপহারের নাগরিক মেলবন্ধন')); ?>

          </p>
          <p class="font-body text-body-sm sm:text-body-md text-on-surface-variant max-w-xl leading-relaxed">
            <?php echo e($t('body', 'টাকা নেই, ফি নেই, লজ্জা নেই — শুধু প্রতিবেশীর হাত থেকে প্রতিবেশীর হাতে। যাচাইকৃত সেফ হাবে ৬-সংখ্যার PIN-এ সম্পন্ন হয় প্রতিটি হস্তান্তর।')); ?>

          </p>
        </div>

        
        <form method="GET" action="<?php echo e(route('listings.explore')); ?>" class="flex flex-col sm:flex-row gap-2">
          <div class="relative flex-1">
            <span class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
            <input name="q" type="search" value="<?php echo e(request('q')); ?>"
                   placeholder="যেমন: কম্বল, স্কুল ব্যাগ, হুইলচেয়ার"
                   class="w-full rounded-xl border border-outline-variant bg-surface-container-lowest pl-10 pr-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
          </div>
          <button type="submit"
                  class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary text-on-primary px-5 py-2.5 font-label text-label-lg hover:bg-primary-hover transition-colors">
            খুঁজুন
          </button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
          <a href="<?php echo e(route('listings.create')); ?>"
             class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary-container text-on-primary px-4 py-2 font-label text-label-lg shadow-sm hover:bg-primary transition-colors">
            <span class="material-symbols-outlined text-[18px]">volunteer_activism</span> উপহার দিন
          </a>
          <a href="<?php echo e(route('listings.explore')); ?>"
             class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-surface-container-lowest text-on-surface px-4 py-2 font-label text-label-lg border border-outline-variant hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-[18px] text-primary">grid_view</span> সব উপহার
          </a>
          <a href="<?php echo e(route('stories.index')); ?>"
             class="inline-flex items-center justify-center gap-1.5 rounded-xl px-3 py-2 font-label text-label-lg text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined text-[18px]">forum</span> কৃতজ্ঞতার গল্প
          </a>
        </div>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-on-surface-variant pt-1 border-t border-outline-variant/40">
          <span class="inline-flex items-center gap-1 pt-1"><span class="material-symbols-outlined text-primary text-[17px]">verified_user</span><span class="font-label text-label-sm">৬-সংখ্যার হস্তান্তর PIN</span></span>
          <span class="inline-flex items-center gap-1 pt-1"><span class="material-symbols-outlined text-secondary text-[17px]">handshake</span><span class="font-label text-label-sm">সমান মর্যাদা</span></span>
          <span class="inline-flex items-center gap-1 pt-1"><span class="material-symbols-outlined text-primary text-[17px]">money_off</span><span class="font-label text-label-sm">শতভাগ বিনামূল্যে</span></span>
        </div>
      </div>

      
      <div class="lg:col-span-5 min-w-0">
        <div class="bg-surface-container-lowest rounded-2xl shadow-lg border border-outline-variant/60 overflow-hidden">
          <div class="flex items-center justify-between gap-2 bg-surface-container-low px-3.5 py-2.5">
            <span class="inline-flex items-center gap-2 min-w-0">
              <span class="w-2.5 h-2.5 rounded-full bg-primary shrink-0"></span>
              <span class="font-label text-label-md text-on-surface font-bold uppercase tracking-wide truncate">লাইভ উপহার প্রবাহ</span>
            </span>
            <span class="font-body text-bilingual-hint text-on-surface-variant shrink-0"><?php echo e($m['handovers'] ?? 0); ?>টি হস্তান্তর</span>
          </div>

          <div class="p-3 space-y-2.5">
            <a href="<?php echo e($photo ? '#' : route('listings.explore')); ?>" class="block relative rounded-xl overflow-hidden bg-surface-container" style="aspect-ratio: 16/9">
              <?php if($photo): ?>
                <img src="<?php echo e($photo); ?>" alt="সদ্য হস্তান্তরিত উপহার" loading="eager" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="w-full h-full flex flex-col items-center justify-center gap-1 text-outline">
                  <span class="material-symbols-outlined text-[40px]">volunteer_activism</span>
                  <span class="font-body text-bilingual-hint"><?php echo e(\App\Support\Locale::number($m['gifts'] ?? 0)); ?>টি উপহার অপেক্ষায়</span>
                </div>
              <?php endif; ?>
              <span class="absolute top-2 left-2 inline-flex items-center gap-1 rounded-full bg-primary-container text-on-primary px-2 py-0.5 font-label text-label-sm font-bold shadow">
                <span class="material-symbols-outlined text-[13px]">check_circle</span> হস্তান্তর সম্পন্ন
              </span>
            </a>

            <div class="grid grid-cols-3 gap-2">
              <div class="rounded-lg bg-surface-container-low px-2 py-1.5">
                <p class="font-display text-title-md text-primary leading-none tabular-nums"><?php echo e(\App\Support\Locale::number($m['gifts'] ?? 0)); ?></p>
                <p class="font-body text-[11px] text-on-surface-variant truncate">উপহার</p>
              </div>
              <div class="rounded-lg bg-surface-container-low px-2 py-1.5">
                <p class="font-display text-title-md text-secondary leading-none tabular-nums"><?php echo e(\App\Support\Locale::number($m['hubs'] ?? 0)); ?></p>
                <p class="font-body text-[11px] text-on-surface-variant truncate">সেফ হাব</p>
              </div>
              <div class="rounded-lg bg-surface-container-low px-2 py-1.5">
                <p class="font-display text-title-md text-on-surface leading-none tabular-nums"><?php echo e(\App\Support\Locale::number($m['members'] ?? 0)); ?></p>
                <p class="font-body text-[11px] text-on-surface-variant truncate">প্রতিবেশী</p>
              </div>
            </div>

            <?php if($note): ?>
              <div class="bg-surface-container-low p-2.5 rounded-xl flex items-start gap-2">
                <div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center shrink-0 font-label text-label-md font-bold">
                  <?php echo e(mb_substr($note->author?->name ?? 'হ', 0, 1)); ?>

                </div>
                <div class="min-w-0">
                  <p class="font-label text-label-sm font-bold text-on-surface truncate"><?php echo e($note->author?->name ?? 'একজন প্রতিবেশী'); ?></p>
                  <p class="font-body text-[11px] text-on-surface-variant line-clamp-2 italic">“<?php echo e(\Illuminate\Support\Str::limit($note->body ?? '', 110)); ?>”</p>
                  <a href="<?php echo e(route('stories.index')); ?>" class="font-label text-[11px] text-primary hover:underline">সব গল্প →</a>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/civic_hero.blade.php ENDPATH**/ ?>