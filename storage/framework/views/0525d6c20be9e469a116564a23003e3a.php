    
    <?php if($stories->isNotEmpty()): ?>
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => 'কৃতজ্ঞতার দেয়াল','subtitle' => 'Gratitude wall','link' => route('stories.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'কৃতজ্ঞতার দেয়াল','subtitle' => 'Gratitude wall','link' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('stories.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
              <span class="material-symbols-outlined text-primary">format_quote</span>
              <p class="font-body text-body-sm text-on-surface-variant line-clamp-4"><?php echo e(\Illuminate\Support\Str::limit($story->body, 160)); ?></p>
              <p class="font-label text-label-md text-on-surface"><?php echo e($story->displayAuthor()); ?></p>
            </article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </section>
    <?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/home-sections/stories.blade.php ENDPATH**/ ?>