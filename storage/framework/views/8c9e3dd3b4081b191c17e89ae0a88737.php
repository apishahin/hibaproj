
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user' => null, 'size' => '10', 'ring' => false]));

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

foreach (array_filter((['user' => null, 'size' => '10', 'ring' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
  $sizeClass = is_numeric($size) ? "w-{$size} h-{$size}" : $size;
  $url = $user?->avatarUrl();
  $name = content_t($user->name ?? '', __t('সদস্য'));
  $iconSize = is_numeric($size) ? max(14, (int) round($size * 1.7)) : 20;
?>

<span <?php echo e($attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-surface-container-high text-on-surface-variant border border-outline-variant {$sizeClass} ".($ring ? 'ring-2 ring-primary/30' : '')])); ?>>
  <?php if($url): ?>
    <img src="<?php echo e($url); ?>" alt="<?php echo e($name); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover">
  <?php else: ?>
    <span class="material-symbols-outlined" style="font-size: <?php echo e($iconSize); ?>px;" aria-hidden="true">person</span>
    <span class="sr-only"><?php echo e($name); ?></span>
  <?php endif; ?>
</span>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/avatar.blade.php ENDPATH**/ ?>