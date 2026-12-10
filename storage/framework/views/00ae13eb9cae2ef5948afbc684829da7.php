<?php $__env->startSection('content'); ?>
  <div class="py-10">
    <div class="max-w-md mx-auto px-4 sm:px-6 space-y-6">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-6 space-y-5">
        <div class="text-center space-y-1.5">
          <div class="w-12 h-12 mx-auto rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
            <span class="material-symbols-outlined">lock_reset</span>
          </div>
          <h1 class="font-headline text-headline-md text-on-surface">পাসওয়ার্ড পুনরুদ্ধার</h1>
          <p class="font-body text-body-sm text-on-surface-variant">আপনার মোবাইল নম্বর বা ইমেইল দিন — আমরা রিসেট নির্দেশনা পাঠাবো।</p>
        </div>

        <form method="POST" action="<?php echo e(route('password.email')); ?>" class="space-y-4">
          <?php echo csrf_field(); ?>
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'phone_or_email','label' => 'মোবাইল নম্বর বা ইমেইল','required' => true,'placeholder' => '017XXXXXXXX বা name@example.com']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone_or_email','label' => 'মোবাইল নম্বর বা ইমেইল','required' => true,'placeholder' => '017XXXXXXXX বা name@example.com']); ?>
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
          <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">নির্দেশনা পাঠান</button>
          <a href="<?php echo e(route('login')); ?>" class="w-full inline-flex items-center justify-center gap-1.5 text-on-surface-variant hover:text-primary font-label text-label-lg py-2">
            <span class="material-symbols-outlined">arrow_back</span> লগইনে ফিরুন
          </a>
        </form>
      </div>
      <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4 flex gap-3">
        <span class="material-symbols-outlined text-primary">info</span>
        <p class="font-body text-body-sm text-on-surface-variant">নিরাপত্তার জন্য রিসেট লিংক ১৫ মিনিট পর্যন্ত বৈধ থাকে। কোনো নির্দেশনা না পেলে সহায়তা ডেস্কে যোগাযোগ করুন।</p>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>