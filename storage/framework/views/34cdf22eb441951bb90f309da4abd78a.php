<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.settings.group', $key)); ?>"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  <?php echo e($key === $group ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container'); ?>">
          <span class="material-symbols-outlined text-[18px]"><?php echo e($g['icon']); ?></span> <?php echo e($g['label']); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form method="POST" action="<?php echo e(route('admin.settings.update', $group)); ?>"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <?php echo csrf_field(); ?>
      <div class="pb-3 border-b border-outline-variant">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">dashboard_customize</span> হোমপেজের সেকশন
        </h2>
        <p class="font-body text-body-sm text-on-surface-variant">টিক তুলে দিলে সেই সেকশন হোমপেজে দেখাবে না। ক্রম সংখ্যা ছোট হলে আগে দেখাবে।</p>
      </div>

      <div class="space-y-3">
        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="flex flex-wrap items-center gap-4 bg-surface-container-low rounded-xl px-4 py-3">
            <label class="flex items-center gap-2 font-body text-body-md text-on-surface flex-1 min-w-[200px]">
              <input type="checkbox" name="sections[<?php echo e($section['key']); ?>][visible]" value="1"
                     <?php if($section['visible'] ?? true): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
              <?php echo e($section['label']); ?>

            </label>
            <code class="font-mono text-[11px] text-on-surface-variant"><?php echo e($section['key']); ?></code>
            <label class="flex items-center gap-2 font-label text-label-md text-on-surface-variant">
              ক্রম
              <input type="number" name="sections[<?php echo e($section['key']); ?>][order]" value="<?php echo e($section['order'] ?? 0); ?>" min="0" max="99"
                     class="w-20 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md text-on-surface">
            </label>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>

      <div class="flex flex-wrap gap-3 items-center">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> সংরক্ষণ
        </button>
        <a href="<?php echo e(route('home')); ?>" target="_blank" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">open_in_new</span> হোমপেজ দেখুন
        </a>
      </div>
    </form>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/settings-sections.blade.php ENDPATH**/ ?>