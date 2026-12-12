<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <?php $__currentLoopData = [
          [__t('সবুজ যাচাইকৃত'), $totals['completed'], 'payments', 'text-primary'],
          [__t('অপেক্ষমাণ'), $totals['pending'], 'hourglass_top', 'text-secondary'],
          [__t('ফেরত দেওয়া হয়েছে'), $totals['refunded'] ?? 0, 'undo', 'text-error'],
          [__t('অনুমোদনের অপেক্ষায় রিফান্ড'), $totals['refund_pending'] ?? 0, 'pending_actions', 'text-tertiary'],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined <?php echo e($color); ?>"><?php echo e($icon); ?></span>
          <div class="font-display text-headline-md text-on-surface tabular-nums"><?php echo e(is_numeric($value) ? number_format((float) $value) : $value); ?></div>
          <div class="font-body text-body-sm text-on-surface-variant"><?php echo e($label); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if(session('error')): ?>
      <div class="rounded-xl border border-error/40 bg-error-container/30 px-4 py-3 font-body text-body-sm text-on-surface"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    
    <?php if(($pendingRefunds ?? collect())->isNotEmpty()): ?>
      <section class="rounded-xl border border-tertiary/40 bg-tertiary-container/10 p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-tertiary">pending_actions</span>
          <?php echo e(__t('অনুমোদনের অপেক্ষায়')); ?> <?php echo e(\App\Support\Locale::number($pendingRefunds->count())); ?><?php echo e(__t('টি রিফান্ড')); ?>

        </h2>

        <div class="space-y-3">
          <?php $__currentLoopData = $pendingRefunds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $refund): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-xl bg-surface-container-lowest border border-outline-variant p-4 space-y-2">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <p class="font-label text-label-lg text-on-surface">
                    <?php echo e($refund->donation?->reference); ?> · <?php echo e($refund->donation?->user?->name ?? 'সদস্য'); ?>

                    <span class="font-body text-[12px] text-on-surface-variant">(<?php echo e($refund->donation?->gatewayLabel()); ?>)</span>
                  </p>
                  <p class="font-body text-body-sm text-on-surface-variant">
                    <?php echo e(__t('আবেদন')); ?> <strong class="text-on-surface">৳ <?php echo e(\App\Support\Locale::number(number_format((float) $refund->amount))); ?></strong>
                    <?php echo e(__t('· অনুদান ৳')); ?> <?php echo e(\App\Support\Locale::number(number_format((float) $refund->donation?->amount))); ?>

                    <?php echo e(__t('· বাকি ৳')); ?> <?php echo e(\App\Support\Locale::number(number_format((float) ($refund->donation?->refundableAmount() ?? 0)))); ?>

                  </p>
                  <?php if($refund->reason): ?>
                    <p class="font-body text-[12px] text-on-surface-variant"><?php echo e(__t('কারণ')); ?> <?php echo e($refund->reason); ?></p>
                  <?php endif; ?>
                  <p class="font-body text-[11px] text-on-surface-variant">
                    <?php echo e($refund->method === 'gateway' ? __t('গেটওয়ে API দিয়ে ফেরত') : __t('ম্যানুয়াল (বিকাশ/ব্যাংক)')); ?>

                    · <?php echo e($refund->created_at->locale(app()->getLocale())->diffForHumans()); ?>

                  </p>
                </div>

                <div class="flex flex-wrap gap-2">
                  <form method="POST" action="<?php echo e(route('admin.refunds.approve', $refund)); ?>" class="flex flex-wrap items-end gap-2">
                    <?php echo csrf_field(); ?>
                    <?php if($refund->method === 'manual'): ?>
                      <input name="reference_no" placeholder="<?php echo e(__t('বিকাশ/ব্যাংক ট্রানজেকশন নম্বর')); ?>" maxlength="60"
                             class="rounded-lg border border-outline-variant bg-surface px-2.5 py-1.5 font-body text-[13px] w-56">
                    <?php endif; ?>
                    <button class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3.5 py-1.5 font-label text-label-md">
                      <span class="material-symbols-outlined text-[16px]">check</span> <?php echo e(__t('অনুমোদন')); ?>

                    </button>
                  </form>
                  <form method="POST" action="<?php echo e(route('admin.refunds.reject', $refund)); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="reason" value="প্রশাসন কর্তৃক বাতিল">
                    <button class="inline-flex items-center gap-1 rounded-lg border border-error/50 text-error px-3.5 py-1.5 font-label text-label-md hover:bg-error/10">
                      <span class="material-symbols-outlined text-[16px]">close</span> <?php echo e(__t('বাতিল')); ?>

                    </button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </section>
    <?php endif; ?>

    
    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-4 py-3"><?php echo e(__t('লেনদেন')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('সহযোগী')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('মাধ্যম')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('পরিমাণ')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('অবস্থা')); ?></th>
            <th class="px-4 py-3 text-right"><?php echo e(__t('কার্যক্রম')); ?></th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t border-outline-variant/60 align-top">
              <td class="px-4 py-3 font-label tabular-nums">
                <?php echo e($donation->transaction_id); ?><br>
                <span class="text-on-surface-variant text-[11px]"><?php echo e($donation->created_at->isoFormat('D MMM YYYY')); ?></span>
              </td>
              <td class="px-4 py-3">
                <?php echo e($donation->is_anonymous ? __t('নাম গোপন') : content_t($donation->user->name ?? '', '—')); ?>

                <?php if($donation->campaign): ?>
                  <span class="block text-[11px] text-on-surface-variant"><?php echo e($donation->campaign->title); ?></span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3"><?php echo e($donation->gatewayLabel()); ?></td>
              <td class="px-4 py-3 tabular-nums">
                ৳ <?php echo e(number_format((float) $donation->amount)); ?>

                <?php ($refunded = (float) ($donation->refund_amount ?? 0)); ?>
                <?php if($refunded > 0): ?>
                  <span class="block text-[11px] text-error"><?php echo e(__t('ফেরত ৳')); ?> <?php echo e(number_format($refunded)); ?></span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3">
                <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => match($donation->status) { 'completed' => 'success', 'failed' => 'danger', 'refunded' => 'neutral', default => 'warning' }]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(match($donation->status) { 'completed' => 'success', 'failed' => 'danger', 'refunded' => 'neutral', default => 'warning' })]); ?>
                  <?php echo e($donation->statusLabel()); ?>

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
              </td>
              <td class="px-4 py-3">
                <div class="flex flex-col items-end gap-1.5">
                  <?php if($donation->status !== 'completed'): ?>
                    <form method="POST" action="<?php echo e(route('admin.donations.verify', $donation)); ?>">
                      <?php echo csrf_field(); ?>
                      <button class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md"><?php echo e(__t('যাচাই করুন')); ?></button>
                    </form>
                  <?php endif; ?>

                  
                  <?php if($donation->isRefundable() && ($refundSettings['enabled'] ?? true)): ?>
                    <details class="relative">
                      <summary class="list-none cursor-pointer inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-md hover:bg-surface-container">
                        <span class="material-symbols-outlined text-[16px]">currency_exchange</span> <?php echo e(__t('ফেরত দিন')); ?>

                      </summary>
                      <form method="POST" action="<?php echo e(route('admin.donations.refund', $donation)); ?>"
                            class="absolute right-0 z-20 mt-1 w-64 rounded-xl border border-outline-variant bg-surface-container-lowest shadow-lg p-3 space-y-2 text-left">
                        <?php echo csrf_field(); ?>
                        <label class="block font-body text-[12px] text-on-surface-variant"><?php echo e(__t('পরিমাণ')); ?>

                          <input name="amount" type="number" step="0.01" min="1" max="<?php echo e($donation->refundableAmount()); ?>"
                                 value="<?php echo e(number_format($donation->refundableAmount(), 2, '.', '')); ?>"
                                 class="mt-0.5 w-full rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-[13px]">
                        </label>
                        <label class="block font-body text-[12px] text-on-surface-variant"><?php echo e(__t('পদ্ধতি')); ?>

                          <select name="method" class="mt-0.5 w-full rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-[13px]">
                            <option value="gateway"><?php echo e(__t('গেটওয়ে API (UddoktaPay)')); ?></option>
                            <option value="manual"><?php echo e(__t('ম্যানুয়াল (বিকাশ/ব্যাংক)')); ?></option>
                          </select>
                        </label>
                        <label class="block font-body text-[12px] text-on-surface-variant"><?php echo e(__t('কারণ')); ?>

                          <input name="reason" required maxlength="300" placeholder="<?php echo e(__t('সদস্যের অনুরোধে')); ?>"
                                 class="mt-0.5 w-full rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-[13px]">
                        </label>
                        <button class="w-full inline-flex items-center justify-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md">
                          <?php echo e(__t('রিফান্ড শুরু করুন')); ?>

                        </button>
                        <p class="font-body text-[11px] text-on-surface-variant">
                          <?php echo e($refundSettings['approval'] ? __t('অনুমোদনের অপেক্ষায় থাকবে।') : __t('সাথে সাথেই প্রসেস হবে।')); ?>

                        </p>
                      </form>
                    </details>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <div><?php echo e($donations->links()); ?></div>

    
    <?php if(($refundHistory ?? collect())->isNotEmpty()): ?>
      <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
        <h2 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[20px]">history</span> <?php echo e(__t('সাম্প্রতিক রিফান্ড')); ?>

        </h2>
        <ul class="divide-y divide-outline-variant font-body text-body-sm">
          <?php $__currentLoopData = $refundHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $refund): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="py-2 flex flex-wrap items-center justify-between gap-2">
              <span class="text-on-surface">
                <?php echo e($refund->donation?->reference); ?> <?php echo e(__t('· ৳')); ?> <?php echo e(\App\Support\Locale::number(number_format((float) $refund->amount))); ?>

                <span class="text-on-surface-variant">· <?php echo e($refund->method === 'gateway' ? 'গেটওয়ে' : 'ম্যানুয়াল'); ?> · <?php echo e($refund->processed_at?->locale(app()->getLocale())->diffForHumans() ?? $refund->created_at->locale(app()->getLocale())->diffForHumans()); ?></span>
                <?php if($refund->gateway_ref): ?>
                  <span class="block text-[11px] text-on-surface-variant"><?php echo e(__t('রেফ')); ?> <?php echo e($refund->gateway_ref); ?></span>
                <?php endif; ?>
                <?php if($refund->failure_reason): ?>
                  <span class="block text-[11px] text-error"><?php echo e($refund->failure_reason); ?></span>
                <?php endif; ?>
              </span>
              <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $refund->status === 'completed' ? 'success' : 'danger']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($refund->status === 'completed' ? 'success' : 'danger')]); ?><?php echo e($refund->statusLabel()); ?> <?php echo $__env->renderComponent(); ?>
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
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/donations.blade.php ENDPATH**/ ?>