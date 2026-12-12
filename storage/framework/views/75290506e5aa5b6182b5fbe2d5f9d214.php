<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <?php $__currentLoopData = ['member' => __t('সদস্য'), 'mediator' => __t('মধ্যস্থতাকারী'), 'moderator' => __t('মডারেটর'), 'super-admin' => __t('সুপার অ্যাডমিন')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($label); ?></p>
          <p class="font-display text-headline-md text-on-surface tabular-nums"><?php echo e(number_format($roleCounts[$role] ?? 0)); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form method="GET" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[180px] space-y-1">
        <label for="q" class="font-label text-label-md text-on-surface"><?php echo e(__t('খুঁজুন')); ?></label>
        <input id="q" name="q" value="<?php echo e($filters['q'] ?? ''); ?>" placeholder="<?php echo e(__t('নাম, ফোন বা ইমেইল')); ?>"
               class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
      </div>
      <div class="space-y-1">
        <label for="role" class="font-label text-label-md text-on-surface"><?php echo e(__t('ভূমিকা')); ?></label>
        <select id="role" name="role" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
          <option value=""><?php echo e(__t('সব')); ?></option>
          <?php $__currentLoopData = ['member', 'mediator', 'moderator', 'super-admin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($role); ?>" <?php if(($filters['role'] ?? '') === $role): echo 'selected'; endif; ?>><?php echo e($role); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">search</span> <?php echo e(__t('ফিল্টার')); ?>

      </button>
    </form>

    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-4 py-3"><?php echo e(__t('সদস্য')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('যোগাযোগ')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('এলাকা')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('ভূমিকা')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('তালিকা')); ?></th>
            <th class="px-4 py-3"><?php echo e(__t('অবস্থা')); ?></th>
            <th class="px-4 py-3 text-right"><?php echo e(__t('কার্যক্রম')); ?></th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3">
                <p class="font-label text-on-surface"><?php echo e(content_t($user->name)); ?></p>
                <p class="text-on-surface-variant text-body-xs"><?php echo e(__t('কার্মা')); ?> <?php echo e($user->karma_points); ?> • <?php echo e($user->trustLabel()); ?></p>
              </td>
              <td class="px-4 py-3 tabular-nums"><?php echo e($user->phone); ?><br><span class="text-on-surface-variant text-body-xs"><?php echo e($user->email ?? '—'); ?></span></td>
              <td class="px-4 py-3"><?php echo e(place($user->district, '—')); ?></td>
              <td class="px-4 py-3">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('roles.manage')): ?>
                  <form method="POST" action="<?php echo e(route('admin.users.roles', $user)); ?>" class="flex flex-wrap items-center gap-1">
                    <?php echo csrf_field(); ?>
                    <?php $__currentLoopData = $roles ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <label class="inline-flex items-center gap-1 rounded-lg bg-surface-container px-1.5 py-0.5 font-label text-label-sm text-on-surface">
                        <input type="checkbox" name="roles[]" value="<?php echo e($roleName); ?>" <?php if($user->hasRole($roleName)): echo 'checked'; endif; ?> class="w-3 h-3 rounded border-outline text-primary">
                        <?php echo e($roleName); ?>

                      </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <button class="rounded-lg bg-primary text-on-primary px-2 py-1 font-label text-label-sm"><?php echo e(__t('সংরক্ষণ')); ?></button>
                  </form>
                <?php else: ?>
                  <?php $__currentLoopData = $user->getRoleNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'neutral']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'neutral']); ?><?php echo e($r); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3 tabular-nums"><?php echo e($user->listings_count); ?></td>
              <td class="px-4 py-3">
                <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $user->status === 'active' ? 'success' : 'danger']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user->status === 'active' ? 'success' : 'danger')]); ?><?php echo e($user->status === 'active' ? __t('সক্রিয়') : __t('স্থগিত')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
              </td>
              <td class="px-4 py-3 text-right">
                <?php if($user->id !== auth()->id()): ?>
                  <form method="POST" action="<?php echo e(route('admin.users.suspend', $user)); ?>" class="inline-flex items-center gap-1">
                    <?php echo csrf_field(); ?>
                    <input name="reason" required maxlength="200" placeholder="<?php echo e(__t('কারণ')); ?>" class="w-28 rounded-lg border border-outline-variant bg-surface px-2 py-1 text-body-xs">
                    <button class="inline-flex items-center gap-1 bg-surface-container hover:bg-surface-container-high rounded-lg px-2 py-1 font-label text-label-sm">
                      <?php echo e($user->status === 'active' ? __t('স্থগিত') : __t('পুনরায় সক্রিয়')); ?>

                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <div><?php echo e($users->links()); ?></div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/users.blade.php ENDPATH**/ ?>