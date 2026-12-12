    
    <?php if($campaign): ?>
      <section class="shell">
        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 sm:p-8 shadow-sm">
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3 flex-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">
                  <span class="material-symbols-outlined">admin_panel_settings</span>
                  <span><?php echo e(__t('প্রশাসন নিয়ন্ত্রিত')); ?></span>
                </span>
                <span class="inline-flex items-center gap-1 bg-secondary-fixed text-on-secondary-fixed rounded-full px-2.5 py-0.5 font-label text-label-sm">
                  <span class="material-symbols-outlined">check_circle</span>
                  <span><?php echo e(__t('সক্রিয় তহবিল')); ?></span>
                </span>
              </div>
              <h2 class="font-headline text-headline-md text-on-surface"><?php echo e(content_t($campaign->title)); ?></h2>
              <p class="font-body text-body-md text-on-surface-variant"><?php echo e(content_t($campaign->summary)); ?></p>

              <div class="space-y-2 pt-1">
                <div class="flex flex-wrap items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant tabular-nums">
                  <span><?php echo e(__t('সংগৃহীত')); ?> <strong class="text-on-surface">৳ <?php echo e(number_format((float) $campaign->raised_amount, 0, '.', ',')); ?></strong></span>
                  <span><?php echo e(__t('লক্ষ্য: ৳')); ?> <?php echo e(number_format((float) $campaign->target_amount, 0, '.', ',')); ?></span>
                  <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-primary">group</span> <?php echo e($campaign->current_pledges); ?> <?php echo e(__t('প্রতিবেশী উপকৃত')); ?></span>
                </div>
                <div class="h-2.5 w-full rounded-full bg-surface-container-high overflow-hidden" role="progressbar"
                     aria-valuenow="<?php echo e($campaign->progressPercent()); ?>" aria-valuemin="0" aria-valuemax="100">
                  <div class="h-full bg-primary rounded-full" style="width: <?php echo e($campaign->progressPercent()); ?>%"></div>
                </div>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row lg:flex-col items-stretch sm:items-center lg:items-end gap-3 shrink-0">
              <a href="<?php echo e(route('donations.create')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg shadow-sm">
                <span class="material-symbols-outlined">handshake</span>
                <span><?php echo e(__t('সহযোগিতা করুন')); ?></span>
              </a>
              <span class="font-bilingual text-bilingual-hint text-on-surface-variant text-center lg:text-right"><?php echo e(__t('স্বচ্ছ অডিট ও সেফ হাব যাচাইকৃত')); ?></span>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/campaign.blade.php ENDPATH**/ ?>