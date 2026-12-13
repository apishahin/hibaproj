<header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm" data-component-id="public-header">
  <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">
    <div class="flex items-center gap-1.5 sm:gap-3 min-w-0">
      <button type="button" id="mobile-menu-open" aria-label="<?php echo e(__t('নেভিগেশন মেনু খুলুন')); ?>" aria-expanded="false" aria-controls="mobile-drawer" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 sm:gap-2.5 min-w-0">
        <?php if(\App\Support\Theme::logoSvg()): ?>
          <img src="<?php echo e(\App\Support\Theme::logoSvg()); ?>" alt="<?php echo e(\App\Support\Locale::text(settings('site.name'), 'হীবা')); ?>" class="w-9 h-9 rounded-xl object-contain bg-white border border-outline-variant p-0.5 shadow-sm">
        <?php else: ?>
          <div class="w-9 h-9 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;"><?php echo e(settings('site.logo_icon') ?: 'volunteer_activism'); ?></span>
          </div>
        <?php endif; ?>
        <div class="hidden sm:flex flex-col min-w-0">
          <span class="font-headline text-title-md text-on-surface leading-none"><?php echo e(\App\Support\Locale::text(settings('site.name'), 'হীবা')); ?></span>
          <span class="hidden sm:block font-bilingual text-bilingual-hint text-on-surface-variant truncate max-w-[9rem] sm:max-w-none"><?php echo e(\App\Support\Locale::text(settings('site.tagline_en'), 'Hiba • প্রতিবেশী সহযোগিতা')); ?></span>
        </div>
      </a>
    </div>

    <nav aria-label="<?php echo e(__t('প্রধান নেভিগেশন')); ?>" class="hidden lg:flex items-center gap-6">
      <?php
        $navLinks = collect(settings('nav.links') ?? [])
            ->filter(fn ($l) => ($l['visible'] ?? true) && Route::has($l['route'] ?? ''))
            ->values();
        if ($navLinks->isEmpty()) {
            $navLinks = collect([
                ['route' => 'home', 'label' => __t(__t('হোম'))],
                ['route' => 'listings.explore', 'label' => __t(__t('উপহার খুঁজুন'))],
                ['route' => 'wishes.index', 'label' => __t(__t('উইশলিস্ট'))],
                ['route' => 'hubs.index', 'label' => __t(__t('সেফ হাব'))],
                ['route' => 'pages.how', 'label' => __t(__t('কিভাবে কাজ করে'))],
            ]);
        }
        $menuPages = \App\Models\CmsPage::inMenu();
      ?>
      <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ([$r, $label] = [$link['route'], $link['label']]); ?>
        <?php if(Route::has($r)): ?>
          <a href="<?php echo e(route($r)); ?>" data-prefetch <?php if($active === $r): ?> aria-current="page" <?php endif; ?>
             class="font-label text-label-lg py-1 border-b-2 <?php echo e($active === $r ? 'text-primary border-primary' : 'text-on-surface-variant border-transparent hover:text-primary'); ?>"><?php echo e(__t($label)); ?></a>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php $__currentLoopData = $menuPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuPage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('cms.show', $menuPage->slug)); ?>"
           class="font-label text-label-lg py-1 border-b-2 <?php echo e(request()->is('p/'.$menuPage->slug) ? 'text-primary border-primary' : 'text-on-surface-variant border-transparent hover:text-primary'); ?>"><?php echo e(__t($menuPage->menuLabel())); ?></a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <div class="flex items-center gap-1 sm:gap-2 shrink-0">
      <?php if(auth()->guard()->check()): ?>
        
        
        <span class="hidden lg:inline-flex"><?php echo $__env->make('partials.header-messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
      <?php endif; ?>
      
      <span class="hidden lg:inline-flex"><?php echo $__env->make('partials.locale-switcher', ['context' => 'public'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
      
      <?php if (! (request()->routeIs('home'))): ?>
        <a href="<?php echo e(route('listings.explore')); ?>" id="hiba-loc-btn"
           class="hidden md:inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container"
           title="<?php echo e(__t('আপনার এলাকা')); ?>">
          <span class="material-symbols-outlined text-[18px]">my_location</span>
          <span data-geo-label><?php echo e(\App\Support\Locale::text(session('geo.district'), __t('আমার এলাকা'))); ?></span>
        </a>
      <?php endif; ?>
      <?php if(auth()->guard()->check()): ?>
        
        
        <span class="hidden lg:inline-flex"><?php echo $__env->make('partials.user-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
      <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-3.5 sm:px-4 py-2 font-label text-label-md sm:text-label-lg transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
          
          <span><?php echo e(__t('লগইন')); ?></span>
        </a>
      <?php endif; ?>
      <a href="<?php echo e(route('listings.create')); ?>" class="inline-flex items-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-3 sm:px-4 py-2 font-label text-label-md sm:text-label-lg shadow-sm transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined text-[20px]">add_circle</span><span class="hidden sm:inline"><?php echo e(__t('উপহার দিন')); ?></span>
      </a>
    </div>
  </div>
</header>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/public-header.blade.php ENDPATH**/ ?>