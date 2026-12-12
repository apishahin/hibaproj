<?php $__env->startSection('content'); ?>
  <?php
    $user = auth()->user();
    $steps = [
      ['key' => 'photo', 'icon' => 'add_a_photo', 'label' => __t(__t('ছবি'))],
      ['key' => 'info', 'icon' => 'badge', 'label' => __t(__t('তথ্য'))],
      ['key' => 'area', 'icon' => 'pin_drop', 'label' => __t(__t('এলাকা'))],
      ['key' => 'privacy', 'icon' => 'lock', 'label' => __t(__t('গোপনীয়তা'))],
    ];
    $current = $step ?? 0;
  ?>

  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5" x-data="{ step: <?php echo e($current); ?> }" x-init="$watch('step', v => history.replaceState({}, '', '<?php echo e(route('settings.profile')); ?>?step=' + v))">

    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-wrap items-center gap-4">
      <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $user,'size' => '16','ring' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user),'size' => '16','ring' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
      <div class="min-w-0 flex-1">
        <h1 class="font-headline text-title-md text-on-surface font-bold truncate"><?php echo e(content_t($user->name)); ?></h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          <?php echo e($user->trustLabel()); ?> <?php echo e(__t('· কার্মা')); ?> <?php echo e(\App\Support\Locale::number($user->karma_points)); ?>

        </p>
        <div class="flex items-center gap-2 pt-1.5">
          <div class="h-1.5 w-32 rounded-full bg-surface-container-high overflow-hidden" role="progressbar"
               aria-valuenow="<?php echo e($completion['pct']); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo e(__t('প্রোফাইল সম্পূর্ণতা')); ?>">
            <div class="h-full bg-primary rounded-full transition-all" style="width: <?php echo e($completion['pct']); ?>%"></div>
          </div>
          <span class="font-label text-label-sm text-on-surface-variant"><?php echo e(\App\Support\Locale::number($completion['pct'])); ?><?php echo e(__t('% সম্পূর্ণ')); ?></span>
        </div>
      </div>
      <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px]">dashboard</span> <?php echo e(__t('ড্যাশবোর্ড')); ?>

      </a>
    </section>

    
    <nav aria-label="<?php echo e(__t('প্রোফাইলের ধাপ')); ?>" class="rounded-xl border border-outline-variant bg-surface-container-lowest p-2">
      <ol class="grid grid-cols-4 gap-1">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li>
            <button type="button" @click="step = <?php echo e($i); ?>"
                    :aria-current="step === <?php echo e($i); ?> ? 'step' : null"
                    class="w-full flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 rounded-lg px-2 py-2 font-label text-label-sm transition-colors"
                    :class="step === <?php echo e($i); ?> ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container'">
              <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[11px] font-bold"
                    :class="step === <?php echo e($i); ?> ? 'bg-on-primary/20' : 'bg-surface-container-high'"><?php echo e(\App\Support\Locale::number($i + 1)); ?></span>
              <span class="hidden sm:inline"><?php echo e($s['label']); ?></span>
            </button>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ol>
    </nav>

    
    <section x-show="step === 0" x-cloak id="step-0" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">add_a_photo</span> <?php echo e(__t('প্রোফাইল ছবি')); ?>

      </h2>
      <p class="font-body text-body-sm text-on-surface-variant">
        <?php echo e(__t('ছবি দিলে অন্য সদস্যরা আপনাকে সহজে চিনতে পারেন — হস্তান্তরের সময় আস্থা বাড়ে। ছবি না দিলে সাধারণ ব্যক্তি-আইকন দেখাবে, নামের আদ্যক্ষর নয়।')); ?>

      </p>

      <div class="flex flex-wrap items-center gap-4">
        <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $user,'size' => '20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user),'size' => '20']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
        <div class="space-y-2">
          <form method="POST" action="<?php echo e(route('settings.profile.photo')); ?>" enctype="multipart/form-data"
                class="flex flex-wrap items-center gap-2" data-photo-form>
            <?php echo csrf_field(); ?>
            <input type="file" name="photo" accept="image/*" required id="avatar-input" class="hidden"
                   data-photo-input>
            <label for="avatar-input"
                   class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">upload</span>
              <span data-photo-label><?php echo e($user->avatar_path ? 'ছবি বদলান' : 'ছবি যোগ করুন'); ?></span>
            </label>
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সেভ করুন')); ?>

            </button>
          </form>
          <?php if($user->avatar_path): ?>
            <form method="POST" action="<?php echo e(route('settings.profile.photo.destroy')); ?>">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button class="font-label text-label-md text-error hover:underline inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">delete</span> <?php echo e(__t('ছবি সরিয়ে ফেলুন')); ?>

              </button>
            </form>
          <?php endif; ?>
          <p class="font-body text-[12px] text-on-surface-variant"><?php echo e(__t('JPG/PNG/WebP · ৫ MB পর্যন্ত · ছবি নিজে থেকেই ছোট হয়ে সেভ হবে।')); ?></p>
        </div>
      </div>

      
      <div id="avatar-preview" class="hidden items-center gap-3 rounded-xl bg-surface-container-low px-4 py-3">
        <img id="avatar-preview-img" src="" alt="<?php echo e(__t('নির্বাচিত ছবি')); ?>" class="w-16 h-16 rounded-full object-cover border border-outline-variant">
        <span class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('ছবিটি ঠিক থাকলে “সেভ করুন” চাপুন।')); ?></span>
      </div>

      <div class="flex justify-end pt-1">
        <button type="button" @click="step = 1" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <?php echo e(__t('পরের ধাপ')); ?> <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </button>
      </div>
    </section>

    
    <section x-show="step === 1" x-cloak id="step-1" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">badge</span> <?php echo e(__t('মূল তথ্য')); ?>

      </h2>

      <form method="POST" action="<?php echo e(route('settings.profile.update')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <input type="hidden" name="step" value="1">

        <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'name','label' => ''.e(__t('পূর্ণ নাম')).'','required' => true,'value' => $user->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','label' => ''.e(__t('পূর্ণ নাম')).'','required' => true,'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->name)]); ?>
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
        <div class="grid sm:grid-cols-2 gap-4">
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'phone','label' => ''.e(__t('মোবাইল নম্বর')).'','required' => true,'value' => $user->phone,'hint' => ''.e(__t('পাবলিক প্রোফাইলে দেখানো হবে না')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','label' => ''.e(__t('মোবাইল নম্বর')).'','required' => true,'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->phone),'hint' => ''.e(__t('পাবলিক প্রোফাইলে দেখানো হবে না')).'']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'email','label' => ''.e(__t('ইমেইল')).'','type' => 'email','value' => $user->email]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'email','label' => ''.e(__t('ইমেইল')).'','type' => 'email','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->email)]); ?>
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

        <div class="space-y-1">
          <label for="bio" class="block font-label text-label-md text-on-surface"><?php echo e(__t('সংক্ষিপ্ত পরিচিতি (ঐচ্ছিক)')); ?></label>
          <textarea id="bio" name="bio" rows="2" maxlength="280" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md"
                    placeholder="<?php echo e(__t('যেমন: ধানমন্ডির বাসিন্দা, বই ও খেলনার জিনিস উপহার দিতে ভালোবাসি।')); ?>"><?php echo e(old('bio', $user->bio ?? '')); ?></textarea>
          <p class="font-body text-[12px] text-on-surface-variant"><?php echo e(__t('এটি আপনার সর্বজনীন দাতা-প্রোফাইলে দেখা যাবে — ফোন/ঠিকানা লিখবেন না।')); ?></p>
        </div>

        
        <div class="flex flex-wrap justify-between gap-2 pt-1">
          <button type="button" @click="step = 0" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> <?php echo e(__t('পেছনে')); ?>

          </button>
          <div class="flex gap-2">
            <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ')); ?>

            </button>
            <button type="button" @click="step = 2" class="inline-flex items-center gap-1.5 rounded-xl border border-primary text-primary px-4 py-2.5 font-label text-label-md">
              <?php echo e(__t('পরের ধাপ')); ?> <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
          </div>
        </div>
      </form>
    </section>

    
    <section x-show="step === 2" x-cloak id="step-2" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">pin_drop</span> <?php echo e(__t('আপনার এলাকা')); ?>

      </h2>
      <p class="font-body text-body-sm text-on-surface-variant">
        <?php echo e(__t('এলাকা দিলে কাছের উপহার আগে দেখতে পাবেন। ঠিকানা কখনো প্রকাশ্যে দেখানো হয় না — শুধু জেলা/উপজেলা।')); ?>

      </p>

      <form method="POST" action="<?php echo e(route('settings.profile.update')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <input type="hidden" name="step" value="2">
        <input type="hidden" name="name" value="<?php echo e(content_t($user->name)); ?>">
        <input type="hidden" name="phone" value="<?php echo e($user->phone); ?>">
        <input type="hidden" name="email" value="<?php echo e($user->email); ?>">

        <?php if (isset($component)) { $__componentOriginalbe96c62a6ded275fa33da5f24d8aba09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe96c62a6ded275fa33da5f24d8aba09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.location-cascade','data' => ['value' => $user]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('location-cascade'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user)]); ?>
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

        <div class="flex flex-wrap justify-between gap-2 pt-1">
          <button type="button" @click="step = 1" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> <?php echo e(__t('পেছনে')); ?>

          </button>
          <div class="flex gap-2">
            <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ')); ?>

            </button>
            <button type="button" @click="step = 3" class="inline-flex items-center gap-1.5 rounded-xl border border-primary text-primary px-4 py-2.5 font-label text-label-md">
              <?php echo e(__t('পরের ধাপ')); ?> <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
          </div>
        </div>
      </form>
    </section>

    
    <section x-show="step === 3" x-cloak id="step-3" class="space-y-4">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">lock</span> <?php echo e(__t('গোপনীয়তা')); ?>

        </h2>
        <form method="POST" action="<?php echo e(route('settings.profile.update')); ?>" class="space-y-3">
          <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
          <input type="hidden" name="step" value="3">
          <input type="hidden" name="name" value="<?php echo e(content_t($user->name)); ?>">
          <input type="hidden" name="phone" value="<?php echo e($user->phone); ?>">
          <input type="hidden" name="email" value="<?php echo e($user->email); ?>">
          <input type="hidden" name="division_id" value="<?php echo e($user->division_id); ?>">
          <input type="hidden" name="district_id" value="<?php echo e($user->district_id); ?>">
          <input type="hidden" name="bio" value="<?php echo e($user->bio ?? ''); ?>">
          <input type="hidden" name="privacy_step" value="1">

          <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="show_phone" value="1" <?php if($user->show_phone): echo 'checked'; endif; ?> class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
            <span><?php echo e(__t('হস্তান্তরের সময় প্রমাণিত দাতা/গ্রহীতাকে ফোন নম্বর দেখানোর অনুমতি দিন')); ?></span>
          </label>

          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ করুন')); ?>

          </button>
        </form>
      </div>

      
      <?php ($needsPassword = $user->needsPassword()); ?>
      <?php if($needsPassword): ?>
        <form method="POST" action="<?php echo e(route('settings.password.set')); ?>" class="bg-secondary-container/30 border border-secondary/30 rounded-xl p-6 space-y-3">
          <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
          <h3 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary">lock_open</span> <?php echo e(__t('পাসওয়ার্ড সেট করুন')); ?>

          </h3>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('আপনি OTP/Google দিয়ে ঢুকেছেন — চাইলে পাসওয়ার্ডও সেট করে রাখুন।')); ?></p>
          <div class="grid sm:grid-cols-2 gap-4">
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'password','label' => ''.e(__t('নতুন পাসওয়ার্ড')).'','type' => 'password','required' => true,'hint' => ''.e(__t('কমপক্ষে ৮ অক্ষর')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password','label' => ''.e(__t('নতুন পাসওয়ার্ড')).'','type' => 'password','required' => true,'hint' => ''.e(__t('কমপক্ষে ৮ অক্ষর')).'']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'password_confirmation','label' => ''.e(__t('নিশ্চিত করুন')).'','type' => 'password','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password_confirmation','label' => ''.e(__t('নিশ্চিত করুন')).'','type' => 'password','required' => true]); ?>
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
          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('পাসওয়ার্ড সেভ করুন')); ?>

          </button>
        </form>
      <?php else: ?>
        <form method="POST" action="<?php echo e(route('settings.password.update')); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
          <h3 class="font-headline text-title-sm text-on-surface"><?php echo e(__t('পাসওয়ার্ড পরিবর্তন')); ?></h3>
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'current_password','label' => ''.e(__t('বর্তমান পাসওয়ার্ড')).'','type' => 'password','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'current_password','label' => ''.e(__t('বর্তমান পাসওয়ার্ড')).'','type' => 'password','required' => true]); ?>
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
          <div class="grid sm:grid-cols-2 gap-4">
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'password','label' => ''.e(__t('নতুন পাসওয়ার্ড')).'','type' => 'password','required' => true,'hint' => ''.e(__t('কমপক্ষে ৮ অক্ষর')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password','label' => ''.e(__t('নতুন পাসওয়ার্ড')).'','type' => 'password','required' => true,'hint' => ''.e(__t('কমপক্ষে ৮ অক্ষর')).'']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'password_confirmation','label' => ''.e(__t('নিশ্চিত করুন')).'','type' => 'password','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password_confirmation','label' => ''.e(__t('নিশ্চিত করুন')).'','type' => 'password','required' => true]); ?>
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
          <button class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">key</span> <?php echo e(__t('পাসওয়ার্ড হালনাগাদ')); ?>

          </button>
        </form>
      <?php endif; ?>

      
      <section class="rounded-xl border border-error/40 bg-error-container/20 p-6 space-y-4" x-data="{ open: false }">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div>
            <h3 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
              <span class="material-symbols-outlined text-error">delete_forever</span> <?php echo e(__t('অ্যাকাউন্ট মুছে ফেলা')); ?>

            </h3>
            <p class="font-body text-body-sm text-on-surface-variant mt-1">
              <?php echo e(__t('মুছে ফেললে নাম, মোবাইল, ইমেইল ও প্রকাশিত উপহার সরে যাবে — আর ঢোকা যাবে না। ফেরানো যায় না।')); ?>

            </p>
          </div>
          <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'"
                  class="inline-flex items-center gap-1.5 rounded-xl border border-error/50 text-error px-4 py-2 font-label text-label-md hover:bg-error/10">
            <span class="material-symbols-outlined text-[18px]" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
            <span x-text="open ? __t('বন্ধ করুন') : __t('মুছে ফেলতে চাই')"><?php echo e(__t('মুছে ফেলতে চাই')); ?></span>
          </button>
        </div>

        <form x-show="open" x-cloak method="POST" action="<?php echo e(route('settings.account.destroy')); ?>" class="space-y-4 pt-2 border-t border-error/30"
              onsubmit="return confirm(__t('আপনি কি নিশ্চিত? অ্যাকাউন্ট মুছে ফেললে আর ফেরানো যাবে না।'))">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <?php if($needsPassword): ?>
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'phone_confirm','label' => ''.e(__t('নিশ্চিত করুন — আপনার মোবাইল নম্বর লিখুন')).'','required' => true,'value' => '','hint' => $user->phone]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone_confirm','label' => ''.e(__t('নিশ্চিত করুন — আপনার মোবাইল নম্বর লিখুন')).'','required' => true,'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->phone)]); ?>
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
          <?php else: ?>
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'password','label' => ''.e(__t('নিশ্চিত করুন — আপনার পাসওয়ার্ড দিন')).'','type' => 'password','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password','label' => ''.e(__t('নিশ্চিত করুন — আপনার পাসওয়ার্ড দিন')).'','type' => 'password','required' => true]); ?>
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
          <label class="flex items-start gap-2.5 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="confirm" value="1" required class="mt-0.5 w-4 h-4 rounded border-outline text-error">
            <span><?php echo e(__t('আমি বুঝেছি — অ্যাকাউন্ট ও উপহারের তালিকা মুছে যাবে, এটি ফেরানো যাবে না।')); ?></span>
          </label>
          <button class="inline-flex items-center gap-2 bg-error text-on-error rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">delete_forever</span> <?php echo e(__t('স্থায়ীভাবে মুছে ফেলুন')); ?>

          </button>
        </form>
      </section>
    </section>
  </div>

  <?php $__env->startPush('scripts'); ?>
  <script>
    // ছবি বাছাইয়ের সাথে সাথে প্রিভিউ
    (() => {
      const input = document.querySelector('[data-photo-input]');
      const box = document.getElementById('avatar-preview');
      const img = document.getElementById('avatar-preview-img');
      input?.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) { box?.classList.add('hidden'); return; }
        if (file.size > 5 * 1024 * 1024) {
          window.hibaToast?.(__t('ছবিটি ৫ MB-এর কম হতে হবে।'), true);
          input.value = '';
          return;
        }
        img.src = URL.createObjectURL(file);
        box?.classList.remove('hidden');
        box?.classList.add('flex');
        const label = document.querySelector('[data-photo-label]');
        if (label) label.textContent = __t('অন্য ছবি বাছুন');
      });
    })();
  </script>
  <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/profile.blade.php ENDPATH**/ ?>