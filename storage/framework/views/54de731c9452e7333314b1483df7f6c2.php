<?php
  use App\Support\CmsBlocks;
  $accent = $page->theme['accent'] ?? null;
  $style = $accent ? "--color-primary:{$accent} !important;--color-primary-hover:{$accent} !important;" : '';
?>
<?php if($style): ?>
  <style>.cms-page{ <?php echo e($style); ?> }</style>
<?php endif; ?>

<div class="space-y-10 cms-page">
  <?php $__currentLoopData = $page->blocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php switch($block['type']):

      case ('hero'): ?>
        <?php ($img = CmsBlocks::imageUrl($block['image'] ?? $page->hero_path)); ?>
        <section class="relative overflow-hidden rounded-2xl border border-outline-variant
                        <?php echo e($img ? 'text-white' : 'bg-primary text-on-primary'); ?>">
          <?php if($img): ?>
            <img src="<?php echo e($img); ?>" alt="<?php echo e($block['title'] ?? ''); ?>" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-black/10"></div>
          <?php endif; ?>
          <div class="relative px-6 py-12 lg:px-12 lg:py-16 max-w-3xl <?php echo e(($page->theme['hero_align'] ?? 'left') === 'center' ? 'mx-auto text-center' : ''); ?>">
            <?php if($block['title'] ?? null): ?>
              <h1 class="font-display text-display-lg leading-tight"><?php echo e($block['title']); ?></h1>
            <?php endif; ?>
            <?php if($block['subtitle'] ?? null): ?>
              <p class="mt-3 font-body text-body-lg opacity-90"><?php echo e($block['subtitle']); ?></p>
            <?php endif; ?>
            <?php if(($block['button_label'] ?? null) && ($block['button_url'] ?? null)): ?>
              <a href="<?php echo e($block['button_url']); ?>" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-surface-container-lowest text-primary px-5 py-3 font-label text-label-lg">
                <?php echo e($block['button_label']); ?> <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
              </a>
            <?php endif; ?>
          </div>
        </section>
        <?php break; ?>

      <?php case ('rich_text'): ?>
        <section class="prose-hiba max-w-none space-y-3">
          <?php if($block['heading'] ?? null): ?>
            <h2 class="font-headline text-title-lg text-on-surface"><?php echo e($block['heading']); ?></h2>
          <?php endif; ?>
          <div class="font-body text-body-lg text-on-surface leading-relaxed"><?php echo $block['body'] ?? ''; ?></div>
        </section>
        <?php break; ?>

      <?php case ('image'): ?>
        <?php ($img = CmsBlocks::imageUrl($block['image'] ?? null)); ?>
        <?php if($img): ?>
          <figure class="space-y-2">
            <img src="<?php echo e($img); ?>" alt="<?php echo e($block['caption'] ?? ''); ?>" class="w-full rounded-xl border border-outline-variant object-cover max-h-[520px]" loading="lazy">
            <?php if($block['caption'] ?? null): ?>
              <figcaption class="font-body text-body-sm text-on-surface-variant text-center"><?php echo e($block['caption']); ?></figcaption>
            <?php endif; ?>
          </figure>
        <?php endif; ?>
        <?php break; ?>

      <?php case ('gallery'): ?>
        <?php ($images = array_filter(array_map('trim', explode(',', (string) ($block['images'] ?? ''))))); ?>
        <?php if($images): ?>
          <section class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <img src="<?php echo e(CmsBlocks::imageUrl($path)); ?>" alt="" class="w-full h-40 object-cover rounded-xl border border-outline-variant" loading="lazy">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </section>
        <?php endif; ?>
        <?php break; ?>

      <?php case ('cards'): ?>
        <?php ($items = CmsBlocks::lines($block['items'] ?? '', 3)); ?>
        <section class="space-y-4">
          <?php if($block['heading'] ?? null): ?>
            <h2 class="font-headline text-title-lg text-on-surface"><?php echo e($block['heading']); ?></h2>
          <?php endif; ?>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-2">
                <span class="material-symbols-outlined text-primary text-[28px]"><?php echo e($icon ?: 'star'); ?></span>
                <h3 class="font-label text-label-lg text-on-surface"><?php echo e($title); ?></h3>
                <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($text); ?></p>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </section>
        <?php break; ?>

      <?php case ('steps'): ?>
        <?php ($items = CmsBlocks::lines($block['items'] ?? '', 2)); ?>
        <section class="space-y-4">
          <?php if($block['heading'] ?? null): ?>
            <h2 class="font-headline text-title-lg text-on-surface"><?php echo e($block['heading']); ?></h2>
          <?php endif; ?>
          <ol class="space-y-3">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => [$title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li class="flex gap-3 rounded-xl border border-outline-variant bg-surface-container-lowest p-4">
                <span class="w-8 h-8 shrink-0 rounded-full bg-primary text-on-primary flex items-center justify-center font-label"><?php echo e($n + 1); ?></span>
                <div>
                  <p class="font-label text-label-lg text-on-surface"><?php echo e($title); ?></p>
                  <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($text); ?></p>
                </div>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ol>
        </section>
        <?php break; ?>

      <?php case ('faq'): ?>
        <?php ($items = CmsBlocks::lines($block['items'] ?? '', 2)); ?>
        <section class="space-y-3">
          <?php if($block['heading'] ?? null): ?>
            <h2 class="font-headline text-title-lg text-on-surface"><?php echo e($block['heading']); ?></h2>
          <?php endif; ?>
          <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$q, $a]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <details class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4">
              <summary class="font-label text-label-lg text-on-surface cursor-pointer"><?php echo e($q); ?></summary>
              <p class="mt-2 font-body text-body-md text-on-surface-variant"><?php echo e($a); ?></p>
            </details>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
        <?php break; ?>

      <?php case ('cta'): ?>
        <section class="rounded-2xl bg-primary text-on-primary p-8 text-center space-y-3">
          <h2 class="font-headline text-title-lg"><?php echo e($block['title'] ?? ''); ?></h2>
          <?php if($block['body'] ?? null): ?><p class="font-body text-body-md opacity-90"><?php echo e($block['body']); ?></p><?php endif; ?>
          <?php if(($block['button_label'] ?? null) && ($block['button_url'] ?? null)): ?>
            <a href="<?php echo e($block['button_url']); ?>" class="inline-flex items-center gap-2 rounded-xl bg-surface-container-lowest text-primary px-5 py-3 font-label text-label-lg">
              <?php echo e($block['button_label']); ?>

            </a>
          <?php endif; ?>
        </section>
        <?php break; ?>

      <?php case ('recent_gifts'): ?>
        <?php ($gifts = \App\Models\Listing::approved()->latest()->limit(min(8, max(1, (int) ($block['limit'] ?: 4))))->get()); ?>
        <section class="space-y-4">
          <h2 class="font-headline text-title-lg text-on-surface"><?php echo e($block['heading'] ?: 'সাম্প্রতিক উপহার'); ?></h2>
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <?php $__currentLoopData = $gifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gift): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <a href="<?php echo e(route('listings.show', $gift)); ?>" class="rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden hover:border-primary">
                <?php if (isset($component)) { $__componentOriginal729355f646ded5ada96a87427493f8e6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal729355f646ded5ada96a87427493f8e6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-media','data' => ['listing' => $gift,'class' => 'w-full h-32']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($gift),'class' => 'w-full h-32']); ?>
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
                <div class="p-3">
                  <p class="font-label text-label-md text-on-surface line-clamp-1"><?php echo e($gift->title); ?></p>
                  <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($gift->district->name_bn ?? ''); ?></p>
                </div>
              </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </section>
        <?php break; ?>

      <?php case ('stats'): ?>
        <?php ($s = \App\Support\HomeLayouts::stats()); ?>
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          <?php $__currentLoopData = [['handovers', 'handshake', 'হস্তান্তর'], ['gifts', 'card_giftcard', 'উপহার'], ['members', 'group', 'সদস্য'], ['hubs', 'hub', 'সেফ হাব']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$k, $i, $l]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4 text-center">
              <span class="material-symbols-outlined text-primary"><?php echo e($i); ?></span>
              <p class="font-display text-display-sm text-on-surface"><?php echo e(\App\Support\Locale::number(number_format($s[$k] ?? 0))); ?>+</p>
              <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($l); ?></p>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
        <?php break; ?>

      <?php case ('contact'): ?>
        <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-6 space-y-3">
          <p class="font-body text-body-md text-on-surface"><?php echo e($block['body'] ?? ''); ?></p>
          <div class="flex flex-wrap gap-4 font-label text-label-md">
            <a class="text-primary inline-flex items-center gap-1" href="tel:<?php echo e(settings('site.support_phone')); ?>">
              <span class="material-symbols-outlined text-[18px]">call</span><?php echo e(settings('site.support_phone')); ?>

            </a>
            <a class="text-primary inline-flex items-center gap-1" href="mailto:<?php echo e(settings('site.support_email')); ?>">
              <span class="material-symbols-outlined text-[18px]">mail</span><?php echo e(settings('site.support_email')); ?>

            </a>
          </div>
        </section>
        <?php break; ?>

    <?php endswitch; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/cms-blocks.blade.php ENDPATH**/ ?>