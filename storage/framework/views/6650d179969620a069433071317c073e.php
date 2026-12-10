<?php $__env->startSection('content'); ?>
  <div class="space-y-12 py-8 lg:py-12">

    
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 lg:p-12 shadow-sm">
        <div class="max-w-3xl space-y-6">
          <div class="inline-flex items-center gap-2 bg-primary-fixed text-on-primary-fixed rounded-full px-3.5 py-1.5">
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <span class="font-label text-label-md">যাচাইকৃত প্রতিবেশী • নিরাপদ হস্তান্তর</span>
          </div>

          <div class="space-y-3">
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
              যা প্রয়োজন, তা কাছেই আছে
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
              ঘরের অব্যবহৃত ও ভালো মানের জিনিস প্রতিবেশীর হাতে তুলে দিন মর্যাদার সাথে—কোনো মূল্য ছাড়াই, নিকটস্থ সেফ হাবের নিরাপদ মাধ্যমে।
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <a href="<?php echo e(route('listings.create')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg shadow-sm transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              <span class="material-symbols-outlined">volunteer_activism</span>
              <span>উপহার দিন</span>
            </a>
            <a href="<?php echo e(route('listings.explore')); ?>" class="inline-flex items-center gap-2 bg-secondary-fixed hover:bg-surface-container-high text-on-secondary-fixed rounded-xl px-6 py-3 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              <span class="material-symbols-outlined">explore</span>
              <span>কাছের উপহার দেখুন</span>
            </a>
          </div>

          <form action="<?php echo e(route('listings.explore')); ?>" method="GET" class="pt-2" novalidate>
            <label for="home-search-input" class="block font-label text-label-md text-on-surface mb-1.5">
              এলাকা বা উপহার খুঁজুন (Search by area or item)
            </label>
            <div class="flex flex-col sm:flex-row gap-2.5">
              <div class="flex-1">
                <input id="home-search-input" name="q" type="text" minlength="2" placeholder="যেমন: ধানমন্ডি, 1205 বা পড়ার টেবিল"
                       class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
              </div>
              <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
                <span class="material-symbols-outlined">search</span>
                <span>খুঁজুন</span>
              </button>
            </div>
            <?php $__errorArgs = ['q'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <p class="mt-1.5 font-body text-body-sm text-error flex items-center gap-1">
                <span class="material-symbols-outlined">error</span>
                <span><?php echo e($message); ?></span>
              </p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </form>
        </div>
      </div>
    </section>

    
    <?php if($campaign): ?>
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 sm:p-8 shadow-sm">
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3 flex-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">
                  <span class="material-symbols-outlined">admin_panel_settings</span>
                  <span>প্রশাসন নিয়ন্ত্রিত</span>
                </span>
                <span class="inline-flex items-center gap-1 bg-secondary-fixed text-on-secondary-fixed rounded-full px-2.5 py-0.5 font-label text-label-sm">
                  <span class="material-symbols-outlined">check_circle</span>
                  <span>সক্রিয় তহবিল</span>
                </span>
              </div>
              <h2 class="font-headline text-headline-md text-on-surface"><?php echo e($campaign->title); ?></h2>
              <p class="font-body text-body-md text-on-surface-variant"><?php echo e($campaign->summary); ?></p>

              <div class="space-y-2 pt-1">
                <div class="flex flex-wrap items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant tabular-nums">
                  <span>সংগৃহীত: <strong class="text-on-surface">৳ <?php echo e(number_format((float) $campaign->raised_amount, 0, '.', ',')); ?></strong></span>
                  <span>লক্ষ্য: ৳ <?php echo e(number_format((float) $campaign->target_amount, 0, '.', ',')); ?></span>
                  <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-primary">group</span> <?php echo e($campaign->current_pledges); ?> প্রতিবেশী উপকৃত</span>
                </div>
                <div class="h-2.5 w-full rounded-full bg-surface-container-high overflow-hidden" role="progressbar"
                     aria-valuenow="<?php echo e($campaign->progressPercent()); ?>" aria-valuemin="0" aria-valuemax="100">
                  <div class="h-full bg-primary rounded-full" style="width: <?php echo e($campaign->progressPercent()); ?>%"></div>
                </div>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row lg:flex-col items-stretch sm:items-center lg:items-end gap-3 shrink-0">
              <a href="<?php echo e(route('donations.create')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg shadow-sm">
                <span class="material-symbols-outlined">handshake</span>
                <span>সহযোগিতা করুন</span>
              </a>
              <span class="font-bilingual text-bilingual-hint text-on-surface-variant text-center lg:text-right">স্বচ্ছ অডিট ও সেফ হাব যাচাইকৃত</span>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => 'কাছের উপহার','subtitle' => 'Nearby verified household gifts','link' => route('listings.explore')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'কাছের উপহার','subtitle' => 'Nearby verified household gifts','link' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('listings.explore'))]); ?>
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
      <?php if($featured->isEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'card_giftcard','title' => 'এখনো কোনো উপহার প্রকাশিত হয়নি','body' => 'প্রথম উপহারটি আপনিই দিতে পারেন — ৬০ সেকেন্ডে তালিকা তৈরি করুন।','action' => route('listings.create'),'actionLabel' => 'উপহার দিন']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'card_giftcard','title' => 'এখনো কোনো উপহার প্রকাশিত হয়নি','body' => 'প্রথম উপহারটি আপনিই দিতে পারেন — ৬০ সেকেন্ডে তালিকা তৈরি করুন।','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('listings.create')),'action-label' => 'উপহার দিন']); ?>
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
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginald684c727e1db1de662ef6b9113f3ace2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald684c727e1db1de662ef6b9113f3ace2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-card','data' => ['listing' => $listing]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $attributes = $__attributesOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $component = $__componentOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__componentOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>
    </section>

    
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => 'সেফ হাব','subtitle' => 'নিরাপদ ও যাচাইকৃত হস্তান্তর কেন্দ্র (Safe Hubs)','link' => route('hubs.index'),'linkLabel' => 'সব হাব দেখুন']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'সেফ হাব','subtitle' => 'নিরাপদ ও যাচাইকৃত হস্তান্তর কেন্দ্র (Safe Hubs)','link' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('hubs.index')),'link-label' => 'সব হাব দেখুন']); ?>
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
                  <span>যাচাইকৃত হাব</span>
                </span>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums"><?php echo e(number_format(1.2 + $i * 2.6, 1)); ?> km দূরে</span>
              </div>
              <h3 class="font-headline text-title-md text-on-surface">
                <a href="<?php echo e(route('hubs.show', $hub)); ?>" class="hover:text-primary"><?php echo e($hub->name_bn); ?></a>
              </h3>
              <p class="font-body text-body-sm text-on-surface-variant">
                <?php echo e($hub->address_landmark_bn ?? 'প্রধান সড়ক সংলগ্ন'); ?>, <?php echo e($hub->district->name_bn ?? 'ঢাকা'); ?> • স্বেচ্ছাসেবী মধ্যস্থতাকারী (Mediator) উপস্থিত
              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-outline-variant font-body text-body-sm text-on-surface-variant tabular-nums">
              <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-primary">schedule</span>
                <span><?php echo e($hub->operating_hours ?? 'সকাল ৯টা – বিকাল ৫টা'); ?></span>
              </span>
              <span class="inline-flex items-center gap-1 text-primary font-medium">
                <span class="material-symbols-outlined">check_circle</span>
                <span>খোলা আছে</span>
              </span>
            </div>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'location_off','title' => 'কোনো হাব এখনো যোগ হয়নি','body' => 'প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'location_off','title' => 'কোনো হাব এখনো যোগ হয়নি','body' => 'প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।']); ?>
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

    
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <div class="space-y-1">
        <h2 class="font-headline text-headline-md text-on-surface">কিভাবে কাজ করে</h2>
        <p class="font-bilingual text-bilingual-hint text-on-surface-variant">তিনটি সহজ ধাপে মর্যাদাপূর্ণ হস্তান্তর</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
        <?php $__currentLoopData = [
          ['উপহার বা প্রয়োজন প্রকাশ করুন', 'মাত্র ৬০ সেকেন্ডে আপনার অব্যবহৃত জিনিসের ছবি ও তথ্য যোগ করুন অথবা সম্মানের সাথে প্রয়োজনীয় জিনিসের উইশ লিখুন।'],
          ['প্রতিবেশীর সাথে সমন্বয় করুন', 'ব্যক্তিগত ফোন নম্বর গোপন রেখেই নিরাপদ ইন-অ্যাপ চ্যাটের মাধ্যমে উপযুক্ত সময় ও সেফ হাব নির্ধারণ করুন।'],
          ['সেফ হাবে নিরাপদ হস্তান্তর', 'স্বেচ্ছাসেবী মধ্যস্থতাকারীর উপস্থিতিতে ৬-সংখ্যার পিন যাচাইয়ের মাধ্যমে নিশ্চিন্তে উপহার হস্তান্তর সম্পন্ন করুন।'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3 h-full">
            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-lg tabular-nums"><?php echo e($i + 1); ?></div>
            <h3 class="font-headline text-title-md text-on-surface"><?php echo e($step[0]); ?></h3>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($step[1]); ?></p>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>

    
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-primary text-on-primary rounded-xl p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h2 class="font-headline text-headline-md text-on-primary">আমাদের সম্মিলিত প্রভাব</h2>
          <span class="bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">লাইভ</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <?php $__currentLoopData = [
            [number_format($stats['gifts']), 'উপহার হস্তান্তর'],
            [number_format($stats['members']), 'প্রতিবেশী উপকৃত'],
            [$stats['hubs'], 'সেফ হাব'],
          ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-primary-container rounded-xl p-5 space-y-1">
              <div class="font-display text-display-lg-mobile text-on-primary tabular-nums"><?php echo e($stat[0]); ?></div>
              <div class="font-body text-body-md text-on-primary-container"><?php echo e($stat[1]); ?></div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>

    
    <?php if($stories->isNotEmpty()): ?>
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => 'কৃতজ্ঞতার দেয়াল','subtitle' => 'Gratitude wall','link' => route('stories.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'কৃতজ্ঞতার দেয়াল','subtitle' => 'Gratitude wall','link' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('stories.index'))]); ?>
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
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
              <span class="material-symbols-outlined text-primary">format_quote</span>
              <p class="font-body text-body-sm text-on-surface-variant line-clamp-4"><?php echo e(\Illuminate\Support\Str::limit($story->body, 160)); ?></p>
              <p class="font-label text-label-md text-on-surface"><?php echo e($story->displayAuthor()); ?></p>
            </article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home.blade.php ENDPATH**/ ?>