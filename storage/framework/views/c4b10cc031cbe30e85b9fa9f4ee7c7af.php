<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['listing', 'compact' => false, 'wide' => false]));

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

foreach (array_filter((['listing', 'compact' => false, 'wide' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
  $donor = $listing->donor;
  $given = $donor?->giftsGivenCount() ?? 0;
  $badge = $donor?->donorBadge();
  $thanks = (int) ($listing->thanks_count ?: $listing->thanks()->count());
  $donorThanks = $donor?->thanksReceivedCount() ?? 0;
  /** @var float|null $distanceKm */ $distanceKm = $listing->distance_km ?? null;
  $saved = auth()->check() && auth()->user()->savedListings()->whereKey($listing->id)->exists();
  $requested = \App\Support\GiftRequestState::pending($listing, auth()->user());
  $lang = app()->getLocale();
  $catName = $lang === 'en' && ($listing->category->name_en ?? null) ? $listing->category->name_en : ($listing->category->name_bn ?? '');
  $distName = $lang === 'en' && ($listing->district->name_en ?? null) ? $listing->district->name_en : ($listing->district->name_bn ?? '');
  $isNew = $listing->created_at && $listing->created_at->diffInDays() < 3;

  // v25.4 — হোমপেজে কোন কোন অংশ দেখাবে (অ্যাডমিন ঠিক করেন)। অন্য পাতায় আগের মতোই সব।
  // শুধু হোমপেজে প্রযোজ্য — explore/হাব/সেভ করা পাতা সবসময় সব দেখাবে
  $cfg = (($compact ?? false) || ! request()->routeIs('home')) ? [] : \App\Support\HomeLayouts::cardFlags();
  $show = fn (string $part) => $cfg === [] ? true : ! empty($cfg[$part]);
?>


<article <?php echo e($attributes->merge(['class' => 'group flex flex-col h-full rounded-2xl border border-outline-variant/70 bg-surface-container-lowest overflow-hidden shadow-[0_1px_2px_rgba(17,28,45,0.04)] hover:shadow-[0_8px_24px_-12px_rgba(17,28,45,0.25)] hover:border-primary/40 transition-all'])); ?>>

  
  <a href="<?php echo e(route('listings.show', $listing)); ?>" class="relative block gift-media shrink-0">
    <?php if (isset($component)) { $__componentOriginal729355f646ded5ada96a87427493f8e6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal729355f646ded5ada96a87427493f8e6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-media','data' => ['listing' => $listing,'class' => 'w-full h-full','hint' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing),'class' => 'w-full h-full','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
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
    <?php if($show('card_price_badge')): ?>
      <span class="absolute top-2 left-2 rounded-full bg-surface-container-lowest/95 backdrop-blur px-2 py-0.5 font-label text-label-sm text-primary shadow-sm">
        <?php echo e($listing->is_free ?? true ? __t('১০০% ফ্রি') : __t('ফ্রি')); ?>

      </span>
    <?php endif; ?>
    <?php if($isNew && $show('card_new_badge')): ?>
      <span class="absolute top-2 right-2 rounded-full bg-tertiary text-on-tertiary px-2 py-0.5 font-label text-label-sm"><?php echo e(__t('নতুন')); ?></span>
    <?php endif; ?>
    
    <?php if($show('card_distance')): ?>
    
    <?php $dText = $distanceKm !== null ? \App\Support\Locale::number($distanceKm) . ' ' . __t('কিমি') : ''; ?>
    <span class="distance-badge absolute bottom-2 right-2 <?php echo e($distanceKm === null ? 'hidden' : 'inline-flex'); ?> items-center gap-1 rounded-full bg-surface-container-lowest/95 text-on-surface backdrop-blur px-2 py-0.5 font-label text-label-sm shadow-sm"
          <?php if($distanceKm === null && $listing->lat && $listing->lng): ?> data-distance-lat="<?php echo e($listing->lat); ?>" data-distance-lng="<?php echo e($listing->lng); ?>" <?php endif; ?>
          data-km-label="<?php echo e(__t('কিমি')); ?>" 
          title="<?php echo e(__t('আপনার অবস্থান থেকে আনুমানিক দূরত্ব')); ?>">
      <span data-distance-value><?php echo e($dText); ?></span>
    </span>
    <?php endif; ?>
    <?php if($thanks > 0 && $show('card_thanks')): ?>
      <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-full bg-inverse-surface/70 text-white backdrop-blur px-2 py-0.5 font-label text-label-sm">
        <span class="material-symbols-outlined text-[13px]">volunteer_activism</span>
        <span data-thanks-count="<?php echo e($listing->slug); ?>"><?php echo e(\App\Support\Locale::number($thanks)); ?></span>
      </span>
    <?php endif; ?>
  </a>

  
  <div class="flex flex-col flex-1 gap-2 p-3">
    <div class="space-y-0.5">
      <?php if($show('card_title')): ?>
        <a href="<?php echo e(route('listings.show', $listing)); ?>"
           class="block font-label text-label-lg text-on-surface leading-snug line-clamp-2 hover:text-primary"><?php echo e(content_t($listing->title)); ?></a>
      <?php endif; ?>
      <?php if($show('card_location')): ?>
      <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1 min-w-0">
        <span class="material-symbols-outlined text-[14px] shrink-0">location_on</span>
        <span class="truncate"><?php echo e($distName); ?></span>
        <?php if($listing->upazila): ?>
          <span class="text-on-surface-variant/40 shrink-0">·</span>
          <span class="truncate"><?php echo e(place($listing->upazila)); ?></span>
        <?php endif; ?>
      </p>
      <?php endif; ?>
    </div>

    
    <?php if($donor && $show('card_donor')): ?>
      <a href="<?php echo e(route('donors.show', $donor)); ?>"
         class="group/donor flex items-center gap-2 rounded-xl bg-surface-container-low/80 px-2 py-1.5 min-w-0 hover:bg-surface-container transition-colors"
         title="<?php echo e(content_t($donor->name ?? '', __t('দাতা'))); ?><?php echo e(__t(' — প্রোফাইল ও সব দান')); ?>">
        <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $donor,'size' => '6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($donor),'size' => '6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
        <div class="min-w-0 flex-1">
          <p class="font-label text-label-sm text-on-surface truncate leading-tight group-hover/donor:text-primary"><?php echo e(content_t($donor->name ?? '', __t('হীবা সদস্য'))); ?></p>
          <p class="font-body text-[11px] text-on-surface-variant truncate leading-tight">
            <?php if($badge): ?><span class="text-secondary"><?php echo e($badge); ?></span> · <?php endif; ?><?php echo e(\App\Support\Locale::number($given)); ?><?php echo e(__t('টি দান')); ?>

            <?php if($donorThanks > 0): ?>
              · <span class="text-tertiary"><?php echo e(\App\Support\Locale::number($donorThanks)); ?> <?php echo e(__t('দোয়া')); ?></span>
            <?php endif; ?>
          </p>
        </div>
        <?php if($donor->is_verified ?? false): ?>
          <span class="material-symbols-outlined text-primary text-[16px] shrink-0" title="<?php echo e(__t('যাচাইকৃত')); ?>">verified</span>
        <?php endif; ?>
        <span class="material-symbols-outlined text-on-surface-variant/60 text-[15px] shrink-0 group-hover/donor:text-primary">chevron_right</span>
      </a>
    <?php endif; ?>

    
    <?php if($show('card_actions')): ?>
    <div class="mt-auto flex items-stretch gap-1.5 min-w-0">
      <?php if($listing->status === 'approved'): ?>
        <?php if(auth()->guard()->check()): ?>
          <?php if($requested): ?>
            <a href="<?php echo e(route('handovers.index')); ?>"
               class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-secondary-fixed text-on-secondary-fixed px-2 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[15px] shrink-0">check</span><span class="truncate"><?php echo e(__t('অনুরোধ পাঠানো')); ?></span>
            </a>
          <?php else: ?>
            <form method="POST" action="<?php echo e(route('gifts.request', $listing)); ?>" class="contents js-request"
                  data-listing-id="<?php echo e($listing->slug); ?>" data-title="<?php echo e(rawurlencode(content_t($listing->title))); ?>"
                  data-giver="<?php echo e(rawurlencode(content_t($donor->name ?? '', __t('প্রতিবেশী')))); ?>" data-area="<?php echo e(rawurlencode($distName)); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" data-request-btn="<?php echo e($listing->slug); ?>"
                      class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover transition-colors">
                <span class="material-symbols-outlined text-[15px] shrink-0">pan_tool_alt</span><span class="truncate"><?php echo e(__t('অনুরোধ')); ?></span>
              </button>
            </form>
          <?php endif; ?>
        <?php else: ?>
          <a href="<?php echo e(route('login')); ?>"
             class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-primary text-on-primary px-2 py-2 font-label text-label-md hover:bg-primary-hover">
            <span class="material-symbols-outlined text-[15px] shrink-0">pan_tool_alt</span><span class="truncate"><?php echo e(__t('অনুরোধ')); ?></span>
          </a>
        <?php endif; ?>
      <?php else: ?>
        <a href="<?php echo e(route('listings.show', $listing)); ?>"
           class="grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap bg-surface-container text-on-surface-variant px-2 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[15px] shrink-0">visibility</span><span class="truncate"><?php echo e(__t('দেখুন')); ?></span>
        </a>
      <?php endif; ?>

      <?php if(auth()->guard()->check()): ?>
        <form method="POST" action="<?php echo e(route('thanks.toggle', $listing)); ?>" class="contents js-thanks"
              data-listing-id="<?php echo e($listing->slug); ?>">
          <?php echo csrf_field(); ?>
          <button type="submit" data-thanks-btn title="<?php echo e(__t('দোয়া পাঠান')); ?>"
                  class="shrink-0 inline-flex items-center justify-center gap-1 rounded-lg border w-9 sm:w-auto px-0 sm:px-2 py-2 font-label text-label-md transition-colors
                         <?php echo e($listing->thankedBy(auth()->user()) ? 'bg-secondary-fixed border-secondary text-on-secondary-fixed' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container'); ?>">
            <span class="material-symbols-outlined text-[15px]">volunteer_activism</span>
            <span data-thanks-label class="hidden lg:inline"><?php echo e($listing->thankedBy(auth()->user()) ? __t('দোয়া হয়েছে') : __t('দোয়া')); ?></span>
          </button>
        </form>
      <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" title="<?php echo e(__t('দোয়া পাঠান')); ?>"
           class="shrink-0 inline-flex items-center justify-center rounded-lg border border-outline-variant w-9 sm:w-auto px-0 sm:px-2 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
          <span class="material-symbols-outlined text-[15px]">volunteer_activism</span>
        </a>
      <?php endif; ?>

      <?php if(auth()->guard()->check()): ?>
        <form method="POST" action="<?php echo e(route('saved.toggle', $listing)); ?>" class="contents js-save" data-listing-id="<?php echo e($listing->slug); ?>">
          <?php echo csrf_field(); ?>
          <button type="submit" data-save-btn data-saved="<?php echo e($saved ? '1' : '0'); ?>" title="<?php echo e($saved ? __t('সংরক্ষিত') : __t('পরে দেখব')); ?>"
                  class="shrink-0 inline-flex items-center justify-center rounded-lg border w-9 sm:w-auto px-0 sm:px-2 py-2 transition-colors
                         <?php echo e($saved ? 'border-primary text-primary bg-primary-fixed/40' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container'); ?>">
            <span class="material-symbols-outlined text-[15px]" data-save-icon><?php echo e($saved ? 'bookmark_added' : 'bookmark_border'); ?></span>
            <span data-save-label class="hidden"><?php echo e($saved ? __t('সংরক্ষিত') : __t('পরে দেখব')); ?></span>
          </button>
        </form>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</article>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/gift-card.blade.php ENDPATH**/ ?>