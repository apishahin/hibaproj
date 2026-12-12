
<div id="requestModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-inverse-surface/50 backdrop-blur-sm p-4"
     role="dialog" aria-modal="true" aria-labelledby="modalItemTitle" data-request-modal>
  <div class="relative bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-lg max-h-[92vh] overflow-y-auto p-5 sm:p-6 flex flex-col gap-4">

    <button type="button" onclick="closeRequestModal()" aria-label="<?php echo e(__t('বন্ধ করুন')); ?>"
            class="absolute top-3 right-3 w-9 h-9 inline-flex items-center justify-center rounded-full bg-surface-container-high text-on-surface-variant hover:text-on-surface">
      <span class="material-symbols-outlined text-[20px]">close</span>
    </button>

    <div class="space-y-1 pr-8">
      <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary font-semibold">
        <span class="material-symbols-outlined text-[16px]">handshake</span> <?php echo e(__t('মর্যাদাপূর্ণ প্রতিবেশী অনুরোধ')); ?>

      </span>
      <h3 id="modalItemTitle" class="font-headline text-headline-sm text-on-surface font-bold"><?php echo e(__t('উপহারের নাম')); ?></h3>
      <p id="modalGiverDetail" class="font-body text-bilingual-hint text-on-surface-variant"><?php echo e(__t('দাতা: — • এলাকা')); ?></p>
    </div>

    <div id="modalRequested" class="hidden rounded-xl bg-secondary-fixed text-on-secondary-fixed px-3 py-2.5 font-body text-body-sm items-start gap-2">
      <span class="material-symbols-outlined text-[16px] shrink-0">check_circle</span>
      <span><?php echo e(__t('আপনার অনুরোধ ইতিমধ্যেই পাঠানো হয়েছে — উপহারদাতার সম্মতির অপেক্ষায়।')); ?></span>
    </div>

    <form id="requestForm" method="POST" action="" class="flex flex-col gap-3">
      <?php echo csrf_field(); ?>

      <div class="flex flex-col gap-1">
        <label for="requestMessage" class="font-label text-label-md text-on-surface font-semibold"><?php echo e(__t('প্রতিবেশীর জন্য একটি ভদ্র বার্তা লিখুন')); ?></label>
        <textarea id="requestMessage" name="note" rows="3" minlength="10" maxlength="500" required
                  class="w-full rounded-xl bg-surface-container-low text-on-surface font-body text-body-sm p-3 border border-outline-variant focus:outline-none focus:ring-2 focus:ring-primary"
                  placeholder="<?php echo e(__t('আসসালামু আলাইকুম। আমার ছোট বোনের পড়াশোনার জন্য এটি দরকার ছিল…')); ?>"></textarea>
        <span class="font-body text-bilingual-hint text-on-surface-variant"><?php echo e(__t('ফোন নম্বর বা ব্যক্তিগত তথ্য এখানে লেখার দরকার নেই।')); ?></span>
      </div>

      <div class="flex flex-col gap-1">
        <label for="requestPreferredAt" class="font-label text-label-md text-on-surface font-semibold"><?php echo e(__t('কখন নিতে পারবেন? (ঐচ্ছিক)')); ?></label>
        <input type="datetime-local" id="requestPreferredAt" name="preferred_at"
               min="<?php echo e(now()->addHour()->format('Y-m-d\TH:i')); ?>"
               class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface font-body text-body-sm border border-outline-variant focus:outline-none focus:ring-2 focus:ring-primary">
        <span class="font-body text-bilingual-hint text-on-surface-variant"><?php echo e(__t('দাতা এই সময় দেখে হস্তান্তরের তারিখ ঠিক করবেন — না দিলেও চলবে।')); ?></span>
      </div>

      <div class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface font-semibold"><?php echo e(__t('কীভাবে নিতে চান?')); ?></span>
        <div class="grid grid-cols-2 gap-2">
          <?php $__currentLoopData = \App\Models\Listing::enabledHandoverOptions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container font-label text-label-sm text-on-surface cursor-pointer has-[:checked]:bg-primary-fixed/60 has-[:checked]:ring-1 has-[:checked]:ring-primary">
              <input type="checkbox" name="handover_methods[]" value="<?php echo e($key); ?>" class="w-3.5 h-3.5 rounded border-outline text-primary">
              <?php echo e($key === 'safe_hub' ? __t('সেফ হাবে') : (($key === 'public_landmark') ? __t('পাবলিক ল্যান্ডমার্কে') : (($key === 'courier') ? __t('কুরিয়ারে') : (($key === 'self_drop') ? __t('দাতা পৌঁছে দেবেন') : __t('নিজে এসে নেব'))))); ?>

            </label>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <span class="font-body text-bilingual-hint text-on-surface-variant"><?php echo e(__t('একাধিক বেছে নিতে পারেন — শেষ সিদ্ধান্ত দাতার।')); ?></span>
      </div>

      <p id="modalError" class="hidden rounded-lg bg-error-container text-on-error-container px-3 py-2 font-body text-body-sm"></p>

      <div class="flex items-center justify-end gap-2 pt-1">
        <button type="button" onclick="closeRequestModal()"
                class="px-4 py-2.5 font-label text-label-lg text-on-surface-variant hover:text-on-surface"><?php echo e(__t('বাতিল')); ?></button>
        <button type="submit"
                class="inline-flex items-center gap-1.5 rounded-xl bg-primary-container text-on-primary px-5 py-2.5 font-label text-label-lg shadow-sm hover:bg-primary transition-colors">
          <span class="material-symbols-outlined text-[18px]">send</span> <?php echo e(__t('অনুরোধ পাঠান')); ?>

        </button>
      </div>
    </form>
  </div>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/request-modal.blade.php ENDPATH**/ ?>