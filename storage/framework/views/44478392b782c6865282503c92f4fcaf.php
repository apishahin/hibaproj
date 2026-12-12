<?php $__env->startSection('content'); ?>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">lightbulb</span>
      <p class="font-body text-body-sm text-on-primary-fixed"><?php echo e(__t('যে জিনিস আপনার ঘরে অব্যবহৃত, সেটি কারো জীবনে নতুন হতে পারে। সঠিক তথ্য দিলে হস্তান্তর দ্রুত হয়।')); ?></p>
    </div>

    <div class="flex items-center gap-2 font-label text-label-md">
      <span class="w-7 h-7 rounded-full bg-primary text-on-primary inline-flex items-center justify-center tabular-nums"><?php echo e(\App\Support\Locale::number(1)); ?></span>
      <span class="text-on-surface"><?php echo e(__t('তথ্য দিন')); ?></span>
      <span class="flex-1 h-px bg-outline-variant"></span>
      <span class="text-on-surface-variant"><?php echo e(__t('২ যাচাই')); ?></span>
      <span class="flex-1 h-px bg-outline-variant"></span>
      <span class="text-on-surface-variant"><?php echo e(__t('৩ প্রকাশ')); ?></span>
    </div>

    <form method="POST" action="<?php echo e(route('listings.store')); ?>" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <?php echo csrf_field(); ?>
      <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'title','label' => ''.e(__t('উপহারের নাম')).'','required' => true,'placeholder' => ''.e(__t('যেমন: কাঠের পড়ার টেবিল ও চেয়ার')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'title','label' => ''.e(__t('উপহারের নাম')).'','required' => true,'placeholder' => ''.e(__t('যেমন: কাঠের পড়ার টেবিল ও চেয়ার')).'']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'description','label' => ''.e(__t('বিবরণ')).'','type' => 'textarea','required' => true,'rows' => 5,'placeholder' => ''.e(__t('অবস্থা, ব্যবহারের সময়, কোনো মেরামতের প্রয়োজন আছে কি না — বিস্তারিত লিখুন।')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'description','label' => ''.e(__t('বিবরণ')).'','type' => 'textarea','required' => true,'rows' => 5,'placeholder' => ''.e(__t('অবস্থা, ব্যবহারের সময়, কোনো মেরামতের প্রয়োজন আছে কি না — বিস্তারিত লিখুন।')).'']); ?>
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
        <label for="photos" class="block font-label text-label-md text-on-surface"><?php echo e(__t('ছবি (সর্বোচ্চ ৪টি, প্রতিটি ৩MB)')); ?></label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple
               data-photo-input data-preview="photo-preview"
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md file:mr-3 file:rounded-lg file:border-0 file:bg-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md">
        
        <input id="photo-camera" type="file" accept="image/*" capture="environment" multiple class="hidden"
               data-photo-input data-preview="photo-preview">
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="document.getElementById('photo-camera').click()"
                  class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px] text-primary">photo_camera</span> <?php echo e(__t('ক্যামেরা দিয়ে তুলুন')); ?>

          </button>
          <span class="font-body text-[12px] text-on-surface-variant self-center"><?php echo e(__t('ছবি নিজে থেকেই ছোট হয়ে সেভ হবে — কোয়ালিটি একই থাকবে।')); ?></span>
        </div>

        
        <div id="photo-preview" class="grid grid-cols-4 gap-2"></div>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('পরিষ্কার আলোয় তোলা ছবি দিলে তালিকা দ্রুত অনুমোদিত হয়। ছবি না দিলেও তালিকা জমা দেওয়া যাবে।')); ?></p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'category_id','label' => ''.e(__t('বিভাগ')).'','type' => 'select','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'category_id','label' => ''.e(__t('বিভাগ')).'','type' => 'select','required' => true]); ?>
          <option value=""><?php echo e(__t('নির্বাচন করুন')); ?></option>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(old('category_id') == $c->id): echo 'selected'; endif; ?>><?php echo e(place($c)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'condition','label' => ''.e(__t('অবস্থা')).'','type' => 'select','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'condition','label' => ''.e(__t('অবস্থা')).'','type' => 'select','required' => true]); ?>
          <?php $__currentLoopData = \App\Models\Listing::CONDITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('condition') === $k): echo 'selected'; endif; ?>><?php echo e(__t($v)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

      
      <fieldset class="space-y-2">
        <legend class="font-label text-label-md text-on-surface"><?php echo e(__t('আপনি কীভাবে দিতে চান?')); ?> <span class="text-error">*</span></legend>
        <p class="font-body text-body-sm text-on-surface-variant -mt-1"><?php echo e(__t('একাধিক টিক দিতে পারেন — যেটা সুবিধা, সেটাই হবে।')); ?></p>
        <?php $__errorArgs = ['handover_modes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="font-body text-body-sm text-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <div class="grid sm:grid-cols-2 gap-2">
          <?php $__currentLoopData = \App\Models\Listing::enabledHandoverOptions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="flex items-start gap-3 border border-outline-variant rounded-xl px-3.5 py-3 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/60 transition-colors">
              <input type="checkbox" name="handover_modes[]" value="<?php echo e($k); ?>"
                     <?php if(in_array($k, old('handover_modes', \App\Models\Listing::defaultHandoverModes()), true)): echo 'checked'; endif; ?>
                     class="mt-1 w-4 h-4 rounded text-primary">
              <span class="space-y-0.5 min-w-0">
                <span class="flex items-center gap-1 font-label text-label-lg text-on-surface">
                  <span class="material-symbols-outlined text-[17px] text-primary"><?php echo e($opt['icon']); ?></span><?php echo e(__t($opt['label'])); ?>

                </span>
                <span class="block font-body text-body-sm text-on-surface-variant"><?php echo e(__t($opt['hint'])); ?></span>
              </span>
            </label>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if(setting_bool('intent.pickup', true) || setting_bool('intent.self_drop', true)): ?>
        <label class="flex items-start gap-3 rounded-xl border border-secondary/40 bg-secondary-container/25 px-3.5 py-3 cursor-pointer has-[:checked]:border-secondary">
          <input type="checkbox" name="person_to_person" value="1" <?php if(old('person_to_person')): echo 'checked'; endif; ?>
                 class="mt-1 w-4 h-4 rounded text-secondary">
          <span class="space-y-0.5">
            <span class="block font-label text-label-lg text-on-surface inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[17px] text-secondary">handshake</span> <?php echo e(__t('ব্যক্তি-থেকে-ব্যক্তি হস্তান্তর')); ?>

            </span>
            <span class="block font-body text-body-sm text-on-surface-variant">
              <?php echo e(__t('দাতা ও গ্রহীতা সরাসরি দেখা করে জিনিস নিতে পারবে — মাঝে কাউকে লাগবে না। চাইলে প্ল্যাটফর্মের নিরাপদ হাব ও PIN যাচাইও ব্যবহার করা যাবে।')); ?>

            </span>
          </span>
        </label>
        <?php endif; ?>
      </fieldset>

      
      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-low/40 p-4 space-y-3">
        <?php if (isset($component)) { $__componentOriginalbe96c62a6ded275fa33da5f24d8aba09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe96c62a6ded275fa33da5f24d8aba09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.location-cascade','data' => ['value' => $listing ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('location-cascade'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing ?? null)]); ?>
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
        <p class="font-body text-body-sm text-on-surface-variant">
          <?php echo e(__t('“আমার এলাকা শনাক্ত করুন” চাপলে ব্রাউজার অনুমতি চাইবে — অনুমতি দিলে নিকটবর্তী উপজেলা নিজে বেছে নেবে এবং গ্রহীতারা প্রতিটি উপহারের')); ?> <strong><?php echo e(__t('দূরত্ব (কিমি)')); ?></strong> <?php echo e(__t('দেখতে পাবে। অনুমতি না দিলেও সব ঠিকঠাক কাজ করবে।')); ?>

        </p>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'preferred_hub_id','label' => ''.e(__t('পছন্দের সেফ হাব')).'','type' => 'select']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'preferred_hub_id','label' => ''.e(__t('পছন্দের সেফ হাব')).'','type' => 'select']); ?>
          <option value=""><?php echo e(__t('যেকোনো নিকটস্থ হাব')); ?></option>
          <?php $__currentLoopData = $hubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($h->id); ?>" <?php if(old('preferred_hub_id') == $h->id): echo 'selected'; endif; ?>><?php echo e(place($h)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'address_note','label' => ''.e(__t('অতিরিক্ত নির্দেশনা (ঐচ্ছিক)')).'','placeholder' => ''.e(__t('যেমন: ধানমন্ডি লেকের পাশে')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'address_note','label' => ''.e(__t('অতিরিক্ত নির্দেশনা (ঐচ্ছিক)')).'','placeholder' => ''.e(__t('যেমন: ধানমন্ডি লেকের পাশে')).'']); ?>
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

      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg"><?php echo e(__t('তালিকা জমা দিন')); ?></button>
    </form>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/listing-create.blade.php ENDPATH**/ ?>