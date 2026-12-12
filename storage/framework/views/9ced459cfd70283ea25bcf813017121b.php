<?php if(setting_bool('pwa.enabled', true)): ?>
  
  <?php
    $pwaLocale = app()->getLocale();
    $pwaTitle = $pwaLocale === 'en'
        ? setting('pwa.prompt_title_en') ?: __t(setting('pwa.prompt_title_bn') ?: 'হীবা অ্যাপটি ফোনে বসান')
        : (setting('pwa.prompt_title_bn') ?: 'হীবা অ্যাপটি ফোনে বসান');
    $pwaBody = $pwaLocale === 'en'
        ? setting('pwa.prompt_body_en') ?: __t(setting('pwa.prompt_body_bn') ?: 'হোম স্ক্রিনে যোগ করলে দ্রুত খোলে — ইন্টারনেট দুর্বল হলেও কাজ করে।')
        : (setting('pwa.prompt_body_bn') ?: 'হোম স্ক্রিনে যোগ করলে দ্রুত খোলে — ইন্টারনেট দুর্বল হলেও কাজ করে।');
    $pwaPosition = (string) setting('pwa.prompt_position', 'bottom');
    $pwaStyle = (string) setting('pwa.prompt_style', 'card');
    $pwaWidth = (int) setting('pwa.prompt_size', 416);
    $pwaRadius = (int) setting('pwa.prompt_radius', 16);
    $pwaBg = (string) setting('pwa.prompt_bg');
    $pwaFg = (string) setting('pwa.prompt_text_color');
    $pwaIcon = (string) setting('pwa.prompt_icon', 'install_mobile');
    $pwaImage = (string) setting('pwa.prompt_image');
    $pwaImageUrl = $pwaImage ? (str_starts_with($pwaImage, 'http') ? $pwaImage : \App\Support\Media::url($pwaImage)) : null;
    $pwaAccept = (string) setting('pwa.prompt_accept') ?: __t('এখনই বসান');
    $pwaLater = (string) setting('pwa.prompt_later') ?: __t('পরে');
    $pwaSnooze = max(1, (int) setting('pwa.prompt_snooze_days', 14));
    $pwaDelay = max(0, (int) setting('pwa.prompt_delay', 3));
    $pwaPages = (string) setting('pwa.prompt_pages', 'all');

    // কোন পাতায় দেখাবে
    $pwaShowHere = match ($pwaPages) {
        'home' => request()->routeIs('home'),
        'except_home' => ! request()->routeIs('home'),
        default => true,
    };

    $posClasses = match ($pwaPosition) {
        'top' => 'top-4 left-1/2 -translate-x-1/2',
        'top-right' => 'top-4 right-4',
        'top-left' => 'top-4 left-4',
        'bottom-left' => 'bottom-20 lg:bottom-6 left-4',
        'bottom-right' => 'bottom-20 lg:bottom-6 right-4',
        default => 'bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2',
    };
    $isSheet = in_array($pwaPosition, ['bottom', 'top'], true);
    // ব্যানার = চওড়া স্ট্রিপ (পজিশন-ভিত্তিক); কার্ড/মিনিমাল = নির্দিষ্ট প্রস্থ
    $pwaFullWidth = $pwaStyle === 'banner';
    $styleClasses = $pwaStyle === 'banner'
        ? 'rounded-none border-x-0 shadow-lg'
        : ($pwaStyle === 'minimal' ? 'border shadow-md' : 'border shadow-xl');
  ?>

  <div id="hiba-install"
       data-prompt="<?php echo e(setting_bool('pwa.install_prompt', true) && $pwaShowHere ? '1' : '0'); ?>"
       data-delay="<?php echo e($pwaDelay); ?>"
       data-snooze="<?php echo e($pwaSnooze); ?>"
       class="hidden fixed z-[60] <?php echo e($posClasses); ?>"
       style="<?php if($pwaFullWidth): ?> left: 0; right: 0; width: 100%; max-width: 100%; <?php if(in_array($pwaPosition, ['bottom', 'bottom-left', 'bottom-right'], true)): ?> bottom: 0; <?php else: ?> top: 0; <?php endif; ?> transform: none; <?php else: ?> max-width: min(92vw, <?php echo e($pwaWidth); ?>px); width: <?php echo e($pwaWidth); ?>px; <?php endif; ?>">
    <div class="<?php echo e($styleClasses); ?> p-4 flex items-start gap-3 bg-surface-container-lowest"
         style="border-radius: <?php echo e($pwaFullWidth ? 0 : $pwaRadius); ?>px; background: <?php echo e($pwaBg ?: 'var(--hic-surface-container-lowest, #fff)'); ?>; color: <?php echo e($pwaFg ?: 'var(--hic-on-surface, #1a1c1e)'); ?>;">
      <?php if($pwaImageUrl): ?>
        <img src="<?php echo e($pwaImageUrl); ?>" alt="" class="rounded-xl shrink-0 object-cover" width="56" height="56"
             style="width: 56px; height: 56px; border-radius: <?php echo e(max(8, (int) ($pwaRadius / 2))); ?>px;">
      <?php else: ?>
        <span class="w-12 h-12 rounded-xl shrink-0 inline-flex items-center justify-center bg-primary text-on-primary"
              style="border-radius: <?php echo e(max(8, (int) ($pwaRadius / 2))); ?>px;">
          <span class="material-symbols-outlined text-[24px]"><?php echo e($pwaIcon ?: 'install_mobile'); ?></span>
        </span>
      <?php endif; ?>
      <div class="min-w-0 flex-1 space-y-1">
        <p class="font-label text-label-lg" style="color: <?php echo e($pwaFg ?: 'inherit'); ?>;"><?php echo e($pwaTitle); ?></p>
        <p class="font-body text-body-sm opacity-80" data-install-hint><?php echo e($pwaBody); ?></p>
        <div class="flex flex-wrap gap-2 pt-1">
          <button type="button" data-install-accept
                  class="inline-flex items-center gap-1.5 bg-primary text-on-primary px-3 py-2 font-label text-label-md"
                  style="border-radius: <?php echo e(max(6, (int) ($pwaRadius / 2))); ?>px;">
            <span class="material-symbols-outlined text-[16px]">install_mobile</span> <?php echo e($pwaAccept); ?>

          </button>
          <button type="button" data-install-dismiss
                  class="inline-flex items-center gap-1.5 border border-outline-variant px-3 py-2 font-label text-label-md opacity-80"
                  style="border-radius: <?php echo e(max(6, (int) ($pwaRadius / 2))); ?>px;">
            <?php echo e($pwaLater); ?>

          </button>
        </div>
      </div>
      <button type="button" data-install-dismiss aria-label="<?php echo e(__t('বন্ধ করুন')); ?>" class="opacity-70 hover:opacity-100 shrink-0">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
  </div>

  <?php if (! $__env->hasRenderedOnce('e43dedf8-fc9a-4b17-8a1f-aa4865946feb')): $__env->markAsRenderedOnce('e43dedf8-fc9a-4b17-8a1f-aa4865946feb'); ?>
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
    const SNOOZE_DAYS = Math.max(1, parseInt(box.dataset.snooze || '14', 10));
    const DELAY_MS = Math.max(0, parseInt(box.dataset.delay || '3', 10)) * 1000;
    const accept = box.querySelector('[data-install-accept]');
    let deferred = null;

    const isStandalone = () => window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const dismissed = () => {
      try {
        const at = parseInt(localStorage.getItem(KEY) || '0', 10);
        return at && (Date.now() - at) < 1000 * 60 * 60 * 24 * SNOOZE_DAYS;
      } catch (e) { return false; }
    };
    const show = () => { if (!isStandalone() && !dismissed()) box.classList.remove('hidden'); };
    const hide = () => box.classList.add('hidden');

    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferred = e;
      // অ্যাডমিনের দেওয়া বিলম্বের পরে দেখাই
      setTimeout(show, DELAY_MS);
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
      alert(__t('আইফোনে: নিচের “শেয়ার” বাটন চেপে “Add to Home Screen” বেছে নিন।') + '\n' + __t('অ্যান্ড্রয়েডে: ব্রাউজারের মেনু (⋮) → “Install app” / “Add to Home screen”।'));
      hide();
    });

    box.querySelectorAll('[data-install-dismiss]').forEach((b) => b.addEventListener('click', () => {
      try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {}
      hide();
    }));

    // প্রম্পট না এলেও (iOS) অ্যাডমিনের বিলম্ব + একটু পরে একবার দেখাই
    setTimeout(() => {
      if (!deferred && /iPhone|iPad|iPod/.test(navigator.userAgent)) show();
    }, DELAY_MS + 5000);
  })();
  </script>
  <?php endif; ?>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/pwa-install.blade.php ENDPATH**/ ?>