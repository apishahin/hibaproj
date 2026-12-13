<?php
  $groups = [
    __t('প্রধান') => [
      ['admin.dashboard', 'dashboard', __t('ওভারভিউ')],
      ['admin.analytics', 'monitoring', __t('অ্যানালিটিক্স')],
    ],
    __t('উপহার') => [
      ['admin.review.queue', 'fact_check', __t('মডারেশন কিউ')],
      ['admin.moderation', 'inventory_2', __t('পুরোনো মডারেশন')],
      ['admin.categories', 'category', __t('ক্যাটাগরি')],
    ],
    __t('মানুষ') => [
      ['admin.users', 'group', __t('সদস্য')],
      ['admin.roles', 'badge', __t('ভূমিকা ও অনুমতি')],
      ['admin.volunteers', 'volunteer_activism', __t('স্বেচ্ছাসেবক')],
      ['admin.volunteer-applications', 'assignment_ind', __t('আবেদনসমূহ')],
    ],
    __t('তহবিল') => [
      ['admin.donations', 'payments', __t('অনুদান')],
      ['admin.export.index', 'table_view', __t('এক্সেল রপ্তানি')],
      ['admin.partners', 'handshake', __t('সহযোগী সংস্থা')],
    ],
    __t('কনটেন্ট') => [
      ['admin.cms.pages.index', 'article', __t('পেজ তৈরি')],
      ['admin.cms', 'web', __t('কনটেন্ট ড্যাশবোর্ড')],
    ],
    __t('সেটিংস') => [
      ['admin.homepage', 'space_dashboard', __t('হোমপেজ')],
      ['admin.branding.editor', 'palette', __t('থিম ও ব্র্যান্ডিং')],
      ['admin.site-texts', 'edit_note', __t('সাইটের লেখা')],
      ['admin.settings.group', 'tune', __t('সাইট সেটিংস')],
      ['admin.api-access', 'api', __t('API অ্যাক্সেস')],
      ['admin.locations', 'pin_drop', __t('লোকেশন')],
      ['admin.hubs', 'location_on', __t('সেফ হাব')],
      ['admin.audit-logs', 'history', __t('অডিট লগ')],
      ['admin.settings.system', 'health_and_safety', __t('সিস্টেম হেলথ')],
      ['admin.maintenance', 'backup', __t('ব্যাকআপ ও ক্যাশে')],
      ['admin.maintenance.storage', 'photo_library', __t('ছবি ও স্টোরেজ')],
    ],
  ];
  $active = $active ?? '';
  $isActive = fn (string $route) => $active === $route
      || ($route === 'admin.settings.group' && str_starts_with($active, 'admin.settings'))
      || ($route === 'admin.review.queue' && str_starts_with($active, 'admin.review'))
      || ($route === 'admin.maintenance' && (str_starts_with($active, 'admin.maintenance') || str_starts_with($active, 'admin.storage')))
      || ($route === 'admin.hubs' && str_starts_with($active, 'admin.hubs'));
?>
<aside class="hidden lg:flex flex-col gap-4 self-start sticky top-20 max-h-[calc(100vh-6rem)] overflow-y-auto pr-1">
  <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupLabel => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="space-y-1">
      <p class="px-3 font-label text-label-sm text-on-surface-variant uppercase tracking-wide"><?php echo e(__t($groupLabel)); ?></p>
      <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(Route::has($r)): ?>
          <a href="<?php echo e(route($r)); ?>" <?php if($isActive($r)): ?> aria-current="page" <?php endif; ?>
             class="flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-lg <?php echo e($isActive($r) ? 'bg-primary-fixed text-on-primary-fixed' : 'text-on-surface-variant hover:bg-surface-container'); ?>">
            <span class="material-symbols-outlined text-[20px]"><?php echo e($icon); ?></span><?php echo e(__t($label)); ?>

          </a>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</aside>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/admin-sidebar.blade.php ENDPATH**/ ?>