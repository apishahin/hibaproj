<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'hint' => null, 'required' => false, 'type' => 'text', 'value' => null, 'placeholder' => null]));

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

foreach (array_filter((['name', 'label', 'hint' => null, 'required' => false, 'type' => 'text', 'value' => null, 'placeholder' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="space-y-1.5">
  <label for="<?php echo e($name); ?>" class="block font-label text-label-md text-on-surface"><?php echo e($label); ?><?php if($required): ?><span class="text-error"> *</span><?php endif; ?></label>
  <?php if($type === 'textarea'): ?>
    <textarea id="<?php echo e($name); ?>" name="<?php echo e($name); ?>" rows="<?php echo e($attributes->get('rows', 4)); ?>" placeholder="<?php echo e($placeholder); ?>"
      class="w-full rounded-xl border <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php else: ?> border-outline-variant <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20"><?php echo e(old($name, $value)); ?></textarea>
  <?php elseif($type === 'select'): ?>
    <select id="<?php echo e($name); ?>" name="<?php echo e($name); ?>" class="w-full rounded-xl border <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php else: ?> border-outline-variant <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
      <?php echo e($slot); ?>

    </select>
  <?php else: ?>
    <input id="<?php echo e($name); ?>" name="<?php echo e($name); ?>" type="<?php echo e($type); ?>" value="<?php echo e(old($name, $value)); ?>" placeholder="<?php echo e($placeholder); ?>"
      class="w-full rounded-xl border <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php else: ?> border-outline-variant <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20">
  <?php endif; ?>
  <?php if($hint): ?><p class="font-body text-body-sm text-on-surface-variant"><?php echo e($hint); ?></p><?php endif; ?>
  <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="font-body text-body-sm text-error flex items-center gap-1.5" role="alert"><span class="material-symbols-outlined text-[16px]">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/form/field.blade.php ENDPATH**/ ?>