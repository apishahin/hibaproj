<?php $__env->startSection('content'); ?>
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-headline text-headline-sm text-on-surface">অনুদানের অবস্থা</h1>
        <?php
          $badge = [
            'pending' => ['অপেক্ষমাণ', 'hourglass_top', 'bg-secondary-fixed text-on-secondary-fixed'],
            'completed' => ['সম্পন্ন', 'check_circle', 'bg-primary-fixed text-on-primary-fixed'],
            'failed' => ['ব্যর্থ', 'error', 'bg-error-container text-on-error-container'],
            'refunded' => ['ফেরত', 'undo', 'bg-surface-container-high text-on-surface'],
          ][$donation->status] ?? ['অজানা', 'help', 'bg-surface-container-high text-on-surface'];
        ?>
        <span class="inline-flex items-center gap-1 <?php echo e($badge[2]); ?> rounded-full px-3 py-1 font-label text-label-sm">
          <span class="material-symbols-outlined text-[16px]"><?php echo e($badge[1]); ?></span> <?php echo e($badge[0]); ?>

        </span>
      </div>

      <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
        <div><dt class="text-on-surface-variant">রেফারেন্স</dt><dd class="text-on-surface font-label tabular-nums"><?php echo e($donation->reference); ?></dd></div>
        <div><dt class="text-on-surface-variant">লেনদেন আইডি</dt><dd class="text-on-surface font-label tabular-nums"><?php echo e($donation->maskedTransaction()); ?></dd></div>
        <div><dt class="text-on-surface-variant">পরিমাণ</dt><dd class="text-on-surface font-display text-title-md tabular-nums">৳ <?php echo e(number_format((float) $donation->amount)); ?></dd></div>
        <div><dt class="text-on-surface-variant">মাধ্যম</dt><dd class="text-on-surface"><?php echo e($donation->gateway === 'bkash' ? 'বিকাশ' : ($donation->gateway === 'sslcommerz' ? 'SSLCommerz' : 'ম্যানুয়াল')); ?></dd></div>
        <div><dt class="text-on-surface-variant">ক্যাম্পেইন</dt><dd class="text-on-surface"><?php echo e($donation->campaign?->title ?? 'সাধারণ তহবিল'); ?></dd></div>
        <div><dt class="text-on-surface-variant">সময়</dt><dd class="text-on-surface"><?php echo e($donation->created_at->isoFormat('D MMM YYYY, HH:mm')); ?></dd></div>
      </dl>

      <?php if($donation->status === 'pending' && $donation->gateway !== 'manual'): ?>
        <a href="<?php echo e(route('payments.start', $donation->reference)); ?>"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">payments</span> পেমেন্ট চালিয়ে যান
        </a>
      <?php endif; ?>

      <?php if($donation->gateway === 'manual' && $donation->status === 'pending'): ?>
        <div class="bg-secondary-container/40 border border-secondary/20 rounded-xl p-4 font-body text-body-sm text-on-surface">
          বিকাশ (ম্যানুয়াল): <strong class="font-label">01700-000000</strong> নম্বরে <strong>৳ <?php echo e(number_format((float) $donation->amount)); ?></strong> পাঠিয়ে
          রেফারেন্স <strong class="font-label"><?php echo e($donation->reference); ?></strong> লিখে দিন। প্রশাসন যাচাই করে লেজারে প্রকাশ করবেন।
        </div>
      <?php endif; ?>

      <?php if($donation->status === 'completed' && $donation->published_to_public_ledger): ?>
        <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px] text-primary">receipt_long</span>
          লেনদেনটি সর্বজনীন লেজারে প্রকাশিত হয়েছে (<?php echo e($donation->is_anonymous ? 'নাম গোপন' : $donation->user?->name); ?>)
        </p>
      <?php endif; ?>

      <div class="flex flex-wrap gap-3 pt-1">
        <a href="<?php echo e(route('donations.create')); ?>" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">add_circle</span> আরও সহযোগিতা
        </a>
        <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-2 text-primary font-label text-label-lg px-2 py-2.5">ড্যাশবোর্ডে ফিরুন</a>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/donation-show.blade.php ENDPATH**/ ?>