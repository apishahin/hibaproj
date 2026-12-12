<?php $__env->startSection('content'); ?>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <h1 class="font-headline text-headline-md text-on-surface font-bold"><?php echo e(__t('বার্তা')); ?></h1>
      <a href="<?php echo e(route('notifications.index')); ?>"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px]">notifications</span> <?php echo e(__t('খবর দেখুন')); ?>

      </a>
    </div>

    <?php if($handovers->isEmpty()): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'forum','title' => ''.e(__t('এখনো কোনো বার্তা নেই')).'','body' => 'কোনো উপহারের হস্তান্তর শুরু হলে দাতা ও গ্রহীতা এখানেই কথা বলতে পারবেন — ফোন নম্বর দিতে হবে না।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'forum','title' => ''.e(__t('এখনো কোনো বার্তা নেই')).'','body' => 'কোনো উপহারের হস্তান্তর শুরু হলে দাতা ও গ্রহীতা এখানেই কথা বলতে পারবেন — ফোন নম্বর দিতে হবে না।']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
      <a href="<?php echo e(route('listings.explore')); ?>"
         class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">explore</span> <?php echo e(__t('উপহার খুঁজুন')); ?>

      </a>
    <?php else: ?>
      <ul class="divide-y divide-outline-variant rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden">
        <?php $__currentLoopData = $handovers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $partner = $h->donor_id === auth()->id() ? $h->recipient : $h->donor;
            $last = $h->lastMessage;
            $unread = (int) ($h->unread_messages_count ?? 0);
            $preview = $last
                ? (filled($last->body) ? \Illuminate\Support\Str::limit($last->body, 70) : __t(__t('📷 ছবি পাঠিয়েছেন')))
                : __t(__t('এখনো কোনো বার্তা হয়নি — শুভেচ্ছা জানিয়ে শুরু করুন'));
          ?>
          <li>
            <a href="<?php echo e(route('handovers.show', $h)); ?>"
               class="flex items-start gap-3 px-4 py-3.5 hover:bg-surface-container transition-colors">
              <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $partner,'size' => '12']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($partner),'size' => '12']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
              <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-2">
                  <p class="font-label text-label-lg text-on-surface truncate">
                    <?php echo e(content_t($partner->name, 'সদস্য')); ?>

                    <span class="font-body text-[12px] text-on-surface-variant">· <?php echo e(content_t($h->listing->title ?? 'উপহার')); ?></span>
                  </p>
                  <span class="font-body text-[11px] text-on-surface-variant shrink-0">
                    <?php echo e($last?->created_at?->locale(app()->getLocale())->diffForHumans(short: true)); ?>

                  </span>
                </div>
                <p class="font-body text-body-sm <?php echo e($unread ? 'text-on-surface font-medium' : 'text-on-surface-variant'); ?> truncate pt-0.5">
                  <?php echo e($preview); ?>

                </p>
                <div class="flex items-center gap-1.5 pt-1">
                  <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'neutral','icon' => 'handshake','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'neutral','icon' => 'handshake','size' => 'sm']); ?><?php echo e(__t(\App\Models\Handover::STATUSES[$h->status] ?? $h->status)); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
                  <?php if($unread): ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-primary text-on-primary px-2 py-0.5 font-label text-[11px]">
                      <?php echo e(\App\Support\Locale::number($unread)); ?> <?php echo e(__t('নতুন')); ?>

                    </span>
                  <?php endif; ?>
                </div>
              </div>
              <?php if($unread): ?>
                <span class="w-2.5 h-2.5 rounded-full bg-primary mt-2 shrink-0" aria-label="<?php echo e(__t('অপঠিত')); ?>"></span>
              <?php endif; ?>
            </a>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>

      <div class="pt-2"><?php echo e($handovers->links()); ?></div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/messages.blade.php ENDPATH**/ ?>