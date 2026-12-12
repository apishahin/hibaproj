<?php $__env->startSection('content'); ?>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="<?php echo e(__t('ব্রেডক্রাম্ব')); ?>">
      <a href="<?php echo e(route('wishes.index')); ?>" class="hover:text-primary"><?php echo e(__t('উইশলিস্ট')); ?></a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface"><?php echo e(content_t($wish->title)); ?></span>
    </nav>

    <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 space-y-5">
      <div class="flex flex-wrap items-center gap-2">
        <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'warning','icon' => 'bolt']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'warning','icon' => 'bolt']); ?><?php echo e($wish->urgencyLabel()); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'neutral','icon' => 'category']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'neutral','icon' => 'category']); ?><?php echo e(place($wish->category, 'সাধারণ')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'success','icon' => 'schedule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'success','icon' => 'schedule']); ?><?php echo e(__t(\App\Models\Wish::STATUSES[$wish->status] ?? $wish->status)); ?> <?php echo $__env->renderComponent(); ?>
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

      <h1 class="font-headline text-headline-lg text-on-surface"><?php echo e(content_t($wish->title)); ?></h1>

      
      <?php if(! empty($wish->photos)): ?>
        <div class="grid <?php echo e(count($wish->photos) > 1 ? 'sm:grid-cols-3' : ''); ?> gap-3">
          <?php $__currentLoopData = array_slice($wish->photos, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(url('storage/' . $photo)); ?>" target="_blank" rel="noopener"
               class="block aspect-[4/3] rounded-xl overflow-hidden border border-outline-variant bg-surface-container">
              <img src="<?php echo e(url('storage/' . $photo)); ?>" alt="<?php echo e(content_t($wish->title)); ?>" class="w-full h-full object-cover" loading="lazy">
            </a>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>

      <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line"><?php echo e(content_t($wish->story)); ?></p>

      <div class="grid sm:grid-cols-3 gap-4 pt-4 border-t border-outline-variant font-body text-body-sm">
        <div><dt class="text-on-surface-variant"><?php echo e(__t('অনুরোধকারী')); ?></dt><dd class="text-on-surface font-medium"><?php echo e($wish->displayName()); ?></dd></div>
        <div><dt class="text-on-surface-variant"><?php echo e(__t('এলাকা')); ?></dt><dd class="text-on-surface font-medium"><?php echo e(place($wish->district, 'ঢাকা')); ?></dd></div>
        <div><dt class="text-on-surface-variant"><?php echo e(__t('প্রকাশিত')); ?></dt><dd class="text-on-surface font-medium"><?php echo e($wish->created_at->isoFormat('D MMMM YYYY')); ?></dd></div>
      </div>
    </article>

    <?php if(auth()->guard()->check()): ?>
      <?php if(auth()->id() !== $wish->requester_id): ?>
        <form method="POST" action="<?php echo e(route('wishes.offer', $wish)); ?>" class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-4">
          <?php echo csrf_field(); ?>
          <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('সহায়তার প্রস্তাব পাঠান')); ?></h2>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('আপনার পরিচয় সরাসরি প্রকাশ হবে না — মধ্যস্থতাকারী সমন্বয় করবেন।')); ?></p>
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'message','label' => ''.e(__t('সংক্ষিপ্ত বার্তা')).'','type' => 'textarea','required' => true,'rows' => 3,'placeholder' => ''.e(__t('আমি এই চাওয়াটি পূরণ করতে চাই…')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'message','label' => ''.e(__t('সংক্ষিপ্ত বার্তা')).'','type' => 'textarea','required' => true,'rows' => 3,'placeholder' => ''.e(__t('আমি এই চাওয়াটি পূরণ করতে চাই…')).'']); ?>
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
          <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">send</span> <?php echo e(__t('প্রস্তাব পাঠান')); ?>

          </button>
        </form>
      <?php endif; ?>
    <?php else: ?>
      <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 flex flex-wrap items-center justify-between gap-3">
        <p class="font-body text-body-md text-on-surface"><?php echo e(__t('সহায়তার প্রস্তাব পাঠাতে লগইন করুন।')); ?></p>
        <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">login</span> <?php echo e(__t('প্রবেশ করুন')); ?>

        </a>
      </div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/wish-show.blade.php ENDPATH**/ ?>