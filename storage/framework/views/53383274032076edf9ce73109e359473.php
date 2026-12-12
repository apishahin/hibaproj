<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'subtitle' => null, 'link' => null, 'linkLabel' => 'সব দেখুন']));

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

foreach (array_filter((['title', 'subtitle' => null, 'link' => null, 'linkLabel' => 'সব দেখুন']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="flex items-center justify-between gap-4">
  <div>
    <h2 class="font-headline text-headline-md text-on-surface"><?php echo e($title); ?></h2>
    <?php if($subtitle): ?><p class="font-bilingual text-bilingual-hint text-on-surface-variant"><?php echo e($subtitle); ?></p><?php endif; ?>
  </div>
  <?php if($link): ?>
    <a href="<?php echo e($link); ?>" class="inline-flex items-center gap-1 text-primary hover:text-primary-hover font-label text-label-lg rounded-lg px-2 py-1">
      <span><?php echo e(\App\Support\Locale::text($linkLabel)); ?></span><span class="material-symbols-outlined">arrow_forward</span>
    </a>
  <?php endif; ?>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/section-heading.blade.php ENDPATH**/ ?>