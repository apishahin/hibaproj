<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant" aria-label="সদস্য নেভিগেশন">
  <div class="grid grid-cols-5" style="padding-bottom: env(safe-area-inset-bottom)">
    <?php $__currentLoopData = [
      ['dashboard', 'dashboard', 'হোম'],
      ['listings.explore', 'search', 'খুঁজুন'],
      ['listings.create', 'add_circle', 'দিন'],
      ['handovers.index', 'handshake', 'হস্তান্তর'],
      ['notifications.index', 'notifications', 'খবর'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        // কোন আইটেম চালু: পাতা থেকে দেওয়া $activeNav, নাহলে রুটের নাম
        $isOn = ($activeNav ?? '') !== '' ? ($activeNav === $r) : (request()->routeIs($r) || request()->routeIs(str_replace('.index', '.*', $r)));
      ?>
      <a href="<?php echo e(Route::has($r) ? route($r) : '#'); ?>" class="flex flex-col items-center gap-1 py-2.5 font-label text-label-sm <?php echo e($isOn ? 'text-primary font-semibold' : 'text-on-surface-variant'); ?>"
         <?php if($isOn): ?> aria-current="page" <?php endif; ?>>
        <span class="material-symbols-outlined"><?php echo e($icon); ?></span><span><?php echo e($label); ?></span>
      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</nav>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/member-bottom-nav.blade.php ENDPATH**/ ?>