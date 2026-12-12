<?php $__env->startSection('content'); ?>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-5 space-y-2">
      <h2 class="font-headline text-title-md text-on-primary-fixed inline-flex items-center gap-2">
        <span class="material-symbols-outlined">shield_person</span> <?php echo e(__t('মর্যাদাপূর্ণ চাওয়া')); ?>

      </h2>
      <p class="font-body text-body-sm text-on-primary-fixed">
        <?php echo e(__t('আপনার পূর্ণ নাম, ফোন নম্বর ও সঠিক ঠিকানা সম্পূর্ণ গোপন থাকবে। সহায়তা করবেন শুধু যাচাইকৃত প্রতিবেশী, মধ্যস্থতাকারীর মাধ্যমে।')); ?>

      </p>
    </div>

    <form method="POST" action="<?php echo e(route('wishes.store')); ?>" enctype="multipart/form-data"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <?php echo csrf_field(); ?>
      <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'title','label' => ''.e(__t('কী প্রয়োজন?')).'','required' => true,'placeholder' => ''.e(__t('যেমন: বয়স্ক মায়ের জন্য ভাঁজযোগ্য হুইলচেয়ার')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'title','label' => ''.e(__t('কী প্রয়োজন?')).'','required' => true,'placeholder' => ''.e(__t('যেমন: বয়স্ক মায়ের জন্য ভাঁজযোগ্য হুইলচেয়ার')).'']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'story','label' => ''.e(__t('পরিস্থিতি সংক্ষেপে')).'','type' => 'textarea','required' => true,'rows' => 5,'placeholder' => ''.e(__t('কেন এই জিনিসটি প্রয়োজন, কতদিনের জন্য — সম্মানের সাথে লিখুন।')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'story','label' => ''.e(__t('পরিস্থিতি সংক্ষেপে')).'','type' => 'textarea','required' => true,'rows' => 5,'placeholder' => ''.e(__t('কেন এই জিনিসটি প্রয়োজন, কতদিনের জন্য — সম্মানের সাথে লিখুন।')).'']); ?>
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
        <label class="block font-label text-label-md text-on-surface"><?php echo e(__t('ছবি (ঐচ্ছিক, সর্বোচ্চ ৩টি)')); ?></label>
        <input id="wish-photos" name="photos[]" type="file" accept="image/*" multiple
               data-photo-input data-preview="wish-preview"
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md file:mr-3 file:rounded-lg file:border-0 file:bg-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md">
        <input id="wish-camera" type="file" accept="image/*" capture="environment" class="hidden"
               data-photo-input data-preview="wish-preview">
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="document.getElementById('wish-camera').click()"
                  class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px] text-primary">photo_camera</span> <?php echo e(__t('ক্যামেরা দিয়ে তুলুন')); ?>

          </button>
          <span class="font-body text-[12px] text-on-surface-variant self-center">
            <?php echo e(__t('বড় ছবি নিজে থেকেই ছোট হয়ে যাবে — কোয়ালিটি ঠিক রেখে স্টোরেজ বাঁচবে।')); ?>

          </span>
        </div>
        <div id="wish-preview" class="grid grid-cols-3 gap-2"></div>
        <?php $__errorArgs = ['photos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="font-body text-body-sm text-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'category_id','label' => ''.e(__t('বিভাগ')).'','type' => 'select']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'category_id','label' => ''.e(__t('বিভাগ')).'','type' => 'select']); ?>
          <option value=""><?php echo e(__t('নির্বাচন করুন')); ?></option>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e(place($c)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'urgency','label' => ''.e(__t('জরুরি মাত্রা')).'','type' => 'select','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'urgency','label' => ''.e(__t('জরুরি মাত্রা')).'','type' => 'select','required' => true]); ?>
          <?php $__currentLoopData = \App\Models\Wish::URGENCIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('urgency') === $k): echo 'selected'; endif; ?>><?php echo e(__t($v)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
      </div>

      
      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-low/40 p-4 space-y-2">
        <?php if (isset($component)) { $__componentOriginalbe96c62a6ded275fa33da5f24d8aba09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe96c62a6ded275fa33da5f24d8aba09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.location-cascade','data' => ['value' => null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('location-cascade'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(null)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbe96c62a6ded275fa33da5f24d8aba09)): ?>
<?php $attributes = $__attributesOriginalbe96c62a6ded275fa33da5f24d8aba09; ?>
<?php unset($__attributesOriginalbe96c62a6ded275fa33da5f24d8aba09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbe96c62a6ded275fa33da5f24d8aba09)): ?>
<?php $component = $__componentOriginalbe96c62a6ded275fa33da5f24d8aba09; ?>
<?php unset($__componentOriginalbe96c62a6ded275fa33da5f24d8aba09); ?>
<?php endif; ?>
        <p class="font-body text-[12px] text-on-surface-variant">
          <?php echo e(__t('“আমার এলাকা শনাক্ত করুন” চাপলে নিকটবর্তী বিভাগ › জেলা › উপজেলা › ইউনিয়ন নিজে বেছে নেবে — তখন কাছের দাতারা আপনার চাওয়াটি আগে দেখবেন। পরিচয় গোপনই থাকবে।')); ?>

        </p>
      </div>

      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="is_anonymous" value="1" checked class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span><?php echo e(__t('আমার পরিচয় গোপন রাখুন (সুপারিশকৃত)')); ?></span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg"><?php echo e(__t('চাওয়া প্রকাশ করুন')); ?></button>
    </form>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/wish-create.blade.php ENDPATH**/ ?>