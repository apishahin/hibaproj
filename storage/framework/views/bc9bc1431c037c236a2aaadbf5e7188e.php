<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <div class="flex flex-wrap items-end justify-between gap-4">
      <div class="space-y-1">
        <h1 class="font-headline text-headline-lg text-on-surface"><?php echo e(__t('কমিউনিটি উইশলিস্ট')); ?></h1>
        <p class="font-bilingual text-bilingual-hint text-on-surface-variant"><?php echo e(__t('Community Wishlist • প্রতিবেশীর মর্যাদাপূর্ণ চাওয়া')); ?></p>
      </div>
      <a href="<?php echo e(route('wishes.create')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">edit_note</span> <?php echo e(__t('প্রথম চাওয়া জানান')); ?>

      </a>
    </div>

    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">verified_user</span>
      <p class="font-body text-body-sm text-on-primary-fixed">
        <strong><?php echo e(__t('মর্যাদাপূর্ণ চাওয়া')); ?></strong> <?php echo e(__t('মানে সম্মানের সাথে প্রয়োজনীয় জিনিসটি প্রতিবেশীর কাছে জানানো; আপনার পূর্ণ নাম, ফোন নম্বর ও সঠিক ঠিকানা সম্পূর্ণ গোপন থাকে।')); ?>

      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <?php $u = request('urgency'); ?>
      <?php $__currentLoopData = [['', 'apps', __t('সব')], ['urgent', 'bolt', __t('জরুরি')], ['medical', 'medical_services', __t('চিকিৎসা')]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$val, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('wishes.index', array_filter(['urgency' => $val ?: null, 'category' => request('category')]))); ?>"
           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md border <?php echo e((string) $u === $val ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container'); ?>">
          <span class="material-symbols-outlined text-[16px]"><?php echo e($icon); ?></span> <?php echo e($label); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <span class="ml-auto font-body text-body-sm text-on-surface-variant tabular-nums"><?php echo e(__t('মোট')); ?> <strong class="text-on-surface"><?php echo e($wishes->total()); ?></strong> <?php echo e(__t('টি চাওয়া সক্রিয়')); ?></span>
    </div>

    <?php if($wishes->isEmpty()): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'edit_note','title' => ''.e(__t('এখনো কোনো চাওয়া নেই')).'','body' => 'প্রথম চাওয়াটি আপনিই জানাতে পারেন — আপনার পরিচয় গোপন থাকবে।','action' => route('wishes.create'),'actionLabel' => ''.e(__t('চাওয়া জানান')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'edit_note','title' => ''.e(__t('এখনো কোনো চাওয়া নেই')).'','body' => 'প্রথম চাওয়াটি আপনিই জানাতে পারেন — আপনার পরিচয় গোপন থাকবে।','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('wishes.create')),'action-label' => ''.e(__t('চাওয়া জানান')).'']); ?>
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
        <?php $__currentLoopData = $wishes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $tone = match ($wish->urgency) { 'medical' => 'danger', 'urgent' => 'warning', default => 'neutral' };
            $icon = match ($wish->urgency) { 'medical' => 'medical_services', 'urgent' => 'bolt', default => 'favorite' };
          ?>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-3 h-full">
            <div class="flex items-center justify-between gap-2">
              <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $tone,'icon' => $icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tone),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon)]); ?><?php echo e($wish->urgencyLabel()); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
              <span class="font-body text-body-sm text-on-surface-variant tabular-nums"><?php echo e($wish->created_at->locale(app()->getLocale())->diffForHumans()); ?></span>
            </div>
            <h2 class="font-headline text-title-md text-on-surface">
              <a href="<?php echo e(route('wishes.show', $wish)); ?>" class="hover:text-primary"><?php echo e(content_t($wish->title)); ?></a>
            </h2>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-3"><?php echo e(content_t($wish->story)); ?></p>
            <div class="mt-auto pt-3 border-t border-outline-variant flex items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant">
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">location_on</span><?php echo e(place($wish->district, 'ঢাকা')); ?></span>
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">lock</span><?php echo e($wish->displayName()); ?></span>
            </div>
            <a href="<?php echo e(route('wishes.show', $wish)); ?>" class="w-full inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined">volunteer_activism</span> <?php echo e(__t('সহায়তা করুন')); ?>

            </a>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <div><?php echo e($wishes->links()); ?></div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/wishes.blade.php ENDPATH**/ ?>