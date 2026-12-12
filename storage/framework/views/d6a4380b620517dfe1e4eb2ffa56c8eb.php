<?php $__env->startSection('content'); ?>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary text-on-primary rounded-xl p-6 space-y-2">
      <span class="inline-flex items-center gap-1.5 bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">
        <span class="material-symbols-outlined text-[16px]">verified_user</span> <?php echo e(__t('প্রশাসন নিয়ন্ত্রিত স্বচ্ছ তহবিল')); ?>

      </span>
      <h1 class="font-headline text-headline-md"><?php echo e(__t('কমিউনিটি তহবিল ও স্বচ্ছ সহযোগিতা')); ?></h1>
      <p class="font-body text-body-sm text-on-primary-container"><?php echo e(__t('সেফ হাব পরিচালনা, জরুরি চিকিৎসা উপকরণ ও প্রতিবেশী ক্যাম্পেইন সচল রাখতে আপনার সামর্থ্য অনুযায়ী অংশ নিন।')); ?></p>
    </div>

    <form method="POST" action="<?php echo e(route('donations.store')); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <?php echo csrf_field(); ?>
      <fieldset class="space-y-3">
        <legend class="font-label text-label-md text-on-surface"><?php echo e(__t('সহযোগিতার পরিমাণ নির্বাচন করুন')); ?></legend>
        <div class="grid grid-cols-3 gap-2">
          <?php $__currentLoopData = [100 => __t('প্রাথমিক'), 500 => __t('জনপ্রিয়'), 1000 => __t('পরিবার কিট')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amount => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="border border-outline-variant rounded-xl p-4 text-center cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed">
              <input type="radio" name="amount" value="<?php echo e($amount); ?>" <?php if(old('amount') == $amount): echo 'checked'; endif; ?> class="sr-only">
              <span class="block font-display text-title-md text-on-surface tabular-nums">৳ <?php echo e($amount); ?></span>
              <span class="block font-body text-body-sm text-on-surface-variant"><?php echo e($label); ?></span>
            </label>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'custom_amount','label' => ''.e(__t('কাস্টম পরিমাণ (BDT)')).'','type' => 'number','hint' => ''.e(__t('উপরের কোনোটি না চাইলে এখানে লিখুন — সার্ভারে amount হিসেবে পাঠানো হবে।')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'custom_amount','label' => ''.e(__t('কাস্টম পরিমাণ (BDT)')).'','type' => 'number','hint' => ''.e(__t('উপরের কোনোটি না চাইলে এখানে লিখুন — সার্ভারে amount হিসেবে পাঠানো হবে।')).'']); ?>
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
      </fieldset>

      <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'gateway','label' => ''.e(__t('পেমেন্ট মাধ্যম')).'','type' => 'select','required' => true,'hint' => ''.e($liveMode ? 'লাইভ গেটওয়ে চালু আছে।' : 'এখন স্যান্ডবক্স (ডেমো) মোডে — কোনো বাস্তব টাকা কাটবে না।').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'gateway','label' => ''.e(__t('পেমেন্ট মাধ্যম')).'','type' => 'select','required' => true,'hint' => ''.e($liveMode ? 'লাইভ গেটওয়ে চালু আছে।' : 'এখন স্যান্ডবক্স (ডেমো) মোডে — কোনো বাস্তব টাকা কাটবে না।').'']); ?>
        <?php if($uddoktaEnabled): ?>
          <option value="uddoktapay" <?php if(old('gateway') === 'uddoktapay'): echo 'selected'; endif; ?>><?php echo e(__t('UddoktaPay — বিকাশ / নগদ / রকেট / উপায় / ব্যাংক')); ?></option>
        <?php endif; ?>
        <option value="bkash"><?php echo e(__t('বিকাশ (সরাসরি)')); ?></option>
        <option value="sslcommerz"><?php echo e(__t('SSLCommerz (কার্ড/নেট ব্যাংকিং)')); ?></option>
        <option value="manual"><?php echo e(__t('বিকাশে সরাসরি পাঠাব (ম্যানুয়াল যাচাই)')); ?></option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'campaign_id','label' => ''.e(__t('ক্যাম্পেইন (ঐচ্ছিক)')).'','type' => 'select']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'campaign_id','label' => ''.e(__t('ক্যাম্পেইন (ঐচ্ছিক)')).'','type' => 'select']); ?>
        <option value=""><?php echo e(__t('সাধারণ তহবিল')); ?></option>
        <?php $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($campaign->id); ?>" <?php if(request('campaign') == $campaign->id): echo 'selected'; endif; ?>><?php echo e(content_t($campaign->title)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="is_anonymous" value="1" class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span><?php echo e(__t('সর্বজনীন লেজারে আমার নাম গোপন রাখুন')); ?></span>
      </label>

      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg"><?php echo e(__t('সহযোগিতা নিশ্চিত করুন')); ?></button>
      <p class="font-body text-body-sm text-on-surface-variant text-center inline-flex items-center justify-center gap-1 w-full">
        <span class="material-symbols-outlined text-[16px]">lock</span> <?php echo e(__t('প্রতিটি লেনদেন যাচাইয়ের পর সর্বজনীন লেজারে প্রকাশিত হয়')); ?>

      </p>
    </form>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/donate.blade.php ENDPATH**/ ?>