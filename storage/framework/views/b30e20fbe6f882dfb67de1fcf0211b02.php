<?php $__env->startSection('content'); ?>
  <div class="space-y-4">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">verified_user</span>
      <p class="font-body text-body-sm text-on-primary-fixed"><?php echo e(__t('প্রতিটি লগে আগের লগের হ্যাশ সংরক্ষিত থাকে — তাই লেজার পরিবর্তন করা সম্ভব নয় (hash-chain)।')); ?></p>
    </div>

    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr><th class="px-4 py-3"><?php echo e(__t('সময়')); ?></th><th class="px-4 py-3"><?php echo e(__t('কার্যক্রম')); ?></th><th class="px-4 py-3"><?php echo e(__t('ব্যবহারকারী')); ?></th><th class="px-4 py-3"><?php echo e(__t('টার্গেট')); ?></th><th class="px-4 py-3">IP</th></tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3 tabular-nums text-on-surface-variant"><?php echo e($log->created_at->isoFormat('D MMM, HH:mm')); ?></td>
              <td class="px-4 py-3 font-label text-on-surface"><?php echo e($log->action); ?></td>
              <td class="px-4 py-3"><?php echo e($log->actor->name ?? 'সিস্টেম'); ?><br><span class="text-on-surface-variant text-body-xs"><?php echo e($log->actor_role ?? '—'); ?></span></td>
              <td class="px-4 py-3"><?php echo e(class_basename($log->target_type ?? '—')); ?><span class="text-on-surface-variant">#<?php echo e($log->target_id); ?></span></td>
              <td class="px-4 py-3 tabular-nums"><?php echo e($log->ip_address ?? '—'); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <div><?php echo e($logs->links()); ?></div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/audit-logs.blade.php ENDPATH**/ ?>