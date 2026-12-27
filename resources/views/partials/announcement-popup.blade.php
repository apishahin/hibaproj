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
  $popupDelay = max(0, min(120, (int) setting('popup.delay', 3)));
  $popupFrequency = in_array(setting('popup.frequency', 'day'), ['always', 'session', 'day'], true)
      ? setting('popup.frequency', 'day') : 'day';
  $popupRevision = substr(hash('sha256', $popupText.'|'.$popupImage.'|'.$popupLink), 0, 16);
@endphp

@if ($popupEnabled && ($popupText !== '' || $popupImage !== ''))
  <div data-hiba-announcement-popup data-frequency="{{ $popupFrequency }}" data-delay="{{ $popupDelay }}"
       data-revision="{{ $popupRevision }}" class="hidden fixed inset-0 z-[100] items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
       role="dialog" aria-modal="true" aria-hidden="true" aria-label="{{ __t('সাইটের ঘোষণা') }}">
    <section class="relative max-h-[90dvh] w-full max-w-lg overflow-y-auto rounded-2xl border border-outline-variant bg-surface-container-lowest shadow-2xl">
      <button type="button" data-hiba-popup-close aria-label="{{ __t('বন্ধ করুন') }}"
              class="absolute right-3 top-3 z-10 inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/65 text-white shadow hover:bg-black/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
      @if ($popupLink !== '')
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
            <p class="whitespace-pre-line px-5 py-4 font-body text-body-md leading-relaxed">{{ $popupText }}</p>
          @endif
      @if ($popupLink !== '')
        </a>
      @else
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
    const key = 'hiba.announcement-popup.' + (popup.dataset.revision || 'active');
    const closeButton = popup.querySelector('[data-hiba-popup-close]');
    const previousFocus = document.activeElement;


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
    };
    const close = (remember = true) => {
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
