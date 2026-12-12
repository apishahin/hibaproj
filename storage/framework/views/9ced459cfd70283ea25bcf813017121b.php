<?php if(setting_bool('pwa.enabled', true)): ?>
  
  <div id="hiba-install"
       data-prompt="<?php echo e(setting_bool('pwa.install_prompt', true) ? '1' : '0'); ?>"
       class="hidden fixed bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2 z-[60] w-[min(92vw,26rem)]">
    <div class="rounded-2xl border border-outline-variant bg-surface-container-lowest shadow-xl p-4 flex items-start gap-3">
      <img src="<?php echo e(url('/icons/icon-192.png')); ?>" alt="" width="48" height="48" class="rounded-xl shrink-0">
      <div class="min-w-0 flex-1 space-y-1">
        <p class="font-label text-label-lg text-on-surface"><?php echo e(__t('হীবা অ্যাপটি ফোনে বসান')); ?></p>
        <p class="font-body text-body-sm text-on-surface-variant" data-install-hint>
          <?php echo e(__t('হোম স্ক্রিনে যোগ করলে দ্রুত খোলে — ইন্টারনেট দুর্বল হলেও কাজ করে।')); ?>

        </p>
        <div class="flex flex-wrap gap-2 pt-1">
          <button type="button" data-install-accept
                  class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-3 py-2 font-label text-label-md">
            <span class="material-symbols-outlined text-[16px]">install_mobile</span> <?php echo e(__t('এখনই বসান')); ?>

          </button>
          <button type="button" data-install-dismiss
                  class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant px-3 py-2 font-label text-label-md text-on-surface-variant">
            <?php echo e(__t('পরে')); ?>

          </button>
        </div>
      </div>
      <button type="button" data-install-dismiss aria-label="<?php echo e(__t('বন্ধ করুন')); ?>" class="text-on-surface-variant hover:text-on-surface shrink-0">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
  </div>

  <?php if (! $__env->hasRenderedOnce('83f6a52c-f302-4cbf-af38-c5c86cbcaf81')): $__env->markAsRenderedOnce('83f6a52c-f302-4cbf-af38-c5c86cbcaf81'); ?>
  <script>
  (() => {
    // সার্ভিস ওয়ার্কার — শুধু HTTPS বা localhost-এ চলে
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('<?php echo e(url('/sw.js')); ?>', { scope: '<?php echo e(url('/')); ?>/' })
          .catch(() => { /* পুরোনো ব্রাউজার/অনুপযুক্ত পরিবেশ — সাইট তবু চলবে */ });
      });
    }

    const box = document.getElementById('hiba-install');
    if (!box) return;
    if (box.dataset.prompt !== '1') return;

    const KEY = 'hiba.install.dismissed';
    const hint = box.querySelector('[data-install-hint]');
    const accept = box.querySelector('[data-install-accept]');
    let deferred = null;

    const isStandalone = () => window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const dismissed = () => {
      try {
        const at = parseInt(localStorage.getItem(KEY) || '0', 10);
        return at && (Date.now() - at) < 1000 * 60 * 60 * 24 * 14; // ১৪ দিন আর দেখাবে না
      } catch (e) { return false; }
    };
    const show = () => { if (!isStandalone() && !dismissed()) box.classList.remove('hidden'); };
    const hide = () => box.classList.add('hidden');

    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferred = e;
      show();
    });

    accept?.addEventListener('click', async () => {
      if (deferred) {
        deferred.prompt();
        const choice = await deferred.userChoice.catch(() => null);
        deferred = null;
        hide();
        if (choice?.outcome === 'accepted') window.hibaToast?.(__t('অ্যাপটি বসেছে — হোম স্ক্রিনে দেখুন।'));
        return;
      }
      // iOS Safari-তে স্বয়ংক্রিয় প্রম্পট নেই — ধাপে ধাপে বলে দিই
      alert('আইফোনে: নিচের “শেয়ার” বাটন চেপে “Add to Home Screen” বেছে নিন।\nঅ্যান্ড্রয়েডে: ব্রাউজারের মেনু (⋮) → “Install app” / “Add to Home screen”।');
      hide();
    });

    box.querySelectorAll('[data-install-dismiss]').forEach((b) => b.addEventListener('click', () => {
      try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {}
      hide();
    }));

    // প্রম্পট না এলেও (iOS) কিছুক্ষণ পরে একবার দেখাই
    setTimeout(() => {
      if (!deferred && /iPhone|iPad|iPod/.test(navigator.userAgent)) show();
    }, 8000);

    if ('Notification' in window && <?php echo e(setting_bool('pwa.push_enabled', false) ? 'true' : 'false'); ?> === false) {
      // পুশ বন্ধ থাকলে কিছুই করি না
    }
  })();
  </script>
  <?php endif; ?>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/pwa-install.blade.php ENDPATH**/ ?>