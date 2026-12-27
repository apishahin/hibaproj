@php
  $popupEnabled = setting_bool('popup.enabled', false);
  $popupText = trim((string) setting('popup.text', ''));
  $popupImagePath = trim((string) setting('popup.image', ''));
  $popupImageUrl = trim((string) setting('popup.image_url', ''));
  $popupImage = $popupImagePath !== ''
      ? (string) \App\Support\Media::url($popupImagePath)
      : ((preg_match('#^https?://#i', $popupImageUrl) && filter_var($popupImageUrl, FILTER_VALIDATE_URL)) ? $popupImageUrl : '');
  $popupRawLink = trim((string) setting('popup.link', ''));
  $popupLocalLink = str_starts_with($popupRawLink, '/') && ! str_starts_with($popupRawLink, '//') && ! str_contains($popupRawLink, '\\');
  $popupExternalLink = preg_match('#^https?://#i', $popupRawLink) && filter_var($popupRawLink, FILTER_VALIDATE_URL);
  $popupLink = ($popupLocalLink || $popupExternalLink) ? $popupRawLink : '';
  $popupButtonLabel = trim((string) setting('popup.button_label', ''));
  $popupButtonBgRaw = (string) setting('popup.button_bg', '#005846');
  $popupButtonBg = preg_match('/^#[0-9a-fA-F]{6}$/', $popupButtonBgRaw) ? strtolower($popupButtonBgRaw) : '#005846';
  $popupButtonTextRaw = (string) setting('popup.button_text_color', '#ffffff');
  $popupButtonTextColor = preg_match('/^#[0-9a-fA-F]{6}$/', $popupButtonTextRaw) ? strtolower($popupButtonTextRaw) : '#ffffff';
  $popupButtonSize = in_array(setting('popup.button_size', 'md'), ['sm', 'md', 'lg'], true)
      ? setting('popup.button_size', 'md') : 'md';
  $popupButtonSizeClasses = match ($popupButtonSize) {
      'sm' => 'min-h-9 px-4 py-2 text-[13px]',
      'lg' => 'min-h-12 px-6 py-3 text-[16px]',
      default => 'min-h-11 px-5 py-2.5 text-[14px]',
  };
  $popupDelay = max(0, min(120, (int) setting('popup.delay', 3)));
  $popupDuration = max(0, min(600, (int) setting('popup.duration', 0)));
  $popupFrequency = in_array(setting('popup.frequency', 'day'), ['always', 'session', 'day'], true)
      ? setting('popup.frequency', 'day') : 'day';
  $popupRevision = substr(hash('sha256', $popupText.'|'.$popupImage.'|'.$popupLink.'|'.$popupButtonLabel.'|'.$popupDuration.'|'.$popupButtonBg.'|'.$popupButtonTextColor.'|'.$popupButtonSize), 0, 16);
@endphp

@if ($popupEnabled && ($popupText !== '' || $popupImage !== ''))
  <div data-hiba-announcement-popup data-frequency="{{ $popupFrequency }}" data-delay="{{ $popupDelay }}"
       data-duration="{{ $popupDuration }}"
       data-revision="{{ $popupRevision }}" class="hidden fixed inset-0 z-[100] items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
       role="dialog" aria-modal="true" aria-hidden="true" aria-label="{{ __t('সাইটের ঘোষণা') }}">
    <section class="relative max-h-[90dvh] w-full max-w-lg overflow-y-auto rounded-2xl border border-outline-variant bg-surface-container-lowest text-center shadow-2xl">
      <button type="button" data-hiba-popup-close aria-label="{{ __t('বন্ধ করুন') }}"
              class="absolute right-3 top-3 z-10 inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/65 text-white shadow hover:bg-black/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
      @if ($popupLink !== '' && $popupButtonLabel === '')
        <a href="{{ $popupLink }}" data-hiba-popup-link
           @if ($popupExternalLink) target="_blank" rel="noopener noreferrer" @endif
           class="block text-on-surface no-underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
      @else
        <div class="text-on-surface">
      @endif
          @if ($popupImage !== '')
            <img src="{{ $popupImage }}" alt="" class="block max-h-[62dvh] w-full object-contain bg-surface-container">
          @endif
          @if ($popupText !== '')
            <p class="whitespace-pre-line px-5 py-4 text-center font-body text-body-md leading-relaxed">{{ $popupText }}</p>
          @endif
      @if ($popupLink !== '' && $popupButtonLabel === '')
        </a>
      @else
        </div>
      @endif
      @if ($popupLink !== '' && $popupButtonLabel !== '')
        <div class="px-5 pb-5">
          <a href="{{ $popupLink }}" data-hiba-popup-link data-hiba-popup-cta data-button-size="{{ $popupButtonSize }}"
             @if ($popupExternalLink) target="_blank" rel="noopener noreferrer" @endif
             class="inline-flex {{ $popupButtonSizeClasses }} items-center justify-center gap-2 rounded-xl font-label shadow-sm transition hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary"
             style="background-color: {{ $popupButtonBg }}; color: {{ $popupButtonTextColor }};">
            {{ $popupButtonLabel }}
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      @endif
    </section>
  </div>

  <script>
  (() => {
    const popup = document.querySelector('[data-hiba-announcement-popup]');
    if (!popup) return;
    const frequency = popup.dataset.frequency || 'day';
    const delay = Math.max(0, parseInt(popup.dataset.delay || '3', 10)) * 1000;
    const duration = Math.max(0, parseInt(popup.dataset.duration || '0', 10)) * 1000;
    const key = 'hiba.announcement-popup.' + (popup.dataset.revision || 'active');
    const closeButton = popup.querySelector('[data-hiba-popup-close]');
    const previousFocus = document.activeElement;
    let durationTimer = null;

    const alreadyDismissed = () => {
      try {
        if (frequency === 'session') return sessionStorage.getItem(key) === '1';
        if (frequency === 'day') {
          const closedAt = parseInt(localStorage.getItem(key) || '0', 10);
          return closedAt > 0 && Date.now() - closedAt < 86400000;
        }
      } catch (e) {}
      return false;
    };
    const rememberDismissal = () => {
      try {
        if (frequency === 'session') sessionStorage.setItem(key, '1');
        else if (frequency === 'day') localStorage.setItem(key, String(Date.now()));
      } catch (e) {}
    };
    const show = () => {
      popup.classList.remove('hidden');
      popup.classList.add('flex');
      popup.setAttribute('aria-hidden', 'false');
      document.body.classList.add('overflow-hidden');
      closeButton?.focus();
      if (duration > 0) durationTimer = window.setTimeout(() => close(true), duration);
    };
    const close = (remember = true) => {
      if (durationTimer !== null) window.clearTimeout(durationTimer);
      if (remember) rememberDismissal();
      popup.classList.add('hidden');
      popup.classList.remove('flex');
      popup.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('overflow-hidden');
      previousFocus?.focus?.();
    };

    if (alreadyDismissed()) return;
    const showWhenAvailable = () => {
      const installPrompt = document.getElementById('hiba-install');
      if (installPrompt && !installPrompt.classList.contains('hidden')) {
        window.setTimeout(showWhenAvailable, 800);
        return;
      }
      show();
    };
    window.setTimeout(showWhenAvailable, delay);
    closeButton?.addEventListener('click', () => close(true));
    popup.addEventListener('click', (event) => {
      if (event.target === popup) close(true);
    });
    popup.querySelector('[data-hiba-popup-link]')?.addEventListener('click', () => close(true));
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !popup.classList.contains('hidden')) close(true);
    });
  })();
  </script>
@endif
