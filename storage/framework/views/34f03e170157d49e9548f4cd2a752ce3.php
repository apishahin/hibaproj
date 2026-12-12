<?php $__env->startSection('content'); ?>
<div class="space-y-6">

  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h1 class="font-headline text-headline-md text-on-surface font-bold"><?php echo e(__t('ছবি ও স্টোরেজ')); ?></h1>
      <p class="font-body text-body-sm text-on-surface-variant">
        <?php echo e(__t('কোয়ালিটি ঠিক রেখে ছবির সাইজ ছোট রাখা হয় — সাইট দ্রুত চলে, স্টোরেজ বাঁচে।')); ?>

      </p>
    </div>
    <form method="POST" action="<?php echo e(route('admin.maintenance.recompress')); ?>">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="limit_kb" value="<?php echo e($limitKb); ?>">
      <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">compress</span> <?php echo e(__t('পুরোনো বড় ছবি ছোট করুন')); ?>

      </button>
    </form>
  </div>

  
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    <?php $__currentLoopData = [
      [__t('মোট জায়গা'), \App\Http\Controllers\Admin\MaintenanceController::humanSize($total), 'storage'],
      [__t('ছবির সংখ্যা'), \App\Support\Locale::number(array_sum(array_column($groups, 'count'))), 'photo_library'],
      [__t('বড় ছবি (>').$limitKb.__t('KB)'), \App\Support\Locale::number($bigCount), 'warning'],
      [__t('ব্যাকআপ ফাইল'), \App\Support\Locale::number($backupCount), 'archive'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-lowest p-3">
        <p class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[15px] text-primary"><?php echo e($icon); ?></span><?php echo e($label); ?>

        </p>
        <p class="font-label text-label-lg text-on-surface mt-0.5 truncate"><?php echo e($value); ?></p>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  
  <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
    <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-primary text-[20px]">folder</span> <?php echo e(__t('কোনো ফোল্ডারে কত')); ?>

    </h2>

    <?php if(empty($groups)): ?>
      <p class="font-body text-body-sm text-on-surface-variant rounded-lg border border-dashed border-outline-variant p-4">
        <?php echo e(__t('এখনো কোনো আপলোড করা ছবি নেই।')); ?>

      </p>
    <?php else: ?>
      <?php $maxSize = max(array_column($groups, 'size')) ?: 1; ?>
      <ul class="space-y-2.5">
        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="space-y-1">
            <div class="flex items-center justify-between gap-2 font-body text-body-sm">
              <span class="font-label text-label-md text-on-surface"><?php echo e($g['name']); ?></span>
              <span class="text-on-surface-variant">
                <?php echo e(\App\Support\Locale::number($g['count'])); ?>টি ·
                <?php echo e(\App\Http\Controllers\Admin\MaintenanceController::humanSize($g['size'])); ?>

                <?php if($g['big'] > 0): ?>
                  · <span class="text-secondary"><?php echo e(\App\Support\Locale::number($g['big'])); ?><?php echo e(__t('টি বড়')); ?></span>
                <?php endif; ?>
              </span>
            </div>
            <div class="h-2 rounded-full bg-surface-container overflow-hidden">
              <div class="h-full rounded-full bg-primary" style="width: <?php echo e(max(4, round($g['size'] / $maxSize * 100))); ?>%"></div>
            </div>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    <?php endif; ?>
  </section>

  
  <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
    <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-primary text-[20px]">tune</span> <?php echo e(__t('এখন যে নিয়মে ছবি সেভ হচ্ছে')); ?>

    </h2>
    <div class="grid sm:grid-cols-3 gap-3 font-body text-body-sm">
      <div class="rounded-lg bg-surface-container-low px-3 py-2">
        <p class="text-on-surface-variant text-[12px]"><?php echo e(__t('বড় পাশ সর্বোচ্চ')); ?></p>
        <p class="font-label text-label-lg text-on-surface"><?php echo e($maxSide); ?> px</p>
      </div>
      <div class="rounded-lg bg-surface-container-low px-3 py-2">
        <p class="text-on-surface-variant text-[12px]"><?php echo e(__t('JPEG/WebP কোয়ালিটি')); ?></p>
        <p class="font-label text-label-lg text-on-surface"><?php echo e($quality); ?></p>
      </div>
      <div class="rounded-lg bg-surface-container-low px-3 py-2">
        <p class="text-on-surface-variant text-[12px]"><?php echo e(__t('ছোট করা হবে যেসব')); ?></p>
        <p class="font-label text-label-lg text-on-surface"><?php echo e($limitKb); ?> <?php echo e(__t('KB-এর বেশি')); ?></p>
      </div>
    </div>
    <p class="font-body text-[12px] text-on-surface-variant">
      <span class="material-symbols-outlined text-[14px] align-middle">info</span>
      <?php echo e(__t('মান বদলাতে')); ?> <a href="<?php echo e(url('/admin/settings/media')); ?>" class="text-primary hover:underline"><?php echo e(__t('সেটিংস → ছবি ও স্টোরেজ')); ?></a><?php echo e(__t('। পুরোনো ছবিগুলো একবার “ছোট করুন” চাপলেই সব জায়গায় প্রযোজ্য হবে — ডাটাবেসের লিংক অটুট থাকবে।')); ?>

    </p>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/storage.blade.php ENDPATH**/ ?>