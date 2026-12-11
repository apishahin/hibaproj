<?php $__env->startSection('content'); ?>
  <?php
    $layout = $page->layout ?? 'page';
    $width = match ($page->theme['width'] ?? null) {
        'wide' => 'max-w-7xl',
        'narrow' => 'max-w-2xl',
        default => $layout === 'wide' ? 'max-w-7xl' : ($layout === 'landing' ? 'max-w-5xl' : 'max-w-4xl'),
    };
    $useBlocks = ! empty($page->blocks);
  ?>

  <?php if($page->heroUrl() && ! $useBlocks && ! ($page->theme['hide_hero'] ?? false)): ?>
    <div class="relative w-full h-56 sm:h-72 lg:h-80 overflow-hidden bg-surface-container">
      <img src="<?php echo e($page->heroUrl()); ?>" alt="<?php echo e($page->title_bn); ?>" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-t from-black/55 to-black/10"></div>
      <div class="<?php echo e($width); ?> mx-auto px-4 sm:px-6 lg:px-8 absolute inset-x-0 bottom-0 pb-6">
        <h1 class="font-headline text-headline-lg text-white drop-shadow"><?php echo e($page->title_bn); ?></h1>
        <?php if($page->title_en): ?>
          <p class="font-bilingual text-bilingual-hint text-white/85"><?php echo e($page->title_en); ?></p>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="<?php echo e($width); ?> mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14 space-y-6">
    <nav class="font-body text-body-sm text-on-surface-variant">
      <a href="<?php echo e(route('home')); ?>" class="hover:text-primary">হোম</a> <span>/</span> <span><?php echo e($page->title_bn); ?></span>
    </nav>

    <?php if (! ($page->heroUrl() || $useBlocks)): ?>
      <header class="space-y-2 border-b border-outline-variant pb-5 <?php echo e($layout === 'landing' ? 'text-center' : ''); ?>">
        <h1 class="font-headline text-headline-lg text-on-surface"><?php echo e($page->title_bn); ?></h1>
        <?php if($page->title_en): ?>
          <p class="font-bilingual text-bilingual-hint text-on-surface-variant"><?php echo e($page->title_en); ?></p>
        <?php endif; ?>
        <?php if($page->excerpt): ?>
          <p class="font-body text-body-md text-on-surface-variant <?php echo e($layout === 'landing' ? 'mx-auto max-w-2xl' : ''); ?>"><?php echo e($page->excerpt); ?></p>
        <?php endif; ?>
      </header>
    <?php endif; ?>

    <?php if($useBlocks): ?>
      <?php echo $__env->make('public.cms-blocks', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php else: ?>
      <article class="prose-hiba space-y-4 font-body text-body-md text-on-surface leading-relaxed <?php echo e($layout === 'landing' ? 'text-center' : ''); ?>">
        <?php echo $page->bodyHtml(); ?>

      </article>
    <?php endif; ?>

    <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-outline-variant">
      <p class="font-body text-body-sm text-on-surface-variant">
        <?php if($page->updated_at): ?> সর্বশেষ হালনাগাদ: <?php echo e($page->updated_at->isoFormat('D MMM YYYY')); ?> <?php endif; ?>
      </p>
      <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> হোমে ফিরুন
      </a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/cms-page.blade.php ENDPATH**/ ?>