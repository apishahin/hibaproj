<?php $__env->startSection('content'); ?>
  <div class="py-10">
    <div class="max-w-lg mx-auto px-4 sm:px-6 space-y-6">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 pt-6 pb-4 text-center space-y-1.5">
          <h1 class="font-headline text-headline-md text-on-surface"><?php echo e(__t('হীবায় স্বাগতম')); ?></h1>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('মর্যাদাপূর্ণ প্রতিবেশী সহযোগিতার নিরাপদ অ্যাকাউন্ট')); ?></p>
        </div>

        <div class="px-6">
          <div class="grid grid-cols-2 gap-1.5 bg-surface-container p-1 rounded-xl" role="tablist" aria-label="<?php echo e(__t('লগইন বা নিবন্ধন')); ?>">
            <a href="<?php echo e(route('login')); ?>" class="text-on-surface-variant hover:text-on-surface rounded-lg py-2 font-label text-label-lg text-center"><?php echo e(__t('লগইন')); ?></a>
            <span aria-selected="true" class="bg-surface-container-lowest text-on-surface shadow-sm rounded-lg py-2 font-label text-label-lg text-center"><?php echo e(__t('নিবন্ধন')); ?></span>
          </div>
        </div>

        <form method="POST" action="<?php echo e(route('register.store')); ?>" class="p-6 space-y-4">
          <?php echo csrf_field(); ?>
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'name','label' => ''.e(__t('পূর্ণ নাম')).'','required' => true,'placeholder' => ''.e(__t('আপনার পূর্ণ নাম লিখুন')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','label' => ''.e(__t('পূর্ণ নাম')).'','required' => true,'placeholder' => ''.e(__t('আপনার পূর্ণ নাম লিখুন')).'']); ?>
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

          <div class="space-y-2">
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'phone','label' => ''.e(__t('মোবাইল নম্বর')).'','type' => 'tel','required' => true,'placeholder' => '017XXXXXXXX','hint' => ''.e(__t('বাংলাদেশি ১১ সংখ্যার মোবাইল নম্বর (যেমন: 01712345678)')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','label' => ''.e(__t('মোবাইল নম্বর')).'','type' => 'tel','required' => true,'placeholder' => '017XXXXXXXX','hint' => ''.e(__t('বাংলাদেশি ১১ সংখ্যার মোবাইল নম্বর (যেমন: 01712345678)')).'']); ?>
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
            <?php if($otpRequired ?? false): ?>
              <?php if(session('otp_demo_code')): ?>
                <div class="bg-primary-container text-on-primary-container rounded-xl px-3 py-2 font-label text-label-lg">
                  <?php echo e(__t('ডেমো OTP')); ?> <?php echo e(session('otp_demo_code')); ?>

                </div>
              <?php endif; ?>
              <div class="flex flex-wrap items-center gap-2">
                <button type="submit" form="otp-send-form"
                        class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-md">
                  <span class="material-symbols-outlined text-[18px]">sms</span> <?php echo e(__t('কোড পাঠান')); ?>

                </button>
                <span class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('কোড পাওয়ার পর নিচে লিখুন')); ?></span>
              </div>
            <?php endif; ?>
          </div>

          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'email','label' => ''.e(__t('ইমেইল (ঐচ্ছিক)')).'','type' => 'email','placeholder' => 'name@example.com','hint' => ''.e(__t('পাসওয়ার্ড রিসেটের জন্য সহায়ক')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'email','label' => ''.e(__t('ইমেইল (ঐচ্ছিক)')).'','type' => 'email','placeholder' => 'name@example.com','hint' => ''.e(__t('পাসওয়ার্ড রিসেটের জন্য সহায়ক')).'']); ?>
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

          <div class="space-y-1.5" data-strength>
            <label for="password" class="block font-label text-label-md text-on-surface"><?php echo e(__t('পাসওয়ার্ড')); ?> <span class="text-error">*</span></label>
            <div class="relative">
              <input id="password" name="password" type="password" autocomplete="new-password" placeholder="<?php echo e(__t('কমপক্ষে ৮ অক্ষরের পাসওয়ার্ড')); ?>"
                     class="w-full rounded-xl border <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php else: ?> border-outline-variant <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> bg-surface pl-4 pr-11 py-2.5 font-body text-body-md">
              <button type="button" data-toggle-pw="password" aria-label="<?php echo e(__t('পাসওয়ার্ড দেখুন বা লুকান')); ?>" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
            <div class="grid grid-cols-4 gap-1.5 pt-1" aria-hidden="true">
              <?php $__currentLoopData = range(1, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div data-bar="<?php echo e($i); ?>" class="h-1.5 rounded-full bg-surface-container-high transition-colors"></div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <p data-strength-label class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('শক্তি: কম')); ?></p>
          </div>

          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'password_confirmation','label' => ''.e(__t('পাসওয়ার্ড নিশ্চিত করুন')).'','type' => 'password','required' => true,'placeholder' => ''.e(__t('আবার লিখুন')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password_confirmation','label' => ''.e(__t('পাসওয়ার্ড নিশ্চিত করুন')).'','type' => 'password','required' => true,'placeholder' => ''.e(__t('আবার লিখুন')).'']); ?>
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

          <?php if($otpRequired ?? false): ?>
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'otp','label' => ''.e(__t('যাচাই কোড (OTP)')).'','inputmode' => 'numeric','required' => true,'placeholder' => ''.e(__t('৬ সংখ্যার কোড')).'','hint' => ''.e(__t('উপরের বাটনে চাপ দিয়ে কোড নিন — কোড ছাড়া নিবন্ধন সম্পন্ন হবে না')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'otp','label' => ''.e(__t('যাচাই কোড (OTP)')).'','inputmode' => 'numeric','required' => true,'placeholder' => ''.e(__t('৬ সংখ্যার কোড')).'','hint' => ''.e(__t('উপরের বাটনে চাপ দিয়ে কোড নিন — কোড ছাড়া নিবন্ধন সম্পন্ন হবে না')).'']); ?>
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
          <?php endif; ?>

          <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="agree" value="1" required class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
            <span><a href="<?php echo e(route('legal.show', 'terms')); ?>" class="text-primary underline"><?php echo e(__t('ব্যবহারের শর্তাবলি')); ?></a> ও <a href="<?php echo e(route('legal.show', 'charter')); ?>" class="text-primary underline"><?php echo e(__t('কমিউনিটি সনদ')); ?></a> <?php echo e(__t('ও মেনে চলতে সম্মত।')); ?></span>
          </label>

          <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg shadow-sm"><?php echo e(__t('অ্যাকাউন্ট খুলুন')); ?></button>

          <p class="font-body text-body-sm text-on-surface-variant text-center">
            <span class="material-symbols-outlined text-[16px] align-middle text-primary">lock</span>
            <?php echo e(__t('আপনার ফোন নম্বর কখনো প্রকাশ্যে দেখানো হবে না।')); ?>

          </p>
        </form>

        <?php if($otpRequired ?? false): ?>
          <form id="otp-send-form" method="POST" action="<?php echo e(route('register.otp')); ?>" class="hidden">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="phone" id="otp-phone-mirror" value="">
          </form>
          <script>
            // "কোড পাঠান" বাটনে আসল ফোন নম্বরটি কপি করে পাঠানো হয়
            document.getElementById('otp-send-form')?.addEventListener('submit', function () {
              const phone = document.querySelector('input[name="phone"]');
              document.getElementById('otp-phone-mirror').value = phone ? phone.value : '';
            });
            document.querySelector('button[form="otp-send-form"]')?.addEventListener('click', function () {
              const phone = document.querySelector('input[name="phone"]');
              document.getElementById('otp-phone-mirror').value = phone ? phone.value : '';
            });
          </script>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/auth/register.blade.php ENDPATH**/ ?>