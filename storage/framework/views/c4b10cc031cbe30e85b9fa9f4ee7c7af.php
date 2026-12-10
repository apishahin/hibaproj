<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['listing']));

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

foreach (array_filter((['listing']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
  $condBadge = match ($listing->condition) {
    'new', 'like_new' => 'bg-secondary-fixed text-on-secondary-fixed',
    default => 'bg-surface-container text-on-surface',
  };
?>
<article class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col h-full shadow-sm">
  <a href="<?php echo e(route('listings.show', $listing)); ?>" aria-label="<?php echo e($listing->title); ?>">
    <?php if (isset($component)) { $__componentOriginal729355f646ded5ada96a87427493f8e6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal729355f646ded5ada96a87427493f8e6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-media','data' => ['listing' => $listing]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $attributes = $__attributesOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__attributesOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $component = $__componentOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__componentOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>
  </a>
  <div class="p-5 flex-1 flex flex-col justify-between gap-4">
    <div class="space-y-2.5">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <span class="inline-flex items-center gap-1 <?php echo e($condBadge); ?> rounded-full px-2.5 py-0.5 font-label text-label-sm">
          <span class="material-symbols-outlined">auto_awesome</span>
          <span><?php echo e($listing->conditionLabel()); ?></span>
        </span>
        <span class="inline-flex items-center gap-1 bg-primary-container text-on-primary-container rounded-full px-2.5 py-0.5 font-label text-label-sm">
          <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">verified</span>
          <span>যাচাইকৃত উপহারদাতা</span>
        </span>
      </div>
      <h3 class="font-headline text-title-md text-on-surface">
        <a href="<?php echo e(route('listings.show', $listing)); ?>" class="hover:text-primary"><?php echo e($listing->title); ?></a>
      </h3>
      <p class="font-body text-body-sm text-on-surface-variant flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary">location_on</span>
        <span><?php echo e($listing->district->name_bn ?? 'ঢাকা'); ?><?php echo e($listing->upazila ? ', '.$listing->upazila->name_bn : ''); ?></span>
      </p>
    </div>
    <a href="<?php echo e(route('listings.show', $listing)); ?>" class="w-full inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
      <span>যোগাযোগের অনুরোধ পাঠান</span>
    </a>
  </div>
</article>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/gift-card.blade.php ENDPATH**/ ?>