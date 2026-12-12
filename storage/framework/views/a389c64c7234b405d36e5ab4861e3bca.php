<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('হোমপেজ লেআউট')); ?></h2>
        <a href="<?php echo e(route('home')); ?>" target="_blank" class="font-label text-label-md text-primary inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">open_in_new</span> <?php echo e(__t('সাইটে দেখুন')); ?>

        </a>
      </div>
      <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('তিনটি ভিন্ন ডিজাইন — এক ক্লিকে যেটি চালু করবেন, সাইটের হোমপেজ সেটিই হবে। প্রতিটির সেকশন আলাদাভাবে সাজানো যায়।')); ?></p>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <?php $__currentLoopData = $layouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="rounded-xl border p-4 space-y-2 <?php echo e($key === $active ? 'border-primary bg-primary-fixed/40' : 'border-outline-variant'); ?>">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-primary"><?php echo e($info['icon']); ?></span>
              <span class="font-label text-label-lg text-on-surface"><?php echo e($info['label']); ?></span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($info['blurb']); ?></p>
            <?php if(! empty($info['source'])): ?>
              <a href="<?php echo e($info['source']); ?>" target="_blank" rel="noopener"
                 class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline">
                <span class="material-symbols-outlined text-[14px]">code</span> <?php echo e(__t('সোর্স: github.com/apishahin/hibav2')); ?>

              </a>
            <?php endif; ?>
            <?php if($key === $active): ?>
              <span class="inline-flex items-center gap-1 rounded-full bg-primary text-on-primary px-3 py-1 font-label text-label-sm">
                <span class="material-symbols-outlined text-[14px]">check_circle</span> <?php echo e(__t('এখন চালু')); ?>

              </span>
            <?php else: ?>
              <form method="POST" action="<?php echo e(url('/admin/homepage/activate')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="layout" value="<?php echo e($key); ?>">
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface px-4 py-2 font-label text-label-md">
                  <span class="material-symbols-outlined text-[16px]">toggle_on</span> <?php echo e(__t('এই লেআউট চালু করুন')); ?>

                </button>
              </form>
            <?php endif; ?>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>

    
    <?php if(isset($layouts['civic'])): ?>
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">diversity_3</span> <?php echo e(__t('হীবা v2 হিরোর লেখা')); ?>

          </h2>
          <span class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('খালি রাখলে ডিফল্ট লেখা দেখাবে')); ?></span>
        </div>
        <form method="POST" action="<?php echo e(url('/admin/homepage/texts')); ?>" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <?php echo csrf_field(); ?>
          <?php $__currentLoopData = $civicFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="space-y-1 <?php echo e(($meta['wide'] ?? false) ? 'sm:col-span-2' : ''); ?>">
              <span class="block font-label text-label-md text-on-surface"><?php echo e($meta['label']); ?></span>
              <?php if(($meta['rows'] ?? 1) > 1): ?>
                <textarea name="texts[<?php echo e($key); ?>]" rows="<?php echo e($meta['rows']); ?>" class="w-full rounded-lg border border-outline-variant px-3 py-2 font-body text-body-sm"><?php echo e(old('texts.' . $key, setting($key))); ?></textarea>
              <?php else: ?>
                <input name="texts[<?php echo e($key); ?>]" value="<?php echo e(old('texts.' . $key, setting($key))); ?>" class="w-full rounded-lg border border-outline-variant px-3 py-2 font-body text-body-sm">
              <?php endif; ?>
            </label>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <div class="sm:col-span-2 flex justify-end">
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[16px]">save</span> <?php echo e(__t('লেখা সংরক্ষণ করুন')); ?>

            </button>
          </div>
        </form>
      </section>
    <?php endif; ?>

    
    <?php $__currentLoopData = $layouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <section id="layout-<?php echo e($key); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface flex items-center gap-2">
          <span class="material-symbols-outlined text-primary"><?php echo e($info['icon']); ?></span>
          <?php echo e($info['label']); ?> — সেকশন
          <?php if($key === $active): ?><span class="text-primary font-label text-label-sm"><?php echo e(__t('(চালু)')); ?></span><?php endif; ?>
        </h3>
        <form method="POST" action="<?php echo e(url('/admin/homepage/sections/' . $key)); ?>" class="space-y-2">
          <?php echo csrf_field(); ?>
          <?php $__currentLoopData = $info['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex flex-wrap items-center gap-3 rounded-lg border border-outline-variant px-3 py-2">
              <input type="checkbox" name="sections[<?php echo e($section['key']); ?>][visible]" value="1" <?php if($section['visible']): echo 'checked'; endif; ?>
                     class="w-4 h-4 rounded border-outline text-primary">
              <span class="font-label text-label-md text-on-surface flex-1"><?php echo e($section['label']); ?></span>
              <label class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
                <?php echo e(__t('ক্রম')); ?>

                <input type="number" name="sections[<?php echo e($section['key']); ?>][order]" value="<?php echo e($section['order']); ?>" min="0" max="99"
                       class="w-16 rounded border border-outline-variant px-2 py-1 font-body text-body-sm">
              </label>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ করুন')); ?>

          </button>
        </form>
      </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('হোমপেজের লেখা')); ?></h2>
      <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('খালি রাখলে ডিফল্ট লেখা দেখাবে — সব লেআউটেই কার্যকর।')); ?></p>
      <form method="POST" action="<?php echo e(url('/admin/homepage/texts')); ?>" class="space-y-3">
        <?php echo csrf_field(); ?>
        <?php $__currentLoopData = $heroFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fieldKey => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php ($field = str_replace('.', '_', $fieldKey)); ?>
          <div class="space-y-1">
            <label for="<?php echo e($field); ?>" class="block font-label text-label-md text-on-surface"><?php echo e($label); ?></label>
            <input id="<?php echo e($field); ?>" name="<?php echo e($field); ?>" value="<?php echo e(settings($fieldKey)); ?>"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <code class="block font-mono text-[11px] text-on-surface-variant"><?php echo e($fieldKey); ?></code>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ করুন')); ?>

        </button>
      </form>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/homepage.blade.php ENDPATH**/ ?>