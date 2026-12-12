<?php $__env->startSection('content'); ?>
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid lg:grid-cols-[1.5fr_1fr] gap-6">
    <div class="space-y-5">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h1 class="font-headline text-headline-sm text-on-surface"><?php echo e(content_t($handover->listing->title ?? 'উপহার')); ?></h1>
          <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => $handover->status === 'completed' ? 'success' : 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($handover->status === 'completed' ? 'success' : 'warning')]); ?><?php echo e($handover->statusLabel()); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
        </div>
        <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
          <div><dt class="text-on-surface-variant"><?php echo e(__t('রেফারেন্স')); ?></dt><dd class="text-on-surface font-label tabular-nums"><?php echo e($handover->reference_code); ?></dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('সেফ হাব')); ?></dt><dd class="text-on-surface"><?php echo e(place($handover->hub, '—')); ?></dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('সময়')); ?></dt><dd class="text-on-surface tabular-nums"><?php echo e($handover->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A') ?? 'নির্ধারিত হয়নি'); ?></dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('টেবিল')); ?></dt><dd class="text-on-surface"><?php echo e($handover->allocated_table ?? '—'); ?></dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('দাতা')); ?></dt><dd class="text-on-surface"><?php echo e($handover->donor->name); ?></dd></div>
          <div><dt class="text-on-surface-variant"><?php echo e(__t('গ্রহীতা')); ?></dt><dd class="text-on-surface"><?php echo e($handover->recipient->name); ?></dd></div>
        </dl>

        <?php if($handover->isOpen()): ?>
          <div class="flex flex-wrap gap-2 pt-2">
            <?php if(auth()->id() === $handover->recipient_id && $handover->status === 'pending_acceptance'): ?>
              <form method="POST" action="<?php echo e(route('handovers.accept', $handover)); ?>">
                <?php echo csrf_field(); ?>
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">check_circle</span> <?php echo e(__t('হস্তান্তর গ্রহণ করুন')); ?>

                </button>
              </form>
            <?php endif; ?>
            <?php if(auth()->id() === $handover->donor_id && $handover->status === 'pending_acceptance'): ?>
              <form method="POST" action="<?php echo e(route('gifts.request.accept', $handover)); ?>">
                <?php echo csrf_field(); ?>
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
                  <span class="material-symbols-outlined">volunteer_activism</span> <?php echo e(__t('অনুরোধ গ্রহণ করুন')); ?>

                </button>
              </form>
              <form method="POST" action="<?php echo e(route('gifts.request.cancel', $handover)); ?>">
                <?php echo csrf_field(); ?>
                <button class="inline-flex items-center gap-2 border border-outline-variant text-on-surface-variant rounded-xl px-5 py-2.5 font-label text-label-lg hover:bg-surface-container">
                  <span class="material-symbols-outlined">close</span> <?php echo e(__t('প্রত্যাখ্যান')); ?>

                </button>
              </form>
            <?php endif; ?>
            <a href="<?php echo e(route('handovers.pin', $handover)); ?>" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined">pin</span> <?php echo e(__t('PIN যাচাই পাতায় যান')); ?>

            </a>
          </div>
        <?php endif; ?>
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">forum</span> <?php echo e(__t('সমন্বয় চ্যাট')); ?>

        </h2>
        
        <div id="chat-box" class="space-y-3 max-h-80 overflow-y-auto pr-1"
             data-chat-endpoint="<?php echo e(route('handovers.messages.feed', $handover)); ?>"
             data-read-url="<?php echo e(route('handovers.messages.read', $handover)); ?>"
             data-chat-last="<?php echo e($handover->messages->max('id') ?? 0); ?>">
          <?php $__empty_1 = true; $__currentLoopData = $handover->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('member.partials.chat-message', ['message' => $message], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="font-body text-body-sm text-on-surface-variant" data-chat-empty><?php echo e(__t('এখনো কোনো বার্তা নেই — প্রথম বার্তাটি আপনিই পাঠান।')); ?></p>
          <?php endif; ?>
        </div>
        <form method="POST" action="<?php echo e(route('handovers.message', $handover)); ?>" class="space-y-2"
              enctype="multipart/form-data" data-chat-form>
          <?php echo csrf_field(); ?>
          <div id="chat-attach-preview" class="hidden items-center gap-2 rounded-xl border border-outline-variant bg-surface-container px-3 py-2">
            <img id="chat-attach-thumb" src="" alt="" class="h-12 w-12 rounded-lg object-cover border border-outline-variant">
            <span id="chat-attach-name" class="flex-1 min-w-0 truncate font-body text-body-sm text-on-surface-variant"></span>
            <button type="button" data-chat-attach-clear class="text-on-surface-variant hover:text-error" aria-label="<?php echo e(__t('সংযুক্তি বাদ দিন')); ?>">
              <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
          </div>
          <div class="flex gap-2">
            <input type="file" name="attachment" accept="image/*" class="hidden" id="chat-attach-input" data-chat-attach>
            <button type="button" data-chat-attach-open aria-label="<?php echo e(__t('ছবি সংযুক্ত করুন')); ?>"
                    class="inline-flex items-center justify-center w-11 shrink-0 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[20px]">add_photo_alternate</span>
            </button>
            <input name="body" maxlength="1000" placeholder="<?php echo e(__t('বার্তা লিখুন… ফোন নম্বর শেয়ার করবেন না')); ?>"
                   data-chat-input autocomplete="off"
                   class="flex-1 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined">send</span> <?php echo e(__t('পাঠান')); ?>

            </button>
          </div>
        </form>
        <p class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1" data-chat-status>
          <span class="material-symbols-outlined text-[14px]">bolt</span> <?php echo e(__t('লাইভ — নতুন বার্তা নিজে নিজেই দেখা যাবে')); ?>

        </p>
        <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">lock</span> <?php echo e(__t('নিরাপত্তার জন্য ফোন নম্বর বা ঠিকানা চ্যাটে শেয়ার করা নিষিদ্ধ।')); ?>

        </p>
      </section>
    </div>

    <aside class="space-y-5">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('সময় ও হাব নির্ধারণ')); ?></h2>
        <form method="POST" action="<?php echo e(route('handovers.schedule', $handover)); ?>" class="space-y-3">
          <?php echo csrf_field(); ?>
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'safe_hub_id','label' => ''.e(__t('সেফ হাব')).'','type' => 'select','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'safe_hub_id','label' => ''.e(__t('সেফ হাব')).'','type' => 'select','required' => true]); ?>
            <?php $__currentLoopData = \App\Models\SafeHub::active()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($hub->id); ?>" <?php if($handover->safe_hub_id === $hub->id): echo 'selected'; endif; ?>><?php echo e(place($hub)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
           <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
          <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'scheduled_at','label' => ''.e(__t('সময়')).'','type' => 'datetime-local','required' => true,'value' => $handover->scheduled_at?->format('Y-m-d\TH:i')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'scheduled_at','label' => ''.e(__t('সময়')).'','type' => 'datetime-local','required' => true,'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($handover->scheduled_at?->format('Y-m-d\TH:i'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
          <button class="w-full bg-primary text-on-primary rounded-xl py-2.5 font-label text-label-lg"><?php echo e(__t('সংরক্ষণ করুন')); ?></button>
        </form>
      </section>

      <section class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-2">
        <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('মধ্যস্থতাকারী')); ?></h2>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e($handover->mediator->name ?? 'শীঘ্রই নির্ধারিত হবে'); ?></p>
        <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('মধ্যস্থতাকারী PIN যাচাই ও হস্তান্তর নিশ্চিত করেন।')); ?></p>
      </section>
    </aside>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/handover-show.blade.php ENDPATH**/ ?>