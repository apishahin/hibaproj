
<?php
  $slot = $slot ?? 'sidebar';
  $code = trim((string) setting('ad.code_' . $slot, ''));
  $label = \App\Support\Locale::text((string) setting('ad.label', ''), __t('বিজ্ঞাপন'));
?>

<?php if($code !== ''): ?>
  <div class="<?php echo e($slot === 'infeed' ? '' : 'shell'); ?> py-2">
  <aside class="ad-slot ad-slot-<?php echo e($slot); ?> relative overflow-hidden rounded-2xl border border-outline-variant/60 bg-surface-container-lowest"
         data-ad-slot="<?php echo e($slot); ?>">
    <span class="absolute top-1.5 left-1.5 z-10 rounded bg-surface-container/90 px-1.5 py-0.5 font-label text-[10px] text-on-surface-variant"><?php echo e($label); ?></span>
    <div class="ad-slot-body"><?php echo $code; ?></div>
  </aside>
  </div>
<?php elseif(setting_bool('ad.enabled', true) && $slot === 'sidebar'): ?>
  <aside class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/60 p-4 space-y-1.5">
    <p class="font-label text-[11px] uppercase tracking-wide text-on-surface-variant"><?php echo e($label); ?></p>
    <?php if($t = setting('ad.title')): ?><p class="font-label text-label-lg text-on-surface"><?php echo e(\App\Support\Locale::text($t)); ?></p><?php endif; ?>
    <?php if($b = setting('ad.body')): ?><p class="font-body text-body-sm text-on-surface-variant"><?php echo e(\App\Support\Locale::text($b)); ?></p><?php endif; ?>
    <?php if(($u = setting('ad.cta_url')) && ($l = setting('ad.cta_label'))): ?>
      <a href="<?php echo e($u); ?>" rel="nofollow sponsored" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
        <?php echo e(\App\Support\Locale::text($l)); ?><span class="material-symbols-outlined text-[15px]">arrow_outward</span>
      </a>
    <?php endif; ?>
  </aside>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/ads-slot.blade.php ENDPATH**/ ?>