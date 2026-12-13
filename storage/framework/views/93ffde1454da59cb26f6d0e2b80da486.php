<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['listing' => null, 'class' => 'w-full h-48', 'icon' => null, 'hint' => true]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['listing' => null, 'class' => 'w-full h-48', 'icon' => null, 'hint' => true]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
  $icon = $icon ?: ($listing->category->icon ?? 'card_giftcard');
  $seed = crc32((string) ($listing->slug ?? 'hiba'));
  $hue = [160, 145, 28, 200, 120][$seed % 5];
?>
<?php if($listing && $listing->thumbUrl()): ?>
  <img <?php echo e($attributes->merge(['class' => $class.' object-cover'])); ?> src="<?php echo e($listing->thumbUrl()); ?>" alt="<?php echo e(content_t($listing->title)); ?>" loading="lazy">
<?php else: ?>
<div <?php echo e($attributes->merge(['class' => $class.' relative overflow-hidden bg-surface-container flex items-center justify-center'])); ?>

     style="background-image: linear-gradient(135deg, hsl(<?php echo e($hue); ?> 28% 92%), hsl(<?php echo e($hue); ?> 30% 82%));" role="img"
     aria-label="<?php echo e($listing->title ? content_t($listing->title) : __t('উপহারের ছবি')); ?>">
  <span class="material-symbols-outlined text-on-surface-variant/60" style="font-size: 64px;"><?php echo e($icon); ?></span>
  <?php if($listing && $hint): ?>
    <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 bg-surface-container-lowest/85 rounded-full px-2 py-0.5 font-label text-label-sm text-on-surface-variant">
      <span class="material-symbols-outlined text-[14px]">photo_camera</span> <?php echo e(__t('ছবি শীঘ্রই')); ?>

    </span>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/gift-media.blade.php ENDPATH**/ ?>