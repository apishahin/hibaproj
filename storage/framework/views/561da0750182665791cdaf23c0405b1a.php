<?php $__env->startSection('content'); ?>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 space-y-6">

    <?php if(session('plain_token')): ?>
      <div class="bg-primary-container text-on-primary-container rounded-xl p-4 space-y-2">
        <p class="font-label text-label-lg"><?php echo e(__t('আপনার নতুন টোকেন (শুধু এই একবার দেখাবে)')); ?></p>
        <code class="block break-all bg-surface-container-lowest text-on-surface rounded-lg px-3 py-2 font-mono text-[12px]"><?php echo e(session('plain_token')); ?></code>
        <p class="font-body text-body-sm"><?php echo e(__t('কপি করে নিরাপদ জায়গায় রাখুন। হারালে নতুন টোকেন बनাতে হবে।')); ?></p>
      </div>
    <?php endif; ?>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">key</span> <?php echo e(__t('নতুন টোকেন')); ?>

      </h2>

      <form method="POST" action="<?php echo e(route('api.tokens.store')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'name','label' => ''.e(__t('টোকেনের নাম')).'','required' => true,'placeholder' => ''.e(__t('যেমন: আমার স্ক্রিপ্ট')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','label' => ''.e(__t('টোকেনের নাম')).'','required' => true,'placeholder' => ''.e(__t('যেমন: আমার স্ক্রিপ্ট')).'']); ?>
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
        <fieldset class="space-y-1.5">
          <legend class="font-label text-label-md text-on-surface"><?php echo e(__t('অনুমতি (ability)')); ?></legend>
          <div class="grid sm:grid-cols-2 gap-1.5">
            <?php $__currentLoopData = $abilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ability): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="abilities[]" value="<?php echo e($ability); ?>"
                       <?php if($ability === 'profile:read'): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
                <span class="font-mono text-[12px]"><?php echo e($ability); ?></span>
              </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </fieldset>
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'password','label' => ''.e(__t('আপনার পাসওয়ার্ড (নিশ্চিতকরণ)')).'','type' => 'password','required' => true,'hint' => ''.e(__t('টোকেন তৈরি করতে পাসওয়ার্ড লাগবে')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password','label' => ''.e(__t('আপনার পাসওয়ার্ড (নিশ্চিতকরণ)')).'','type' => 'password','required' => true,'hint' => ''.e(__t('টোকেন তৈরি করতে পাসওয়ার্ড লাগবে')).'']); ?>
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
        <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">add</span> <?php echo e(__t('টোকেন তৈরি করুন')); ?>

        </button>
      </form>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('আমার টোকেন')); ?></h2>
      <?php $__empty_1 = true; $__currentLoopData = $tokens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $token): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-container-low rounded-xl px-4 py-3">
          <div>
            <p class="font-label text-label-lg text-on-surface"><?php echo e(content_t($token->name)); ?></p>
            <p class="font-body text-body-sm text-on-surface-variant">
              <?php echo e(implode(', ', $token->abilities ?? [])); ?> • তৈরি <?php echo e($token->created_at->isoFormat('D MMM YYYY')); ?>

              <?php if($token->last_used_at): ?> • শেষ ব্যবহার <?php echo e($token->last_used_at->locale(app()->getLocale())->diffForHumans()); ?> <?php endif; ?>
            </p>
          </div>
          <form method="POST" action="<?php echo e(route('api.tokens.destroy', $token->id)); ?>" onsubmit="return confirm('টোকেনটি বাতিল করবেন?')">
            <?php echo csrf_field(); ?>
            <button class="inline-flex items-center gap-1 bg-error-container text-on-error-container rounded-lg px-3 py-1.5 font-label text-label-md"><?php echo e(__t('বাতিল')); ?></button>
          </form>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="font-body text-body-md text-on-surface-variant"><?php echo e(__t('এখনো কোনো টোকেন নেই।')); ?></p>
      <?php endif; ?>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-2">
      <h2 class="font-headline text-title-sm text-on-surface"><?php echo e(__t('কীভাবে ব্যবহার করবেন')); ?></h2>
      <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('টোকেন হেডারে দিয়ে API কল করুন')); ?></p>
      <pre class="bg-surface-container-low rounded-lg p-3 overflow-x-auto font-mono text-[12px] text-on-surface">curl <?php echo e(url('/api/v1/me')); ?> \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"</pre>
      <ul class="font-body text-body-sm text-on-surface-variant list-disc pl-5">
        <li><span class="font-mono text-[12px]">GET /api/v1/me</span> <?php echo e(__t('নিজের প্রোফাইল')); ?></li>
        <li><span class="font-mono text-[12px]">GET /api/v1/listings</span> <?php echo e(__t('অনুমোদিত উপহার (q, category, per_page)')); ?></li>
        <li><span class="font-mono text-[12px]">GET /api/v1/listings/{id}</span> <?php echo e(__t('একটি উপহারের বিস্তারিত')); ?></li>
      </ul>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/api-tokens.blade.php ENDPATH**/ ?>