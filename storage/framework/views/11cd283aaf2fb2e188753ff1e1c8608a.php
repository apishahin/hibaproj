<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('প্রিসেট')); ?></h2>
      <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('এক ক্লিকে পুরো সাইটের রঙ বদলায় — পরে আলাদা আলাদা রঙও ঠিক করতে পারবেন।')); ?></p>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        <?php $__currentLoopData = $presets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <form method="POST" action="<?php echo e(url('/admin/branding-and-appearance/preset/' . $key)); ?>"
                class="rounded-xl border border-outline-variant p-4 flex items-center gap-3 hover:border-primary">
            <?php echo csrf_field(); ?>
            <span class="w-10 h-10 rounded-lg shrink-0" style="background:<?php echo e($p['primary']); ?>"></span>
            <span class="w-6 h-10 rounded-lg shrink-0" style="background:<?php echo e($p['secondary']); ?>"></span>
            <div class="flex-1">
              <p class="font-label text-label-md text-on-surface"><?php echo e($p['label']); ?></p>
              <button type="submit" class="font-label text-label-sm text-primary"><?php echo e(__t('প্রয়োগ করুন →')); ?></button>
            </div>
          </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>

    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('রঙ ও আকৃতি')); ?></h2>
      <form method="POST" action="<?php echo e(url('/admin/settings/theme')); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php echo csrf_field(); ?>
        <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php ($field = str_replace('.', '_', $key)); ?>
          <?php if($meta['type'] === 'bool'): ?>
            <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
              <input type="checkbox" name="<?php echo e($field); ?>" value="1" <?php if(settings($key)): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
              <?php echo e($meta['label']); ?>

            </label>
          <?php else: ?>
            <div class="space-y-1">
              <label for="<?php echo e($field); ?>" class="block font-label text-label-md text-on-surface"><?php echo e($meta['label']); ?></label>
              <div class="flex gap-2">
                <?php if(str_contains($key, 'primary') || str_contains($key, 'secondary') || str_contains($key, 'surface')): ?>
                  <input type="color" value="<?php echo e(settings($key) ?: $meta['default']); ?>" oninput="this.nextElementSibling.value=this.value"
                         class="h-10 w-12 rounded border border-outline-variant">
                <?php endif; ?>
                <input id="<?php echo e($field); ?>" name="<?php echo e($field); ?>" value="<?php echo e(settings($key) ?? $meta['default']); ?>"
                       class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="md:col-span-2 flex flex-wrap gap-3 pt-2">
          <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ করুন')); ?>

          </button>
        </div>
      </form>
      <form method="POST" action="<?php echo e(url('/admin/branding-and-appearance/reset')); ?>" onsubmit="return confirm('সব রঙ ডিফল্টে ফিরবে?')">
        <?php echo csrf_field(); ?>
        <button type="submit" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">restart_alt</span> <?php echo e(__t('ডিফল্টে ফেরান')); ?>

        </button>
      </form>
    </section>

    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('লোগো')); ?></h2>
      <?php if(settings('theme.logo_path')): ?>
        <div class="flex items-center gap-3">
          <img src="<?php echo e(url('storage/' . settings('theme.logo_path'))); ?>" alt="<?php echo e(__t('লোগো')); ?>" class="h-12 w-auto rounded border border-outline-variant bg-white p-1">
          <code class="font-mono text-[11px] text-on-surface-variant"><?php echo e(settings('theme.logo_path')); ?></code>
        </div>
      <?php else: ?>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('এখন আইকন-ভিত্তিক লোগো ব্যবহার হচ্ছে। PNG/SVG আপলোড করলে হেডারে সেটি দেখাবে।')); ?></p>
      <?php endif; ?>
      <form method="POST" action="<?php echo e(url('/admin/branding-and-appearance/logo')); ?>" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
        <?php echo csrf_field(); ?>
        <input type="file" name="logo" accept="image/*" class="font-body text-body-sm">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">upload</span> <?php echo e(__t('আপলোড')); ?>

        </button>
      </form>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/branding-editor.blade.php ENDPATH**/ ?>