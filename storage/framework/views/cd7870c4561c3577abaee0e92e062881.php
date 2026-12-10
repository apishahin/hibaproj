<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="ব্রেডক্রাম্ব">
      <a href="<?php echo e(route('home')); ?>" class="hover:text-primary">হোম</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <a href="<?php echo e(route('listings.explore')); ?>" class="hover:text-primary">উপহার খুঁজুন</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface"><?php echo e($listing->title); ?></span>
    </nav>

    <div class="grid lg:grid-cols-[1.4fr_1fr] gap-8">
      
      <div class="space-y-6">
        <?php if (isset($component)) { $__componentOriginal729355f646ded5ada96a87427493f8e6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal729355f646ded5ada96a87427493f8e6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-media','data' => ['listing' => $listing,'class' => 'w-full h-72 sm:h-96 rounded-xl border border-outline-variant']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing),'class' => 'w-full h-72 sm:h-96 rounded-xl border border-outline-variant']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $attributes = $__attributesOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__attributesOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $component = $__componentOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__componentOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex flex-wrap items-center gap-2">
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'warning','icon' => 'auto_awesome']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'warning','icon' => 'auto_awesome']); ?><?php echo e($listing->conditionLabel()); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'success','icon' => 'menu_book']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'success','icon' => 'menu_book']); ?><?php echo e($listing->category->name_bn ?? 'সাধারণ'); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'neutral','icon' => 'schedule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'neutral','icon' => 'schedule']); ?>প্রকাশিত: <?php echo e($listing->approved_at?->diffForHumans() ?? 'সদ্য'); ?> <?php echo $__env->renderComponent(); ?>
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

          <h1 class="font-headline text-headline-lg text-on-surface"><?php echo e($listing->title); ?></h1>
          <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line"><?php echo e($listing->description); ?></p>

          <dl class="grid grid-cols-2 gap-4 pt-2 border-t border-outline-variant font-body text-body-sm">
            <div>
              <dt class="text-on-surface-variant">হস্তান্তর পদ্ধতি</dt>
              <dd class="text-on-surface font-medium"><?php echo e(\App\Models\Listing::HANDOVER_MODES[$listing->handover_mode] ?? '—'); ?></dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">এলাকা</dt>
              <dd class="text-on-surface font-medium"><?php echo e($listing->district->name_bn ?? '—'); ?><?php echo e($listing->upazila ? ', '.$listing->upazila->name_bn : ''); ?></dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">পছন্দের সেফ হাব</dt>
              <dd class="text-on-surface font-medium"><?php echo e($listing->preferredHub->name_bn ?? 'যেকোনো নিকটস্থ হাব'); ?></dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">অবস্থা</dt>
              <dd class="text-on-surface font-medium"><?php echo e($listing->statusLabel()); ?></dd>
            </div>
          </dl>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">verified_user</span> নিরাপদ হস্তান্তরের অঙ্গীকার
          </h2>
          <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> ফোন নম্বর কখনো প্রকাশ করা হয় না — সব সমন্বয় ইন-অ্যাপ চ্যাটে।</li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> হস্তান্তর হয় যাচাইকৃত সেফ হাবে, মধ্যস্থতাকারীর উপস্থিতিতে।</li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> ৬-সংখ্যার PIN শুধু উপহারদাতা ও মধ্যস্থতাকারী যাচাই করেন।</li>
          </ul>
        </div>
      </div>

      
      <aside class="space-y-5">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-headline text-title-md">
              <?php echo e($listing->donor->initials()); ?>

            </div>
            <div>
              <p class="font-label text-label-lg text-on-surface"><?php echo e($listing->donor->name); ?></p>
              <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-primary">verified</span>
                <?php echo e($listing->donor->trustLabel()); ?> • কর্ম <?php echo e($listing->donor->karma_points); ?>

              </p>
            </div>
          </div>

          <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('saved.toggle', $listing)); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
                <span class="material-symbols-outlined"><?php echo e($saved ? 'bookmark_remove' : 'bookmark_add'); ?></span>
                <span><?php echo e($saved ? 'সংরক্ষণ থেকে সরান' : 'সংরক্ষণ করুন'); ?></span>
              </button>
            </form>
            <?php if(auth()->id() === $listing->donor_id): ?>
              <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="w-full inline-flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2.5 font-label text-label-lg">
                <span class="material-symbols-outlined">edit</span> তালিকা সম্পাদনা
              </a>
            <?php endif; ?>
          <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
              <span class="material-symbols-outlined">login</span> যোগাযোগের অনুরোধ পাঠান
            </a>
            <p class="font-body text-body-sm text-on-surface-variant text-center">যোগাযোগের অনুরোধ পাঠাতে লগইন প্রয়োজন — আপনার ফোন নম্বর গোপন থাকবে।</p>
          <?php endif; ?>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface">পছন্দের সেফ হাব</h2>
          <?php if($listing->preferredHub): ?>
            <p class="font-body text-body-sm text-on-surface-variant">
              <?php echo e($listing->preferredHub->name_bn); ?><br>
              <?php echo e($listing->preferredHub->address_landmark_bn); ?> • <?php echo e($listing->preferredHub->operating_hours); ?>

            </p>
            <a href="<?php echo e(route('hubs.show', $listing->preferredHub)); ?>" class="inline-flex items-center gap-1 text-primary font-label text-label-lg">
              হাবের বিস্তারিত <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          <?php else: ?>
            <p class="font-body text-body-sm text-on-surface-variant">সমন্বয়ের সময় নিকটস্থ যেকোনো সেফ হাব বেছে নেওয়া যাবে।</p>
          <?php endif; ?>
        </div>
      </aside>
    </div>

    <?php if($similar->isNotEmpty()): ?>
      <section class="space-y-4 pt-4">
        <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => 'একই ধরনের উপহার','subtitle' => 'Similar gifts','link' => route('listings.explore', ['category' => $listing->category->slug ?? null])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'একই ধরনের উপহার','subtitle' => 'Similar gifts','link' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('listings.explore', ['category' => $listing->category->slug ?? null]))]); ?>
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
          <?php $__currentLoopData = $similar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginald684c727e1db1de662ef6b9113f3ace2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald684c727e1db1de662ef6b9113f3ace2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-card','data' => ['listing' => $item]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item)]); ?>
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
      </section>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/gift-detail.blade.php ENDPATH**/ ?>