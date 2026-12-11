
<?php
  $s = $stats ?? ['gifts' => 0, 'members' => 0, 'hubs' => 0, 'handovers' => 0];
  $tiles = [
      ['handovers', 'handshake', 'সম্পন্ন হস্তান্তর'],
      ['gifts', 'card_giftcard', 'উপহার তালিকায়'],
      ['members', 'group', 'সদস্য'],
      ['hubs', 'hub', 'সক্রিয় সেফ হাব'],
  ];
?>
<section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-6">
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
    <?php $__currentLoopData = $tiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="flex items-center gap-3">
        <span class="w-11 h-11 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
          <span class="material-symbols-outlined"><?php echo e($icon); ?></span>
        </span>
        <div>
          <p class="font-display text-display-sm text-on-surface leading-none">
            <?php echo e(\App\Support\Locale::number(number_format($s[$key] ?? 0))); ?><span class="text-primary">+</span>
          </p>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t($label)); ?></p>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/numbers.blade.php ENDPATH**/ ?>