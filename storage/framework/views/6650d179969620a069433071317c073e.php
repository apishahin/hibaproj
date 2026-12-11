<?php $__env->startSection('content'); ?>
  <?php
    $sections = $homeSections ?? [];
    $layout = $homeLayout ?? 'classic';
  ?>

  <div class="space-y-12 py-8 lg:py-12" data-home-layout="<?php echo e($layout); ?>">
    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if ($__env->exists('public.home-sections.' . $section['key'])) echo $__env->make('public.home-sections.' . $section['key'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <?php if(empty($sections)): ?>
      <?php
        $legacy = collect(settings('home.sections') ?? [])
            ->filter(fn ($s) => ($s['visible'] ?? true) && isset($s['key']))
            ->sortBy('order')->pluck('key')->all();
        if ($legacy === []) {
            $legacy = ['hero', 'campaign', 'featured', 'hubs', 'how', 'impact', 'stories'];
        }
      ?>
      <?php $__currentLoopData = $legacy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php switch($key):
          case ('hero'): ?>      <?php echo $__env->make('public.home-sections.hero', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('campaign'): ?>  <?php echo $__env->make('public.home-sections.campaign', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('featured'): ?>  <?php echo $__env->make('public.home-sections.featured', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('hubs'): ?>      <?php echo $__env->make('public.home-sections.hubs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('how'): ?>       <?php echo $__env->make('public.home-sections.how', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('impact'): ?>    <?php echo $__env->make('public.home-sections.impact', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('stories'): ?>   <?php echo $__env->make('public.home-sections.stories', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('categories'): ?><?php echo $__env->make('public.home-sections.categories', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
          <?php case ('cta'): ?>       <?php echo $__env->make('public.home-sections.cta', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php break; ?>
        <?php endswitch; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home.blade.php ENDPATH**/ ?>