
<?php if(auth()->guard()->check()): ?>
  <?php
    $menu = collect(settings('usermenu.items') ?? [])
        ->filter(function ($i) {
            if (! ($i['visible'] ?? true) || ! \Illuminate\Support\Facades\Route::has($i['route'] ?? '')) {
                return false;
            }

            $role = $i['role'] ?? '';
            if ($role === '') {
                return true;
            }
            if ($role === 'admin') {
                return auth()->user()->hasAnyRole(['super-admin', 'moderator']);
            }

            return auth()->user()->hasRole($role);
        })
        ->values();
    $isAdmin = auth()->user()->hasAnyRole(['super-admin', 'moderator']);
    $isMediator = auth()->user()->hasRole('mediator');
  ?>

  <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
    <button type="button" @click="open = !open" aria-haspopup="true" :aria-expanded="open"
            class="inline-flex items-center justify-center rounded-xl focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none"
            aria-label="<?php echo e(__t('আমার অ্যাকাউন্ট')); ?>">
      
      <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => auth()->user(),'size' => '10','id' => 'hiba-user-avatar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'size' => '10','id' => 'hiba-user-avatar']); ?>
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
    </button>

    <div x-show="open" x-cloak @click.outside="open = false" x-transition
         class="absolute right-0 mt-2 w-64 rounded-xl bg-surface-container-lowest border border-outline-variant shadow-lg overflow-hidden z-50">
      <div class="px-4 py-3 border-b border-outline-variant">
        <p class="font-label text-label-lg text-on-surface truncate"><?php echo e(auth()->user()->name); ?></p>
        <p class="font-body text-body-sm text-on-surface-variant truncate"><?php echo e(auth()->user()->email); ?></p>
        <div class="flex flex-wrap gap-1 pt-1.5">
          <?php $__currentLoopData = auth()->user()->getRoleNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="rounded-full bg-primary-fixed text-on-primary-fixed px-2 py-0.5 font-label text-label-sm"><?php echo e($role); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <nav class="py-1.5">
        
        <a href="<?php echo e(route('messages.index')); ?>"
           class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-on-surface hover:bg-surface-container">
          <span class="material-symbols-outlined text-[20px] text-on-surface-variant">forum</span> <?php echo e(__t('বার্তা')); ?>

        </a>
        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e(route($item['route'])); ?>"
             class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[20px] text-on-surface-variant"><?php echo e($item['icon'] ?? 'chevron_right'); ?></span>
            <?php echo e(__t($item['label'])); ?>

          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </nav>

      <div class="border-t border-outline-variant py-1.5">
        <?php if($isAdmin): ?>
          <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-primary hover:bg-surface-container">
            <span class="material-symbols-outlined text-[20px]"><?php echo e(__t('admin_panel_settings')); ?></span><?php echo e(__t('প্রশাসনিক প্যানেল')); ?></a>
        <?php endif; ?>
        <?php if($isMediator): ?>
          <a href="<?php echo e(route('mediator.desk')); ?>" class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[20px]"><?php echo e(__t('handshake')); ?></span><?php echo e(__t('মধ্যস্থতাকারী ডেস্ক')); ?></a>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
          <?php echo csrf_field(); ?>
          <button class="w-full flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-error hover:bg-surface-container text-left">
            <span class="material-symbols-outlined text-[20px]"><?php echo e(__t('logout')); ?></span><?php echo e(__t('লগআউট')); ?></button>
        </form>
      </div>
    </div>
  </div>
<?php else: ?>
  <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-lg">
    <span class="material-symbols-outlined"><?php echo e(__t('login')); ?></span><span><?php echo e(__t('প্রবেশ করুন')); ?></span>
  </a>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/user-menu.blade.php ENDPATH**/ ?>