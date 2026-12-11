<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-headline text-title-md text-on-surface">লোকেশন ব্যবস্থাপনা</h2>
        <p class="font-body text-body-sm text-on-surface-variant">বিভাগ → জেলা → উপজেলা → ইউনিয়ন — অ্যাডমিন নিজেই যোগ/নিষ্ক্রিয়/মুছতে পারেন।</p>
      </div>
      <a href="<?php echo e(route('admin.locations')); ?>" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">tune</span> ফিল্ড সেটিংস
      </a>
    </div>

    
    <div class="flex flex-wrap gap-2">
      <?php $__currentLoopData = ['division' => 'বিভাগ', 'district' => 'জেলা', 'upazila' => 'উপজেলা', 'union' => 'ইউনিয়ন']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.locations.manage', ['level' => $key] + (request('q') ? ['q' => request('q')] : []))); ?>"
           class="rounded-xl px-4 py-2 font-label text-label-md border <?php echo e($level === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant'); ?>">
          <?php echo e($label); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <form method="GET" class="flex items-center gap-2 ml-auto">
        <input type="hidden" name="level" value="<?php echo e($level); ?>">
        <input name="q" value="<?php echo e(request('q')); ?>" placeholder="নাম খুঁজুন"
               class="rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <button class="bg-surface-container rounded-xl px-3 py-2 font-label text-label-md">খুঁজুন</button>
      </form>
    </div>

    
    <form method="POST" action="<?php echo e(route('admin.locations.store')); ?>"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="level" value="<?php echo e($level); ?>">
      <div class="space-y-1">
        <label class="block font-label text-label-md text-on-surface">নাম (বাংলা)</label>
        <input name="name_bn" required class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
      </div>
      <div class="space-y-1">
        <label class="block font-label text-label-md text-on-surface">নাম (English)</label>
        <input name="name_en" required class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
      </div>
      <?php if($level !== 'division'): ?>
        <div class="space-y-1">
          <label class="block font-label text-label-md text-on-surface">কোনটির অধীনে</label>
          <select name="parent_id" required class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <?php $__currentLoopData = $level === 'district' ? $divisions : ($level === 'upazila' ? $districts : $upazilas); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($parent->id); ?>"><?php echo e($parent->name_bn); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      <?php endif; ?>
      <?php if($level === 'union'): ?>
        <div class="space-y-1">
          <label class="block font-label text-label-md text-on-surface">ধরন</label>
          <select name="type" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <option value="union">ইউনিয়ন</option>
            <option value="pourashava">পৌরসভা</option>
            <option value="city">সিটি</option>
          </select>
        </div>
      <?php endif; ?>
      <button class="inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">add</span> যোগ করুন
      </button>
    </form>

    
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-4 py-3">নাম</th>
            <th class="px-4 py-3">English</th>
            <th class="px-4 py-3">অধীনে</th>
            <th class="px-4 py-3">অবস্থা</th>
            <th class="px-4 py-3 text-right">কাজ</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-2.5 text-on-surface"><?php echo e($row->name_bn); ?></td>
              <td class="px-4 py-2.5 text-on-surface-variant"><?php echo e($row->name_en); ?></td>
              <td class="px-4 py-2.5 text-on-surface-variant">
                <?php echo e($row->division->name_bn ?? ($row->district->name_bn ?? ($row->upazila->name_bn ?? '—'))); ?>

              </td>
              <td class="px-4 py-2.5">
                <span class="rounded-full px-2 py-0.5 font-label text-label-sm <?php echo e($row->is_active ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant'); ?>">
                  <?php echo e($row->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়'); ?>

                </span>
              </td>
              <td class="px-4 py-2.5">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="<?php echo e(route('admin.locations.toggle', [$level, $row->id])); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-3 py-1.5 font-label text-label-sm">
                      <?php echo e($row->is_active ? 'নিষ্ক্রিয়' : 'সক্রিয়'); ?>

                    </button>
                  </form>
                  <form method="POST" action="<?php echo e(route('admin.locations.destroy', [$level, $row->id])); ?>" onsubmit="return confirm('মুছে ফেলবেন? এর অধীনের সব কিছুও মুছে যাবে।')">
                    <?php echo csrf_field(); ?>
                    <button class="bg-error-container text-on-error-container rounded-lg px-3 py-1.5 font-label text-label-sm">মুছুন</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="px-4 py-8 text-center text-on-surface-variant">কোনো এন্ট্রি নেই।</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php echo e($rows->links()); ?>

  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/locations-manage.blade.php ENDPATH**/ ?>