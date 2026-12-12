<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['icon' => 'inbox', 'title' => __t('কিছু নেই'), 'body' => null, 'action' => null, 'actionLabel' => null]));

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

foreach (array_filter((['icon' => 'inbox', 'title' => __t('কিছু নেই'), 'body' => null, 'action' => null, 'actionLabel' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="bg-surface-container-lowest border border-dashed border-outline-variant rounded-xl p-10 text-center space-y-3">
  <span class="material-symbols-outlined text-on-surface-variant" style="font-size: 48px;"><?php echo e($icon); ?></span>
  <h3 class="font-headline text-title-md text-on-surface"><?php echo e($title); ?></h3>
  <?php if($body): ?><p class="font-body text-body-sm text-on-surface-variant max-w-md mx-auto"><?php echo e($body); ?></p><?php endif; ?>
  <?php if($action): ?>
    <a href="<?php echo e($action); ?>" class="inline-flex items-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2 font-label text-label-lg"><?php echo e($actionLabel); ?></a>
  <?php endif; ?>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/empty-state.blade.php ENDPATH**/ ?>