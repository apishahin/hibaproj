<?php $__env->startSection('content'); ?>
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

    <form method="POST" action="<?php echo e(url('/admin/settings/' . $group)); ?>" enctype="multipart/form-data"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>

      <div class="flex items-center gap-2 pb-3 border-b border-outline-variant">
        <span class="material-symbols-outlined text-primary"><?php echo e($groups[$group]['icon']); ?></span>
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t($groups[$group]['label'])); ?></h2>
      </div>

      <?php if($group === 'notify'): ?>
        <div class="rounded-xl border border-primary/30 bg-primary-fixed/40 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-lg inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px] text-primary">notifications_active</span> <?php echo e(__t('কীভাবে কাজ করে')); ?>

          </p>
          <p>· <b><?php echo e(__t('ইন-অ্যাপ')); ?></b> <?php echo e(__t('নোটিফিকেশন সবসময় চালু — বেল আইকনে দেখা যাবে।')); ?></p>
          <p>· <b><?php echo e(__t('ইমেইল')); ?></b> <?php echo e(__t('চালু করতে আগে “ইমেইল / SMTP” ট্যাবে তথ্য দিয়ে সেভ করুন, তারপর এখানে টিক দিন।')); ?></p>
          <p>· <b>SMS</b><?php echo e(__t('এর জন্য “OTP ও SMS” ট্যাবে API key দিয়ে ডেমো মোড বন্ধ করুন — খরচ বাঁচাতে দিনে সর্বোচ্চ কতটি SMS যাবে সেটাও এখানে ঠিক করবেন।')); ?></p>
          <p><?php echo e(__t('· শেষে')); ?> <a href="<?php echo e(route('admin.maintenance')); ?>" class="text-primary hover:underline"><?php echo e(__t('ব্যাকআপ ও ক্যাশে → ইমেইল ও SMS যাচাই')); ?></a> <?php echo e(__t('থেকে টেস্ট পাঠিয়ে নিন।')); ?></p>
        </div>
      <?php endif; ?>

      <?php $__currentLoopData = $groups[$group]['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($field = str_replace('.', '_', $key)); ?>
        <?php if($meta['type'] === 'bool'): ?>
          <label class="flex items-start gap-3 font-body text-body-md text-on-surface">
            <input type="checkbox" name="<?php echo e($field); ?>" value="1" <?php if($values[$key]): echo 'checked'; endif; ?>
                   class="mt-1 w-4 h-4 rounded border-outline text-primary">
            <span>
              <?php echo e(__t($meta['label'])); ?>

              <code class="block font-mono text-[11px] text-on-surface-variant"><?php echo e($key); ?></code>
            </span>
          </label>
        <?php elseif($meta['type'] === 'textarea'): ?>
          <div class="space-y-1">
            <label for="<?php echo e($field); ?>" class="block font-label text-label-md text-on-surface"><?php echo e(__t($meta['label'])); ?></label>
            <textarea id="<?php echo e($field); ?>" name="<?php echo e($field); ?>" rows="4"
                      class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-mono text-[13px]"><?php echo e($values[$key]); ?></textarea>
            <code class="block font-mono text-[11px] text-on-surface-variant"><?php echo e($key); ?></code>
          </div>
        <?php elseif(in_array($meta['type'], ['image', 'file'], true)): ?>
          <div class="space-y-2">
            <label for="<?php echo e($field); ?>" class="block font-label text-label-md text-on-surface"><?php echo e(__t($meta['label'])); ?></label>
            <?php if($values[$key]): ?>
              <img src="<?php echo e(str_starts_with($values[$key], 'http') ? $values[$key] : \App\Support\Media::url($values[$key])); ?>"
                   alt="" class="h-24 rounded-lg border border-outline-variant object-cover">
            <?php endif; ?>
            <input id="<?php echo e($field); ?>" name="<?php echo e($field); ?>" type="file" accept="image/*"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            <input type="hidden" name="<?php echo e($field); ?>_existing" value="<?php echo e($values[$key]); ?>">
            <code class="block font-mono text-[11px] text-on-surface-variant"><?php echo e($key); ?></code>
          </div>
        <?php elseif($meta['type'] === 'select'): ?>
          <div class="space-y-1">
            <label for="<?php echo e($field); ?>" class="block font-label text-label-md text-on-surface"><?php echo e(__t($meta['label'])); ?></label>
            <select id="<?php echo e($field); ?>" name="<?php echo e($field); ?>"
                    class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
              <?php $__currentLoopData = ($meta['options'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optVal => $optLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($optVal); ?>" <?php if((string) $values[$key] === (string) $optVal): echo 'selected'; endif; ?>><?php echo e(__t($optLabel)); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <code class="block font-mono text-[11px] text-on-surface-variant"><?php echo e($key); ?></code>
          </div>
        <?php elseif($meta['type'] === 'color'): ?>
          <div class="space-y-1">
            <label for="<?php echo e($field); ?>" class="block font-label text-label-md text-on-surface"><?php echo e(__t($meta['label'])); ?></label>
            <div class="flex items-center gap-2">
              <input id="<?php echo e($field); ?>" name="<?php echo e($field); ?>" type="text" value="<?php echo e($values[$key]); ?>"
                     placeholder="#0f766e"
                     class="flex-1 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-mono text-[13px]">
              <input type="color" value="<?php echo e($values[$key] ?: '#0f766e'); ?>" aria-label="<?php echo e(__t('রঙ বাছুন')); ?>"
                     oninput="this.previousElementSibling.value = this.value"
                     class="w-12 h-11 rounded-lg border border-outline-variant bg-surface p-1">
            </div>
            <code class="block font-mono text-[11px] text-on-surface-variant"><?php echo e($key); ?></code>
          </div>
        <?php else: ?>
          <div class="space-y-1">
            <label for="<?php echo e($field); ?>" class="block font-label text-label-md text-on-surface"><?php echo e(__t($meta['label'])); ?></label>
            <input id="<?php echo e($field); ?>" name="<?php echo e($field); ?>" type="<?php echo e($meta['type'] === 'number' ? 'number' : ($meta['type'] === 'password' ? 'password' : 'text')); ?>"
                   value="<?php echo e($meta['type'] === 'password' ? '' : $values[$key]); ?>"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <code class="block font-mono text-[11px] text-on-surface-variant"><?php echo e($key); ?></code>
          </div>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      <?php if($group === 'storage'): ?>
        
        <div class="rounded-xl border border-outline-variant bg-surface-container-low p-4 space-y-2">
          <p class="font-label text-label-lg text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">cloud_done</span> <?php echo e(__t('সংযোগ ও স্থানান্তর')); ?>

          </p>
          <p class="font-body text-body-sm text-on-surface-variant">
            <?php echo e(__t('মানগুলো সেভ করার পর “সংযোগ পরীক্ষা” চাপলে একটি ছোট ফাইল আপলোড-ডাউন করে দেখা হয়। ঠিক থাকলে “পুরোনো ছবি ক্লাউডে পাঠান” চাপুন।')); ?>

          </p>
          <div class="flex flex-wrap gap-2">
            <form method="POST" action="<?php echo e(route('admin.settings.storage.test')); ?>" class="inline">
              <?php echo csrf_field(); ?>
              <button class="inline-flex items-center gap-1.5 rounded-lg bg-primary text-on-primary px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">speed</span> <?php echo e(__t('সংযোগ পরীক্ষা')); ?>

              </button>
            </form>
            <form method="POST" action="<?php echo e(route('admin.settings.storage.migrate')); ?>" class="inline"
                  onsubmit="return confirm('<?php echo e(__t('সব পুরোনো ছবি ক্লাউডে কপি করা হবে। চালিয়ে যাবেন?')); ?>')">
              <?php echo csrf_field(); ?>
              <button class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">upload</span> <?php echo e(__t('পুরোনো ছবি ক্লাউডে পাঠান')); ?>

              </button>
            </form>
            <a href="<?php echo e(route('admin.settings.system')); ?>" class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">description</span> <?php echo e(__t('Drive ব্যাকআপ এখনই')); ?>

            </a>
          </div>
          <p class="font-body text-[12px] text-on-surface-variant">
            <?php echo e(__t('এখন ব্যবহৃত ডিস্ক:')); ?> <b><?php echo e(\App\Support\Media::disk()); ?></b>
            <?php if(\App\Support\Media::onCloud()): ?> · <?php echo e(__t('ক্লাউড চালু')); ?> <?php else: ?> · <?php echo e(__t('সার্ভারের লোকাল ফোল্ডার')); ?> <?php endif; ?>
          </p>
        </div>
      <?php endif; ?>

      <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> <?php echo e(__t('সংরক্ষণ করুন')); ?>

        </button>
        <a href="<?php echo e(route('admin.settings.system')); ?>" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">monitor_heart</span> <?php echo e(__t('সিস্টেম হেলথ')); ?>

        </a>
      </div>

      <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">info</span>
        <?php echo e(__t('পরিবর্তন সঙ্গে সঙ্গে সাইটে কার্যকর হয় — কোনো কোড এডিট বা সার্ভার রিস্টার্ট লাগে না।')); ?>

      </p>
    </form>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/settings-index.blade.php ENDPATH**/ ?>