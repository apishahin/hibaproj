<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">সম্মিলিত ক্যাম্পেইনসমূহ</h1>
      <p class="font-bilingual text-bilingual-hint text-on-surface-variant">Community Campaigns • সম্মিলিত প্রতিবেশী উদ্যোগ</p>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
      <?php $__currentLoopData = [
        ['campaign', 'চলমান ক্যাম্পেইন', $campaigns->where('status', 'active')->count()],
        ['payments', 'মোট সংগৃহীত', '৳ '.number_format((float) $totalRaised, 0, '.', ',')],
        ['group', 'মোট সহযোগী', number_format($totalDonors)],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary"><?php echo e($s[0]); ?></span>
          <div class="font-display text-headline-md text-on-surface tabular-nums"><?php echo e($s[2]); ?></div>
          <div class="font-body text-body-sm text-on-surface-variant"><?php echo e($s[1]); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($campaigns->isEmpty()): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'campaign','title' => 'এখন কোনো ক্যাম্পেইন নেই','body' => 'প্রশাসক নতুন ক্যাম্পেইন চালু করলে এখানে দেখা যাবে।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'campaign','title' => 'এখন কোনো ক্যাম্পেইন নেই','body' => 'প্রশাসক নতুন ক্যাম্পেইন চালু করলে এখানে দেখা যাবে।']); ?>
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
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col h-full">
            <div class="h-40 bg-primary-fixed flex items-center justify-center">
              <span class="material-symbols-outlined text-primary" style="font-size:56px;">campaign</span>
            </div>
            <div class="p-5 flex-1 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-2">
                <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $campaign->status === 'active' ? 'success' : 'neutral','icon' => 'schedule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($campaign->status === 'active' ? 'success' : 'neutral'),'icon' => 'schedule']); ?>
                  <?php echo e($campaign->status === 'active' ? ($campaign->ends_at ? $campaign->ends_at->diffInDays(now()).' দিন বাকি' : 'চলমান') : 'সমাপ্ত'); ?>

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
              </div>
              <h2 class="font-headline text-title-md text-on-surface">
                <a href="<?php echo e(route('campaigns.show', $campaign)); ?>" class="hover:text-primary"><?php echo e($campaign->title); ?></a>
              </h2>
              <p class="font-body text-body-sm text-on-surface-variant line-clamp-3"><?php echo e($campaign->summary); ?></p>
              <div class="mt-auto space-y-2">
                <div class="h-2 rounded-full bg-surface-container-high overflow-hidden">
                  <div class="h-full bg-primary" style="width: <?php echo e($campaign->progressPercent()); ?>%"></div>
                </div>
                <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                  ৳ <?php echo e(number_format((float) $campaign->raised_amount)); ?> / ৳ <?php echo e(number_format((float) $campaign->target_amount)); ?> (<?php echo e($campaign->progressPercent()); ?>%)
                </p>
                <a href="<?php echo e(route('campaigns.show', $campaign)); ?>" class="w-full inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
                  বিস্তারিত দেখুন
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <div><?php echo e($campaigns->links()); ?></div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/campaigns.blade.php ENDPATH**/ ?>