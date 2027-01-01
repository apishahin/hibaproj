import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import './gift-detail.js';

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();

/* ---------- মোবাইল ড্রয়ার ---------- */
const drawer = document.getElementById('mobile-drawer');
const openBtn = document.getElementById('mobile-menu-open');
const closeBtn = document.getElementById('mobile-menu-close');
const backdrop = document.getElementById('mobile-drawer-backdrop');

function setDrawer(open) {
  if (!drawer) return;
  drawer.classList.toggle('hidden', !open);
  openBtn?.setAttribute('aria-expanded', String(open));
  document.body.classList.toggle('overflow-hidden', open);
}
openBtn?.addEventListener('click', () => setDrawer(true));
closeBtn?.addEventListener('click', () => setDrawer(false));
backdrop?.addEventListener('click', () => setDrawer(false));
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setDrawer(false); });

/* ---------- মোবাইল অ্যাডমিন নেভিগেশন ---------- */
const adminNav = document.getElementById('admin-mobile-nav');
const adminNavOpen = document.querySelector('[data-admin-nav-open]');
function setAdminNav(open) {
  if (!adminNav) return;
  adminNav.classList.toggle('hidden', !open);
  adminNav.setAttribute('aria-hidden', String(!open));
  adminNavOpen?.setAttribute('aria-expanded', String(open));
  document.body.classList.toggle('overflow-hidden', open);
}
adminNavOpen?.addEventListener('click', () => setAdminNav(true));
adminNav?.addEventListener('click', (e) => {
  if (e.target.closest('[data-admin-nav-close]')) setAdminNav(false);
});
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && adminNav && !adminNav.classList.contains('hidden')) setAdminNav(false);
});

/* ---------- মোবাইল অ্যাকাউন্ট মেনু ---------- */
const mobileUserMenu = document.querySelector('[data-mobile-user-menu]');
const mobileUserMenuToggle = document.querySelector('[data-mobile-user-menu-toggle]');
function setMobileUserMenu(open) {
  if (!mobileUserMenu) return;
  mobileUserMenu.classList.toggle('hidden', !open);
  mobileUserMenu.setAttribute('aria-hidden', String(!open));
  mobileUserMenuToggle?.setAttribute('aria-expanded', String(open));
  document.documentElement.classList.toggle('overflow-hidden', open);
}
mobileUserMenuToggle?.addEventListener('click', () => setMobileUserMenu(true));
mobileUserMenu?.addEventListener('click', (e) => {
  if (e.target.closest('[data-mobile-user-menu-close]')) setMobileUserMenu(false);
});
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && mobileUserMenu && !mobileUserMenu.classList.contains('hidden')) setMobileUserMenu(false);
});

/* ---------- পাসওয়ার্ড দেখা/লুকানো ---------- */
document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const input = document.getElementById(btn.dataset.togglePw);
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.querySelector('.material-symbols-outlined').textContent = show ? 'visibility_off' : 'visibility';
  });
});

/* ---------- পাসওয়ার্ড শক্তি মিটার ---------- */
const strengthWrap = document.querySelector('[data-strength]');
if (strengthWrap) {
  const input = strengthWrap.querySelector('input[type=password]');
  const bars = strengthWrap.querySelectorAll('[data-bar]');
  const label = strengthWrap.querySelector('[data-strength-label]');
  const levels = [
    ['কম', 'bg-error'],
    ['মাঝারি', 'bg-secondary-container'],
    ['ভালো', 'bg-primary-hover'],
    ['শক্তিশালী', 'bg-primary'],
  ];
  input?.addEventListener('input', () => {
    const v = input.value;
    let score = 0;
    if (v.length >= 8) score++;
    if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
    if (/\d/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) score++;
    const [text, colour] = levels[Math.max(0, score - 1)] || levels[0];
    bars.forEach((bar, i) => {
      bar.className = 'h-1.5 rounded-full transition-colors ' + (i < score ? colour : 'bg-surface-container-high');
    });
    if (label) label.textContent = 'শক্তি: ' + (v ? text : '—');
  });
}

/* ---------- অনুরোধ পপআপ (hibav2 ধাঁচে) ---------- */
function openRequestModal(listingId, itemTitle, giverName, area, imageUrl = '') {
  const modal = document.getElementById('requestModal');
  if (!modal) return false;

  const title = document.getElementById('modalItemTitle');
  const detail = document.getElementById('modalGiverDetail');
  const image = document.getElementById('modalItemImage');
  const form = document.getElementById('requestForm');
  const error = document.getElementById('modalError');
  const requested = document.getElementById('modalRequested');

  const title2 = decodeURIComponent(itemTitle || '');
  const giver2 = decodeURIComponent(giverName || '');
  const area2 = decodeURIComponent(area || '');
  if (title) title.textContent = title2 || 'উপহার';
  if (detail) detail.textContent = 'দাতা: ' + (giver2 || 'প্রতিবেশী') + ' • এলাকা: ' + (area2 || '—');
  if (image) {
    const src = imageUrl ? decodeURIComponent(imageUrl) : '';
    if (src) image.src = src;
    else image.removeAttribute('src');
    image.alt = title2 || 'উপহার';
    image.classList.toggle('hidden', !src);
  }
  if (form) {
    form.dataset.listingId = listingId;
    form.action = '/gifts/' + encodeURIComponent(listingId) + '/request';
    const source = [...document.querySelectorAll('form.js-request')].find((candidate) => candidate.dataset.listingId === listingId);
    const partial = source?.dataset.allowPartial === '1';
    const available = source?.dataset.quantityAvailable || '1';
    const unit = source?.dataset.quantityUnit ? decodeURIComponent(source.dataset.quantityUnit) : 'টি';
    const quantityWrap = form.querySelector('[data-request-quantity-wrap]');
    const quantityInput = form.querySelector('[name="quantity"]');
    const unitLabel = form.querySelector('[data-request-quantity-unit]');
    if (quantityWrap) quantityWrap.classList.toggle('hidden', !partial);
    if (quantityInput) {
      quantityInput.max = available;
      quantityInput.value = partial ? '1' : available;
      quantityInput.required = partial;
    }
    if (unitLabel) unitLabel.textContent = unit;
  }
  if (requested) requested.classList.add('hidden');
  if (error) { error.classList.add('hidden'); error.textContent = ''; }
  const msg = document.getElementById('requestMessage');
  if (msg) msg.value = '';
  form?.querySelectorAll('input[name="handover_methods[]"]').forEach((input) => { input.checked = false; });

  modal.classList.remove('hidden');
  modal.classList.add('flex');
  document.body.classList.add('overflow-hidden');
  window.setTimeout(() => msg?.focus({ preventScroll: true }), 60);
  return true;
}

function closeRequestModal() {
  const modal = document.getElementById('requestModal');
  if (!modal) return;
  modal.classList.add('hidden');
  modal.classList.remove('flex');
  document.body.classList.remove('overflow-hidden');
}

window.openRequestModal = openRequestModal;
window.closeRequestModal = closeRequestModal;

document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeRequestModal(); });
document.addEventListener('click', (e) => {
  const backdrop = e.target.closest?.('[data-request-modal]');
  if (backdrop && e.target === backdrop) closeRequestModal();
});

/* ছোট টোস্ট — পেজ রিলোড ছাড়াই ফিডব্যাক */
function hibaToast(message, isError = false) {
  let wrap = document.getElementById('hiba-toast');
  if (!wrap) {
    wrap = document.createElement('div');
    wrap.id = 'hiba-toast';
    wrap.className = 'fixed bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2 z-[70] w-[min(92vw,28rem)] space-y-2';
    document.body.appendChild(wrap);
  }
  const el = document.createElement('div');
  el.className = 'rounded-xl px-4 py-3 font-body text-body-sm shadow-lg ' +
    (isError ? 'bg-error-container text-on-error-container' : 'bg-primary text-on-primary');
  el.textContent = message;
  wrap.appendChild(el);
  setTimeout(() => el.remove(), 5000);
}
// v25 — ব্লেড/ইনলাইন স্ক্রিপ্ট থেকে window.hibaToast?.(...) কাজ করার জন্য গ্লোবাল করা হলো
window.hibaToast = hibaToast;

/* কার্ড/ডিটেইল পাতার "অনুরোধ" — ক্লিকে পপআপ, সাবমিটে AJAX */
function markRequested(listingId) {
  document.querySelectorAll('[data-request-btn="' + listingId + '"]').forEach((btn) => {
    btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">check</span> অনুরোধ পাঠানো';
    btn.classList.remove('bg-primary', 'text-on-primary', 'hover:bg-primary-hover');
    btn.classList.add('bg-secondary-fixed', 'text-on-secondary-fixed');
    btn.dataset.requested = '1';
  });
}


/* ---------- v25.8: পপআপে লগইনের পরে আটকে থাকা কাজটা চালানো ---------- */
async function handleLoggedIn(detail) {
  const { action, el, replay } = detail || {};

  // কার্ডের অতিথি-লিংক থেকে লগইন হলে — ঠিক সেই কার্ডেই আসল কাজটা চালাই
  if (replay?.listing) {
    const link = document.querySelector(`[data-guest-listing="${replay.listing}"]`);
    const card = link?.closest('article');

    if (replay.action === 'request') {
      // লগইন হয়ে গেছে — এখন সরাসরি অনুরোধের পপআপ খুলি (পাতা বদলাতে হবে না)
      const form = card?.querySelector('form.js-request');
      if (form) {
        openRequestModal(form.dataset.listingId, form.dataset.title, form.dataset.giver, form.dataset.area, form.dataset.image);
      } else if (link) {
        openRequestModal(link.dataset.guestListing, link.dataset.guestTitle, link.dataset.guestGiver, link.dataset.guestArea, link.dataset.guestImage);
      }
      return;
    }

    if (replay.action === 'thanks') {
      // দোয়া — সরাসরি AJAX, কার্ডের বাটনটাও সাথে সাথে বদলে দিই
      const btn = card?.querySelector('[data-thanks-btn]') || link;
      const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
      fetch(`/gifts/${encodeURIComponent(replay.listing)}/thanks`, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json', 'X-CSRF-TOKEN': token },
      })
        .then((r) => r.json())
        .then((d) => {
          if (btn) {
            btn.classList.add('bg-secondary-fixed', 'border-secondary', 'text-on-secondary-fixed');
            const icon = btn.querySelector('.material-symbols-outlined');
            if (icon) icon.textContent = 'volunteer_activism';
          }
          hibaToast(d?.message || 'দোয়া পাঠানো হয়েছে।');
        })
        .catch(() => hibaToast('দোয়া পাঠানো যায়নি — আবার চেষ্টা করুন।', true));
      return;
    }
  }

  if (!action) return;

  if (action === 'request') {
    // আটকে থাকা ক্লিকটা চালাই — ঠিক যে কার্ডে চাপ পড়েছিল
    // (লগইন-লিংকে আবার ক্লিক করলে আবার /login-এ চলে যেত, তাই বাদ)
    const now = el?.isConnected && !el.hasAttribute('data-guest-open') ? el : null;
    if (now) {
      now.click();
      return;
    }
    const form = el?.closest?.('form.js-request');
    if (form) {
      openRequestModal(form.dataset.listingId, form.dataset.title, form.dataset.giver, form.dataset.area, form.dataset.image);
    }
    return;
  }

  if ((action === 'thanks' || action === 'save') && el?.isConnected) {
    el.click();
  }
}
window.HibaLoggedIn = handleLoggedIn;
document.addEventListener('hiba:loggedin', (e) => handleLoggedIn(e.detail));

document.querySelectorAll('form.js-request').forEach((form) => {
  form.addEventListener('submit', (e) => {
    const btn = form.querySelector('button[type=submit]');
    if (btn?.dataset.requested === '1') { e.preventDefault(); return; }
    if (!document.getElementById('requestModal')) return; // পপআপ নেই → স্বাভাবিক সাবমিট
    e.preventDefault();
    openRequestModal(
      form.dataset.listingId,
      form.dataset.title,
      form.dataset.giver,
      form.dataset.area,
      form.dataset.image,
    );
  });
});

const requestForm = document.getElementById('requestForm');
requestForm?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = requestForm.querySelector('button[type=submit]');
  const error = document.getElementById('modalError');
  if (btn) { btn.disabled = true; btn.classList.add('opacity-60'); }
  if (error) error.classList.add('hidden');

  try {
    const res = await fetch(requestForm.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
      body: new FormData(requestForm),
    });
    const data = await res.json().catch(() => ({}));
    const ok = res.ok && data.requested !== false;

    if (ok) {
      closeRequestModal();
      markRequested(requestForm.dataset.listingId);
      hibaToast(data.message || 'অনুরোধ পাঠানো হয়েছে।');
      requestForm.reset();
    } else {
      let msg = data.message;
      if (!msg && data.errors) msg = Object.values(data.errors).flat()[0];
      if (!msg) {
        msg = (res.status === 419 || res.status === 401)
          ? 'আপনার সেশন শেষ হয়ে গেছে — পাতাটি একবার রিফ্রেশ করে আবার চেষ্টা করুন।'
          : (res.status === 404 ? 'এই উপহারটি আর পাওয়া যাচ্ছে না।' : 'অনুরোধ পাঠানো যায়নি।');
      }
      if (error) { error.textContent = msg; error.classList.remove('hidden'); }
      else hibaToast(msg, true);
    }
  } catch (err) {
    if (error) { error.textContent = 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।'; error.classList.remove('hidden'); }
  } finally {
    if (btn) { btn.disabled = false; btn.classList.remove('opacity-60'); }
  }
});

/* Donor method choice — update the pill in-place without a full page reload. */
document.addEventListener('submit', async (event) => {
  const form = event.target.closest?.('[data-request-method-form]');
  if (!form) return;
  event.preventDefault();
  if (form.dataset.sending === '1') return;

  form.dataset.sending = '1';
  const buttons = [...document.querySelectorAll('[data-request-method-choice]')];
  buttons.forEach((button) => { button.disabled = true; button.classList.add('opacity-60'); });

  try {
    const response = await fetch(form.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
      body: new FormData(form),
      credentials: 'same-origin',
    });
    const data = await response.json().catch(() => ({}));
    if (!response.ok || data.ok !== true) {
      hibaToast(data.message || 'পদ্ধতিটি সংরক্ষণ করা যায়নি — আবার চেষ্টা করুন।', true);
      return;
    }

    buttons.forEach((button) => {
      const selected = button.dataset.requestMethodChoice === data.selected;
      button.setAttribute('aria-pressed', String(selected));
      button.classList.toggle('border-primary', selected);
      button.classList.toggle('bg-primary-fixed/60', selected);
      button.classList.toggle('text-primary', selected);
      button.classList.toggle('border-outline-variant', !selected);
      button.classList.toggle('bg-white', !selected);
      button.classList.toggle('text-on-surface', !selected);
      button.classList.toggle('hover:border-primary/50', !selected);
      const check = button.querySelector('[data-method-check]');
      if (check) check.style.display = selected ? 'inline-flex' : 'none';
    });
    const methodRow = form.closest('[data-request-method-row]');
    const rowLabel = methodRow?.querySelector('[data-method-row-label]');
    if (methodRow && rowLabel) rowLabel.textContent = methodRow.dataset.currentLabel;
    hibaToast(data.message || 'পদ্ধতিটি requester-কে জানানো হয়েছে।');
  } catch {
    hibaToast('নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।', true);
  } finally {
    form.dataset.sending = '0';
    buttons.forEach((button) => { button.disabled = false; button.classList.remove('opacity-60'); });
  }
});

/* ---------- দোয়া — পেজ রিলোড ছাড়াই টগল ---------- */
document.querySelectorAll('form.js-thanks').forEach((form) => {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('[data-thanks-btn]');
    const label = form.querySelector('[data-thanks-label]');
    if (btn?.dataset.busy === '1') return;
    if (btn) btn.dataset.busy = '1';

    const on = 'bg-secondary-fixed border-secondary text-on-secondary-fixed';
    const off = 'border-outline-variant text-on-surface-variant hover:bg-surface-container';
    const wasOn = btn?.classList.contains('bg-secondary-fixed');
    // অপটিমিস্টিক: সাথে সাথে বদলে দিই, সার্ভার ফেরত দিলে মিলিয়ে নিই
    btn?.classList.toggle('bg-secondary-fixed', !wasOn);
    btn?.classList.toggle('border-secondary', !wasOn);
    btn?.classList.toggle('text-on-secondary-fixed', !wasOn);
    btn?.classList.toggle('border-outline-variant', wasOn);
    btn?.classList.toggle('text-on-surface-variant', wasOn);
    if (label) label.textContent = !wasOn ? 'দোয়া হয়েছে' : 'দোয়া';

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        body: new FormData(form),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'ব্যর্থ');
      const thanked = data.thanked ?? !wasOn;
      if (btn) {
        btn.classList.toggle('bg-secondary-fixed', thanked);
        btn.classList.toggle('border-secondary', thanked);
        btn.classList.toggle('text-on-secondary-fixed', thanked);
        btn.classList.toggle(off.split(' ')[0], !thanked);
        btn.classList.toggle(off.split(' ')[1], !thanked);
      }
      if (label) label.textContent = thanked ? 'দোয়া হয়েছে' : 'দোয়া';
      // কার্ডের দোয়া-সংখ্যা আপডেট
      document.querySelectorAll('[data-thanks-count="' + form.dataset.listingId + '"]').forEach((el) => {
        if (typeof data.count === 'number') el.textContent = '☾ ' + toBn(data.count) + ' দোয়া';
      });
      if (data.message) hibaToast(data.message);
    } catch (err) {
      // ফিরিয়ে আনি
      if (btn) {
        btn.classList.toggle('bg-secondary-fixed', wasOn);
        btn.classList.toggle('border-secondary', wasOn);
        btn.classList.toggle('text-on-secondary-fixed', wasOn);
        btn.classList.toggle('border-outline-variant', !wasOn);
        btn.classList.toggle('text-on-surface-variant', !wasOn);
      }
      if (label) label.textContent = wasOn ? 'দোয়া হয়েছে' : 'দোয়া';
      hibaToast('দোয়া পাঠানো যায়নি — আবার চেষ্টা করুন।', true);
    } finally {
      if (btn) btn.dataset.busy = '';
    }
  });
});

function toBn(n) {
  const bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
  return String(n).replace(/\d/g, (d) => bn[+d]);
}

/* ---------- সংরক্ষণ (save) — রিলোড ছাড়াই ---------- */
document.querySelectorAll('form.js-save').forEach((form) => {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('[data-save-btn]');
    const icon = form.querySelector('[data-save-icon]');
    const label = form.querySelector('[data-save-label]');
    if (btn?.dataset.busy === '1') return;
    if (btn) btn.dataset.busy = '1';
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        body: new FormData(form),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'ব্যর্থ');
      const saved = !!data.saved;
      if (btn) btn.dataset.saved = saved ? '1' : '0';
      if (label) label.textContent = saved ? 'সংরক্ষিত' : 'পরে দেখব';
      if (icon) icon.textContent = saved ? 'bookmark_added' : 'bookmark_border';
      if (data.message) hibaToast(data.message);
    } catch (err) {
      hibaToast('সংরক্ষণ করা যায়নি — আবার চেষ্টা করুন।', true);
    } finally {
      if (btn) btn.dataset.busy = '';
    }
  });
});


/* ---------- v17: ছবি আপলোডের প্রিভিউ ---------- */
document.querySelectorAll('[data-photo-input]').forEach((input) => {
  input.addEventListener('change', () => {
    const box = document.getElementById(input.dataset.preview);
    if (!box) return;
    box.innerHTML = '';
    [...input.files].slice(0, 4).forEach((file) => {
      if (!file.type.startsWith('image/')) return;
      const url = URL.createObjectURL(file);
      const fig = document.createElement('figure');
      fig.className = 'relative aspect-[4/3] rounded-lg overflow-hidden border border-outline-variant bg-surface-container';
      const img = document.createElement('img');
      img.src = url;
      img.alt = file.name;
      img.className = 'w-full h-full object-cover';
      img.onload = () => URL.revokeObjectURL(url);
      const tag = document.createElement('figcaption');
      tag.className = 'absolute bottom-1 left-1 rounded bg-inverse-surface/70 text-white px-1.5 py-0.5 text-[10px]';
      tag.textContent = (file.size / 1024 / 1024).toFixed(1) + ' MB';
      fig.append(img, tag);
      box.append(fig);
    });
  });
});


/* ---------- v20: লাইভ চ্যাট — পেজ রিফ্রেশ ছাড়াই নতুন বার্তা ---------- */
(function initLiveChat() {
  const box = document.getElementById('chat-box');
  if (!box) return;

  const form = box.closest('section')?.querySelector('[data-chat-form]');
  const input = form?.querySelector('[data-chat-input]');
  const status = box.closest('section')?.querySelector('[data-chat-status]');
  const presenceNode = box.closest('section')?.querySelector('[data-chat-presence]');
  const typingNode = box.closest('section')?.querySelector('[data-chat-typing]');
  const typingText = typingNode?.querySelector('[data-chat-typing-text]');
  const soundToggle = box.closest('section')?.querySelector('[data-chat-sound-toggle]');
  const soundLabel = soundToggle?.querySelector('[data-chat-sound-label]');
  const soundIcon = soundToggle?.querySelector('[data-chat-sound-icon]');
  const endpoint = box.dataset.chatEndpoint;
  const typingEndpoint = box.dataset.typingEndpoint;
  const csrfToken = form?.querySelector('input[name="_token"]')?.value;
  let lastId = parseInt(box.dataset.chatLast || '0', 10) || 0;
  let busy = false;
  let counterpartWasTyping = false;
  let typingTimer = null;
  let lastTypingSignalAt = 0;
  let soundEnabled = true;
  let audioContext = null;
  try { soundEnabled = localStorage.getItem('hiba-chat-sound') !== 'off'; } catch (e) { /* storage can be unavailable */ }

  const scrollBottom = () => { box.scrollTop = box.scrollHeight; };

  function updateSoundToggle() {
    if (!soundToggle) return;
    soundToggle.setAttribute('aria-pressed', soundEnabled ? 'true' : 'false');
    if (soundLabel) soundLabel.textContent = soundEnabled
      ? (soundToggle.dataset.soundOnLabel || 'Sound on')
      : (soundToggle.dataset.soundOffLabel || 'Sound off');
    if (soundIcon) soundIcon.textContent = soundEnabled ? 'volume_up' : 'volume_off';
  }

  function unlockAudio() {
    if (!soundEnabled) return;
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) return;
    try {
      if (!audioContext) audioContext = new AudioContextClass();
      if (audioContext.state === 'suspended') audioContext.resume().catch(() => {});
    } catch (e) { /* audio is optional; chat remains fully functional */ }
  }

  function playChatSound(kind) {
    if (!soundEnabled || !audioContext || audioContext.state !== 'running') return;
    const now = audioContext.currentTime;
    const notes = kind === 'message' ? [
      { frequency: 880, start: 0, duration: 0.12, volume: 0.045 },
      { frequency: 1174.66, start: 0.11, duration: 0.20, volume: 0.035 },
    ] : [
      { frequency: 720, start: 0, duration: 0.045, volume: 0.022 },
    ];
    notes.forEach((note) => {
      const oscillator = audioContext.createOscillator();
      const gain = audioContext.createGain();
      oscillator.type = kind === 'message' ? 'sine' : 'triangle';
      oscillator.frequency.value = note.frequency;
      gain.gain.setValueAtTime(0.0001, now + note.start);
      gain.gain.exponentialRampToValueAtTime(note.volume, now + note.start + 0.012);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + note.start + note.duration);
      oscillator.connect(gain);
      gain.connect(audioContext.destination);
      oscillator.start(now + note.start);
      oscillator.stop(now + note.start + note.duration + 0.01);
    });
  }

  soundToggle?.addEventListener('click', () => {
    soundEnabled = !soundEnabled;
    try { localStorage.setItem('hiba-chat-sound', soundEnabled ? 'on' : 'off'); } catch (e) { /* ignore */ }
    updateSoundToggle();
    if (soundEnabled) unlockAudio();
  });
  updateSoundToggle();
  // Browsers require a user gesture before Web Audio may play; this silently unlocks it.
  document.addEventListener('pointerdown', unlockAudio, { once: true, passive: true });
  document.addEventListener('keydown', unlockAudio, { once: true });

  async function publishTyping(isTyping) {
    if (!typingEndpoint || !csrfToken) return;
    try {
      await fetch(typingEndpoint, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({ typing: isTyping }),
        keepalive: !isTyping,
      });
    } catch (e) { /* typing state is best-effort */ }
  }

  function noteLocalTyping() {
    if (!input) return;
    if (typingTimer) clearTimeout(typingTimer);
    if (!input.value.trim()) {
      publishTyping(false);
      return;
    }
    const now = Date.now();
    if (now - lastTypingSignalAt >= 1200) {
      lastTypingSignalAt = now;
      publishTyping(true);
    }
    typingTimer = setTimeout(() => publishTyping(false), 2600);
  }

  input?.addEventListener('input', noteLocalTyping);
  input?.addEventListener('blur', () => {
    if (typingTimer) clearTimeout(typingTimer);
    publishTyping(false);
  });

  scrollBottom();

  function renderPresence(presence) {
    if (!presenceNode || !presence) return;
    const text = presenceNode.querySelector('[data-presence-text]');
    const dot = presenceNode.querySelector('[data-presence-dot]');
    if (presence.online) {
      if (text) text.textContent = presenceNode.dataset.onlineLabel || 'Online';
      if (dot) dot.className = 'h-2 w-2 rounded-full bg-emerald-500';
      presenceNode.classList.add('text-emerald-700');
      presenceNode.classList.remove('text-on-surface-variant');
    } else {
      const lastSeen = presence.last_seen_human;
      if (text) text.textContent = lastSeen
        ? (presenceNode.dataset.lastSeenPrefix || 'Last seen ') + lastSeen
        : (presenceNode.dataset.neverSeenLabel || 'Not active yet');
      if (dot) dot.className = 'h-2 w-2 rounded-full bg-on-surface-variant';
      presenceNode.classList.add('text-on-surface-variant');
      presenceNode.classList.remove('text-emerald-700');
    }
  }

  function setStatus(text, tone) {
    if (!status) return;
    status.innerHTML = '';
    const icon = document.createElement('span');
    icon.className = 'material-symbols-outlined text-[14px]';
    icon.textContent = tone === 'error' ? 'error' : (tone === 'live' ? 'bolt' : 'schedule');
    status.append(icon, document.createTextNode(' ' + text));
    status.className = 'font-body text-[12px] inline-flex items-center gap-1 ' +
      (tone === 'error' ? 'text-error' : 'text-on-surface-variant');
  }

  let refreshingWorkflow = false;
  let pendingWorkflowState = null;

  async function refreshHandoverWorkflow(state) {
    if (!state || state === box.dataset.workflowState || refreshingWorkflow) return;
    const liveSchedule = document.querySelector('[data-handover-schedule][data-workflow-dirty="1"]');
    if (liveSchedule) { pendingWorkflowState = state; return; }
    refreshingWorkflow = true;
    try {
      const response = await fetch(window.location.href, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
        credentials: 'same-origin',
        cache: 'no-store',
      });
      if (!response.ok) throw new Error('পৃষ্ঠা আপডেট করা যায়নি');
      const html = await response.text();
      const freshDoc = new DOMParser().parseFromString(html, 'text/html');
      const freshChat = freshDoc.getElementById('chat-box');
      const slotIds = [
        'handover-status-chip',
        'handover-progress-slot',
        'handover-next-slot',
        'handover-before-chat',
        'handover-finalize-slot',
        'handover-actions-slot',
      ];
      for (const id of slotIds) {
        const current = document.getElementById(id);
        const fresh = freshDoc.getElementById(id);
        if (current && fresh) {
          current.className = fresh.className;
          current.innerHTML = fresh.innerHTML;
        }
      }
      for (const id of ['handover-content-grid', 'handover-main-column']) {
        const current = document.getElementById(id);
        const fresh = freshDoc.getElementById(id);
        if (current && fresh) current.className = fresh.className;
      }
      box.dataset.workflowState = freshChat?.dataset.workflowState || state;
      document.dispatchEvent(new CustomEvent('handover:workflow-updated'));
      if (pendingWorkflowState && pendingWorkflowState !== box.dataset.workflowState) {
        const nextState = pendingWorkflowState;
        pendingWorkflowState = null;
        queueMicrotask(() => refreshHandoverWorkflow(nextState));
      }
    } catch (error) {
      console.warn('Handover workflow refresh failed', error);
    } finally {
      refreshingWorkflow = false;
    }
  }

  document.addEventListener('submit', async (event) => {
    const form = event.target.closest?.('form[data-handover-ajax]');
    if (!form || form.dataset.sending === '1') return;
    // The schedule form's local submit handler first opens its proposal-review dialog.
    if (form.matches('[data-handover-schedule]') && event.defaultPrevented && form.dataset.scheduleConfirmed !== '1') return;
    if (event.defaultPrevented) return;
    event.preventDefault();
    form.dataset.sending = '1';
    const buttons = [...form.querySelectorAll('button[type="submit"]')];
    buttons.forEach((button) => { button.disabled = true; button.classList.add('opacity-60'); });
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        body: new FormData(form),
        credentials: 'same-origin',
      });
      const data = await response.json().catch(() => ({}));
      if (!response.ok || data.ok === false) {
        const message = data.message || Object.values(data.errors || {}).flat()[0] || 'কাজটি সম্পন্ন করা যায়নি।';
        throw new Error(message);
      }
      form.dataset.workflowDirty = '0';
      hibaToast(data.message || 'হস্তান্তরের তথ্য আপডেট হয়েছে।');
      if (data.workflow_state) await refreshHandoverWorkflow(data.workflow_state);
    } catch (error) {
      hibaToast(error.message || 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।', true);
    } finally {
      form.dataset.sending = '0';
      buttons.forEach((button) => { button.disabled = false; button.classList.remove('opacity-60'); });
    }
  });

  function render(m) {
    if (document.querySelector(`[data-message-id="${m.id}"]`)) return false;
    const wrap = document.createElement('div');
    wrap.className = 'flex gap-2' + (m.mine ? ' flex-row-reverse' : '');
    wrap.setAttribute('data-message-id', m.id);

    const avatar = document.createElement('div');
    avatar.className = 'w-8 h-8 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-label text-label-sm shrink-0';
    avatar.textContent = (m.sender || '?').trim().charAt(0);

    const bubble = document.createElement('div');
    bubble.className = 'max-w-md rounded-xl border px-3 py-2 space-y-1 ' + (m.mine ? 'border-primary/20 bg-primary-fixed/50' : 'border-outline-variant/70 bg-surface-container-lowest');
    const head = document.createElement('p');
    head.className = 'font-label text-label-sm ' + (m.mine ? 'text-primary' : 'text-on-surface-variant');
    head.textContent = `${m.sender} • ${m.time}`;
    if (m.attachment && m.attachment.url) {
      const link = document.createElement('a');
      link.href = m.attachment.url;
      link.target = '_blank';
      link.rel = 'noopener';
      link.className = 'block';
      const img = document.createElement('img');
      img.src = m.attachment.thumb || m.attachment.url;
      img.alt = m.attachment.name || 'সংযুক্তি';
      img.loading = 'lazy';
      img.className = 'rounded-lg max-h-56 w-auto border border-outline-variant/60';
      link.appendChild(img);
      bubble.appendChild(link);
    }
    if (m.body) {
      const body = document.createElement('p');
      body.className = 'font-body text-body-sm text-on-surface whitespace-pre-line';
      body.textContent = m.body;
      bubble.appendChild(body);
    }

    wrap.append(avatar, bubble);
    box.querySelector('[data-chat-empty]')?.remove();
    box.append(wrap);
    return true;
  }

  async function poll() {
    if (busy || document.hidden) return;
    busy = true;
    try {
      const res = await fetch(`${endpoint}?after=${lastId}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
      });
      if (!res.ok) throw new Error('ফিড পাওয়া যায়নি');
      const data = await res.json();
      renderPresence(data.presence);
      if (data.workflow_state && data.workflow_state !== box.dataset.workflowState) {
        refreshHandoverWorkflow(data.workflow_state);
      }
      const counterpartTyping = !!data.typing;
      if (typingNode) {
        typingNode.hidden = !counterpartTyping;
        if (counterpartTyping && typingText) {
          typingText.textContent = `${box.dataset.counterpartName || 'অপর পক্ষ'} ${box.dataset.typingSuffix || 'লিখছেন…'}`;
        }
      }
      if (counterpartTyping && !counterpartWasTyping) playChatSound('typing');
      counterpartWasTyping = counterpartTyping;
      let added = 0;
      let gotIncoming = false;
      (data.messages || []).forEach((m) => {
        if (render(m)) {
          lastId = Math.max(lastId, m.id);
          added++;
          if (!m.mine) gotIncoming = true;
        }
      });
      if (gotIncoming) playChatSound('message');
      if (added) scrollBottom();
      setStatus('লাইভ — নতুন বার্তা নিজে নিজেই দেখা যাবে', 'live');
    } catch (e) {
      setStatus('সংযোগে সমস্যা — আবার চেষ্টা করছে…', 'error');
    } finally {
      busy = false;
    }
  }

  // সংযুক্তি: ফাইল বাছাই ও প্রিভিউ
  const attachInput = form?.querySelector('[data-chat-attach]');
  const attachBox = document.getElementById('chat-attach-preview');
  const attachThumb = document.getElementById('chat-attach-thumb');
  const attachName = document.getElementById('chat-attach-name');

  form?.querySelector('[data-chat-attach-open]')?.addEventListener('click', () => attachInput?.click());

  attachInput?.addEventListener('change', () => {
    const file = attachInput.files?.[0];
    if (!file) return;
    if (!file.type.startsWith('image/')) {
      hibaToast('শুধু ছবি সংযুক্ত করা যাবে।', true);
      attachInput.value = '';
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      hibaToast('ছবিটি ৫ MB-এর কম হতে হবে।', true);
      attachInput.value = '';
      return;
    }
    if (attachThumb) attachThumb.src = URL.createObjectURL(file);
    if (attachName) attachName.textContent = file.name;
    attachBox?.classList.remove('hidden');
    attachBox?.classList.add('flex');
  });

  form?.querySelector('[data-chat-attach-clear]')?.addEventListener('click', () => {
    if (attachInput) attachInput.value = '';
    attachBox?.classList.add('hidden');
    attachBox?.classList.remove('flex');
  });

  // নতুন বার্তা পেজ রিলোড ছাড়াই পাঠাই
  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const text = (input?.value || '').trim();
    const hasFile = !!(attachInput?.files && attachInput.files.length);
    if (typingTimer) clearTimeout(typingTimer);
    publishTyping(false);
    if (text.length < 1 && !hasFile) return;
    const btn = form.querySelector('button');
    if (btn) btn.disabled = true;
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        body: new FormData(form),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'পাঠানো যায়নি');
      if (data.message) { render(data.message); lastId = Math.max(lastId, data.message.id || 0); }
      if (input) input.value = '';
      if (attachInput) attachInput.value = '';
      attachBox?.classList.add('hidden');
      attachBox?.classList.remove('flex');
      scrollBottom();
    } catch (err) {
      hibaToast(err.message || 'বার্তা পাঠানো যায়নি।', true);
    } finally {
      if (btn) btn.disabled = false;
      input?.focus();
    }
  });

  poll();
  setInterval(poll, 3000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
})();

/* =========================================================================
   v22 — “ইনস্ট্যান্ট” অনুভূতি
   ১) লিংকে হোভার/স্পর্শ করলেই পরের পাতা আগে থেকে এনে রাখি (prefetch)
   ২) ক্লিকের সাথে সাথে উপরের পাতলা প্রগ্রেস-বার — সাদা পাতা/ঝাঁপ দেখা যায় না
   ৩) বার্তার সংখ্যা ৩০ সেকেন্ডে একবার নিজে নিজে হালনাগাদ
   ৪) চ্যাট খুললে “পড়া হয়েছে” চিহ্ন — ইনবক্স/বেলের সংখ্যা সাথে সাথে কমে
   ========================================================================= */

/* ---------- ১. প্রিফেচ (ক্লিকের আগেই পাতা তৈরি) ---------- */
(() => {
  const done = new Set();
  const isSameSite = (u) => u.origin === location.origin && u.pathname !== location.pathname;

  function prefetch(href) {
    if (!href || done.has(href)) return;
    let url;
    try { url = new URL(href, location.href); } catch (e) { return; }
    if (!isSameSite(url) || url.pathname.startsWith('/logout')) return;
    done.add(href);
    // ব্রাউজার নিজেই সমর্থন করলে সেটাই ব্যবহার করি
    const link = document.createElement('link');
    link.rel = 'prefetch';
    link.href = url.href;
    link.as = 'document';
    document.head.appendChild(link);
  }

  // ইচ্ছাকৃত লিংকগুলো আগে (নেভিগেশন, কার্ড)
  document.querySelectorAll('a[data-prefetch][href]').forEach((a) => {
    prefetch(a.getAttribute('href'));
  });

  // হোভার/ফোকাস/স্পর্শে — ব্যবহারকারী যেতে পারেন এমন পাতা
  const onIntent = (e) => {
    const a = e.target.closest?.('a[href]');
    if (!a || a.target === '_blank' || a.hasAttribute('download') || a.dataset.noPrefetch !== undefined) return;
    prefetch(a.getAttribute('href'));
  };
  document.addEventListener('pointerover', onIntent, { passive: true });
  document.addEventListener('touchstart', onIntent, { passive: true });
  document.addEventListener('focusin', onIntent);

  // ধীর সংযোগে প্রিফেচ বন্ধ রাখি (ডাটা বাঁচাতে)
  if (navigator.connection && /(^|-)2g$/.test(navigator.connection.effectiveType || '')) {
    done.clear();
  }
})();

/* ---------- ২. ক্লিকের সাথে সাথে প্রগ্রেস-বার ---------- */
(() => {
  let bar = null;
  let timer = null;

  function ensureBar() {
    if (bar) return bar;
    bar = document.createElement('div');
    bar.id = 'hiba-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);
    return bar;
  }

  function start() {
    const b = ensureBar();
    b.style.transition = 'none';
    b.style.width = '18%';
    b.style.opacity = '1';
    clearTimeout(timer);
    timer = setTimeout(() => {
      b.style.transition = 'width .9s ease-out';
      b.style.width = '72%';
    }, 60);
  }

  function finish() {
    if (!bar) return;
    clearTimeout(timer);
    bar.style.transition = 'width .18s ease-out, opacity .25s ease-out .1s';
    bar.style.width = '100%';
    bar.style.opacity = '0';
  }

  document.addEventListener('click', (e) => {
    const a = e.target.closest?.('a[href]');
    if (!a || a.target === '_blank' || a.hasAttribute('download') || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
    const href = a.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) return;
    let url; try { url = new URL(href, location.href); } catch (err) { return; }
    if (url.origin !== location.origin) return;
    start();
  }, true);

  window.addEventListener('pageshow', finish);
  window.addEventListener('beforeunload', finish);
})();

/* ---------- ৩. বার্তার সংখ্যা নিজে নিজে হালনাগাদ ---------- */
(() => {
  const buttons = document.querySelectorAll('[data-messages-button]');
  if (!buttons.length) return;
  const url = buttons[0].dataset.unreadUrl;
  if (!url) return;

  // v24 — ইংরেজি ভাষায় সংখ্যা ইংরেজিতেই
  const locale = document.documentElement.lang || 'bn';
  const bn = (n) => (locale === 'en' ? String(n) : String(n).replace(/\d/g, (d) => '০১২৩৪৫৬৭৮৯'[d]));
  const msgLabel = (n) => (locale === 'en' ? (n > 0 ? `${n} new messages` : 'Messages') : (n > 0 ? bn(n) + 'টি নতুন বার্তা' : 'বার্তা'));

  function paint(total) {
    document.querySelectorAll('[data-messages-count]').forEach((el) => {
      if (total > 0) {
        el.textContent = total > 99 ? '৯৯+' : bn(total);
        el.classList.remove('hidden');
      } else {
        el.classList.add('hidden');
      }
    });
    buttons.forEach((b) => {
      b.dataset.hasCount = total > 0 ? '1' : '0';
      b.setAttribute('title', msgLabel(total));
      b.setAttribute('aria-label', msgLabel(total));
    });
    // বেলের সংখ্যাও এখানেই ঠিক করে দিই (চ্যাটের নোটিফিকেশন বাদ দিয়ে)
    document.querySelectorAll('[data-bell-count]').forEach((bell) => {
      if (typeof window.__hibaBell !== 'number') return;
      if (window.__hibaBell > 0) {
        bell.textContent = window.__hibaBell > 99 ? (locale === 'en' ? '99+' : '৯৯+') : bn(window.__hibaBell);
        bell.classList.remove('hidden');
      } else {
        bell.classList.add('hidden');
      }
    });
    document.querySelectorAll('[data-bell-count-wrap]').forEach((bell) => {
      if (typeof window.__hibaBell !== 'number') return;
      const label = locale === 'en'
        ? (window.__hibaBell > 0 ? `${window.__hibaBell} unread notifications` : 'Notifications')
        : (window.__hibaBell > 0 ? bn(window.__hibaBell) + 'টি অপঠিত নোটিফিকেশন' : 'নোটিফিকেশন');
      bell.dataset.hasCount = window.__hibaBell > 0 ? '1' : '0';
      bell.setAttribute('aria-label', label);
      bell.setAttribute('title', label);
    });
  }

  window.__hibaApplyMessageCounts = (data) => {
    if (!data || typeof data !== 'object') return;
    window.__hibaBell = Number(data.notifications || 0);
    paint(Number(data.messages || 0));
  };

  async function refresh() {
    if (document.hidden) return;
    try {
      const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, cache: 'no-store' });
      if (!res.ok) return;
      window.__hibaApplyMessageCounts(await res.json());
    } catch (e) { /* অফলাইন — চুপচাপ */ }
  }

  refresh(); // সংখ্যা সার্ভার থেকেই আসে — প্রথমে অনুমান করে কিছু দেখাই না
  setInterval(refresh, 30000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
})();

/* ---------- নোটিফিকেশন বেল: পেজ না বদলে সব খবর দেখা ---------- */
(() => {
  const roots = [...document.querySelectorAll('[data-notification-root]')];
  if (!roots.length) return;

  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const lang = document.documentElement.lang || 'bn';

  function renderItem(item, root) {
    const row = document.createElement('div');
    row.dataset.notificationRow = '1';
    row.dataset.notificationId = item.id;
    row.dataset.notificationRead = item.read ? '1' : '0';
    row.dataset.notificationIsNew = item.is_new ? '1' : '0';
    row.className = `mb-2 flex items-start gap-2 rounded-2xl px-2 py-2.5 transition-colors ${item.read ? 'hover:bg-surface-container' : 'bg-primary-fixed/20 hover:bg-primary-fixed/40'}`;

    const card = item.url ? document.createElement('a') : document.createElement('div');
    card.className = `flex min-w-0 flex-1 gap-3 text-left ${item.url ? 'cursor-pointer' : ''}`;
    if (item.url) {
      card.href = item.url;
      card.dataset.notificationOpen = '1';
      card.dataset.notificationId = item.id;
    }

    const avatar = document.createElement('span');
    avatar.className = 'inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-surface-container-low';
    const icon = document.createElement('span');
    icon.className = 'material-symbols-outlined text-[22px] text-primary';
    icon.textContent = item.icon || 'notifications';
    avatar.append(icon);
    card.append(avatar);

    const content = document.createElement('span');
    content.className = 'min-w-0 flex-1';
    const title = document.createElement('span');
    title.className = 'block font-label text-label-md text-on-surface';
    title.textContent = item.title || (lang === 'en' ? 'Notification' : 'নোটিফিকেশন');
    content.append(title);
    if (item.body) {
      const body = document.createElement('span');
      body.className = 'mt-0.5 line-clamp-2 block font-body text-body-sm text-on-surface-variant';
      body.textContent = item.body;
      content.append(body);
    }
    if (item.created_at) {
      const time = document.createElement('span');
      time.className = 'mt-1 block font-body text-[11px] text-on-surface-variant';
      time.textContent = item.created_at;
      content.append(time);
    }
    card.append(content);
    if (!item.read) {
      const dot = document.createElement('span');
      dot.dataset.notificationUnreadDot = '1';
      dot.className = 'mt-1.5 h-2 w-2 shrink-0 rounded-full bg-primary';
      dot.setAttribute('aria-label', lang === 'en' ? 'Unread' : 'অপঠিত');
      card.append(dot);
    }
    row.append(card);

    if (!item.read) {
      const markButton = document.createElement('button');
      markButton.type = 'button';
      markButton.dataset.notificationMarkRead = '1';
      markButton.dataset.notificationId = item.id;
      markButton.setAttribute('aria-label', lang === 'en' ? 'Mark as read without opening' : 'নোটিফিকেশন না খুলে পঠিত হিসেবে চিহ্নিত করুন');
      markButton.title = lang === 'en' ? 'Mark as read' : 'পঠিত হিসেবে চিহ্নিত করুন';
      markButton.className = 'inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container hover:text-primary';
      const markIcon = document.createElement('span');
      markIcon.className = 'material-symbols-outlined text-[18px]';
      markIcon.textContent = 'done';
      markButton.append(markIcon);
      row.append(markButton);
    }
    return row;
  }

  function updateListView(root) {
    const list = root.querySelector('[data-notification-items]');
    const rows = [...list.querySelectorAll('[data-notification-row]')];
    list.querySelectorAll('[data-notification-group-heading]').forEach((heading) => heading.remove());

    let filterEmpty = list.querySelector('[data-notification-filter-empty]');
    if (!filterEmpty) {
      filterEmpty = document.createElement('p');
      filterEmpty.dataset.notificationFilterEmpty = '1';
      filterEmpty.className = 'px-3 py-6 text-center font-body text-body-sm text-on-surface-variant';
      list.append(filterEmpty);
    }

    const filter = root.dataset.notificationFilter || 'all';
    const visibleRows = [];
    rows.forEach((row) => {
      const visible = filter !== 'unread' || row.dataset.notificationRead !== '1';
      row.hidden = !visible;
      if (visible) visibleRows.push(row);
    });

    filterEmpty.textContent = root.dataset.unreadEmptyText || (lang === 'en' ? 'No unread notifications' : 'অপঠিত নোটিফিকেশন নেই');
    filterEmpty.hidden = !(rows.length > 0 && visibleRows.length === 0);

    let previousGroup = '';
    visibleRows.forEach((row) => {
      const group = row.dataset.notificationIsNew === '1' ? 'new' : 'earlier';
      if (group === previousGroup) return;
      const heading = document.createElement('h3');
      heading.dataset.notificationGroupHeading = group;
      heading.className = 'px-3 pb-1 pt-3 font-label text-label-md text-on-surface';
      heading.textContent = group === 'new'
        ? (root.dataset.newGroupText || (lang === 'en' ? 'New' : 'নতুন'))
        : (root.dataset.earlierGroupText || (lang === 'en' ? 'Earlier' : 'আগে'));
      list.insertBefore(heading, row);
      previousGroup = group;
    });

    root.querySelectorAll('[data-notification-filter]').forEach((tab) => {
      const active = tab.dataset.notificationFilter === filter;
      tab.setAttribute('aria-pressed', String(active));
      tab.classList.toggle('bg-primary-fixed', active);
      tab.classList.toggle('text-primary', active);
      tab.classList.toggle('text-on-surface-variant', !active);
    });
  }

  function markRowRead(row) {
    if (!row || row.dataset.notificationRead === '1') return false;
    row.dataset.notificationRead = '1';
    row.classList.remove('bg-primary-fixed/20', 'hover:bg-primary-fixed/40');
    row.classList.add('hover:bg-surface-container');
    row.querySelector('[data-notification-mark-read]')?.remove();
    row.querySelector('[data-notification-unread-dot]')?.remove();
    return true;
  }

  function setUnreadCount(count) {
    const value = Math.max(0, Number(count) || 0);
    window.__hibaBell = value;
    const english = lang === 'en';
    const digits = (number) => english ? String(number) : String(number).replace(/\d/g, (d) => '০১২৩৪৫৬৭৮৯'[d]);
    const display = value > 99 ? (english ? '99+' : '৯৯+') : digits(value);
    document.querySelectorAll('[data-bell-count]').forEach((badge) => {
      badge.textContent = display;
      badge.classList.toggle('hidden', value === 0);
    });
    document.querySelectorAll('[data-bell-count-wrap]').forEach((bell) => {
      const label = english
        ? (value > 0 ? `${value} unread notifications` : 'Notifications')
        : (value > 0 ? digits(value) + 'টি অপঠিত নোটিফিকেশন' : 'নোটিফিকেশন');
      bell.dataset.hasCount = value > 0 ? '1' : '0';
      bell.setAttribute('aria-label', label);
      bell.setAttribute('title', label);
    });
    roots.forEach((notificationRoot) => {
      notificationRoot.dataset.unreadCount = String(value);
      const readAll = notificationRoot.querySelector('[data-notification-read-all]');
      if (readAll) readAll.hidden = value === 0;
      updateListView(notificationRoot);
    });
  }

  async function postNotificationAction(url) {
    const response = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (!response.ok) throw new Error('notification action failed');
    return response;
  }

  async function loadPage(root, page, append) {
    if (root.dataset.loading === '1') return;
    const list = root.querySelector('[data-notification-items]');
    const more = root.querySelector('[data-notification-more]');
    root.dataset.loading = '1';
    more.disabled = true;
    // Header-এ সর্বশেষ নোটিফিকেশন আগে থেকেই server-rendered — নেটওয়ার্ক উত্তর না আসা পর্যন্ত সেটি সরাব না।

    try {
      const url = new URL(root.dataset.feedUrl, window.location.href);
      url.searchParams.set('page', String(page));
      const response = await fetch(url, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        cache: 'no-store',
      });
      if (!response.ok) throw new Error('feed request failed');
      const data = await response.json();
      if (!append) list.replaceChildren();
      (data.items || []).forEach((item) => list.append(renderItem(item, root)));
      if (!append && (!data.items || data.items.length === 0)) {
        const empty = document.createElement('p');
        empty.className = 'px-3 py-6 text-center font-body text-body-sm text-on-surface-variant';
        empty.textContent = root.dataset.emptyText || 'এখনো কোনো নোটিফিকেশন নেই';
        list.append(empty);
      }
      root.dataset.page = String(data.current_page || page);
      root.dataset.loaded = '1';
      more.hidden = !data.has_more;
      updateListView(root);
    } catch (error) {
      if (!append && Number(root.dataset.initialCount || 0) === 0) {
        const status = document.createElement('p');
        status.className = 'px-3 py-6 text-center font-body text-body-sm text-on-surface-variant';
        status.textContent = root.dataset.errorText || 'নোটিফিকেশন আনা যায়নি। আবার চেষ্টা করুন।';
        list.replaceChildren(status);
      }
      root.dataset.loaded = '0';
      more.hidden = true;
    } finally {
      root.dataset.loading = '0';
      more.disabled = false;
    }
  }

  function close(root) {
    const panel = root.querySelector('[data-notification-panel]');
    panel.hidden = true;
    root.querySelector('[data-notification-toggle]').setAttribute('aria-expanded', 'false');
  }

  roots.forEach((root) => {
    const toggle = root.querySelector('[data-notification-toggle]');
    const panel = root.querySelector('[data-notification-panel]');
    const more = root.querySelector('[data-notification-more]');
    root.dataset.notificationFilter = 'all';
    updateListView(root);
    root.querySelectorAll('[data-notification-filter]').forEach((tab) => {
      tab.addEventListener('click', () => {
        root.dataset.notificationFilter = tab.dataset.notificationFilter;
        updateListView(root);
      });
    });

    toggle.addEventListener('click', () => {
      const opening = panel.hidden;
      roots.forEach((other) => close(other));
      if (!opening) return;
      panel.hidden = false;
      toggle.setAttribute('aria-expanded', 'true');
      if (root.dataset.loaded !== '1') loadPage(root, 1, false);
    });

    root.querySelector('[data-notification-close]').addEventListener('click', () => close(root));
    more.addEventListener('click', () => loadPage(root, Number(root.dataset.page || 1) + 1, true));

    const readAll = root.querySelector('[data-notification-read-all]');
    readAll?.addEventListener('click', async () => {
      readAll.disabled = true;
      try {
        await postNotificationAction(root.dataset.readAllUrl);
        document.querySelectorAll('[data-notification-row]').forEach(markRowRead);
        setUnreadCount(0);
      } catch (error) {
        readAll.disabled = false;
        readAll.title = root.dataset.actionErrorText || 'নোটিফিকেশন পঠিত করা যায়নি। আবার চেষ্টা করুন।';
      }
    });

    root.querySelector('[data-notification-items]').addEventListener('click', async (event) => {
      const markButton = event.target.closest('button[data-notification-mark-read]');
      if (markButton) {
        event.preventDefault();
        event.stopPropagation();
        const row = markButton.closest('[data-notification-row]');
        markButton.disabled = true;
        const readUrl = root.dataset.readUrlTemplate.replace('__ID__', encodeURIComponent(markButton.dataset.notificationId));
        try {
          await postNotificationAction(readUrl);
          if (markRowRead(row)) {
            const current = typeof window.__hibaBell === 'number' ? window.__hibaBell : Number(root.dataset.unreadCount || 0);
            setUnreadCount(current - 1);
          }
        } catch (error) {
          markButton.disabled = false;
          markButton.title = root.dataset.actionErrorText || 'নোটিফিকেশন পঠিত করা যায়নি। আবার চেষ্টা করুন।';
        }
        return;
      }

      const link = event.target.closest('a[data-notification-open]');
      if (!link) return;
      event.preventDefault();
      const destination = link.href;
      const readUrl = root.dataset.readUrlTemplate.replace('__ID__', encodeURIComponent(link.dataset.notificationId));
      try {
        await postNotificationAction(readUrl);
      } catch (error) { /* গন্তব্যে যাওয়া থামাব না */ }
      window.location.assign(destination);
    });
  });

  document.addEventListener('click', (event) => {
    roots.forEach((root) => {
      if (!root.contains(event.target)) close(root);
    });
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') roots.forEach(close);
  });
})();

/* ---------- ৪. চ্যাট খুললে “পড়া হয়েছে” ---------- */
(() => {
  const box = document.getElementById('chat-box');
  if (!box) return;
  const endpoint = box.dataset.readUrl;
  if (!endpoint) return;

  const mark = async () => {
    if (document.hidden) return;
    try {
      const token = document.querySelector('meta[name="csrf-token"]')?.content;
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (response.ok) {
        const counts = await response.json();
        window.__hibaApplyMessageCounts?.(counts);
      }
    } catch (e) { /* চুপচাপ */ }
  };

  mark();
  // নতুন বার্তা এলে আবার চিহ্নিত করি (৭ সেকেন্ডের পোলের পরে)
  setInterval(mark, 15000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) mark(); });
})();

/* ---------- v25.8: অতিথির লগইন/রেজিস্ট্রেশন শীট ---------- */
import './guest-auth.js';
