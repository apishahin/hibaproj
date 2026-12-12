<?php $__env->startSection('content'); ?>
<?php
  $f = $filters ?? [];
  $activeCount = collect(['q', 'category', 'district', 'condition', 'handover', 'within', 'sort'])
      ->filter(fn ($k) => filled($f[$k] ?? null) && ! in_array($f[$k], ['recent'], true))->count();
  $chip = 'inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 font-label text-label-md transition-colors';
  $chipOn = 'bg-primary text-on-primary border-primary';
  $chipOff = 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container';
?>

<div class="shell py-5 sm:py-8 space-y-5">

  
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div class="space-y-1 min-w-0">
      <nav class="flex items-center gap-1 font-body text-bilingual-hint text-on-surface-variant" aria-label="<?php echo e(__t('ব্রেডক্রাম্ব')); ?>">
        <a href="<?php echo e(route('home')); ?>" class="hover:text-primary"><?php echo e(__t('হোম')); ?></a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface"><?php echo e(__t('উপহার খুঁজুন')); ?></span>
      </nav>
      <h1 class="font-headline text-headline-md sm:text-headline-lg text-on-surface font-bold tracking-tight"><?php echo e(__t('উপহার খুঁজুন')); ?></h1>
      <p class="font-body text-body-sm text-on-surface-variant">
        <?php echo e(\App\Support\Locale::number($listings->total())); ?><?php echo e(__t('টি যাচাইকৃত বিনামূল্যের উপহার')); ?>

        <?php if(! empty($f['q'])): ?> · <?php echo e(__t('এর ফলাফল')); ?> “<?php echo e($f['q']); ?>” <?php endif; ?>
      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="<?php echo e(route('map', array_filter(['q' => $f['q'] ?? null, 'category' => $f['category'] ?? null, 'district' => $f['district'] ?? null]))); ?>"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-lg hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px] text-primary">map</span> <?php echo e(__t('ম্যাপে দেখুন')); ?>

      </a>
      <a href="<?php echo e(route('listings.create')); ?>"
         class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2.5 font-label text-label-lg hover:bg-primary-hover">
        <span class="material-symbols-outlined text-[18px]">add_circle</span> <?php echo e(__t('উপহার দিন')); ?>

      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-[17rem_1fr] gap-5 items-start">

    
    <aside class="lg:sticky lg:top-20 space-y-3" x-data="{ open: false }">
      <?php echo $__env->make('partials.ads-slot', ['slot' => 'sidebar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

      
      <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'"
              class="lg:hidden w-full inline-flex items-center justify-between gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-3 shadow-sm">
        <span class="inline-flex items-center gap-2 font-label text-label-lg text-on-surface">
          <span class="material-symbols-outlined text-[18px] text-primary">tune</span> <?php echo e(__t("ফিল্টার")); ?>

          <?php if($activeCount > 0): ?>
            <span class="rounded-full bg-primary text-on-primary px-1.5 py-0.5 font-label text-[10px]"><?php echo e(\App\Support\Locale::number($activeCount)); ?></span>
          <?php endif; ?>
        </span>
        <span class="material-symbols-outlined text-on-surface-variant text-[20px]" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
      </button>

      <form method="GET" action="<?php echo e(route('listings.explore')); ?>" id="explore-filters"
            :class="open ? 'block' : 'hidden lg:block'"
            class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest shadow-sm overflow-hidden">

        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-outline-variant/60 bg-surface-container-low/60">
          <span class="inline-flex items-center gap-1.5 font-label text-label-lg text-on-surface">
            <span class="material-symbols-outlined text-[18px] text-primary">tune</span> <?php echo e(__t("ফিল্টার")); ?>

            <?php if($activeCount > 0): ?>
              <span class="rounded-full bg-primary text-on-primary px-1.5 py-0.5 font-label text-[10px]"><?php echo e(\App\Support\Locale::number($activeCount)); ?></span>
            <?php endif; ?>
          </span>
          <?php if($activeCount > 0): ?>
            <a href="<?php echo e(route('listings.explore')); ?>" class="font-label text-label-sm text-on-surface-variant hover:text-primary"><?php echo e(__t('সব মুছুন')); ?></a>
          <?php endif; ?>
        </div>

        <div class="p-4 space-y-4">
          
          <div class="space-y-1.5">
            <label for="q" class="block font-label text-label-md text-on-surface"><?php echo e(__t('কী খুঁজছেন?')); ?></label>
            <div class="relative">
              <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
              <input id="q" name="q" value="<?php echo e($f['q'] ?? ''); ?>" placeholder="<?php echo e(__t('কম্বল, বই, সাইকেল…')); ?>"
                     class="w-full rounded-lg border border-outline-variant bg-surface pl-8 pr-2.5 py-2 font-body text-body-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25">
            </div>
          </div>

          
          <div class="space-y-1.5">
            <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('বিভাগ')); ?></span>
            <div class="flex flex-wrap gap-1.5 max-h-44 overflow-y-auto pr-0.5">
              <a href="<?php echo e(route('listings.explore', array_filter(array_merge(request()->except(['category', 'page']), [])))); ?>"
                 class="<?php echo e($chip); ?> <?php echo e(empty($f['category']) ? $chipOn : $chipOff); ?>"><?php echo e(__t('সব')); ?></a>
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $on = ($f['category'] ?? null) === $category->slug; ?>
                <a href="<?php echo e(route('listings.explore', array_filter(array_merge(request()->except(['category', 'page']), ['category' => $category->slug])))); ?>"
                   class="<?php echo e($chip); ?> <?php echo e($on ? $chipOn : $chipOff); ?>">
                  <span class="material-symbols-outlined text-[15px]"><?php echo e($category->icon); ?></span>
                  <?php echo e(app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn); ?>

                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>

          
          <div class="space-y-1.5">
            <label for="district" class="block font-label text-label-md text-on-surface"><?php echo e(__t('এলাকা')); ?></label>
            <select id="district" name="district"
                    class="w-full rounded-lg border border-outline-variant bg-surface px-2.5 py-2 font-body text-body-sm focus:border-primary focus:outline-none">
              <option value=""><?php echo e(__t('সব জেলা')); ?></option>
              <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($district->id); ?>" <?php if((string) ($f['district'] ?? '') === (string) $district->id): echo 'selected'; endif; ?>>
                  <?php echo e(app()->getLocale() === 'en' && $district->name_en ? $district->name_en : $district->name_bn); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

          
          <div class="space-y-1.5">
            <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('অবস্থা')); ?></span>
            <div class="space-y-1">
              <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30 has-[:checked]:text-on-primary-fixed">
                <input type="radio" name="condition" value="" <?php if(empty($f['condition'])): echo 'checked'; endif; ?> class="w-3.5 h-3.5 accent-[var(--color-primary)]"> <?php echo e(__t('যেকোনো অবস্থা')); ?>

              </label>
              <?php $__currentLoopData = \App\Models\Listing::CONDITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30 has-[:checked]:text-on-primary-fixed">
                  <input type="radio" name="condition" value="<?php echo e($key); ?>" <?php if(($f['condition'] ?? '') === $key): echo 'checked'; endif; ?> class="w-3.5 h-3.5 accent-[var(--color-primary)]"> <?php echo e(__t($label)); ?>

                </label>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>

          
          <div class="space-y-1.5">
            <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('হস্তান্তর')); ?></span>
            <div class="space-y-1">
              <?php $__currentLoopData = collect(\App\Models\Listing::HANDOVER_OPTIONS)->take(5)->map(fn ($o) => $o['label']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30">
                  <input type="radio" name="handover" value="<?php echo e($key); ?>" <?php if(($f['handover'] ?? '') === $key): echo 'checked'; endif; ?> class="w-3.5 h-3.5 accent-[var(--color-primary)]"> <?php echo e(__t($label)); ?>

                </label>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 font-label text-label-sm text-on-surface cursor-pointer hover:bg-surface-container has-[:checked]:bg-primary-fixed/30">
                <input type="radio" name="handover" value="" <?php if(empty($f['handover'])): echo 'checked'; endif; ?> class="w-3.5 h-3.5 accent-[var(--color-primary)]"> <?php echo e(__t('যেকোনো উপায়')); ?>

              </label>
            </div>
          </div>

          <div x-data="hibaCoords()" x-init="fill($el)">
            <input type="hidden" name="lat" data-coord="lat">
            <input type="hidden" name="lng" data-coord="lng">
          </div>

          
          <?php if(setting_bool('geo.distance_enabled', true)): ?>
            <div class="space-y-1.5 rounded-xl border border-outline-variant/70 bg-surface-container-low/50 p-2.5">
              <span class="block font-label text-label-md text-on-surface inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-primary">near_me</span> <?php echo e(__t('আমার কাছের উপহার')); ?>

              </span>
              <?php if(session('geo_latlng.lat')): ?>
                <p class="font-body text-[11px] text-on-surface-variant"><?php echo e(__t('আপনার অবস্থান পাওয়া গেছে — দূরত্ব (কিমি) দেখানো হচ্ছে।')); ?></p>
              <?php else: ?>
                <p class="font-body text-[11px] text-on-surface-variant"><?php echo e(__t('উপরের “অনুমতি দিন” চাপলে প্রতিটি কার্ডে দূরত্ব দেখাবে।')); ?></p>
              <?php endif; ?>
              <div class="flex flex-wrap gap-1">
                <?php $__currentLoopData = array_filter(array_map('trim', explode(',', (string) setting('geo.distance_radius_options', '5,10,25,50')))); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $km): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <label class="cursor-pointer">
                    <input type="radio" name="within" value="<?php echo e((int) $km); ?>" class="peer sr-only"
                           <?php if((string) ($f['within'] ?? '') === (string) (int) $km): echo 'checked'; endif; ?>>
                    <span class="inline-flex rounded-full border border-outline-variant px-2.5 py-1 font-label text-label-sm peer-checked:bg-primary peer-checked:text-on-primary peer-checked:border-primary"><?php echo e((int) $km); ?> <?php echo e(__t('কিমি')); ?></span>
                  </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <label class="cursor-pointer">
                  <input type="radio" name="within" value="" class="peer sr-only" <?php if(empty($f['within'])): echo 'checked'; endif; ?>>
                  <span class="inline-flex rounded-full border border-outline-variant px-2.5 py-1 font-label text-label-sm peer-checked:bg-surface-container peer-checked:border-on-surface-variant"><?php echo e(__t('সব')); ?></span>
                </label>
              </div>
            </div>
          <?php endif; ?>

          <div class="flex gap-2 pt-1">
            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary text-on-primary px-3 py-2 font-label text-label-lg hover:bg-primary-hover">
              <span class="material-symbols-outlined text-[16px]">filter_alt</span> <?php echo e(__t('প্রয়োগ')); ?>

            </button>
            <a href="<?php echo e(route('listings.explore')); ?>" title="<?php echo e(__t('রিসেট')); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-3 py-2 text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[16px]">restart_alt</span>
            </a>
          </div>
        </div>
      </form>

      
      <div class="hidden lg:block rounded-2xl border border-outline-variant/60 bg-surface-container-low p-4 space-y-1.5">
        <p class="font-label text-label-lg text-on-surface inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[18px] text-primary">verified_user</span> <?php echo e(__t('নিরাপদ হস্তান্তর')); ?>

        </p>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('প্রতিটি উপহার যাচাইকৃত সেফ হাবে ৬-সংখ্যার PIN-এ হস্তান্তর হয় — কোনো টাকা লাগে না।')); ?></p>
        <a href="<?php echo e(route('pages.how')); ?>" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline"><?php echo e(__t('নিয়ম দেখুন →')); ?></a>
      </div>
    </aside>

    
    <section class="min-w-0 space-y-4">

      
      <div class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest px-3 py-2.5 space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <p class="font-body text-body-sm text-on-surface-variant">
            <strong class="text-on-surface tabular-nums"><?php echo e(\App\Support\Locale::number($listings->total())); ?></strong><?php echo e(__t('টি উপহার')); ?>

            <span class="hidden sm:inline"><?php echo e(__t('· পৃষ্ঠা')); ?> <?php echo e(\App\Support\Locale::number($listings->currentPage())); ?>/<?php echo e(\App\Support\Locale::number($listings->lastPage())); ?></span>
          </p>
          <div class="flex items-center gap-2">
            <span class="font-label text-label-sm text-on-surface-variant hidden sm:inline"><?php echo e(__t('সাজান')); ?></span>
            <form method="GET" action="<?php echo e(route('listings.explore')); ?>" id="explore-sort">
              <?php $__currentLoopData = request()->except(['sort', 'page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($v) && $v !== ''): ?><input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>"><?php endif; ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <select name="sort" onchange="this.form.submit()"
                      class="rounded-lg border border-outline-variant bg-surface px-2.5 py-1.5 font-label text-label-sm focus:border-primary focus:outline-none">
                <option value="recent" <?php if(($f['sort'] ?? 'recent') === 'recent'): echo 'selected'; endif; ?>><?php echo e(__t('সাম্প্রতিক')); ?></option>
                <option value="popular" <?php if(($f['sort'] ?? '') === 'popular'): echo 'selected'; endif; ?>><?php echo e(__t('জনপ্রিয়')); ?></option>
                <option value="thanks" <?php if(($f['sort'] ?? '') === 'thanks'): echo 'selected'; endif; ?>><?php echo e(__t('সবচেয়ে বেশি দোয়া')); ?></option>
                <option value="distance" <?php if(($f['sort'] ?? '') === 'distance'): echo 'selected'; endif; ?>><?php echo e(__t('আমার সবচেয়ে কাছে')); ?></option>
                <option value="nearby" <?php if(($f['sort'] ?? '') === 'nearby'): echo 'selected'; endif; ?>><?php echo e(__t('এলাকা অনুযায়ী')); ?></option>
              </select>
            </form>
          </div>
        </div>

        <?php if($activeCount > 0): ?>
          <div class="flex flex-wrap items-center gap-1.5">
            <?php if(! empty($f['q'])): ?>
              <a href="<?php echo e(route('listings.explore', array_filter(request()->except(['q', 'page'])))); ?>"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                “<?php echo e($f['q']); ?>” <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            <?php endif; ?>
            <?php if(! empty($f['category'])): ?>
              <a href="<?php echo e(route('listings.explore', array_filter(request()->except(['category', 'page'])))); ?>"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                <?php echo e(place($categories->firstWhere('slug', $f['category']), $f['category'])); ?>

                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            <?php endif; ?>
            <?php if(! empty($f['district'])): ?>
              <a href="<?php echo e(route('listings.explore', array_filter(request()->except(['district', 'page'])))); ?>"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                <?php echo e(place($districts->firstWhere('id', (int) $f['district']), __t('এলাকা'))); ?>

                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            <?php endif; ?>
            <?php if(! empty($f['condition'])): ?>
              <a href="<?php echo e(route('listings.explore', array_filter(request()->except(['condition', 'page'])))); ?>"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                <?php echo e(__t(\App\Models\Listing::CONDITIONS[$f['condition']] ?? $f['condition'])); ?>

                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            <?php endif; ?>
            <?php if(! empty($f['handover'])): ?>
              <a href="<?php echo e(route('listings.explore', array_filter(request()->except(['handover', 'page'])))); ?>"
                 class="inline-flex items-center gap-1 rounded-full bg-primary-fixed text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                <?php echo e(__t(\App\Models\Listing::HANDOVER_MODES[$f['handover']] ?? $f['handover'])); ?>

                <span class="material-symbols-outlined text-[14px]">close</span>
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <?php if($listings->isEmpty()): ?>
        <div class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest p-8 flex flex-col items-center text-center gap-2">
          <span class="material-symbols-outlined text-[44px] text-outline">search_off</span>
          <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('কোনো উপহার পাওয়া যায়নি')); ?></h2>
          <p class="font-body text-body-sm text-on-surface-variant max-w-md"><?php echo e(__t('ফিল্টার একটু শিথিল করে দেখুন — অথবা নিজেই একটি উপহার যোগ করে প্রতিবেশীর কাজে লাগুন।')); ?></p>
          <div class="flex flex-wrap justify-center gap-2 pt-1">
            <a href="<?php echo e(route('listings.explore')); ?>" class="inline-flex items-center gap-1.5 rounded-xl bg-surface-container px-4 py-2 font-label text-label-lg text-on-surface">
              <span class="material-symbols-outlined text-[18px]">restart_alt</span> <?php echo e(__t('ফিল্টার মুছুন')); ?>

            </a>
            <a href="<?php echo e(route('listings.create')); ?>" class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]">add_circle</span> <?php echo e(__t('উপহার দিন')); ?>

            </a>
          </div>
        </div>
      <?php else: ?>
        <?php $adEvery = max(0, (int) setting('ad.grid_every', 6)); ?>
        <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4 items-stretch">
          <?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginald684c727e1db1de662ef6b9113f3ace2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald684c727e1db1de662ef6b9113f3ace2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-card','data' => ['listing' => $listing]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $attributes = $__attributesOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $component = $__componentOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__componentOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>

            
            <?php if($adEvery > 0 && $loop->iteration % $adEvery === 0 && ! $loop->last): ?>
              <div class="col-span-2 sm:col-span-2 xl:col-span-3">
                <?php echo $__env->make('partials.ads-slot', ['slot' => 'infeed'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
              </div>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="pt-2"><?php echo e($listings->links()); ?></div>
      <?php endif; ?>
    </section>
  </div>
</div>

<?php if (! $__env->hasRenderedOnce('02ab1e42-a28d-41bb-99ae-f8a038875545')): $__env->markAsRenderedOnce('02ab1e42-a28d-41bb-99ae-f8a038875545'); ?>
<script>
  // লোকেশনের কোঅর্ডিনেট ফিল্টার ফর্মে বসিয়ে দিই (থাকলে)
  function hibaCoords() {
    return {
      fill(el) {
        const raw = sessionStorage.getItem('hiba_latlng') || localStorage.getItem('hiba_latlng');
        if (!raw) return;
        try {
          const p = JSON.parse(raw);
          el.querySelectorAll('[data-coord]').forEach(i => i.value = p[i.dataset.coord] || '');
        } catch (e) {}
      }
    }
  }
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/explore.blade.php ENDPATH**/ ?>