<?php $__env->startSection('content'); ?>
  <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="text-center space-y-2">
      <div class="w-16 h-16 mx-auto rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
        <span class="material-symbols-outlined" style="font-size:32px;">pin</span>
      </div>
      <h1 class="font-headline text-headline-md text-on-surface">হস্তান্তর যাচাই</h1>
      <p class="font-body text-body-sm text-on-surface-variant">রেফারেন্স <?php echo e($handover->reference_code); ?> • <?php echo e($handover->hub->name_bn ?? 'সেফ হাব'); ?></p>
    </div>

    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-5 space-y-3 font-body text-body-sm text-on-surface-variant">
      <p class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">info</span>
        উপহার গ্রহীতা তাঁর অ্যাকাউন্টে ৬-সংখ্যার PIN দেখতে পান। দাতা বা মধ্যস্থতাকারী সেই PIN গ্রহীতা/হাব থেকে শুনে এখানে যাচাই করেন।</p>
      <p class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">lock</span>
        PIN কখনোই গ্রহীতাকে দেখানো হয় না, আর ভুল ৫ বারের পর যাচাই বন্ধ হয়ে যায়।</p>
    </div>

    <?php if($isVerifier): ?>
      <form method="POST" action="<?php echo e(route('handovers.pin.verify', $handover)); ?>" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <?php echo csrf_field(); ?>
        <label for="pin" class="block font-label text-label-md text-on-surface">৬-সংখ্যার PIN</label>
        <input id="pin" name="pin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="one-time-code"
               class="w-full text-center tracking-[0.6em] font-display text-headline-lg tabular-nums rounded-xl border border-outline-variant bg-surface px-4 py-3 focus:border-primary focus:ring-2 focus:ring-primary/20"
               placeholder="••••••">
        <?php $__errorArgs = ['pin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="font-body text-body-sm text-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">
          যাচাই সম্পন্ন করুন
        </button>
      </form>
    <?php else: ?>
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <p class="font-label text-label-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">key</span> আপনার যাচাই কোড
        </p>
        <?php ($pinDigits = str_replace(' ', '', (string) $handover->pin_plain)); ?>
        <?php if($pinDigits !== ''): ?>
          <div class="flex justify-center gap-2" role="group" aria-label="৬ সংখ্যার PIN">
            <?php $__currentLoopData = str_split($pinDigits); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $digit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span class="w-11 h-14 grid place-items-center rounded-lg bg-primary-fixed text-on-primary-fixed font-display text-title-lg tabular-nums"><?php echo e($digit); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <p class="font-body text-body-sm text-on-surface-variant text-center">
            হস্তান্তরের সময় এই ৬ সংখ্যাটি দাতা বা মধ্যস্থতাকারীকে জানান। অন্য কোথাও শেয়ার করবেন না।
          </p>
        <?php else: ?>
          <p class="font-body text-body-md text-on-surface">
            এই হস্তান্তরের PIN শুধু আপনার কাছে সংরক্ষিত আছে। হস্তান্তরের সময় দাতা/মধ্যস্থতাকারী নম্বরটি বলবেন, আপনি মিলিয়ে দিন।
          </p>
        <?php endif; ?>
        <div class="bg-secondary-container/40 border border-secondary/20 rounded-xl p-4">
          <p class="font-body text-body-sm text-on-surface">
            <strong class="font-label">মনে রাখুন:</strong> PIN কখনো টাকার বিনিময়ে দেবেন না, কারো সাথে শেয়ার করবেন না।
            হস্তান্তর সবসময় সেফ হাবে, মধ্যস্থতাকারীর সামনে সম্পন্ন হবে।
          </p>
        </div>
        <a href="<?php echo e(route('handovers.show', $handover)); ?>"
           class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">arrow_back</span> হস্তান্তরে ফিরুন
        </a>
      </div>
    <?php endif; ?>

  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/member/handover-pin.blade.php ENDPATH**/ ?>