<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('নতুন ক্যাটাগরি')); ?></h2>
      <form method="POST" action="<?php echo e(route('admin.categories.store')); ?>" class="grid sm:grid-cols-4 gap-3 items-end">
        <?php echo csrf_field(); ?>
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'name_bn','label' => ''.e(__t('নাম (বাংলা)')).'','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name_bn','label' => ''.e(__t('নাম (বাংলা)')).'','required' => true]); ?>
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
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'name_en','label' => ''.e(__t('নাম (English)')).'','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name_en','label' => ''.e(__t('নাম (English)')).'','required' => true]); ?>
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
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'slug','label' => 'Slug','required' => true,'placeholder' => 'e.g. books']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'slug','label' => 'Slug','required' => true,'placeholder' => 'e.g. books']); ?>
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
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'sort_order','label' => ''.e(__t('ক্রম')).'','type' => 'number','value' => '10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sort_order','label' => ''.e(__t('ক্রম')).'','type' => 'number','value' => '10']); ?>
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
        <div class="sm:col-span-4">
          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">add</span> <?php echo e(__t('যোগ করুন')); ?>

          </button>
        </div>
      </form>
    </section>

    <section class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr><th class="px-4 py-3"><?php echo e(__t('আইকন')); ?></th><th class="px-4 py-3"><?php echo e(__t('নাম')); ?></th><th class="px-4 py-3">Slug</th><th class="px-4 py-3"><?php echo e(__t('ক্রম')); ?></th><th class="px-4 py-3"><?php echo e(__t('তালিকা')); ?></th><th class="px-4 py-3"><?php echo e(__t('অবস্থা')); ?></th></tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3"><span class="material-symbols-outlined text-primary"><?php echo e($category->icon); ?></span></td>
              <td class="px-4 py-3 font-label text-on-surface"><?php echo e(place($category)); ?> <span class="text-on-surface-variant font-body text-body-xs">/ <?php echo e($category->name_en); ?></span></td>
              <td class="px-4 py-3 tabular-nums"><?php echo e($category->slug); ?></td>
              <td class="px-4 py-3 tabular-nums"><?php echo e($category->sort_order); ?></td>
              <td class="px-4 py-3 tabular-nums"><?php echo e($category->listings_count); ?></td>
              <td class="px-4 py-3"><?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $category->is_active ? 'success' : 'neutral']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category->is_active ? 'success' : 'neutral')]); ?><?php echo e($category->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়'); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('ফুটার এডিটর')); ?></h2>
      <?php $__empty_1 = true; $__currentLoopData = $footer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-surface-container rounded-xl p-3">
          <p class="font-label text-label-md text-on-surface"><?php echo e($item->key); ?></p>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(json_encode($item->value, JSON_UNESCAPED_UNICODE)); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('ফুটার লিংকগুলো ডিফল্ট হিসেবে ব্যবহৃত হচ্ছে। কাস্টম করতে platform_settings-এ')); ?> <code>footer</code> <?php echo e(__t('গ্রুপে কী যোগ করুন।')); ?></p>
      <?php endif; ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/categories.blade.php ENDPATH**/ ?>