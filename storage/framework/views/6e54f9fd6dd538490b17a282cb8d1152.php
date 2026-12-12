
<?php
  $f = $civicFilters ?? ['category' => 'all', 'condition' => 'all', 'handover' => 'all', 'location_id' => 0, 'search' => ''];
  $counts = $civicCounts ?? [];
  $actions = [
    'all' => 'সব',
    'new' => 'একদম নতুন',
    'like_new' => 'প্রায় নতুন',
    'good' => 'ভালো অবস্থা',
    'functional' => 'চলাচলযোগ্য',
  ];
  $modes = ['all' => 'যেকোনো উপায়', 'safe_hub' => 'সেফ হাব', 'public_landmark' => 'পাবলিক ল্যান্ডমার্ক', 'courier' => 'কুরিয়ার'];
?>

<section id="discovery-feed" class="w-full bg-surface/95 backdrop-blur sticky top-16 lg:top-20 z-30 pt-3 pb-2 border-b border-outline-variant/40">
  <div class="shell flex flex-col gap-2">

    
    <div class="flex items-center gap-2 overflow-x-auto pb-1 -mx-4 px-4 sm:mx-0 sm:px-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
      <a href="<?php echo e(route('listings.explore')); ?>"
         class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-label text-label-md shadow-sm transition-colors <?php echo e($f['category'] === 'all' ? 'bg-primary-container text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-medium'); ?>">
        সব <span class="text-[11px] tabular-nums px-1.5 py-0.5 rounded-full <?php echo e($f['category'] === 'all' ? 'bg-surface-container-lowest/25' : 'bg-surface-container-high'); ?>"><?php echo e(\App\Support\Locale::number($counts['all'] ?? 0)); ?></span>
      </a>
      <?php $__currentLoopData = ($civicCategories ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $on = $f['category'] === $cat->slug; ?>
        <a href="<?php echo e(route('listings.explore', ['category' => $cat->slug])); ?>"
           class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-label text-label-md shadow-sm transition-colors <?php echo e($on ? 'bg-primary-container text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-medium'); ?>">
          <?php echo e(app()->getLocale() === 'en' && $cat->name_en ? $cat->name_en : $cat->name_bn); ?>

          <span class="text-[11px] tabular-nums px-1.5 py-0.5 rounded-full <?php echo e($on ? 'bg-surface-container-lowest/25' : 'bg-surface-container-high'); ?>"><?php echo e(\App\Support\Locale::number($cat->live_count ?? 0)); ?></span>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <form method="GET" action="<?php echo e(route('listings.explore')); ?>" class="flex flex-wrap items-center gap-2">
      <?php if(! empty($f['search'])): ?>
        <input type="hidden" name="q" value="<?php echo e($f['search']); ?>">
      <?php endif; ?>
      <?php if(($f['category'] ?? 'all') !== 'all'): ?>
        <input type="hidden" name="category" value="<?php echo e($f['category']); ?>">
      <?php endif; ?>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[18px] text-primary absolute left-2.5 pointer-events-none">pin_drop</span>
        <select name="district" onchange="this.form.submit()" aria-label="এলাকা"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[11rem]">
          <option value="">সব এলাকা</option>
          <?php $__currentLoopData = ($civicDivisions ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($d->id); ?>" <?php if((string) $f['location_id'] === (string) $d->id): echo 'selected'; endif; ?>><?php echo e($d->name_bn); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </label>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[18px] text-primary absolute left-2.5 pointer-events-none">tune</span>
        <select name="condition" onchange="this.form.submit()" aria-label="অবস্থা"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[11rem]">
          <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if(($f['condition'] ?? 'all') === $key): echo 'selected'; endif; ?>><?php echo e($key === 'all' ? 'যেকোনো অবস্থা' : $label); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </label>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[18px] text-primary absolute left-2.5 pointer-events-none">handshake</span>
        <select name="handover" onchange="this.form.submit()" aria-label="হস্তান্তরের উপায়"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[11rem]">
          <?php $__currentLoopData = $modes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if(($f['handover'] ?? 'all') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </label>

      <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface px-3 py-2 font-label text-label-sm">
        <span class="material-symbols-outlined text-[18px]">filter_alt</span> ফিল্টার
      </button>
      <a href="<?php echo e(route('listings.explore')); ?>" class="font-label text-label-sm text-on-surface-variant hover:text-primary px-2 py-2">রিসেট</a>
    </form>
  </div>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/civic_filters.blade.php ENDPATH**/ ?>