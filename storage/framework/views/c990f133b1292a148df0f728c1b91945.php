
<form method="GET" action="<?php echo e(route('listings.explore')); ?>" class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4">
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="sm:col-span-2 space-y-1">
      <label for="home-q" class="block font-label text-label-md text-on-surface"><?php echo e(__t('খুঁজুন')); ?></label>
      <div class="flex gap-2">
        <input id="home-q" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__t('যেমন: চেয়ার, বই, সাইকেল')); ?>"
               class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-primary text-on-primary px-4 py-2.5 font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">search</span>
        </button>
      </div>
    </div>
    <div class="space-y-1">
      <label for="home-district" class="block font-label text-label-md text-on-surface"><?php echo e(__t('জেলা')); ?></label>
      <select id="home-district" name="district" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
        <option value=""><?php echo e(__t('সব জেলা')); ?></option>
        <?php $__currentLoopData = \App\Models\District::where('is_active', true)->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')->limit(64)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($d->id); ?>" <?php if((string) request('district') === (string) $d->id): echo 'selected'; endif; ?>>
            <?php echo e(app()->getLocale() === 'en' && $d->name_en ? $d->name_en : $d->name_bn); ?>

          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
  </div>
  <p class="mt-2 font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
    <span class="material-symbols-outlined text-[16px]">my_location</span>
    <?php echo e(session('geo.district') ? session('geo.district') . ' থেকে শুরু হচ্ছে' : 'আপনার অবস্থান অনুযায়ী সাজানো হবে'); ?>

  </p>
</form>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/filters.blade.php ENDPATH**/ ?>