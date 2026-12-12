<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="font-headline text-headline-md text-on-surface font-bold"><?php echo e(__t('API অ্যাক্সেস টোকেন')); ?></h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          <?php echo e(__t('সদস্য ও সহযোগী অ্যাপ টোকেন দিয়ে হীবার ডেটা পড়তে পারে। টোকেন তৈরি করে সদস্য নিজেই')); ?>

          <a href="<?php echo e(url('/settings/api-tokens')); ?>" class="text-primary hover:underline"><?php echo e(__t('সেটিংস → API টোকেন')); ?></a> <?php echo e(__t('পেজ থেকে।')); ?>

        </p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $apiEnabled ? 'success' : 'warning','icon' => $apiEnabled ? 'check_circle' : 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apiEnabled ? 'success' : 'warning'),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apiEnabled ? 'check_circle' : 'warning')]); ?>
          <?php echo e($apiEnabled ? 'API চালু' : 'API বন্ধ'); ?>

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
        <?php if(! $apiEnabled): ?>
          <a href="<?php echo e(route('admin.settings.group', 'features')); ?>"
             class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2 font-label text-label-md hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]">toggle_on</span> <?php echo e(__t('চালু করুন')); ?>

          </a>
        <?php endif; ?>
      </div>
    </div>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">api</span> <?php echo e(__t('যে এন্ডপয়েন্টগুলো এখন কাজ করে')); ?>

      </h2>
      <ul class="space-y-1.5 font-body text-body-sm">
        <?php $__currentLoopData = [
          ['GET', '/api/v1/me', __t('নিজের প্রোফাইল')],
          ['GET', '/api/v1/listings', __t('অনুমোদিত উপহারের তালিকা')],
          ['GET', '/api/v1/listings/{id}', __t('একটি উপহারের বিস্তারিত')],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$method, $path, $note]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="flex flex-wrap items-center gap-2 rounded-lg bg-surface-container-low px-3 py-2">
            <span class="rounded-md bg-primary text-on-primary px-2 py-0.5 font-mono text-[11px]"><?php echo e($method); ?></span>
            <code class="font-mono text-[12px] text-on-surface"><?php echo e($path); ?></code>
            <span class="text-on-surface-variant">— <?php echo e($note); ?></span>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
      <p class="font-body text-[12px] text-on-surface-variant">
        <span class="material-symbols-outlined text-[14px] align-middle">info</span>
        <?php echo e(__t('অনুরোধের হেডারে')); ?> <code class="font-mono"><?php echo e(__t('Authorization: Bearer &lt;টোকেন&gt')); ?></code> <?php echo e(__t('দিতে হবে। টোকেনের অনুমতি (ability)')); ?> <?php echo e(implode(', ', $scopes)); ?>।
      </p>
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-primary text-[20px]">key</span> <?php echo e(__t('তৈরি করা টোকেন')); ?>

        </h2>
        <span class="font-body text-body-sm text-on-surface-variant"><?php echo e(\App\Support\Locale::number($tokens->count())); ?><?php echo e(__t('টি')); ?></span>
      </div>

      <?php if($tokens->isEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'key_off','title' => ''.e(__t('কোনো টোকেন নেই')).'','body' => 'সদস্যরা নিজেদের API টোকেন তৈরি করলে সেগুলো এখানে দেখা যাবে।']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'key_off','title' => ''.e(__t('কোনো টোকেন নেই')).'','body' => 'সদস্যরা নিজেদের API টোকেন তৈরি করলে সেগুলো এখানে দেখা যাবে।']); ?>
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
        <div class="overflow-x-auto">
          <table class="w-full font-body text-body-sm">
            <thead>
              <tr class="text-left text-on-surface-variant border-b border-outline-variant">
                <th class="py-2 pr-3 font-label"><?php echo e(__t('নাম')); ?></th>
                <th class="py-2 pr-3 font-label"><?php echo e(__t('মালিক')); ?></th>
                <th class="py-2 pr-3 font-label"><?php echo e(__t('অনুমতি')); ?></th>
                <th class="py-2 pr-3 font-label"><?php echo e(__t('শেষ ব্যবহার')); ?></th>
                <th class="py-2 font-label"><?php echo e(__t('তৈরি')); ?></th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $tokens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $token): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-b border-outline-variant/50 last:border-0">
                  <td class="py-2 pr-3 text-on-surface"><?php echo e(content_t($token->name)); ?></td>
                  <td class="py-2 pr-3 text-on-surface-variant"><?php echo e($token->tokenable->name ?? '—'); ?></td>
                  <td class="py-2 pr-3 text-on-surface-variant">
                    <span class="font-mono text-[11px]"><?php echo e(implode(', ', (array) $token->abilities)); ?></span>
                  </td>
                  <td class="py-2 pr-3 text-on-surface-variant">
                    <?php echo e($token->last_used_at ? $token->last_used_at->locale(app()->getLocale())->diffForHumans() : 'এখনো নয়'); ?>

                  </td>
                  <td class="py-2 text-on-surface-variant"><?php echo e($token->created_at?->isoFormat('D MMM YYYY')); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/api-access.blade.php ENDPATH**/ ?>