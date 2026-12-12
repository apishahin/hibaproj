<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface"><?php echo e(__t('সেফ হাব ডিরেক্টরি')); ?></h1>
      <p class="font-bilingual text-bilingual-hint text-on-surface-variant"><?php echo e(__t('Safe Hub Directory • যাচাইকৃত নিরাপদ হস্তান্তর কেন্দ্র')); ?></p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <?php $__currentLoopData = [
        ['verified_user', __t('যাচাইকৃত হাব'), $hubs->count()],
        ['accessible', __t('হুইলচেয়ার প্রবেশ'), $hubs->where('has_wheelchair_access', true)->count()],
        ['videocam', __t('সিসিটিভি কভারেজ'), $hubs->where('has_cctv_coverage', true)->count()],
        ['schedule', __t('আজ খোলা'), $hubs->where('is_active', true)->count()],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary"><?php echo e($icon); ?></span>
          <div class="font-display text-headline-md text-on-surface tabular-nums"><?php echo e($value); ?></div>
          <div class="font-body text-body-sm text-on-surface-variant"><?php echo e($label); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($hubs->isEmpty()): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'location_off','title' => ''.e(__t('কোনো হাব যোগ হয়নি')).'','body' => 'প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'location_off','title' => ''.e(__t('কোনো হাব যোগ হয়নি')).'','body' => 'প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।']); ?>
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
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php $__currentLoopData = $hubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between gap-2">
                <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'success','icon' => 'shield_person']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'success','icon' => 'shield_person']); ?><?php echo e(__t('যাচাইকৃত হাব')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums"><?php echo e(__t('স্কোর')); ?> <?php echo e(number_format($hub->safety_audit_score, 1)); ?>/<?php echo e(\App\Support\Locale::number('5')); ?></span>
              </div>
              <h2 class="font-headline text-title-md text-on-surface">
                <a href="<?php echo e(route('hubs.show', $hub)); ?>" class="hover:text-primary"><?php echo e(place($hub)); ?></a>
              </h2>
              <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(content_t($hub->address_landmark_bn ?? '', __t('প্রধান সড়ক সংলগ্ন'))); ?>, <?php echo e(place($hub->district, __t('ঢাকা'))); ?></p>
              <div class="flex flex-wrap gap-1.5 pt-1">
                <?php $__currentLoopData = $hub->accessibilityTags(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <span class="inline-flex items-center gap-1 bg-surface-container text-on-surface-variant rounded-full px-2.5 py-0.5 font-label text-label-sm"><?php echo e($tag); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
            <div class="pt-3 border-t border-outline-variant flex flex-wrap items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant">
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-primary">schedule</span><?php echo e(content_t($hub->operating_hours)); ?></span>
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-primary">person</span><?php echo e(content_t($hub->mediator?->name ?? '', __t('মধ্যস্থতাকারী নির্ধারিত হয়নি'))); ?></span>
            </div>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/safe-hubs.blade.php ENDPATH**/ ?>