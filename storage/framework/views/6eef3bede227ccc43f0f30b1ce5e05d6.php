<?php $__env->startSection('content'); ?>
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-headline text-headline-sm text-on-surface"><?php echo e(__t('অনুদানের অবস্থা')); ?></h1>
        <?php
          $badge = [
            'pending' => [__t(__t('অপেক্ষমাণ')), 'hourglass_top', 'bg-secondary-fixed text-on-secondary-fixed'],
            'completed' => [__t(__t('সম্পন্ন')), 'check_circle', 'bg-primary-fixed text-on-primary-fixed'],
            'failed' => [__t(__t('ব্যর্থ')), 'error', 'bg-error-container text-on-error-container'],
            'refunded' => [__t(__t('ফেরত')), 'undo', 'bg-surface-container-high text-on-surface'],
          ][$donation->status] ?? [__t(__t('অজানা')), 'help', 'bg-surface-container-high text-on-surface'];
        ?>
        <span class="inline-flex items-center gap-1 <?php echo e($badge[2]); ?> rounded-full px-3 py-1 font-label text-label-sm">
          <span class="material-symbols-outlined text-[16px]"><?php echo e($badge[1]); ?></span> <?php echo e($badge[0]); ?>

        </span>
      </div>

      <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
        <div><dt class="text-on-surface-variant"><?php echo e(__t('রেফারেন্স')); ?></dt><dd class="text-on-surface font-label tabular-nums"><?php echo e($donation->reference); ?></dd></div>
        <div><dt class="text-on-surface-variant"><?php echo e(__t('লেনদেন আইডি')); ?></dt><dd class="text-on-surface font-label tabular-nums"><?php echo e($donation->maskedTransaction()); ?></dd></div>
        <div>
          <dt class="text-on-surface-variant"><?php echo e(__t('পরিমাণ')); ?></dt>
          <dd class="text-on-surface font-display text-title-md tabular-nums">
            ৳ <?php echo e(number_format((float) $donation->amount)); ?>

            <?php if((float) ($donation->refund_amount ?? 0) > 0): ?>
              <span class="block font-body text-[12px] text-error"><?php echo e(__t('এর মধ্যে ফেরত ৳')); ?> <?php echo e(\App\Support\Locale::number(number_format((float) $donation->refund_amount))); ?></span>
            <?php endif; ?>
          </dd>
        </div>
        <div><dt class="text-on-surface-variant"><?php echo e(__t('মাধ্যম')); ?></dt><dd class="text-on-surface"><?php echo e($donation->gatewayLabel()); ?></dd></div>
        <div><dt class="text-on-surface-variant"><?php echo e(__t('ক্যাম্পেইন')); ?></dt><dd class="text-on-surface"><?php echo e($donation->campaign?->title ?? 'সাধারণ তহবিল'); ?></dd></div>
        <div><dt class="text-on-surface-variant"><?php echo e(__t('সময়')); ?></dt><dd class="text-on-surface"><?php echo e($donation->created_at->isoFormat('D MMM YYYY, HH:mm')); ?></dd></div>
      </dl>

      <?php if($donation->status === 'pending' && $donation->gateway !== 'manual'): ?>
        <a href="<?php echo e(route('payments.start', $donation->reference)); ?>"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">payments</span> <?php echo e(__t('পেমেন্ট চালিয়ে যান')); ?>

        </a>
      <?php endif; ?>

      <?php if($donation->gateway === 'manual' && $donation->status === 'pending'): ?>
        <div class="bg-secondary-container/40 border border-secondary/20 rounded-xl p-4 font-body text-body-sm text-on-surface">
          <?php echo e(__t('বিকাশ (ম্যানুয়াল)')); ?> <strong class="font-label">01700-000000</strong> <?php echo e(__t('নম্বরে')); ?> <strong>৳ <?php echo e(number_format((float) $donation->amount)); ?></strong> <?php echo e(__t('পাঠিয়ে রেফারেন্স')); ?> <strong class="font-label"><?php echo e($donation->reference); ?></strong> <?php echo e(__t('লিখে দিন। প্রশাসন যাচাই করে লেজারে প্রকাশ করবেন।')); ?>

        </div>
      <?php endif; ?>

      <?php if($donation->status === 'completed' && $donation->published_to_public_ledger): ?>
        <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px] text-primary">receipt_long</span>
          <?php echo e(__t('লেনদেনটি সর্বজনীন লেজারে প্রকাশিত হয়েছে (')); ?><?php echo e($donation->is_anonymous ? 'নাম গোপন' : $donation->user?->name); ?>)
        </p>
      <?php endif; ?>

      <div class="flex flex-wrap gap-3 pt-1">
        <a href="<?php echo e(route('donations.create')); ?>" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">add_circle</span> <?php echo e(__t('আরও সহযোগিতা')); ?>

        </a>
        <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-2 text-primary font-label text-label-lg px-2 py-2.5"><?php echo e(__t('ড্যাশবোর্ডে ফিরুন')); ?></a>
      </div>
    </div>

    
    <?php if($refunds->isNotEmpty()): ?>
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
        <h2 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[20px]">undo</span> <?php echo e(__t('ফেরতের ইতিহাস')); ?>

        </h2>
        <ul class="divide-y divide-outline-variant font-body text-body-sm">
          <?php $__currentLoopData = $refunds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $refund): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="py-2 flex flex-wrap items-center justify-between gap-2">
              <span class="text-on-surface">
                ৳ <?php echo e(\App\Support\Locale::number(number_format((float) $refund->amount))); ?>

                <span class="text-on-surface-variant">· <?php echo e($refund->created_at->isoFormat('D MMM YYYY')); ?></span>
                <?php if($refund->failure_reason): ?>
                  <span class="block text-[12px] text-error"><?php echo e($refund->failure_reason); ?></span>
                <?php endif; ?>
              </span>
              <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $refund->status === 'completed' ? 'success' : ($refund->status === 'failed' ? 'danger' : 'warning')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($refund->status === 'completed' ? 'success' : ($refund->status === 'failed' ? 'danger' : 'warning'))]); ?>
                <?php echo e($refund->statusLabel()); ?>

               <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
            </li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </section>
    <?php endif; ?>

    
    <?php if($refundsEnabled && $donation->isRefundable() && $donation->user_id === auth()->id()): ?>
      <?php ($refundable = optional($refundAvailable)->valueOf() ?? $refundAvailable ?? 0); ?>
      <?php if($refundAvailable <= 0): ?>
        <div class="rounded-xl border border-outline-variant bg-surface-container p-4 font-body text-body-sm text-on-surface-variant">
          <?php echo e(__t('আপনার একটি ফেরতের আবেদন এখনো প্রশাসনের অনুমোদনের অপেক্ষায় আছে — সেটি নিষ্পত্তি হলে আবার আবেদন করতে পারবেন।')); ?>

        </div>
      <?php endif; ?>
      <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-6 space-y-4" x-data="{ open: false }">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div>
            <h2 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-[20px]">currency_exchange</span> <?php echo e(__t('অনুদান ফেরত চাই')); ?>

            </h2>
            <p class="font-body text-body-sm text-on-surface-variant pt-1">
              <?php echo e(__t('এখন ফেরত নেওয়া যাবে সর্বোচ্চ')); ?> <strong class="text-on-surface">৳ <?php echo e(\App\Support\Locale::number(number_format($refundable))); ?></strong>।
              <?php if(\App\Services\Payment\RefundService::needsApproval()): ?>
                প্রশাসনের অনুমোদনের পর টাকা ফিরবে।
              <?php endif; ?>
            </p>
          </div>
          <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'" <?php if($refundAvailable <= 0): ?> hidden <?php endif; ?>
                  class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2 font-label text-label-md hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
            <span x-text="open ? __t('বন্ধ করুন') : __t('আবেদন করুন')"><?php echo e(__t('আবেদন করুন')); ?></span>
          </button>
        </div>

        <form x-show="open" x-cloak method="POST" action="<?php echo e(route('donations.refund.store', $donation->reference)); ?>" class="space-y-4 pt-2 border-t border-outline-variant" <?php if($refundAvailable <= 0): ?> hidden <?php endif; ?>>
          <?php echo csrf_field(); ?>
          <div class="grid sm:grid-cols-2 gap-4">
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'amount','label' => ''.e(__t('ফেরতের পরিমাণ (৳)')).'','type' => 'number','value' => number_format($refundable, 2, '.', ''),'required' => true,'hint' => __t('সর্বোচ্চ ') . $refundable . __t(' — আংশিকও চাইতে পারেন')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'amount','label' => ''.e(__t('ফেরতের পরিমাণ (৳)')).'','type' => 'number','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($refundable, 2, '.', '')),'required' => true,'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__t('সর্বোচ্চ ') . $refundable . __t(' — আংশিকও চাইতে পারেন'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
            <label class="block space-y-1">
              <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('কীভাবে ফেরত চান')); ?></span>
              <select name="method" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
                <option value="gateway"><?php echo e(__t('যে মাধ্যমে দিয়েছিলাম (UddoktaPay)')); ?></option>
                <option value="manual"><?php echo e(__t('বিকাশ/ব্যাংকে সরাসরি (প্রশাসন পাঠাবেন)')); ?></option>
              </select>
            </label>
          </div>
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'reason','label' => ''.e(__t('কারণ')).'','required' => true,'hint' => ''.e(__t('যেমন: ভুল করে দুবার পাঠিয়েছি / ক্যাম্পেইন বাতিল হয়েছে')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'reason','label' => ''.e(__t('কারণ')).'','required' => true,'hint' => ''.e(__t('যেমন: ভুল করে দুবার পাঠিয়েছি / ক্যাম্পেইন বাতিল হয়েছে')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">send</span> <?php echo e(__t('ফেরতের আবেদন পাঠান')); ?>

          </button>
        </form>
      </section>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/donation-show.blade.php ENDPATH**/ ?>