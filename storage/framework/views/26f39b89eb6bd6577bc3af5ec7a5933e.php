<?php $__env->startSection('content'); ?>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="<?php echo e(__t('ব্রেডক্রাম্ব')); ?>">
      <a href="<?php echo e(route('hubs.index')); ?>" class="hover:text-primary"><?php echo e(__t('সেফ হাব')); ?></a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface"><?php echo e(place($hub)); ?></span>
    </nav>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      
      <div class="h-52 relative bg-surface-container">
        <?php if($hub->coverUrl()): ?>
          <img src="<?php echo e($hub->coverUrl()); ?>" alt="<?php echo e(place($hub)); ?>" class="w-full h-full object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-black/45 to-transparent"></div>
        <?php else: ?>
          <div class="absolute inset-0 opacity-20"
               style="background-image: linear-gradient(#bec9c3 1px, transparent 1px), linear-gradient(90deg, #bec9c3 1px, transparent 1px); background-size: 28px 28px;"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <span class="material-symbols-outlined text-primary" style="font-size:56px;">location_on</span>
          </div>
        <?php endif; ?>

        <div class="absolute bottom-3 left-4 right-4 flex flex-wrap items-end justify-between gap-2">
          <div>
            <h1 class="font-headline text-headline-lg <?php echo e($hub->coverUrl() ? 'text-white drop-shadow' : 'text-on-surface'); ?>"><?php echo e(place($hub)); ?></h1>
            <p class="font-body text-body-sm <?php echo e($hub->coverUrl() ? 'text-white/90' : 'text-on-surface-variant'); ?>">
              <?php echo e(place($hub->district, '')); ?><?php echo e($hub->upazila ? ' · '.place($hub->upazila) : ''); ?>

            </p>
          </div>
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
        </div>
      </div>

      <div class="p-6 space-y-5">
        <?php if($hub->summary_bn || $hub->summary_en ?? null): ?>
          <p class="font-body text-body-md text-on-surface leading-relaxed"><?php echo e(content_t(app()->getLocale() === 'en' && ($hub->summary_en ?? null) ? $hub->summary_en : $hub->summary_bn)); ?></p>
        <?php endif; ?>

        <div class="flex flex-wrap gap-2">
          <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'neutral','icon' => 'schedule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'neutral','icon' => 'schedule']); ?><?php echo e($hub->operating_hours ? content_t($hub->operating_hours) : __t('সময় উল্লেখ নেই')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
          <?php if($hub->openDayLabels()): ?>
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'neutral','icon' => 'calendar_month']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'neutral','icon' => 'calendar_month']); ?><?php echo e(implode(' · ', $hub->openDayLabels())); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
          <?php endif; ?>
          <?php if($hub->contact_note): ?>
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'warning','icon' => 'info']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'warning','icon' => 'info']); ?><?php echo e($hub->contact_note); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
          <?php endif; ?>
        </div>

        <p class="font-body text-body-md text-on-surface-variant"><?php echo e(content_t($hub->address_bn)); ?>

          <?php if($hub->address_landmark_bn): ?> <span class="text-on-surface">— <?php echo e(content_t($hub->address_landmark_bn)); ?></span><?php endif; ?>
        </p>

        <div class="flex flex-wrap gap-2">
          <a href="<?php echo e($hub->mapUrl()); ?>"
             class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">map</span> <?php echo e(__t('ম্যাপে দেখুন')); ?>

          </a>
          <?php if($hub->phone): ?>
            <a href="tel:<?php echo e($hub->phone); ?>" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">call</span> <?php echo e($hub->phone); ?>

            </a>
          <?php endif; ?>
          <a href="<?php echo e(route('listings.explore')); ?>" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]">grid_view</span> <?php echo e(__t('এই হাবের সাথে উপহার নিন')); ?>

          </a>
        </div>

        <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm pt-2 border-t border-outline-variant">
          <div><dt class="text-on-surface-variant"><?php echo e(__t('দায়িত্বরত মধ্যস্থতাকারী')); ?></dt><dd class="text-on-surface font-medium"><?php echo e($hub->mediator->name ?? 'নির্ধারিত হয়নি'); ?></dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('দৈনিক ধারণক্ষমতা')); ?></dt><dd class="text-on-surface font-medium"><?php echo e(\App\Support\Locale::number($hub->max_daily_capacity)); ?> <?php echo e(__t('হস্তান্তর')); ?></dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('নিরাপত্তা অডিট স্কোর')); ?></dt><dd class="text-on-surface font-medium"><?php echo e(number_format($hub->safety_audit_score, 2)); ?> / ৫</dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('দিনের আলো')); ?></dt><dd class="text-on-surface font-medium"><?php echo e(\App\Support\Locale::number($hub->daylight_rating_pct)); ?>%</dd></div>
        </dl>

        
        <?php if($hub->amenityLabels()): ?>
          <div class="space-y-2 pt-2 border-t border-outline-variant">
            <h2 class="font-headline text-title-sm text-on-surface font-bold inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-[18px]">verified</span> <?php echo e(__t('হাবে যা যা আছে')); ?>

            </h2>
            <div class="grid sm:grid-cols-2 gap-1.5">
              <?php $__currentLoopData = $hub->amenityLabels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class="inline-flex items-center gap-1.5 font-body text-body-sm text-on-surface">
                  <span class="material-symbols-outlined text-[16px] text-primary">check_circle</span><?php echo e($label); ?>

                </p>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        <?php endif; ?>

        <div class="flex flex-wrap gap-2">
          <?php $__currentLoopData = $hub->accessibilityTags(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="inline-flex items-center gap-1 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-sm"><?php echo e($tag); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </div>

    
    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">handshake</span> <?php echo e(__t('এই হাবে এ পর্যন্ত')); ?>

      </h2>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 font-body text-body-sm">
        <div class="rounded-lg bg-surface-container-low px-3 py-2">
          <p class="text-on-surface-variant text-[12px]"><?php echo e(__t('সফল হস্তান্তর')); ?></p>
          <p class="font-label text-label-lg text-on-surface"><?php echo e(\App\Support\Locale::number($stats['completed'])); ?></p>
        </div>
        <div class="rounded-lg bg-surface-container-low px-3 py-2">
          <p class="text-on-surface-variant text-[12px]"><?php echo e(__t('নির্ধারিত')); ?></p>
          <p class="font-label text-label-lg text-on-surface"><?php echo e(\App\Support\Locale::number($stats['scheduled'])); ?></p>
        </div>
        <div class="rounded-lg bg-surface-container-low px-3 py-2">
          <p class="text-on-surface-variant text-[12px]"><?php echo e(__t('এই মাসে')); ?></p>
          <p class="font-label text-label-lg text-on-surface"><?php echo e(\App\Support\Locale::number($stats['this_month'])); ?></p>
        </div>
      </div>
      <p class="font-body text-[12px] text-on-surface-variant">
        <span class="material-symbols-outlined text-[14px] align-middle">info</span>
        <?php echo e(__t('কার কাছ থেকে কী এসেছে — এসব ব্যক্তিগত তথ্য এখানে দেখানো হয় না।')); ?>

      </p>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/hub-show.blade.php ENDPATH**/ ?>