<?php $__env->startSection('content'); ?>
  <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <div class="flex items-center justify-between gap-3">
        <h1 class="font-headline text-headline-sm text-on-surface">পেমেন্ট সম্পন্ন করুন</h1>
        <span class="inline-flex items-center gap-1 bg-secondary-fixed text-on-secondary-fixed rounded-full px-3 py-1 font-label text-label-sm">
          <span class="material-symbols-outlined text-[16px]">science</span> ডেমো / স্যান্ডবক্স
        </span>
      </div>

      <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
        <div><dt class="text-on-surface-variant">রেফারেন্স</dt><dd class="text-on-surface font-label tabular-nums"><?php echo e($donation->reference); ?></dd></div>
        <div><dt class="text-on-surface-variant">মাধ্যম</dt><dd class="text-on-surface"><?php echo e($donation->gateway === 'bkash' ? 'বিকাশ' : 'SSLCommerz'); ?></dd></div>
        <div><dt class="text-on-surface-variant">পরিমাণ</dt><dd class="text-on-surface font-display text-title-md tabular-nums">৳ <?php echo e(number_format((float) $donation->amount)); ?></dd></div>
        <div><dt class="text-on-surface-variant">ক্যাম্পেইন</dt><dd class="text-on-surface"><?php echo e($donation->campaign?->title ?? 'সাধারণ তহবিল'); ?></dd></div>
      </dl>

      <div class="bg-secondary-container/40 border border-secondary/20 rounded-xl p-4 font-body text-body-sm text-on-surface">
        <p class="inline-flex items-start gap-2">
          <span class="material-symbols-outlined text-[18px] text-primary">info</span>
          <span>
            এটি <strong>পরীক্ষামূলক (স্যান্ডবক্স) পেমেন্ট</strong> — কোনো বাস্তব টাকা কাটবে না।
            লাইভ করতে <code class="font-mono text-[12px]">.env</code>-এ <code class="font-mono text-[12px]">PAYMENT_LIVE=true</code> ও
            বিকাশ/SSLCommerz ক্রেডেনশিয়াল বসাতে হবে।
          </span>
        </p>
      </div>

      <div class="flex flex-col sm:flex-row gap-3 pt-2">
        <form method="POST" action="<?php echo e(route('payment.demo.confirm', $donation->reference)); ?>" class="flex-1">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="outcome" value="success">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">lock</span> পেমেন্ট নিশ্চিত করুন
          </button>
        </form>
        <form method="POST" action="<?php echo e(route('payment.demo.confirm', $donation->reference)); ?>">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="outcome" value="fail">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-3 font-label text-label-lg">
            বাতিল করুন
          </button>
        </form>
      </div>

      <p class="font-body text-body-sm text-on-surface-variant text-center w-full inline-flex items-center justify-center gap-1">
        <span class="material-symbols-outlined text-[16px]">verified_user</span> সফল হলে লেনদেন সর্বজনীন লেজারে প্রকাশিত হবে
      </p>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/payment-demo.blade.php ENDPATH**/ ?>