<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div>
      <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('ভূমিকা ও অনুমতি')); ?></h2>
      <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('কোন ভূমিকা কী করতে পারবে — টিক দিয়ে ঠিক করুন। পরিবর্তন সঙ্গে সঙ্গে কার্যকর।')); ?></p>
    </div>

    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <form method="POST" action="<?php echo e(route('admin.roles.update', $role)); ?>"
            class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
        <?php echo csrf_field(); ?>

        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-outline-variant">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">badge</span>
            <h3 class="font-headline text-title-sm text-on-surface"><?php echo e(content_t($role->name)); ?></h3>
            <span class="rounded-full bg-surface-container-high text-on-surface-variant px-2 py-0.5 font-label text-label-sm"><?php echo e($role->users_count); ?> <?php echo e(__t('জন ব্যবহারকারী')); ?></span>
          </div>
          <?php if($role->name === 'super-admin'): ?>
            <span class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('সব অনুমতি স্থায়ীভাবে আছে — বদলানো যাবে না')); ?></span>
          <?php endif; ?>
        </div>

        <?php
          $rolePerms = $role->permissions->pluck('name')->all();
          // সুপার-অ্যাডমিনের সব অনুমতি স্থায়ী — সব টিক দেখাও, বদলানো যায় না
          if ($role->name === 'super-admin') {
              $rolePerms = $allPermissions->all();
          }
        ?>
        <div class="grid md:grid-cols-2 gap-4">
          <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupLabel => $perms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <fieldset class="space-y-1.5">
              <legend class="font-label text-label-md text-on-surface-variant"><?php echo e($groupLabel); ?></legend>
              <?php $__currentLoopData = $perms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($allPermissions->contains($perm)): ?>
                  <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                    <input type="checkbox" name="permissions[]" value="<?php echo e($perm); ?>"
                           <?php if(in_array($perm, $rolePerms, true)): echo 'checked'; endif; ?> <?php if($role->name === 'super-admin'): echo 'disabled'; endif; ?>
                           class="w-4 h-4 rounded border-outline text-primary">
                    <span><?php echo e($perm); ?></span>
                  </label>
                <?php endif; ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </fieldset>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if (! ($role->name === 'super-admin')): ?>
          <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ')); ?>

          </button>
        <?php endif; ?>
      </form>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/roles.blade.php ENDPATH**/ ?>