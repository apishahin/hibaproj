<?php $__env->startSection('content'); ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="<?php echo e(__t('ব্রেডক্রাম্ব')); ?>">
      <a href="<?php echo e(route('home')); ?>" class="hover:text-primary"><?php echo e(__t('হোম')); ?></a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <a href="<?php echo e(route('listings.explore')); ?>" class="hover:text-primary"><?php echo e(__t('উপহার খুঁজুন')); ?></a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface"><?php echo e(content_t($listing->title)); ?></span>
    </nav>

    <div class="grid lg:grid-cols-[1.4fr_1fr] gap-8">
      
      <div class="space-y-6">
        <?php if (isset($component)) { $__componentOriginal729355f646ded5ada96a87427493f8e6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal729355f646ded5ada96a87427493f8e6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-media','data' => ['listing' => $listing,'class' => 'w-full h-72 sm:h-96 rounded-xl border border-outline-variant']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing),'class' => 'w-full h-72 sm:h-96 rounded-xl border border-outline-variant']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $attributes = $__attributesOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__attributesOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal729355f646ded5ada96a87427493f8e6)): ?>
<?php $component = $__componentOriginal729355f646ded5ada96a87427493f8e6; ?>
<?php unset($__componentOriginal729355f646ded5ada96a87427493f8e6); ?>
<?php endif; ?>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex flex-wrap items-center gap-2">
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'warning','icon' => 'auto_awesome']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'warning','icon' => 'auto_awesome']); ?><?php echo e($listing->conditionLabel()); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'success','icon' => 'menu_book']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'success','icon' => 'menu_book']); ?><?php echo e(place($listing->category, 'সাধারণ')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['tone' => 'neutral','icon' => 'schedule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'neutral','icon' => 'schedule']); ?><?php echo e(__t('প্রকাশিত')); ?> <?php echo e($listing->approved_at?->locale(app()->getLocale())->diffForHumans() ?? 'সদ্য'); ?> <?php echo $__env->renderComponent(); ?>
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

          <h1 class="font-headline text-headline-lg text-on-surface"><?php echo e(content_t($listing->title)); ?></h1>
          <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line"><?php echo e(content_t($listing->description)); ?></p>

          <?php echo $__env->make('partials.ads-slot', ['slot' => 'article'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

          <dl class="grid grid-cols-2 gap-4 pt-2 border-t border-outline-variant font-body text-body-sm">
            <div class="col-span-2">
              <dt class="text-on-surface-variant"><?php echo e(__t('দাতা যেভাবে দিতে চান')); ?></dt>
              <dd class="flex flex-wrap gap-1.5 mt-1">
                <?php $__currentLoopData = $listing->handoverModes(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php ($opt = \App\Models\Listing::HANDOVER_OPTIONS[$mode] ?? null); ?>
                  <?php if($opt): ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-primary-fixed/60 text-on-primary-fixed px-2.5 py-1 font-label text-label-sm">
                      <span class="material-symbols-outlined text-[15px]"><?php echo e($opt['icon']); ?></span><?php echo e(__t($opt['label'])); ?>

                    </span>
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($listing->supportsPersonToPerson()): ?>
                  <span class="inline-flex items-center gap-1 rounded-full bg-secondary-container/60 text-on-secondary-container px-2.5 py-1 font-label text-label-sm">
                    <span class="material-symbols-outlined text-[15px]">handshake</span><?php echo e(__t('ব্যক্তি-থেকে-ব্যক্তি')); ?>

                  </span>
                <?php endif; ?>
              </dd>
            </div>
            <div>
              <dt class="text-on-surface-variant"><?php echo e(__t('এলাকা')); ?></dt>
              <dd class="text-on-surface font-medium">
                <?php echo e(place($listing->district, '—')); ?><?php echo e($listing->upazila ? ', '.place($listing->upazila) : ''); ?><?php echo e($listing->union ? ', '.place($listing->union) : ''); ?>

              </dd>
            </div>
            <div>
              <dt class="text-on-surface-variant"><?php echo e(__t('পছন্দের সেফ হাব')); ?></dt>
              <dd class="text-on-surface font-medium"><?php echo e(place($listing->preferredHub, 'যেকোনো নিকটস্থ হাব')); ?></dd>
            </div>
            <div>
              <dt class="text-on-surface-variant"><?php echo e(__t('অবস্থা')); ?></dt>
              <dd class="text-on-surface font-medium"><?php echo e($listing->statusLabel()); ?></dd>
            </div>
          </dl>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">verified_user</span> <?php echo e(__t('নিরাপদ হস্তান্তরের অঙ্গীকার')); ?>

          </h2>
          <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> <?php echo e(__t('ফোন নম্বর কখনো প্রকাশ করা হয় না — সব সমন্বয় ইন-অ্যাপ চ্যাটে।')); ?></li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> <?php echo e(__t('হস্তান্তর হয় যাচাইকৃত সেফ হাবে, মধ্যস্থতাকারীর উপস্থিতিতে।')); ?></li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> <?php echo e(__t('৬-সংখ্যার PIN শুধু উপহারদাতা ও মধ্যস্থতাকারী যাচাই করেন।')); ?></li>
          </ul>
        </div>
      </div>

      
      <aside class="space-y-5">
        <?php echo $__env->make('partials.ads-slot', ['slot' => 'sidebar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex items-start gap-3">
            <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['user' => $listing->donor,'size' => '12']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing->donor),'size' => '12']); ?>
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
            <div class="min-w-0">
              <a href="<?php echo e(route('donors.show', $listing->donor)); ?>" class="font-label text-label-lg text-on-surface truncate hover:text-primary inline-flex items-center gap-1">
                <?php echo e($listing->donor->name); ?>

                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">chevron_right</span>
              </a>
              <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1 flex-wrap">
                <span class="material-symbols-outlined text-[16px] text-primary">verified</span>
                <?php echo e($listing->donor->trustLabel()); ?>

                <?php if($listing->donor->donorBadge()): ?>
                  · <span class="rounded-full bg-secondary-fixed text-on-secondary-fixed px-2 py-0.5 font-label text-label-sm"><?php echo e($listing->donor->donorBadge()); ?></span>
                <?php endif; ?>
              </p>
            </div>
          </div>

          
          <div class="grid grid-cols-2 gap-2">
            <div class="rounded-xl bg-surface-container-low px-3 py-2 text-center">
              <p class="font-display text-title-lg text-primary leading-none"><?php echo e(\App\Support\Locale::number($listing->donor->giftsGivenCount())); ?></p>
              <p class="font-body text-[11px] text-on-surface-variant"><?php echo e(__t('মোট দান')); ?></p>
            </div>
            <div class="rounded-xl bg-surface-container-low px-3 py-2 text-center">
              <p class="font-display text-title-lg text-secondary leading-none"><?php echo e(\App\Support\Locale::number($listing->donor->thanksReceivedCount())); ?></p>
              <p class="font-body text-[11px] text-on-surface-variant"><?php echo e(__t('দোয়া')); ?></p>
            </div>
          </div>

          
          <div class="grid grid-cols-2 gap-2">
            <?php if(auth()->guard()->check()): ?>
              <?php if(auth()->id() === $listing->donor_id): ?>
                <a href="<?php echo e(route('listings.edit', $listing)); ?>"
                   class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-surface-container text-on-surface px-3 py-2.5 font-label text-label-md">
                  <span class="material-symbols-outlined text-[18px]">edit</span> <?php echo e(__t('সম্পাদনা')); ?>

                </a>
              <?php elseif($listing->status === 'approved'): ?>
                <?php if(\App\Support\GiftRequestState::pending($listing, auth()->user())): ?>
                  <a href="<?php echo e(route('handovers.index')); ?>"
                     class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-secondary-fixed text-on-secondary-fixed px-3 py-2.5 font-label text-label-md">
                    <span class="material-symbols-outlined text-[18px]">check</span> <?php echo e(__t('অনুরোধ পাঠানো')); ?>

                  </a>
                <?php else: ?>
                  <form method="POST" action="<?php echo e(route('gifts.request', $listing)); ?>" class="contents js-request"
                        data-listing-id="<?php echo e($listing->slug); ?>" data-title="<?php echo e(rawurlencode(content_t($listing->title))); ?>"
                        data-giver="<?php echo e(rawurlencode($listing->donor->name ?? 'প্রতিবেশী')); ?>"
                        data-area="<?php echo e(rawurlencode(place($listing->district))); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" data-request-btn="<?php echo e($listing->slug); ?>"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary text-on-primary px-3 py-2.5 font-label text-label-md hover:bg-primary-hover">
                      <span class="material-symbols-outlined text-[18px]">pan_tool_alt</span> <?php echo e(__t('অনুরোধ')); ?>

                    </button>
                  </form>
                <?php endif; ?>
              <?php else: ?>
                <span class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-surface-container text-on-surface-variant px-3 py-2.5 font-label text-label-md">
                  <span class="material-symbols-outlined text-[18px]">info</span> <?php echo e($listing->statusLabel()); ?>

                </span>
              <?php endif; ?>
            <?php else: ?>
              <a href="<?php echo e(route('login')); ?>"
                 class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary text-on-primary px-3 py-2.5 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">pan_tool_alt</span> <?php echo e(__t('অনুরোধ')); ?>

              </a>
            <?php endif; ?>
            <?php if(auth()->guard()->check()): ?>
              <form method="POST" action="<?php echo e(route('thanks.toggle', $listing)); ?>" class="contents js-thanks"
                    data-listing-id="<?php echo e($listing->slug); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" data-thanks-btn class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2.5 font-label text-label-md
                        <?php echo e($listing->thankedBy(auth()->user()) ? 'bg-secondary-fixed border-secondary text-on-secondary-fixed' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container'); ?>">
                  <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                  <span data-thanks-label><?php echo e($listing->thankedBy(auth()->user()) ? 'দোয়া হয়েছে' : 'দোয়া'); ?></span>
                </button>
              </form>
            <?php else: ?>
              <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-outline-variant px-3 py-2.5 font-label text-label-md text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px]">volunteer_activism</span> <?php echo e(__t('দোয়া')); ?>

              </a>
            <?php endif; ?>
          </div>

          <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('saved.toggle', $listing)); ?>" class="js-save" data-listing-id="<?php echo e($listing->slug); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" data-save-btn data-saved="<?php echo e($saved ? '1' : '0'); ?>" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
                <span class="material-symbols-outlined" data-save-icon><?php echo e($saved ? 'bookmark_remove' : 'bookmark_add'); ?></span>
                <span data-save-label><?php echo e($saved ? 'সংরক্ষণ থেকে সরান' : 'সংরক্ষণ করুন'); ?></span>
              </button>
            </form>
            <?php if(auth()->id() === $listing->donor_id): ?>
              <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="w-full inline-flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2.5 font-label text-label-lg">
                <span class="material-symbols-outlined">edit</span> <?php echo e(__t('তালিকা সম্পাদনা')); ?>

              </a>
            <?php endif; ?>
          <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
              <span class="material-symbols-outlined">login</span> <?php echo e(__t('যোগাযোগের অনুরোধ পাঠান')); ?>

            </a>
            <p class="font-body text-body-sm text-on-surface-variant text-center"><?php echo e(__t('যোগাযোগের অনুরোধ পাঠাতে লগইন প্রয়োজন — আপনার ফোন নম্বর গোপন থাকবে।')); ?></p>
          <?php endif; ?>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('পছন্দের সেফ হাব')); ?></h2>
          <?php if($listing->preferredHub): ?>
            <p class="font-body text-body-sm text-on-surface-variant">
              <?php echo e(place($listing->preferredHub)); ?><br>
              <?php echo e($listing->preferredHub->address_landmark_bn); ?> • <?php echo e($listing->preferredHub->operating_hours); ?>

            </p>
            <a href="<?php echo e(route('hubs.show', $listing->preferredHub)); ?>" class="inline-flex items-center gap-1 text-primary font-label text-label-lg">
              <?php echo e(__t('হাবের বিস্তারিত')); ?> <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          <?php else: ?>
            <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('সমন্বয়ের সময় নিকটস্থ যেকোনো সেফ হাব বেছে নেওয়া যাবে।')); ?></p>
          <?php endif; ?>
        </div>
      </aside>
    </div>

    <?php if($similar->isNotEmpty()): ?>
      <section class="space-y-4 pt-4">
        <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => ''.e(__t('একই ধরনের উপহার')).'','subtitle' => 'Similar gifts','link' => route('listings.explore', ['category' => $listing->category->slug ?? null])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__t('একই ধরনের উপহার')).'','subtitle' => 'Similar gifts','link' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('listings.explore', ['category' => $listing->category->slug ?? null]))]); ?>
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
          <?php $__currentLoopData = $similar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginald684c727e1db1de662ef6b9113f3ace2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald684c727e1db1de662ef6b9113f3ace2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gift-card','data' => ['listing' => $item]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gift-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $attributes = $__attributesOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__attributesOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald684c727e1db1de662ef6b9113f3ace2)): ?>
<?php $component = $__componentOriginald684c727e1db1de662ef6b9113f3ace2; ?>
<?php unset($__componentOriginald684c727e1db1de662ef6b9113f3ace2); ?>
<?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/gift-detail.blade.php ENDPATH**/ ?>