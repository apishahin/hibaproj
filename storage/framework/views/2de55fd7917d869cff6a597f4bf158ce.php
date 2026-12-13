<?php $__env->startSection('content'); ?>
  <div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="font-headline text-headline-md text-on-surface font-bold"><?php echo e(__t('সেফ হাব ব্যবস্থাপনা')); ?></h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          <?php echo e(\App\Support\Locale::number($hubs->count())); ?><?php echo e(__t('টি হাব · চালু')); ?> <?php echo e(\App\Support\Locale::number($hubs->where('is_active', true)->count())); ?><?php echo e(__t('টি। হাবের ছবি, খোলার সময়, সুবিধা ও মধ্যস্থতাকারী এখান থেকেই ঠিক করুন।')); ?>

        </p>
      </div>
      <a href="<?php echo e(route('admin.hubs.create')); ?>"
         class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">add_location_alt</span> <?php echo e(__t('নতুন হাব যোগ করুন')); ?>

      </a>
    </div>

    <?php if($hubs->isEmpty()): ?>
      <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'location_off','title' => ''.e(__t('কোনো হাব নেই')).'','body' => 'একটি হাব যোগ করে সদস্যদের হস্তান্তরের নিরাপদ জায়গা ঠিক করে দিন।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'location_off','title' => ''.e(__t('কোনো হাব নেই')).'','body' => 'একটি হাব যোগ করে সদস্যদের হস্তান্তরের নিরাপদ জায়গা ঠিক করে দিন।']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
    <?php else: ?>
      <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <?php $__currentLoopData = $hubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden flex flex-col">
            <div class="h-28 bg-surface-container relative">
              <?php if($hub->coverUrl()): ?>
                <img src="<?php echo e($hub->coverUrl()); ?>" alt="" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center">
                  <span class="material-symbols-outlined text-primary/60" style="font-size:40px;">location_on</span>
                </div>
              <?php endif; ?>
              <span class="absolute top-2 right-2">
                <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $hub->is_active ? 'success' : 'neutral','icon' => $hub->is_active ? 'check_circle' : 'pause_circle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->is_active ? 'success' : 'neutral'),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hub->is_active ? 'check_circle' : 'pause_circle')]); ?>
                  <?php echo e($hub->is_active ? __t('চালু') : __t('বন্ধ')); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
              </span>
            </div>

            <div class="p-4 space-y-2 flex-1 flex flex-col">
              <div>
                <h2 class="font-headline text-title-sm text-on-surface font-bold"><?php echo e(place($hub)); ?></h2>
                <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(place($hub->district, '—')); ?></p>
              </div>

              <dl class="grid grid-cols-2 gap-1 font-body text-[12px] text-on-surface-variant">
                <div><dt class="inline"><?php echo e(__t('হস্তান্তর')); ?> </dt><dd class="inline text-on-surface"><?php echo e(\App\Support\Locale::number($hub->handovers_count)); ?></dd></div>
                <div><dt class="inline"><?php echo e(__t('ধারণক্ষমতা')); ?> </dt><dd class="inline text-on-surface"><?php echo e(\App\Support\Locale::number($hub->max_daily_capacity)); ?><?php echo e(__t('দিন')); ?></dd></div>
                <div class="col-span-2"><dt class="inline"><?php echo e(__t('মধ্যস্থতাকারী')); ?> </dt><dd class="inline text-on-surface"><?php echo e(content_t($hub->mediator?->name ?? '', __t('নির্ধারিত হয়নি'))); ?></dd></div>
                <div class="col-span-2"><dt class="inline"><?php echo e(__t('সময়')); ?> </dt><dd class="inline text-on-surface"><?php echo e($hub->operating_hours ? content_t($hub->operating_hours) : __t('উল্লেখ নেই')); ?></dd></div>
              </dl>

              <div class="flex flex-wrap gap-1.5 pt-1 mt-auto">
                <a href="<?php echo e(route('admin.hubs.edit', $hub)); ?>"
                   class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-sm hover:bg-surface-container">
                  <span class="material-symbols-outlined text-[16px]">edit</span> <?php echo e(__t('সম্পাদনা')); ?>

                </a>
                <a href="<?php echo e(route('hubs.show', $hub)); ?>" target="_blank"
                   class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-sm hover:bg-surface-container">
                  <span class="material-symbols-outlined text-[16px]">open_in_new</span> <?php echo e(__t('প্রোফাইল')); ?>

                </a>
                <form method="POST" action="<?php echo e(route('admin.hubs.toggle', $hub)); ?>" class="ml-auto">
                  <?php echo csrf_field(); ?>
                  <button class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 font-label text-label-sm <?php echo e($hub->is_active ? 'bg-surface-container text-on-surface-variant' : 'bg-primary text-on-primary'); ?>">
                    <span class="material-symbols-outlined text-[16px]"><?php echo e($hub->is_active ? 'pause_circle' : 'play_circle'); ?></span>
                    <?php echo e($hub->is_active ? __t('বন্ধ করুন') : __t('চালু করুন')); ?>

                  </button>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/hubs.blade.php ENDPATH**/ ?>