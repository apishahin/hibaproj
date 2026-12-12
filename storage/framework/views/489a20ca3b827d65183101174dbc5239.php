<?php $__env->startSection('content'); ?>
  <?php
    $isEdit = $hub->exists;
    $days = ['sat' => __t(__t('শনিবার')), 'sun' => __t(__t('রবিবার')), 'mon' => __t(__t('সোমবার')), 'tue' => __t(__t('মঙ্গলবার')), 'wed' => __t(__t('বুধবার')), 'thu' => __t(__t('বৃহস্পতিবার')), 'fri' => __t(__t('শুক্রবার'))];
    $openDays = old('open_days', $hub->open_days ?: array_keys($days));
    $picked = old('amenities', $hub->amenities ?: []);
  ?>

  <form method="POST" action="<?php echo e(route('admin.hubs.store', $isEdit ? $hub : null)); ?>" enctype="multipart/form-data" class="space-y-5 max-w-4xl">
    <?php echo csrf_field(); ?>

    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="font-headline text-headline-md text-on-surface font-bold"><?php echo e($isEdit ? 'হাব সম্পাদনা' : 'নতুন সেফ হাব'); ?></h1>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('সদস্যরা এই তথ্য দেখে হস্তান্তরের জায়গা বেছে নেবেন।')); ?></p>
      </div>
      <a href="<?php echo e(route('admin.hubs')); ?>" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> <?php echo e(__t('তালিকায় ফিরুন')); ?>

      </a>
    </div>

    <?php if($errors->any()): ?>
      <div class="rounded-xl border border-error/40 bg-error-container/30 p-4 font-body text-body-sm text-on-surface">
        <ul class="list-disc pl-5 space-y-0.5">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
    <?php endif; ?>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">info</span> <?php echo e(__t('মূল তথ্য')); ?>

      </h2>

      <div class="grid sm:grid-cols-2 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'name_bn','label' => ''.e(__t('হাবের নাম (বাংলা)')).'','required' => true,'value' => $hub->name_bn]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name_bn','label' => ''.e(__t('হাবের নাম (বাংলা)')).'','required' => true,'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->name_bn)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'name_en','label' => ''.e(__t('নাম (English, ঐচ্ছিক)')).'','value' => $hub->name_en]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name_en','label' => ''.e(__t('নাম (English, ঐচ্ছিক)')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->name_en)]); ?>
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

      <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'address_bn','label' => ''.e(__t('ঠিকানা')).'','value' => $hub->address_bn]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'address_bn','label' => ''.e(__t('ঠিকানা')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->address_bn)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'address_landmark_bn','label' => ''.e(__t('কাছাকাছি চেনা জায়গা (ল্যান্ডমার্ক)')).'','value' => $hub->address_landmark_bn]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'address_landmark_bn','label' => ''.e(__t('কাছাকাছি চেনা জায়গা (ল্যান্ডমার্ক)')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->address_landmark_bn)]); ?>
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

      <div class="space-y-1">
        <label for="summary_bn" class="block font-label text-label-md text-on-surface"><?php echo e(__t('সংক্ষিপ্ত পরিচিতি')); ?></label>
        <textarea id="summary_bn" name="summary_bn" rows="3" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md"
                  placeholder="<?php echo e(__t('যেমন: কমিউনিটি সেন্টারের সামনে, নিরাপত্তা প্রহরী আছে, প্রতিদিন সন্ধ্যা ৬টা পর্যন্ত খোলা।')); ?>"><?php echo e(old('summary_bn', $hub->summary_bn)); ?></textarea>
        <p class="font-body text-[12px] text-on-surface-variant"><?php echo e(__t('এটি পাবলিক প্রোফাইলে দেখানো হবে।')); ?></p>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'phone','label' => ''.e(__t('ফোন (ঐচ্ছিক)')).'','value' => $hub->phone]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','label' => ''.e(__t('ফোন (ঐচ্ছিক)')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->phone)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'contact_note','label' => ''.e(__t('যোগাযোগের নোট (যেমন: দুপুরে কল করবেন না)')).'','value' => $hub->contact_note]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'contact_note','label' => ''.e(__t('যোগাযোগের নোট (যেমন: দুপুরে কল করবেন না)')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->contact_note)]); ?>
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
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">location_on</span> <?php echo e(__t('অবস্থান')); ?>

      </h2>

      <div class="grid sm:grid-cols-2 gap-4">
        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('জেলা')); ?></span>
          <select name="district_id" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <option value=""><?php echo e(__t('বেছে নিন')); ?></option>
            <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($d->id); ?>" <?php if((int) old('district_id', $hub->district_id) === $d->id): echo 'selected'; endif; ?>><?php echo e(place($d)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </label>
        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('উপজেলা')); ?></span>
          <select name="upazila_id" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <option value=""><?php echo e(__t('বেছে নিন')); ?></option>
            <?php $__currentLoopData = $upazilas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($u->id); ?>" <?php if((int) old('upazila_id', $hub->upazila_id) === $u->id): echo 'selected'; endif; ?>><?php echo e(place($u)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <span class="block font-body text-[12px] text-on-surface-variant"><?php echo e(__t('জেলা বদলে সেভ করলে উপজেলার তালিকা হালনাগাদ হবে।')); ?></span>
        </label>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'latitude','label' => ''.e(__t('অক্ষাংশ (latitude)')).'','value' => $hub->latitude,'hint' => ''.e(__t('ম্যাপে পিন বসাতে — যেমন 23.8103')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'latitude','label' => ''.e(__t('অক্ষাংশ (latitude)')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->latitude),'hint' => ''.e(__t('ম্যাপে পিন বসাতে — যেমন 23.8103')).'']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'longitude','label' => ''.e(__t('দ্রাঘিমাংশ (longitude)')).'','value' => $hub->longitude,'hint' => ''.e(__t('যেমন 90.4125')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'longitude','label' => ''.e(__t('দ্রাঘিমাংশ (longitude)')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->longitude),'hint' => ''.e(__t('যেমন 90.4125')).'']); ?>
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
      <?php if($hub->latitude && $hub->longitude): ?>
        <a href="<?php echo e($hub->mapUrl()); ?>" target="_blank" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
          <span class="material-symbols-outlined text-[18px]">map</span> <?php echo e(__t('ম্যাপে দেখুন')); ?>

        </a>
      <?php endif; ?>
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">schedule</span> <?php echo e(__t('খোলার সময় ও ধারণক্ষমতা')); ?>

      </h2>

      <div class="grid sm:grid-cols-3 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'operating_hours','label' => ''.e(__t('লেখা হিসেবে সময়')).'','value' => $hub->operating_hours,'hint' => ''.e(__t('যেমন: প্রতিদিন সকাল ৯টা – সন্ধ্যা ৬টা')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'operating_hours','label' => ''.e(__t('লেখা হিসেবে সময়')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->operating_hours),'hint' => ''.e(__t('যেমন: প্রতিদিন সকাল ৯টা – সন্ধ্যা ৬টা')).'']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'opens_at','label' => ''.e(__t('খোলে')).'','type' => 'time','value' => $hub->opens_at]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'opens_at','label' => ''.e(__t('খোলে')).'','type' => 'time','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->opens_at)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'closes_at','label' => ''.e(__t('বন্ধ হয়')).'','type' => 'time','value' => $hub->closes_at]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'closes_at','label' => ''.e(__t('বন্ধ হয়')).'','type' => 'time','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->closes_at)]); ?>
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

      <div class="space-y-1.5">
        <p class="font-label text-label-md text-on-surface"><?php echo e(__t('কোন কোন দিন খোলা')); ?></p>
        <div class="flex flex-wrap gap-2">
          <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant px-3 py-1.5 font-body text-body-sm">
              <input type="checkbox" name="open_days[]" value="<?php echo e($key); ?>" <?php if(in_array($key, (array) $openDays, true)): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
              <?php echo e($label); ?>

            </label>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <div class="grid sm:grid-cols-3 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'max_daily_capacity','label' => ''.e(__t('দৈনিক ধারণক্ষমতা (হস্তান্তর)')).'','type' => 'number','value' => $hub->max_daily_capacity ?? 10]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'max_daily_capacity','label' => ''.e(__t('দৈনিক ধারণক্ষমতা (হস্তান্তর)')).'','type' => 'number','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->max_daily_capacity ?? 10)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'authorized_tables','label' => ''.e(__t('টেবিল সংখ্যা')).'','type' => 'number','value' => $hub->authorized_tables ?? 4]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'authorized_tables','label' => ''.e(__t('টেবিল সংখ্যা')).'','type' => 'number','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->authorized_tables ?? 4)]); ?>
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
        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('দায়িত্বরত মধ্যস্থতাকারী')); ?></span>
          <select name="assigned_mediator_id" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <option value=""><?php echo e(__t('নির্ধারিত নয়')); ?></option>
            <?php $__currentLoopData = $mediators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($m->id); ?>" <?php if((int) old('assigned_mediator_id', $hub->assigned_mediator_id) === $m->id): echo 'selected'; endif; ?>><?php echo e(content_t($m->name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </label>
      </div>
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">photo_camera</span> <?php echo e(__t('ছবি ও সুবিধা')); ?>

      </h2>

      <div class="grid sm:grid-cols-2 gap-4 items-start">
        <div class="space-y-2">
          <?php if($hub->coverUrl()): ?>
            <img src="<?php echo e($hub->coverUrl()); ?>" alt="" class="h-32 rounded-lg border border-outline-variant object-cover">
          <?php endif; ?>
          <label class="block space-y-1">
            <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('হাবের ছবি')); ?></span>
            <input type="file" name="cover" accept="image/*" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            <span class="block font-body text-[12px] text-on-surface-variant"><?php echo e(__t('ছবি নিজে থেকে ছোট হয়ে সেভ হবে (সর্বোচ্চ ১৬০০px)।')); ?></span>
          </label>
        </div>

        <div class="space-y-1.5">
          <p class="font-label text-label-md text-on-surface"><?php echo e(__t('যা যা আছে')); ?></p>
          <div class="grid grid-cols-1 gap-1.5">
            <?php $__currentLoopData = $amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="amenities[]" value="<?php echo e($key); ?>" <?php if(in_array($key, (array) $picked, true)): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
                <?php echo e($label); ?>

              </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>
      </div>

      <div class="flex flex-wrap gap-4 font-body text-body-sm">
        <?php $__currentLoopData = ['has_canopy' => __t('ছাউনি আছে'), 'is_step_free' => __t('সিঁড়ি ছাড়া প্রবেশ'), 'has_wheelchair_access' => __t('হুইলচেয়ার প্রবেশ'), 'has_cctv_coverage' => __t('সিসিটিভি আছে')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <label class="inline-flex items-center gap-1.5">
            <input type="checkbox" name="<?php echo e($key); ?>" value="1" <?php if(old($key, $hub->{$key})): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
            <?php echo e($label); ?>

          </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'daylight_rating_pct','label' => ''.e(__t('দিনের আলো (%)')).'','type' => 'number','value' => $hub->daylight_rating_pct ?? 70]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'daylight_rating_pct','label' => ''.e(__t('দিনের আলো (%)')).'','type' => 'number','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->daylight_rating_pct ?? 70)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'safety_audit_score','label' => ''.e(__t('নিরাপত্তা অডিট স্কোর (৫-এর মধ্যে)')).'','value' => $hub->safety_audit_score ?? 0]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'safety_audit_score','label' => ''.e(__t('নিরাপত্তা অডিট স্কোর (৫-এর মধ্যে)')).'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->safety_audit_score ?? 0)]); ?>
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

      <label class="inline-flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="is_active" value="1" <?php if(old('is_active', $hub->is_active ?? true)): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
        <?php echo e(__t('হাবটি চালু আছে (সদস্যরা তালিকায় দেখবেন)')); ?>

      </label>
    </section>

    <div class="flex flex-wrap gap-2">
      <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ করুন')); ?>

      </button>
      <a href="<?php echo e(route('admin.hubs')); ?>" class="inline-flex items-center gap-2 rounded-xl border border-outline-variant px-5 py-3 font-label text-label-md hover:bg-surface-container"><?php echo e(__t('বাতিল')); ?></a>
    </div>
  </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/hub-form.blade.php ENDPATH**/ ?>