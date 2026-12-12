<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(url('/admin/settings/' . $key)); ?>"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  <?php echo e($key === $group ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container'); ?>">
          <span class="material-symbols-outlined text-[18px]"><?php echo e($g['icon']); ?></span> <?php echo e(__t($g['label'])); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form method="POST" action="<?php echo e(url('/admin/settings/' . $group)); ?>" class="space-y-6">
      <?php echo csrf_field(); ?>

      
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2 pb-3 border-b border-outline-variant w-full">
          <span class="material-symbols-outlined text-primary">menu</span> <?php echo e(__t('হেডার নেভিগেশন')); ?>

        </h2>
        <div class="space-y-2">
          <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="grid sm:grid-cols-[1fr_1fr_auto] gap-2 items-center bg-surface-container-low rounded-xl p-3">
              <input name="navlinks[<?php echo e($i); ?>][label]" value="<?php echo e($link['label']); ?>" placeholder="<?php echo e(__t('নাম')); ?>" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <input name="navlinks[<?php echo e($i); ?>][route]" value="<?php echo e($link['route']); ?>" placeholder="<?php echo e(__t('route নাম')); ?>" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
              <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="navlinks[<?php echo e($i); ?>][visible]" value="1" <?php if($link['visible'] ?? true): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary"> <?php echo e(__t('দেখাও')); ?>

              </label>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <div class="grid sm:grid-cols-[1fr_1fr_auto] gap-2 items-center bg-surface-container/60 border border-dashed border-outline-variant rounded-xl p-3">
            <input name="navlinks[<?php echo e(count($navLinks)); ?>][label]" placeholder="<?php echo e(__t('নতুন লিংকের নাম')); ?>" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <input name="navlinks[<?php echo e(count($navLinks)); ?>][route]" placeholder="<?php echo e(__t('route নাম (যেমন pages.how)')); ?>" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
            <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
              <input type="checkbox" name="navlinks[<?php echo e(count($navLinks)); ?>][visible]" value="1" class="w-4 h-4 rounded border-outline text-primary"> <?php echo e(__t('দেখাও')); ?>

            </label>
          </div>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant">
          <?php echo e(__t('অ্যাডমিন-তৈরি পেজগুলো হেডারে স্বয়ংক্রিয়ভাবে যুক্ত হয় — পেজ ফর্মে "হেডার মেনুতে দেখাও" টিক দিলেই হবে (')); ?><?php echo e($pageRoutes->count()); ?> <?php echo e(__t('টি পেজ মেনুতে আছে)।')); ?>

        </p>
      </section>

      
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2 pb-3 border-b border-outline-variant w-full">
          <span class="material-symbols-outlined text-primary">account_circle</span> <?php echo e(__t('ইউজার আইকনের মেনু')); ?>

        </h2>
        <div class="space-y-2">
          <?php $__currentLoopData = $menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="grid sm:grid-cols-[1fr_1fr_1fr_auto] gap-2 items-center bg-surface-container-low rounded-xl p-3">
              <input name="usermenu[<?php echo e($i); ?>][label]" value="<?php echo e($item['label']); ?>" placeholder="<?php echo e(__t('নাম')); ?>" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <input name="usermenu[<?php echo e($i); ?>][route]" value="<?php echo e($item['route']); ?>" placeholder="route" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
              <select name="usermenu[<?php echo e($i); ?>][role]" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
                <option value=""><?php echo e(__t('সবাই')); ?></option>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($role); ?>" <?php if(($item['role'] ?? '') === $role): echo 'selected'; endif; ?>><?php echo e($role); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="usermenu[<?php echo e($i); ?>][visible]" value="1" <?php if($item['visible'] ?? true): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary"> <?php echo e(__t('দেখাও')); ?>

              </label>
              <input type="hidden" name="usermenu[<?php echo e($i); ?>][icon]" value="<?php echo e($item['icon'] ?? 'chevron_right'); ?>">
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <div class="grid sm:grid-cols-[1fr_1fr_1fr_auto] gap-2 items-center bg-surface-container/60 border border-dashed border-outline-variant rounded-xl p-3">
            <input name="usermenu[<?php echo e(count($menuItems)); ?>][label]" placeholder="<?php echo e(__t('নতুন আইটেম')); ?>" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <input name="usermenu[<?php echo e(count($menuItems)); ?>][route]" placeholder="route" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
            <select name="usermenu[<?php echo e(count($menuItems)); ?>][role]" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <option value=""><?php echo e(__t('সবাই')); ?></option>
              <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($role); ?>"><?php echo e($role); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
              <input type="checkbox" name="usermenu[<?php echo e(count($menuItems)); ?>][visible]" value="1" class="w-4 h-4 rounded border-outline text-primary"> <?php echo e(__t('দেখাও')); ?>

            </label>
            <input type="hidden" name="usermenu[<?php echo e(count($menuItems)); ?>][icon]" value="chevron_right">
          </div>
        </div>
        <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
          <input type="checkbox" name="show_language" value="1" <?php if($showLanguage): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
          <?php echo e(__t('ভাষা পরিবর্তনের অপশন মেনুতে দেখাও')); ?>

        </label>
      </section>

      <div class="flex flex-wrap gap-3">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ')); ?>

        </button>
      </div>

      <details class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
        <summary class="font-label text-label-lg text-on-surface cursor-pointer"><?php echo e(__t('উপলব্ধ route নামগুলো দেখুন')); ?></summary>
        <div class="flex flex-wrap gap-1.5 pt-3 font-mono text-[11px] text-on-surface-variant">
          <?php $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="bg-surface-container rounded px-1.5 py-0.5"><?php echo e($route); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </details>
    </form>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/settings-menu.blade.php ENDPATH**/ ?>