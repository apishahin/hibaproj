<?php
  $items = [
    ['admin.dashboard', 'dashboard', 'ওভারভিউ'],
    ['admin.analytics', 'monitoring', 'অ্যানালিটিক্স'],
    ['admin.moderation', 'fact_check', 'মডারেশন কিউ'],
    ['admin.users', 'group', 'সদস্য ও ভূমিকা'],
    ['admin.volunteers', 'volunteer_activism', 'স্বেচ্ছাসেবক'],
    ['admin.volunteer-applications', 'assignment_ind', 'আবেদনসমূহ'],
    ['admin.donations', 'payments', 'অনুদান'],
    ['admin.partners', 'handshake', 'সহযোগী সংস্থা'],
    ['admin.cms', 'article', 'কনটেন্ট (CMS)'],
    ['admin.categories', 'category', 'ক্যাটাগরি ও ফুটার'],
    ['admin.locations', 'pin_drop', 'লোকেশন হায়ারার্কি'],
    ['admin.audit-logs', 'history', 'অডিট লগ'],
    ['admin.settings.system', 'health_and_safety', 'সিস্টেম হেলথ'],
  ];
?>
<aside class="hidden lg:flex flex-col gap-1 self-start sticky top-20">
  <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route($r)); ?>" class="flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-lg <?php echo e(($active ?? '') === $r ? 'bg-primary-fixed text-on-primary-fixed' : 'text-on-surface-variant hover:bg-surface-container'); ?>">
      <span class="material-symbols-outlined text-[20px]"><?php echo e($icon); ?></span><?php echo e($label); ?>

    </a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</aside>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/admin-sidebar.blade.php ENDPATH**/ ?>