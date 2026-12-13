
<?php
  $route = request()->route()?->getName() ?? '';
  $onHome = $route === 'home';
  $onExplore = in_array($route, ['listings.explore', 'listings.show', 'listings.show.slug'], true);
  $onHandovers = in_array($route, ['handovers.index', 'handovers.show', 'saved.index', 'notifications.index'], true);
  $onMessages = in_array($route, ['messages.index', 'handovers.show'], true);
  $onMe = in_array($route, ['dashboard', 'settings.profile'], true);

  $cell = 'flex flex-col items-center justify-center gap-0.5 flex-1 h-full transition-colors';
  $idle = 'text-on-surface-variant';
  $active = 'text-primary font-semibold';
?>

<nav id="public-bottom-nav"
     class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest/95 backdrop-blur-xl border-t border-outline-variant shadow-[0_-2px_12px_rgba(0,0,0,0.05)]"
     style="padding-bottom: env(safe-area-inset-bottom)"
     aria-label="<?php echo e(__t('প্রধান মোবাইল নেভিগেশন')); ?>">
  <div class="relative flex items-center justify-between h-16 max-w-[520px] mx-auto px-1">

    <a href="<?php echo e(route('home')); ?>" data-prefetch class="<?php echo e($cell); ?> <?php echo e($onHome ? $active : $idle); ?>"
       <?php if($onHome): ?> aria-current="page" <?php endif; ?>>
      <span class="material-symbols-outlined text-[24px]">home</span>
      <span class="font-label text-label-sm"><?php echo e(__t('হোম')); ?></span>
    </a>

    <a href="<?php echo e(route('listings.explore')); ?>" data-prefetch class="<?php echo e($cell); ?> <?php echo e($onExplore ? $active : $idle); ?>"
       <?php if($onExplore): ?> aria-current="page" <?php endif; ?>>
      <span class="material-symbols-outlined text-[24px]">explore</span>
      <span class="font-label text-label-sm"><?php echo e(__t('খুঁজুন')); ?></span>
    </a>

    
    
    <div class="flex-[1.35] flex justify-center items-center min-w-0">
      <a href="<?php echo e(route('listings.create')); ?>"
         class="relative -top-4 inline-flex items-center gap-1 rounded-full bg-primary-container text-on-primary px-3 py-2 shadow-[0_6px_16px_rgba(13,114,92,0.3)] active:scale-95 transition-transform whitespace-nowrap max-w-full"
         aria-label="<?php echo e(__t('উপহার দিন')); ?>">
        <span class="material-symbols-outlined text-[20px]">add</span>
        
        <span class="font-label text-label-md pr-0.5"><?php echo e(__t('উপহার')); ?></span>
      </a>
    </div>

    <?php if(auth()->guard()->check()): ?>
      
      <button type="button" id="hiba-mobile-messages-btn" data-chat-toggle
              class="<?php echo e($cell); ?> <?php echo e($onMessages ? $active : $idle); ?> relative"
              data-messages-button data-unread-url="<?php echo e(route('messages.unread')); ?>"
              onclick="window.dispatchEvent(new CustomEvent('hiba-open-chat'))"
              aria-label="<?php echo e(__t('বার্তা')); ?>" aria-controls="hiba-chat-dock">
        <span class="relative inline-flex">
          <span class="material-symbols-outlined text-[24px]">forum</span>
          <span data-messages-count class="hidden absolute -top-1.5 -right-2 min-w-[16px] h-[16px] px-0.5 rounded-full bg-error text-on-error font-label text-[10px] leading-[16px] text-center"></span>
        </span>
        <span class="font-label text-label-sm"><?php echo e(__t('বার্তা')); ?></span>
      </button>

      <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e($cell); ?> <?php echo e($onMe ? $active : $idle); ?>"
         <?php if($onMe): ?> aria-current="page" <?php endif; ?>>
        <span class="material-symbols-outlined text-[24px]">person</span>
        <span class="font-label text-label-sm"><?php echo e(__t('আমি')); ?></span>
      </a>
    <?php else: ?>
      <a href="<?php echo e(route('stories.index')); ?>" class="<?php echo e($cell); ?> <?php echo e($route === 'stories.index' ? $active : $idle); ?>">
        <span class="material-symbols-outlined text-[24px]">volunteer_activism</span>
        <span class="font-label text-label-sm"><?php echo e(__t('গল্প')); ?></span>
      </a>

      <a href="<?php echo e(route('login')); ?>" class="<?php echo e($cell); ?> <?php echo e($route === 'login' ? $active : $idle); ?>"
         <?php if($route === 'login'): ?> aria-current="page" <?php endif; ?>>
        <span class="material-symbols-outlined text-[24px]">login</span>
        <span class="font-label text-label-sm"><?php echo e(__t('লগইন')); ?></span>
      </a>
    <?php endif; ?>
  </div>
</nav>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/public-bottom-nav.blade.php ENDPATH**/ ?>