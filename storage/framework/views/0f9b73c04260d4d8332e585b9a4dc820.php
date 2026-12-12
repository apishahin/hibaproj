<?php if($paginator->hasPages()): ?>
  <nav role="navigation" aria-label="<?php echo e(__t('পৃষ্ঠা নেভিগেশন')); ?>" class="flex flex-wrap items-center justify-between gap-3 pt-4">
    <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
      <?php echo e(__t('দেখানো হচ্ছে')); ?> <?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?><?php echo e(__t('মোট')); ?> <?php echo e($paginator->total()); ?> <?php echo e(__t('টি')); ?>

    </p>
    <div class="flex items-center gap-1.5">
      <?php if($paginator->onFirstPage()): ?>
        <span class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant text-on-surface-variant/50 font-label text-label-md cursor-not-allowed">
          <span class="material-symbols-outlined text-[18px]">chevron_left</span> <?php echo e(__t('পূর্ববর্তী')); ?>

        </span>
      <?php else: ?>
        <a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">chevron_left</span> <?php echo e(__t('পূর্ববর্তী')); ?>

        </a>
      <?php endif; ?>

      <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_string($element)): ?>
          <span class="px-3 py-2 font-label text-label-md text-on-surface-variant"><?php echo e($element); ?></span>
        <?php endif; ?>
        <?php if(is_array($element)): ?>
          <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($page == $paginator->currentPage()): ?>
              <span aria-current="page" class="px-3.5 py-2 rounded-lg bg-primary text-on-primary font-label text-label-md tabular-nums"><?php echo e($page); ?></span>
            <?php else: ?>
              <a href="<?php echo e($url); ?>" class="px-3.5 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label text-label-md tabular-nums"><?php echo e($page); ?></a>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      <?php if($paginator->hasMorePages()): ?>
        <a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label text-label-md">
          <?php echo e(__t('পরবর্তী')); ?> <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </a>
      <?php else: ?>
        <span class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant text-on-surface-variant/50 font-label text-label-md cursor-not-allowed">
          <?php echo e(__t('পরবর্তী')); ?> <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </span>
      <?php endif; ?>
    </div>
  </nav>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/vendor/pagination/hiba.blade.php ENDPATH**/ ?>