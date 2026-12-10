<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">প্রভাব ও স্বচ্ছতা</h1>
      <p class="font-body text-body-md text-on-surface-variant">প্রতিবেশীদের মধ্যে যাচাইকৃত উপহার হস্তান্তর ও কমিউনিটি তহবিলের পূর্ণাঙ্গ হিসাব।</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <?php $__currentLoopData = [
        ['redeem', 'উপহার হস্তান্তর', number_format($metrics['handovers'])],
        ['group', 'নিবন্ধিত সদস্য', number_format($metrics['members'])],
        ['storefront', 'সেফ হাব', number_format($metrics['hubs'])],
        ['payments', 'মোট তহবিল (৳)', number_format((float) $metrics['raised'])],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary"><?php echo e($icon); ?></span>
          <div class="font-display text-headline-md text-on-surface tabular-nums"><?php echo e($value); ?></div>
          <div class="font-body text-body-sm text-on-surface-variant"><?php echo e($label); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface">মাসিক হস্তান্তর প্রবণতা</h2>
      <?php
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));
        $max = max(1, $max = \App\Models\Handover::where('status', 'completed')->count() ?: 1);
      ?>
      <div class="grid grid-cols-6 items-end gap-3">
        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $count = \App\Models\Handover::where('status', 'completed')->whereYear('completed_at', $m->year)->whereMonth('completed_at', $m->month)->count();
            $h = max(6, (int) round($count / max(1, $max) * 100));
          ?>
          <div class="flex flex-col items-center gap-1">
            <span class="font-label text-label-sm text-on-surface tabular-nums"><?php echo e($count); ?></span>
            <div class="w-full h-32 bg-surface-container-low rounded flex items-end overflow-hidden">
              <div class="w-full rounded-t-lg bg-primary" style="height: <?php echo e($h); ?>%"></div>
            </div>
            <span class="font-body text-body-sm text-on-surface-variant"><?php echo e($m->isoFormat('MMM')); ?></span>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <p class="font-body text-body-sm text-on-surface-variant">গত ৬ মাসে PIN-যাচাইকৃত উপহার হস্তান্তরের সংখ্যা। সব তথ্য অডিট লগ থেকে স্বয়ংক্রিয়ভাবে গণনা করা।</p>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">receipt_long</span> সর্বজনীন অনুদান লেজার
      </h2>
      <div class="overflow-x-auto">
        <table class="w-full text-left font-body text-body-sm">
          <thead class="text-on-surface-variant border-b border-outline-variant">
            <tr><th class="py-2">তারিখ</th><th class="py-2">সহযোগী</th><th class="py-2">রেফারেন্স</th><th class="py-2 text-right">পরিমাণ</th></tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $ledger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr class="border-b border-outline-variant/60 last:border-0">
                <td class="py-2 tabular-nums text-on-surface-variant"><?php echo e($donation->created_at->isoFormat('D MMM YYYY')); ?></td>
                <td class="py-2"><?php echo e($donation->is_anonymous ? 'নাম প্রকাশে অনিচ্ছুক' : ($donation->user->name ?? 'সহযোগী')); ?></td>
                <td class="py-2 text-on-surface-variant tabular-nums"><?php echo e($donation->maskedTransaction()); ?></td>
                <td class="py-2 text-right font-label text-label-lg text-primary tabular-nums">৳ <?php echo e(number_format((float) $donation->amount)); ?></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr><td colspan="4" class="py-4 text-center text-on-surface-variant">এখনো কোনো এন্ট্রি নেই।</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/impact.blade.php ENDPATH**/ ?>