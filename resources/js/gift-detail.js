/* ---------- Gift detail: image gallery, lightbox and copy-share ---------- */
const giftBnDigits = (value) => String(value).replace(/[0-9]/g, (digit) => '০১২৩৪৫৬৭৮৯'[Number(digit)]);

document.addEventListener('click', async (event) => {
  const galleryControl = event.target.closest('[data-gallery-prev], [data-gallery-next]');
  if (galleryControl) {
    const gallery = galleryControl.closest('[data-gift-gallery]');
    if (!gallery) return;
    let images = [];
    try { images = JSON.parse(gallery.dataset.galleryImages || '[]'); } catch (error) { return; }
    if (images.length < 2) return;
    const current = Number(gallery.dataset.galleryIndex || 0);
    const step = galleryControl.hasAttribute('data-gallery-next') ? 1 : -1;
    const index = (current + step + images.length) % images.length;
    gallery.dataset.galleryIndex = String(index);
    const trigger = gallery.querySelector('[data-gift-lightbox-open]');
    const image = gallery.querySelector('[data-gallery-main-image]');
    if (trigger) trigger.dataset.image = images[index];
    if (image) image.src = images[index];
    const count = gallery.querySelector('[data-gallery-count]');
    if (count) count.textContent = `${giftBnDigits(index + 1)}/${giftBnDigits(images.length)} ছবি`;
    return;
  }

  const open = event.target.closest('[data-gift-lightbox-open]');
  if (open) {
    const lightbox = document.querySelector('[data-gift-lightbox]');
    const image = lightbox?.querySelector('[data-lightbox-image]');
    if (!lightbox || !image) return;
    image.src = open.dataset.image || '';
    image.alt = open.dataset.alt || '';
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    lightbox.querySelector('[data-lightbox-close]')?.focus();
    return;
  }

  const close = event.target.closest('[data-lightbox-close]');
  const lightbox = event.target.closest('[data-gift-lightbox]');
  if (close || (lightbox && event.target === lightbox)) {
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
    lightbox.querySelector('[data-lightbox-image]')?.setAttribute('src', '');
    document.querySelector('[data-gift-lightbox-open]')?.focus();
    return;
  }

  const share = event.target.closest('[data-share-gift]');
  if (!share) return;
  const url = share.dataset.url || window.location.href;
  try {
    if (navigator.clipboard?.writeText) {
      await navigator.clipboard.writeText(url);
    } else {
      const input = document.createElement('textarea');
      input.value = url;
      input.setAttribute('readonly', '');
      input.style.position = 'fixed';
      input.style.opacity = '0';
      document.body.append(input);
      input.select();
      const copied = document.execCommand('copy');
      input.remove();
      if (!copied) throw new Error('clipboard unavailable');
    }
    window.hibaToast?.('লিংক কপি হয়েছে।');
  } catch (error) {
    window.hibaToast?.('লিংক কপি করা যায়নি।', true);
  }
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  const lightbox = document.querySelector('[data-gift-lightbox]:not(.hidden)');
  if (!lightbox) return;
  lightbox.classList.add('hidden');
  lightbox.classList.remove('flex');
  document.body.classList.remove('overflow-hidden');
  lightbox.querySelector('[data-lightbox-image]')?.setAttribute('src', '');
  document.querySelector('[data-gift-lightbox-open]')?.focus();
});

/* Guest save is replayed after the existing guest-auth sheet confirms login. */
document.addEventListener('hiba:loggedin', async (event) => {
  const replay = event.detail?.replay;
  if (replay?.action !== 'save' || !replay.listing) return;
  const link = event.detail?.el;
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  try {
    const response = await fetch(`/gifts/${encodeURIComponent(replay.listing)}/save`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    const data = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(data.message || 'save failed');
    if (link) {
      const label = link.querySelector('[data-guest-save-label]');
      if (label) label.textContent = data.saved ? 'সেভ করা হয়েছে' : 'সেভ করুন';
      const icon = link.querySelector('.material-symbols-outlined');
      if (icon) icon.textContent = data.saved ? 'bookmark_added' : 'bookmark_add';
    }
    window.hibaToast?.(data.message || (data.saved ? 'সেভ করা হয়েছে।' : 'সেভ থেকে সরানো হয়েছে।'));
  } catch (error) {
    window.hibaToast?.('সেভ করা যায়নি — আবার চেষ্টা করুন।', true);
  }
});
