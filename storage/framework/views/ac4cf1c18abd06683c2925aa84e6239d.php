<?php $__env->startSection('content'); ?>
  <?php
    $primary = $values['brand_color'] ?: setting('theme.primary', '#005846');
    $siteName = setting('site.name', __t(__t('হীবা')));
    $siteUrl = url('/');
    $logo = $values['brand_show_logo'] && setting('theme.logo_path')
      ? \Illuminate\Support\Facades\Storage::disk('public')->url(setting('theme.logo_path')) : null;
    $headerNote = $values['brand_header'];
    $footerNote = $values['brand_footer'];
  ?>

  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(url('/admin/settings/' . $key)); ?>"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  <?php echo e($key === $group ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container'); ?>">
          <span class="material-symbols-outlined text-[18px]"><?php echo e($g['icon']); ?></span> <?php echo e(__t($g['label'])); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 items-start">
      
      <form method="POST" action="<?php echo e(url('/admin/settings/' . $group)); ?>"
            class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
        <?php echo csrf_field(); ?>
        <div class="pb-3 border-b border-outline-variant">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">mark_email_read</span> <?php echo e(__t('নোটিফিকেশন মেইলের চেহারা')); ?>

          </h2>
          <p class="font-body text-body-sm text-on-surface-variant">
            <?php echo e(__t('সদস্যরা হিবা থেকে যে মেইল পান, তার হেডার ও ফুটার এখান থেকে ঠিক করুন। মেইল পাঠাতে SMTP সেটিংস আগে পূরণ করতে হবে।')); ?>

          </p>
        </div>

        <?php if(session('status')): ?>
          <div class="rounded-xl bg-primary-fixed text-on-primary-fixed px-4 py-2.5 font-body text-body-sm"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('হেডারের নিচের লাইন')); ?></span>
          <input name="header_note" maxlength="160" value="<?php echo e(old('header_note', $headerNote)); ?>"
                 placeholder="<?php echo e(__t('প্রতিবেশী সহযোগিতা — বিনামূল্যে উপহার দিন ও নিন')); ?>"
                 class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
        </label>

        <div class="grid sm:grid-cols-2 gap-4">
          <label class="block space-y-1">
            <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('মেইলের রং')); ?></span>
            <span class="flex items-center gap-2">
              <input type="color" name="brand_color" value="<?php echo e($values['brand_color'] ?: $primary); ?>"
                     class="h-10 w-14 rounded-lg border border-outline-variant bg-surface">
              <span class="font-body text-[12px] text-on-surface-variant"><?php echo e(__t('খালি/ডিফল্ট = থিমের রং')); ?></span>
            </span>
          </label>
          <label class="flex items-center gap-2 pt-6 font-body text-body-md text-on-surface">
            <input type="checkbox" name="show_logo" value="1" <?php if($values['brand_show_logo']): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
            <?php echo e(__t('হেডারে সাইটের লোগো দেখাও')); ?>

          </label>
        </div>

        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface"><?php echo e(__t('ফুটারের নোট')); ?></span>
          <textarea name="footer_note" rows="2" maxlength="300" placeholder="<?php echo e(__t('যেমন: কোনো সমস্যা হলে ০১৭xx-xxxxxx নম্বরে জানান।')); ?>"
                    class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md"><?php echo e(old('footer_note', $footerNote)); ?></textarea>
          <span class="block font-body text-[12px] text-on-surface-variant"><?php echo e(__t('স্বয়ংক্রিয় বার্তা, সাইটের ঠিকানা ও সাল নিজে থেকেই যোগ হবে।')); ?></span>
        </label>

        <div class="flex flex-wrap gap-2">
          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ করুন')); ?>

          </button>
          <a href="<?php echo e(url('/admin/settings/' . $group . '?preview=1')); ?>"
             class="inline-flex items-center gap-2 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]">visibility</span> <?php echo e(__t('প্রিভিউ দেখুন')); ?>

          </a>
        </div>
      </form>

      
      <div class="space-y-2">
        <p class="font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[18px] text-primary">mail</span> <?php echo e(__t('সদস্য যা দেখবেন')); ?>

        </p>
        <div class="rounded-xl border border-outline-variant overflow-hidden">
          <div style="background:<?php echo e($primary); ?>;padding:18px 20px;">
            <?php if($logo): ?>
              <img src="<?php echo e($logo); ?>" alt="" style="height:32px;border-radius:8px;display:block;margin-bottom:6px;">
            <?php endif; ?>
            <p style="margin:0;color:#fff;font-size:19px;font-weight:700;"><?php echo e($siteName); ?></p>
            <p style="margin:2px 0 0;color:rgba(255,255,255,.85);font-size:12px;"><?php echo e($headerNote); ?></p>
          </div>
          <div class="bg-white p-5 space-y-2">
            <p class="font-body text-body-md text-on-surface" style="font-weight:600;"><?php echo e(__t('আসসালামু আলাইকুম সাদিয়া রহমান')); ?></p>
            <p class="font-body text-body-md text-on-surface"><?php echo e(__t('তানভীর আহমেদ আপনার উপহারের অনুরোধ গ্রহণ করেছেন। হস্তান্তরের সময় ও সেফ হাব দেখে নিন।')); ?></p>
            <p style="margin-top:10px;">
              <span style="display:inline-block;background:<?php echo e($primary); ?>;color:#fff;padding:9px 16px;border-radius:10px;font-size:14px;"><?php echo e(__t('বিস্তারিত দেখুন')); ?></span>
            </p>
            <p class="font-body text-[12px] text-on-surface-variant pt-2">
              এই মেইলটি <?php echo e($siteName); ?>-এর একটি স্বয়ংক্রিয় বার্তা — সরাসরি উত্তর দিলে কেউ দেখবে না।
              <?php if($footerNote): ?> <br><?php echo e($footerNote); ?> <?php endif; ?>
              <br><?php echo e(__t('সাইটে যান')); ?> <?php echo e($siteUrl); ?> · © <?php echo e(date('Y')); ?> <?php echo e($siteName); ?>

            </p>
          </div>
        </div>
        <p class="font-body text-[12px] text-on-surface-variant">
          <span class="material-symbols-outlined text-[14px] align-middle">info</span>
          <?php echo e(__t('মেইল সত্যিই যাচ্ছে কি না দেখতে SMTP সেটিংস পূরণ করে “ইমেইল / SMTP” ট্যাবে টেস্ট করুন।')); ?>

        </p>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/settings-mail-branding.blade.php ENDPATH**/ ?>