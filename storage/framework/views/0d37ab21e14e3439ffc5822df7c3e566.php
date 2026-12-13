<div id="mobile-drawer" class="hidden fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="<?php echo e(__t('মোবাইল নেভিগেশন')); ?>">
  <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-inverse-surface/50"></div>
  <aside class="relative w-72 max-w-full min-h-screen bg-surface-container-lowest border-r border-outline-variant p-6 flex flex-col gap-6 shadow-xl">
    <div class="flex items-center justify-between">
      <span class="font-headline text-title-md text-on-surface"><?php echo e(__t('হীবা মেনু')); ?></span>
      <button type="button" id="mobile-menu-close" aria-label="<?php echo e(__t('মেনু বন্ধ করুন')); ?>" class="w-10 h-10 rounded-lg inline-flex items-center justify-center text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined"><?php echo e(__t('close')); ?></span>
      </button>
    </div>
    <nav class="flex flex-col gap-2">
      <?php $__currentLoopData = [
        ['home', __t('হোম')],
        ['listings.explore', __t('উপহার খুঁজুন')],
        ['wishes.index', __t('উইশলিস্ট')],
        ['hubs.index', __t('সেফ হাব')],
        ['campaigns.index', __t('ক্যাম্পেইন')],
        ['stories.index', __t('কৃতজ্ঞতা ও গল্প')],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(Route::has($r)): ?>
          <a href="<?php echo e(route($r)); ?>" class="px-3 py-2.5 rounded-lg font-label text-label-lg <?php echo e($active === $r ? 'bg-primary-fixed text-on-primary-fixed' : 'text-on-surface-variant hover:bg-surface-container'); ?>"><?php echo e(__t($label)); ?></a>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('login')); ?>" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg"><?php echo e(__t('লগইন')); ?></a>
      <?php else: ?>
        
        <a href="<?php echo e(route('dashboard')); ?>" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg"><?php echo e(__t('ড্যাশবোর্ড')); ?></a>
        <a href="<?php echo e(route('settings.profile')); ?>" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg"><?php echo e(__t('আমার প্রোফাইল')); ?></a>
        <a href="<?php echo e(route('messages.index')); ?>" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg"><?php echo e(__t('বার্তা')); ?></a>
        <?php if(\App\Support\Locale::switcherVisible('public')): ?>
          <div class="px-3 pt-1">
            <p class="font-body text-[12px] text-on-surface-variant pb-1"><?php echo e(__t('ভাষা')); ?></p>
            <div class="flex items-center gap-2">
              <?php $__currentLoopData = \App\Support\Locale::available(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(locale_switch_url($code)); ?>" data-locale-switch data-locale-code="<?php echo e($code); ?>"
                   class="rounded-xl border px-3 py-1.5 font-label text-label-md <?php echo e(app()->getLocale() === $code ? 'border-primary text-primary' : 'border-outline-variant text-on-surface-variant'); ?>">
                  <?php echo e(\App\Support\Locale::SUPPORTED[$code]['native'] ?? $code); ?>

                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if(auth()->user()->hasAnyRole(['super-admin', 'moderator'])): ?>
          <a href="<?php echo e(url('/admin')); ?>" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg"><?php echo e(__t('অ্যাডমিন প্যানেল')); ?></a>
        <?php endif; ?>
      <?php endif; ?>
    </nav>
  </aside>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/mobile-drawer.blade.php ENDPATH**/ ?>