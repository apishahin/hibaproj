<?php $__env->startSection('content'); ?>
  <div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 space-y-5">
      <div class="space-y-1">
        <h1 class="font-headline text-headline-md text-on-surface">
          <?php echo e(($linking ?? false) ? 'মোবাইল নম্বর যাচাই' : 'OTP দিয়ে প্রবেশ'); ?>

        </h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          <?php if($linking ?? false): ?>
            Google দিয়ে প্রবেশ করেছেন — নিরাপত্তার জন্য একবার মোবাইল নম্বর যাচাই করে নিন।
          <?php else: ?>
            মোবাইল নম্বর দিন — SMS-এ কোড পাঠানো হবে। অ্যাকাউন্ট না থাকলেও চলবে: যাচাই হলেই অ্যাকাউন্ট তৈরি হয়ে যাবে।
          <?php endif; ?>
        </p>
      </div>

      <?php if($demoMode): ?>
        <div class="bg-tertiary-container/50 border border-tertiary/30 rounded-xl p-3 font-body text-body-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">science</span>
          <?php echo e(__t('ডেমো মোড চালু — কোডটি স্ক্রিনেই দেখানো হবে (SMS যাবে না)।')); ?>

        </div>
      <?php endif; ?>

      <?php if(session('otp_demo_code')): ?>
        <div class="bg-primary-container text-on-primary-container rounded-xl p-3 font-label text-label-lg">
          <?php echo e(__t('ডেমো OTP')); ?> <?php echo e(session('otp_demo_code')); ?>

        </div>
      <?php endif; ?>

      <form method="POST" action="<?php echo e(($linking ?? false) ? route('otp.verify.phone.send') : route('otp.send')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'phone','label' => ''.e(__t('মোবাইল নম্বর')).'','placeholder' => '01712345678','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','label' => ''.e(__t('মোবাইল নম্বর')).'','placeholder' => '01712345678','required' => true]); ?>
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
        <button class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">sms</span> <?php echo e(__t('কোড পাঠান')); ?>

        </button>
      </form>

      <?php if (! ($linking ?? false)): ?>
        <p class="font-body text-body-sm text-on-surface-variant text-center">
          <?php echo e(__t('পাসওয়ার্ড দিয়ে প্রবেশ করতে')); ?> <a href="<?php echo e(route('login')); ?>" class="text-primary font-label"><?php echo e(__t('এখানে ক্লিক করুন')); ?></a>
        </p>
      <?php endif; ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/auth/otp-login.blade.php ENDPATH**/ ?>