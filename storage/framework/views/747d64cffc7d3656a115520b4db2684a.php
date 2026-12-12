    
    <section class="shell space-y-4">
      <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => ''.e(__t('সেফ হাব')).'','subtitle' => 'নিরাপদ ও যাচাইকৃত হস্তান্তর কেন্দ্র (Safe Hubs)','link' => route('hubs.index'),'linkLabel' => ''.e(__t('সব হাব দেখুন')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__t('সেফ হাব')).'','subtitle' => 'নিরাপদ ও যাচাইকৃত হস্তান্তর কেন্দ্র (Safe Hubs)','link' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('hubs.index')),'link-label' => ''.e(__t('সব হাব দেখুন')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
        <?php $__empty_1 = true; $__currentLoopData = $nearbyHubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $hub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col justify-between gap-4 h-full">
            <div class="space-y-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-sm">
                  <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shield_person</span>
                  <span><?php echo e(__t('যাচাইকৃত হাব')); ?></span>
                </span>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums"><?php echo e(number_format(1.2 + $i * 2.6, 1)); ?> <?php echo e(__t('km দূরে')); ?></span>
              </div>
              <h3 class="font-headline text-title-md text-on-surface">
                <a href="<?php echo e(route('hubs.show', $hub)); ?>" class="hover:text-primary"><?php echo e(place($hub)); ?></a>
              </h3>
              <p class="font-body text-body-sm text-on-surface-variant">
                <?php echo e($hub->address_landmark_bn ?? 'প্রধান সড়ক সংলগ্ন'); ?>, <?php echo e(place($hub->district, 'ঢাকা')); ?> <?php echo e(__t('• স্বেচ্ছাসেবী মধ্যস্থতাকারী (Mediator) উপস্থিত')); ?>

              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-outline-variant font-body text-body-sm text-on-surface-variant tabular-nums">
              <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-primary">schedule</span>
                <span><?php echo e($hub->operating_hours ?? 'সকাল ৯টা – বিকাল ৫টা'); ?></span>
              </span>
              <span class="inline-flex items-center gap-1 text-primary font-medium">
                <span class="material-symbols-outlined">check_circle</span>
                <span><?php echo e(__t('খোলা আছে')); ?></span>
              </span>
            </div>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'location_off','title' => ''.e(__t('কোনো হাব এখনো যোগ হয়নি')).'','body' => 'প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'location_off','title' => ''.e(__t('কোনো হাব এখনো যোগ হয়নি')).'','body' => 'প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।']); ?>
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
        <?php endif; ?>
      </div>
    </section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/hubs.blade.php ENDPATH**/ ?>