<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
      <?php $__currentLoopData = [
        ['group', __t('সদস্য'), number_format($metrics['members']), 'admin.users'],
        ['fact_check', __t('মডারেশনে অপেক্ষমাণ'), number_format($metrics['listingsPending']), 'admin.moderation'],
        ['card_giftcard', __t('সক্রিয় উপহার'), number_format($metrics['listingsLive']), 'admin.moderation'],
        ['redeem', __t('সম্পন্ন হস্তান্তর'), number_format($metrics['handovers']), 'admin.analytics'],
        ['payments', __t('মোট তহবিল (৳)'), number_format((float) $metrics['raised']), 'admin.donations'],
        ['report', __t('খোলা রিপোর্ট'), number_format($metrics['reports']), 'admin.moderation'],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value, $route]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($route)); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1 hover:bg-surface-container transition-colors">
          <span class="material-symbols-outlined text-primary"><?php echo e($icon); ?></span>
          <div class="font-display text-headline-md text-on-surface tabular-nums"><?php echo e($value); ?></div>
          <div class="font-body text-body-sm text-on-surface-variant"><?php echo e($label); ?></div>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('সাপ্তাহিক হস্তান্তর')); ?></h2>
        <div class="flex items-end gap-2">
          <?php $__currentLoopData = $weekly; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $max = max(1, $weekly->max('count')); ?>
            <div class="flex-1 flex flex-col items-center gap-1">
              <span class="font-label text-label-sm tabular-nums text-on-surface"><?php echo e($day['count']); ?></span>
              <div class="w-full h-24 bg-surface-container-high rounded flex items-end overflow-hidden">
                <div class="w-full rounded-t bg-primary" style="height: <?php echo e(max(8, (int) round($day['count'] / $max * 100))); ?>%"></div>
              </div>
              <span class="font-body text-body-sm text-on-surface-variant"><?php echo e(mb_substr($day['day'], 0, 3)); ?></span>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('মডারেশন কিউ')); ?></h2>
          <a href="<?php echo e(route('admin.moderation')); ?>" class="font-label text-label-md text-primary"><?php echo e(__t('সব দেখুন →')); ?></a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $queue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="flex items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0">
            <div class="min-w-0">
              <p class="font-label text-label-lg text-on-surface truncate"><?php echo e(content_t($listing->title)); ?></p>
              <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($listing->donor->name); ?> • <?php echo e($listing->created_at->locale(app()->getLocale())->diffForHumans()); ?></p>
            </div>
            <form method="POST" action="<?php echo e(route('admin.moderation.approve', $listing)); ?>">
              <?php echo csrf_field(); ?>
              <button class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md">
                <span class="material-symbols-outlined text-[16px]">check</span> <?php echo e(__t('অনুমোদন')); ?>

              </button>
            </form>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('কিউ খালি — সব তালিকা পর্যালোচিত।')); ?></p>
        <?php endif; ?>
      </section>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">history</span> <?php echo e(__t('সাম্প্রতিক অডিট লগ')); ?>

        </h2>
        <a href="<?php echo e(route('admin.audit-logs')); ?>" class="font-label text-label-md text-primary"><?php echo e(__t('পূর্ণ লেজার →')); ?></a>
      </div>
      <?php $__currentLoopData = $recentAudit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex items-center justify-between gap-2 py-1.5 border-b border-outline-variant/60 last:border-0 font-body text-body-sm">
          <span class="font-label text-label-md text-on-surface"><?php echo e($log->action); ?></span>
          <span class="text-on-surface-variant"><?php echo e($log->actor->name ?? 'সিস্টেম'); ?></span>
          <span class="text-on-surface-variant tabular-nums"><?php echo e($log->created_at->isoFormat('D MMM, HH:mm')); ?></span>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>