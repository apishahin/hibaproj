<?php
  /** ব্লক এডিটর — প্রতিটি ব্লক একটি <fieldset>, ইনডেক্স দিয়ে নাম দেওয়া (blocks[0][field]) */
  $blocks = $page->blocks ?: \App\Support\CmsBlocks::fromBody((string) $page->body_bn, $page->hero_path);
?>
<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
  <div class="flex flex-wrap items-center justify-between gap-2">
    <div>
      <h2 class="font-headline text-title-md text-on-surface">পেজ বিল্ডার</h2>
      <p class="font-body text-body-sm text-on-surface-variant">ব্লক যোগ করুন, ↑↓ দিয়ে সাজান, চাইলে মুছে ফেলুন — সবই কোড ছাড়া।</p>
    </div>
    <div class="flex flex-wrap gap-2" x-data>
      <?php $__currentLoopData = \App\Support\CmsBlocks::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <form method="POST" action="<?php echo e(route('admin.cms.pages.blocks.add', $page->exists ? $page : 'new')); ?>">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="block_type" value="<?php echo e($type); ?>">
          <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-2.5 py-1.5 font-label text-label-sm text-on-surface hover:border-primary hover:bg-surface-container">
            <span class="material-symbols-outlined text-[16px]"><?php echo e($meta['icon']); ?></span> <?php echo e($meta['label']); ?>

          </button>
        </form>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>

  <?php if(empty($blocks)): ?>
    <p class="font-body text-body-sm text-on-surface-variant">এখনো কোনো ব্লক নেই — উপরের বাটন থেকে যোগ করুন।</p>
  <?php endif; ?>

  <div class="space-y-3">
    <?php $__currentLoopData = $blocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php ($meta = \App\Support\CmsBlocks::TYPES[$block['type']] ?? null); ?>
      <fieldset class="rounded-xl border border-outline-variant p-4 space-y-3">
        <legend class="px-1 font-label text-label-md text-primary inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]"><?php echo e($meta['icon'] ?? 'widgets'); ?></span>
          <?php echo e($i + 1); ?>. <?php echo e($meta['label'] ?? $block['type']); ?>

        </legend>
        <input type="hidden" name="blocks[<?php echo e($i); ?>][type]" value="<?php echo e($block['type']); ?>">
        <?php $__currentLoopData = $meta['fields'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php ($value = $block[$field] ?? ''); ?>
          <div class="space-y-1">
            <label class="block font-label text-label-sm text-on-surface"><?php echo e($f['label']); ?></label>
            <?php if($f['type'] === 'textarea'): ?>
              <textarea name="blocks[<?php echo e($i); ?>][<?php echo e($field); ?>]" rows="3"
                        class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm"><?php echo e($value); ?></textarea>
            <?php else: ?>
              <input name="blocks[<?php echo e($i); ?>][<?php echo e($field); ?>]" type="<?php echo e($f['type'] === 'number' ? 'number' : 'text'); ?>" value="<?php echo e($value); ?>"
                     class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            <?php endif; ?>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="flex flex-wrap gap-2 pt-1">
          <button type="submit" form="blocks-form" name="move" value="<?php echo e($i); ?>:up" class="inline-flex items-center gap-1 rounded-lg bg-surface-container px-3 py-1.5 font-label text-label-sm">
            <span class="material-symbols-outlined text-[14px]">arrow_upward</span> উপরে
          </button>
          <button type="submit" form="blocks-form" name="move" value="<?php echo e($i); ?>:down" class="inline-flex items-center gap-1 rounded-lg bg-surface-container px-3 py-1.5 font-label text-label-sm">
            <span class="material-symbols-outlined text-[14px]">arrow_downward</span> নিচে
          </button>
          <button type="submit" form="blocks-form" name="remove" value="<?php echo e($i); ?>"
                  onclick="return confirm('এই ব্লকটি মুছে ফেলবেন?')"
                  class="inline-flex items-center gap-1 rounded-lg bg-error-container text-on-error-container px-3 py-1.5 font-label text-label-sm">
            <span class="material-symbols-outlined text-[14px]">delete</span> মুছুন
          </button>
        </div>
      </fieldset>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <?php if(! empty($blocks)): ?>
    <p class="font-body text-body-sm text-on-surface-variant">— পরিবর্তন শেষে নিচের <strong>সংরক্ষণ</strong> বাটনে চাপুন।</p>
  <?php endif; ?>
</section>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/cms-blocks-editor.blade.php ENDPATH**/ ?>