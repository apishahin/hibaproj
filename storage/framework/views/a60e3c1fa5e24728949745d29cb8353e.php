<footer class="bg-surface-container-low border-t border-outline-variant" data-component-id="public-footer">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface"><?php echo e(__t('প্ল্যাটফর্ম')); ?></h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="<?php echo e(route('home')); ?>" class="hover:text-primary"><?php echo e(__t('হোম')); ?></a></li>
          <li><a href="<?php echo e(route('listings.explore')); ?>" class="hover:text-primary"><?php echo e(__t('উপহার খুঁজুন')); ?></a></li>
          <li><a href="<?php echo e(route('wishes.index')); ?>" class="hover:text-primary"><?php echo e(__t('কমিউনিটি উইশলিস্ট')); ?></a></li>
          <li><a href="<?php echo e(route('campaigns.index')); ?>" class="hover:text-primary"><?php echo e(__t('ক্যাম্পেইনসমূহ')); ?></a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface"><?php echo e(__t('সহযোগিতা')); ?></h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="<?php echo e(route('listings.create')); ?>" class="hover:text-primary"><?php echo e(__t('উপহার দিন')); ?></a></li>
          <li><a href="<?php echo e(route('hubs.index')); ?>" class="hover:text-primary"><?php echo e(__t('সেফ হাব তালিকা')); ?></a></li>
          <li><a href="<?php echo e(route('volunteer.create')); ?>" class="hover:text-primary"><?php echo e(__t('স্বেচ্ছাসেবী আবেদন')); ?></a></li>
          <li><a href="<?php echo e(route('pages.how')); ?>" class="hover:text-primary"><?php echo e(__t('কিভাবে কাজ করে')); ?></a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface"><?php echo e(__t('নিরাপত্তা ও নীতি')); ?></h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="<?php echo e(route('safety.index')); ?>" class="hover:text-primary"><?php echo e(__t('নিরাপত্তা কেন্দ্র')); ?></a></li>
          <li><a href="<?php echo e(route('legal.show', 'privacy')); ?>" class="hover:text-primary"><?php echo e(__t('গোপনীয়তা নীতি')); ?></a></li>
          <li><a href="<?php echo e(route('legal.show', 'terms')); ?>" class="hover:text-primary"><?php echo e(__t('ব্যবহারের শর্তাবলি')); ?></a></li>
          <li><a href="<?php echo e(route('legal.show', 'charter')); ?>" class="hover:text-primary"><?php echo e(__t('কমিউনিটি সনদ')); ?></a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface"><?php echo e(__t('কমিউনিটি')); ?></h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="<?php echo e(route('stories.index')); ?>" class="hover:text-primary"><?php echo e(__t('কৃতজ্ঞতা ও গল্প')); ?></a></li>
          <li><a href="<?php echo e(route('impact.index')); ?>" class="hover:text-primary"><?php echo e(__t('প্রভাব ও স্বচ্ছতা')); ?></a></li>
          <li><a href="<?php echo e(route('legal.show', 'partners')); ?>" class="hover:text-primary"><?php echo e(__t('সহযোগী সংস্থা')); ?></a></li>
          <li><a href="<?php echo e(route('safety.index')); ?>" class="hover:text-primary"><?php echo e(__t('সহায়তা ডেস্ক')); ?></a></li>
        </ul>
      </div>
    </div>
    <div class="pt-6 border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-3">
      <?php ($footerPages = \App\Models\CmsPage::inFooter()); ?>
      <?php if($footerPages->isNotEmpty()): ?><nav class="flex flex-wrap gap-x-4 gap-y-1 pb-2">
          <?php $__currentLoopData = $footerPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footerPage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($footerPage->publicUrl()); ?>" class="font-body text-body-sm text-primary hover:underline"><?php echo e($footerPage->menuLabel()); ?></a>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
      <?php endif; ?>
      <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(\App\Support\Locale::text(settings('site.name'), 'হীবা')); ?> — <?php echo e(\App\Support\Locale::text(settings('site.tagline'), 'মর্যাদাপূর্ণ প্রতিবেশী সহযোগিতা প্ল্যাটফর্ম')); ?>।</p>
      <?php if(settings('site.support_phone')): ?>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('সহায়তা:')); ?><a class="text-primary" href="tel:<?php echo e(settings('site.support_phone')); ?>"><?php echo e(settings('site.support_phone')); ?></a></p>
      <?php endif; ?>
      <?php if(settings('site.support_email')): ?>
        <p class="font-body text-body-sm text-on-surface-variant"><a class="text-primary" href="mailto:<?php echo e(settings('site.support_email')); ?>"><?php echo e(settings('site.support_email')); ?></a></p>
      <?php endif; ?>
      <p class="font-bilingual text-bilingual-hint text-on-surface-variant tabular-nums"><?php echo e(__t('© 2026 Hiba Civic Mutual Aid')); ?></p>
    </div>
  </div>
</footer>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/public-footer.blade.php ENDPATH**/ ?>