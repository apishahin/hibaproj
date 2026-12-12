<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['tone' => 'neutral', 'icon' => null, 'size' => null]));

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

foreach (array_filter((['tone' => 'neutral', 'icon' => null, 'size' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
  $map = [
    'success' => 'bg-primary-container text-on-primary-container',
    'warning' => 'bg-secondary-fixed text-on-secondary-fixed',
    'danger' => 'bg-error-container text-on-error-container',
    'neutral' => 'bg-surface-container text-on-surface-variant',
  ];
?>
<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-1 '.($map[$tone] ?? $map['neutral']).' rounded-full '.($size === 'sm' ? 'px-2 py-0.5 text-[11px]' : 'px-2.5 py-0.5 text-label-sm').' font-label'])); ?>>
  <?php if($icon): ?><span class="material-symbols-outlined text-[14px]"><?php echo e($icon); ?></span><?php endif; ?>
  <?php echo e($slot); ?>

</span>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/status-chip.blade.php ENDPATH**/ ?>