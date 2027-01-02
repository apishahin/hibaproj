/*
  v25.8 — অতিথির লগইন/রেজিস্ট্রেশন শীট।
  · কার্ডের “অনুরোধ”, “দোয়া”, “বুকমার্ক”-এ চাপ দিলে অতিথিকে লগইন পাতায় না পাঠিয়ে এটা খোলে
  · পপআপে লগইন হলে জানিয়ে দেয় (hiba:loggedin) — কার্ডের স্ক্রিপ্ট তখন আসল কাজটা করে
  · সব ডিভাইসে: iOS/Android টাচ, কীবোর্ড, safe-area, ESC, ব্যাকড্রপ, ফোকাস-ট্র্যাপ
*/
(function () {
  const sheet = document.querySelector('[data-guest-sheet]');
  if (!sheet) return;

  const panel = sheet.querySelector('[data-guest-panel]');
  const form = sheet.querySelector('[data-guest-form]');
  const errBox = sheet.querySelector('[data-guest-error]');
  const reason = sheet.querySelector('[data-guest-reason]');
  const submit = sheet.querySelector('[data-guest-submit]');

  let lastFocus = null;
  let opener = null; // যে বাটনে চাপ দেওয়া হয়েছিল (ফিরে গিয়ে কাজ চালানোর জন্য)
  let pendingAction = null; // 'request' | 'thanks' | 'save' | null
  let pendingEl = null;
  let replaying = false; // লগইনের পরে আসল কাজ চালানোর সময়
  let pendingListing = null; // কোন কার্ডে চাপ পড়েছিল
  let guestOtpSent = false; // পপআপ বন্ধ/খুললেও OTP verification ধাপ ধরে রাখি
  let guestInputFocused = false;
  const sheetDock = panel?.parentElement;

  // Android/iOS keyboard visual viewport ছোট করলে শীটকে কিবোর্ডের ঠিক উপরে সীমাবদ্ধ রাখি।
  function syncGuestKeyboardViewport() {
    const viewport = window.visualViewport;
    if (!viewport || !panel || !window.matchMedia('(max-width: 639px)').matches || !guestInputFocused || sheet.classList.contains('hidden')) return;

    sheet.style.top = `${Math.max(0, Math.round(viewport.offsetTop))}px`;
    sheet.style.height = `${Math.round(viewport.height)}px`;
    sheet.style.bottom = 'auto';
    if (sheetDock) sheetDock.style.bottom = '0px';
    panel.style.maxHeight = `${Math.max(160, Math.round(viewport.height) - 12)}px`;
  }

  function resetGuestKeyboardViewport() {
    guestInputFocused = false;
    sheet.style.top = '';
    sheet.style.height = '';
    sheet.style.bottom = '';
    if (sheetDock) sheetDock.style.bottom = '';
    if (panel) panel.style.maxHeight = '';
  }

  window.visualViewport?.addEventListener('resize', syncGuestKeyboardViewport);
  window.visualViewport?.addEventListener('scroll', syncGuestKeyboardViewport);
  window.addEventListener('resize', syncGuestKeyboardViewport);

  const reasons = {
    login: 'লগইন করলেই এই কাজটা করে নিতে পারবেন — পাতায় ফিরে আসতে হবে না।',
    request: 'লগইন করলেই এই উপহারটি অনুরোধ করা হয়ে যাবে — পাতায় ফিরে আসতে হবে না।',
    thanks: 'লগইন করলেই দোয়াটি পাঠানো হয়ে যাবে।',
    save: 'লগইন করলেই উপহারটি আপনার “পরে দেখব” তালিকায় জমা হবে।',
  };

  function visible(el) {
    return !!(el && (el.offsetWidth || el.offsetHeight || el.getClientRects().length));
  }

  function open(action, el) {
    pendingAction = action || el?.dataset?.guestOpen || null;
    pendingListing = el?.dataset?.guestListing || null;
    // আসল বাটনটা ধরে রাখি — লগইনের পরে ওটাতেই চাপ পড়বে
    pendingEl = el?.closest?.('[data-request-btn], [data-thanks-btn], [data-save-btn]') || el || null;
    opener = document.activeElement;
    lastFocus = document.activeElement;

    if (reason) {
      reason.textContent =
        reasons[pendingAction] ||
        reason.dataset.defaultText ||
        reason.textContent;
    }
    if (errBox) {
      errBox.classList.add('hidden');
      errBox.textContent = '';
    }

    setTab('login');
    restoreGuestOtpStep();
    sheet.classList.remove('hidden');
    sheet.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('overflow-hidden');

    // মোবাইলে শীট পুরো দেখা যায়, iOS-এ কীবোর্ড এলে ইনপুট উপরে টেনে আনে
    setTimeout(() => {
      const first = guestOtpSent
        ? sheet.querySelector('[data-otp-verify-form] [name="code"]')
        : sheet.querySelector('input:not([type=checkbox])');
      if (first && window.matchMedia('(min-width: 640px)').matches) first.focus({ preventScroll: true });
      panel?.scrollTo?.({ top: 0 });
    }, 60);

    document.dispatchEvent(new CustomEvent('hiba:guestsheetopen', { detail: { action: pendingAction } }));
  }

  function close() {
    resetGuestKeyboardViewport();
    sheet.classList.add('hidden');
    sheet.setAttribute('aria-hidden', 'true');
    document.documentElement.classList.remove('overflow-hidden');
    pendingAction = null;
    pendingEl = null;
    pendingListing = null;
    if (lastFocus && visible(lastFocus)) lastFocus.focus({ preventScroll: true });
  }

  window.HibaGuestAuth = {
    open,
    close,
    isOpen: () => !sheet.classList.contains('hidden'),
    /** পপআপে লগইন হলে যে কাজটা আটকে ছিল সেটা চালানোর জন্য */
    pending: () => ({ action: pendingAction, el: pendingEl }),
  };


  /* ---------- লগইন / নিবন্ধন ট্যাব ---------- */
  const loginForm = sheet.querySelector('[data-guest-form]');
  const regForm = sheet.querySelector('[data-guest-register-form]');
  const tabs = sheet.querySelectorAll('[data-guest-tab]');
  // নিবন্ধন/OTP/Google-এর জন্য যেগুলো লগইন ফর্মের বাইরে

  function setTab(which) {
    tabs.forEach((t) => {
      const on = t.dataset.guestTab === which;
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.classList.toggle('bg-surface-container-lowest', on);
      t.classList.toggle('shadow-sm', on);
      t.classList.toggle('text-on-surface', on);
      t.classList.toggle('text-on-surface-variant', !on);
    });
    const isReg = which === 'register';
    if (loginForm) loginForm.classList.toggle('hidden', isReg);
    if (regForm) regForm.classList.toggle('hidden', !isReg);
    sheet.querySelectorAll('[data-guest-otp], [data-guest-otp-form], [data-guest-alt]').forEach((el) => {
      // inline-flex আর hidden একসাথে থাকলে ব্রাউজার inline-flex দেখায় — তাই লিংকের display class-ও বদলাই
      el.classList.toggle('hidden', isReg);
      if (el.matches('[data-guest-otp], [data-guest-alt]') && el.classList.contains('inline-flex')) {
        el.classList.toggle('inline-flex', !isReg);
      }
    });
    const head = sheet.querySelector('#guestAuthTitle');
    if (head) head.textContent = isReg ? 'নতুন অ্যাকাউন্ট খুলুন' : 'চালিয়ে যেতে লগইন করুন';
    if (reason) reason.classList.toggle('hidden', isReg);
    if (errBox && isReg) { errBox.classList.add('hidden'); errBox.textContent = ''; }
    panel?.scrollTo?.({ top: 0 });
  }

  function restoreGuestOtpStep() {
    if (!guestOtpSent) return;
    const sendForm = sheet.querySelector('[data-guest-otp-form]');
    const verifyForm = sendForm?.parentElement?.querySelector('[data-otp-verify-form]');
    sendForm?.classList.add('hidden');
    verifyForm?.classList.remove('hidden');
    sheet.querySelector('[data-guest-auth-tabs]')?.classList.add('hidden');
    sheet.querySelector('[data-guest-form]')?.classList.add('hidden');
    sheet.querySelectorAll('[data-guest-alt]').forEach((el) => el.classList.add('hidden'));
  }

  tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.guestTab)));

  /* ---------- নিবন্ধন — একই শীটে ---------- */
  regForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const errEl = regForm.querySelector('[data-guest-reg-error]');
    const btn = regForm.querySelector('button[type=submit]');
    if (btn?.dataset.busy === '1') return;
    if (btn) { btn.dataset.busy = '1'; btn.classList.add('opacity-60'); }
    if (errEl) { errEl.classList.add('hidden'); errEl.textContent = ''; }

    try {
      const res = await fetch(regForm.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        body: new FormData(regForm),
      });
      const data = await res.json().catch(() => ({}));

      if (!res.ok || data.ok === false) {
        let msg = data.message;
        if (!msg && data.errors) msg = Object.values(data.errors).flat().slice(0, 3).join(' • ');
        if (errEl) { errEl.textContent = msg || 'নিবন্ধন করা যায়নি — তথ্যগুলো একবার দেখে নিন।'; errEl.classList.remove('hidden'); }
        return;
      }

      // অ্যাকাউন্ট হয়েছে — টোকেন হালনাগাদ, শীট বন্ধ, আটকে থাকা কাজ চালু
      if (data.csrf) {
        document.querySelectorAll('input[name="_token"]').forEach((el) => { el.value = data.csrf; });
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', data.csrf);
      }
      const ctx = { action: pendingAction, el: pendingEl, listing: pendingListing, user: data.user };
      close();
      replaying = true;
      try {
        await window.HibaLoggedIn?.(ctx);
        document.dispatchEvent(new CustomEvent('hiba:loggedin', { detail: ctx }));
      } finally {
        setTimeout(() => { replaying = false; }, 600);
      }
      if (data.redirect && data.onboarded === false) window.location.href = data.redirect;
      else if (typeof window.hibaToast === 'function') window.hibaToast(data.message || 'স্বাগতম! আপনার অ্যাকাউন্ট তৈরি হয়েছে।');
    } catch (err) {
      if (errEl) { errEl.textContent = 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।'; errEl.classList.remove('hidden'); }
    } finally {
      if (btn) { btn.dataset.busy = ''; btn.classList.remove('opacity-60'); }
    }
  });


  /* ---------- নিবন্ধনের আগে OTP কোড পাঠানো ---------- */
  regForm?.querySelector('[data-guest-sendotp]')?.addEventListener('click', async (e) => {
    const btn = e.currentTarget;
    const errEl = regForm.querySelector('[data-guest-reg-error]');
    const phone = regForm.querySelector('[name="phone"]')?.value.trim();
    if (!phone) {
      if (errEl) { errEl.textContent = 'আগে মোবাইল নম্বরটি লিখুন।'; errEl.classList.remove('hidden'); }
      return;
    }
    btn.disabled = true;
    const label = btn.textContent;
    btn.textContent = 'পাঠানো হচ্ছে…';
    try {
      const res = await fetch(btn.dataset.url, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json', 'X-CSRF-TOKEN': regForm.querySelector('[name="_token"]')?.value || '' },
        body: new URLSearchParams({ phone }),
      });
      const data = await res.json().catch(() => ({}));
      if (errEl) {
        errEl.classList.remove('hidden');
        errEl.textContent = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'কোড পাঠানো যায়নি।') + (data.demo_code ? ` (ডেমো কোড: ${data.demo_code})` : '');
      }
    } catch (err) {
      if (errEl) { errEl.textContent = 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।'; errEl.classList.remove('hidden'); }
    } finally {
      btn.disabled = false;
      btn.textContent = label;
    }
  });

  /* ---------- খোলা/বন্ধ ---------- */
  sheet.addEventListener('click', (e) => {
    if (e.target.closest('[data-guest-close]')) {
      e.preventDefault();
      close();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && window.HibaGuestAuth.isOpen()) close();
    // ফোকাস শীটের ভেতরেই ঘোরাতে থাকি
    if (e.key === 'Tab' && window.HibaGuestAuth.isOpen() && panel) {
      const items = panel.querySelectorAll('a[href], button:not([disabled]), input:not([type=hidden]), select, textarea');
      if (!items.length) return;
      const first = items[0];
      const last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* পাসওয়ার্ড দেখা/লুকানো */
  sheet.querySelector('[data-guest-pw]')?.addEventListener('click', (e) => {
    const btn = e.currentTarget;
    const input = btn.parentElement?.querySelector('input');
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.querySelector('.material-symbols-outlined').textContent =
      input.type === 'password' ? 'visibility' : 'visibility_off';
  });

  /* টাচ ডিভাইসে ইনপুটে চাপ দিলে শীট ইনপুটটাকে দেখা যায় এমন জায়গায় আনে */
  sheet.querySelectorAll('input').forEach((input) => {
    input.addEventListener('focus', () => {
      guestInputFocused = true;
      syncGuestKeyboardViewport();
      setTimeout(() => {
        syncGuestKeyboardViewport();
        try { input.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); } catch (err) { input.scrollIntoView(); }
      }, 250);
    });
    input.addEventListener('blur', () => {
      setTimeout(() => {
        const active = document.activeElement;
        const anotherInputFocused = sheet.contains(active) && active.matches('input, textarea, select');
        if (!anotherInputFocused) resetGuestKeyboardViewport();
      }, 120);
    });
  });

  /* ---------- OTP পাঠানো ও একই কার্ডে যাচাই ---------- */
  function syncCsrf(token) {
    if (!token || typeof token !== 'string') return;
    document.querySelectorAll('input[name="_token"]').forEach((el) => { el.value = token; });
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) meta.setAttribute('content', token);
  }

  function otpErrorText(data, fallback) {
    return data?.message || (data?.errors ? Object.values(data.errors).flat()[0] : '') || fallback;
  }

  document.querySelectorAll('[data-otp-send-form]').forEach((sendForm) => {
    const verifyForm = sendForm.parentElement?.querySelector('[data-otp-verify-form]');
    const sendError = sendForm.querySelector('[data-otp-send-error]');
    const verifyError = verifyForm?.querySelector('[data-otp-verify-error]');
    const message = verifyForm?.querySelector('[data-otp-message]');

    sendForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const button = sendForm.querySelector('button[type="submit"]');
      if (!verifyForm || button?.dataset.busy === '1') return;
      if (sendError) { sendError.classList.add('hidden'); sendError.textContent = ''; }
      if (button) { button.dataset.busy = '1'; button.disabled = true; }
      const label = button?.textContent || '';
      if (button) button.textContent = 'কোড পাঠানো হচ্ছে…';

      try {
        const response = await fetch(sendForm.action, {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
          body: new FormData(sendForm),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || !data.ok) {
          if (sendError) {
            sendError.textContent = otpErrorText(data, 'OTP পাঠানো যায়নি — নম্বরটি দেখে আবার চেষ্টা করুন।');
            sendError.classList.remove('hidden');
          }
          return;
        }

        syncCsrf(data.csrf);
        verifyForm.querySelector('[name="phone"]').value = data.phone || sendForm.querySelector('[name="phone"]')?.value || '';
        const code = verifyForm.querySelector('[name="code"]');
        if (code) code.value = '';
        if (verifyError) { verifyError.classList.add('hidden'); verifyError.textContent = ''; }
        if (message) {
          message.textContent = (data.message || 'কোড পাঠানো হয়েছে।') + (data.demo_code ? ` ডেমো OTP: ${data.demo_code}` : '');
          message.classList.remove('hidden');
        }
        sendForm.classList.add('hidden');
        verifyForm.classList.remove('hidden');
        const sheetRoot = sendForm.closest('[data-guest-sheet]');
        if (sheetRoot) guestOtpSent = true;
        sheetRoot?.querySelector('[data-guest-auth-tabs]')?.classList.add('hidden');
        sheetRoot?.querySelector('[data-guest-form]')?.classList.add('hidden');
        sheetRoot?.querySelectorAll('[data-guest-alt]').forEach((el) => el.classList.add('hidden'));
        code?.focus({ preventScroll: true });
      } catch (err) {
        if (sendError) { sendError.textContent = 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।'; sendError.classList.remove('hidden'); }
      } finally {
        if (button) { button.dataset.busy = ''; button.disabled = false; button.textContent = label; }
      }
    });

    verifyForm?.querySelector('[data-otp-change-phone]')?.addEventListener('click', () => {
      verifyForm.classList.add('hidden');
      sendForm.classList.remove('hidden');
      const sheetRoot = sendForm.closest('[data-guest-sheet]');
      if (sheetRoot) guestOtpSent = false;
      sheetRoot?.querySelector('[data-guest-auth-tabs]')?.classList.remove('hidden');
      sheetRoot?.querySelector('[data-guest-form]')?.classList.remove('hidden');
      sheetRoot?.querySelectorAll('[data-guest-alt]').forEach((el) => el.classList.remove('hidden'));
      if (sendError) { sendError.classList.add('hidden'); sendError.textContent = ''; }
      sendForm.querySelector('[name="phone"]')?.focus({ preventScroll: true });
    });

    verifyForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const button = verifyForm.querySelector('button[type="submit"]');
      if (button?.dataset.busy === '1') return;
      if (verifyError) { verifyError.classList.add('hidden'); verifyError.textContent = ''; }
      if (button) { button.dataset.busy = '1'; button.disabled = true; }
      const label = button?.textContent || '';
      if (button) button.textContent = 'যাচাই হচ্ছে…';

      try {
        const response = await fetch(verifyForm.action, {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
          body: new FormData(verifyForm),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || !data.ok) {
          if (verifyError) {
            verifyError.textContent = otpErrorText(data, 'কোডটি সঠিক নয় অথবা মেয়াদ শেষ হয়েছে।');
            verifyError.classList.remove('hidden');
          }
          return;
        }

        syncCsrf(data.csrf);
        const sheetRoot = sendForm.closest('[data-guest-sheet]');
        if (!sheetRoot) {
          window.location.href = data.redirect || '/';
          return;
        }

        const ctx = {
          action: pendingAction,
          el: pendingEl,
          listing: pendingListing,
          user: data.user,
          replay: pendingListing && pendingAction ? { listing: pendingListing, action: pendingAction } : null,
        };
        guestOtpSent = false;
        close();
        replaying = true;
        try {
          await window.HibaLoggedIn?.(ctx);
          document.dispatchEvent(new CustomEvent('hiba:loggedin', { detail: ctx }));
        } finally {
          setTimeout(() => { replaying = false; }, 600);
        }

        if (data.onboarded === false) {
          window.location.href = data.redirect;
          return;
        }
        if (ctx.action === 'login' || !ctx.action) {
          window.location.href = data.redirect || window.location.href;
          return;
        }
        if (typeof window.hibaToast === 'function') window.hibaToast(data.message || 'OTP যাচাই সফল — স্বাগতম!');
      } catch (err) {
        if (verifyError) { verifyError.textContent = 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।'; verifyError.classList.remove('hidden'); }
      } finally {
        if (button) { button.dataset.busy = ''; button.disabled = false; button.textContent = label; }
      }
    });
  });

  /* ---------- লগইন জমা ---------- */
  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!submit || submit.dataset.busy === '1') return;
    submit.dataset.busy = '1';
    submit.classList.add('opacity-60');
    const label = submit.textContent;
    submit.textContent = 'লগইন হচ্ছে…';
    if (errBox) { errBox.classList.add('hidden'); errBox.textContent = ''; }

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        body: new FormData(form),
      });
      const data = await res.json().catch(() => ({}));

      if (!res.ok || !data.ok) {
        const msg = data.message || (data.errors && Object.values(data.errors)[0]?.[0]) || 'লগইন করা যায়নি — আবার চেষ্টা করুন।';
        if (errBox) { errBox.textContent = msg; errBox.classList.remove('hidden'); }
        return;
      }

      // লগইন সফল — শীট বন্ধ করে জানাই
      const ctx = {
        action: pendingAction,
        el: pendingEl,
        listing: pendingListing,
        user: data.user,
        // কার্ডের অতিথি-লিংক থেকে এলে: একই কার্ডে অনুরোধ/দোয়া চালানোর তথ্য
        replay: pendingListing && pendingAction
          ? { listing: pendingListing, action: pendingAction }
          : null,
      };

      // CSRF টোকেন বদলে গেছে (সেশন regenerate) — পাতার সব ফর্মের টোকেন হালনাগাদ করি,
      // নাহলে লগইনের পরের কাজটা 419-এ আটকে যেত
      if (data.csrf && typeof data.csrf === 'string') {
        document.querySelectorAll('input[name="_token"]').forEach((el) => { el.value = data.csrf; });
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', data.csrf);
      }

      close();
      // লগইনের পরে আটকে থাকা ক্লিকটা চালানো হচ্ছে — তখন পপআপ আর যেন না খোলে।
      // কাজটা ট্রাই শেষ হওয়ার আগেই ফলাফল পাওয়া যায়, তাই await করি।
      replaying = true;
      try {
        await window.HibaLoggedIn?.(ctx);
        // অন্য স্ক্রিপ্ট/অ্যাপও জানুক
        document.dispatchEvent(new CustomEvent('hiba:loggedin', { detail: ctx }));
      } finally {
        setTimeout(() => { replaying = false; }, 600);
      }

      // অনবোর্ডিং বাকি থাকলে অ্যাডমিন-বাছাই পাতা; নাহলে পেজেই থেকে কাজ চালিয়ে যাই
      if (data.onboarded === false) {
        window.location.href = data.redirect;
        return;
      }
      // সাধারণ login-এ অ্যাডমিনের বাছাই করা destination-এ যাই; card-action হলে page-এ থেকেই সেটি চালাই।
      if (ctx.action === 'login' || !ctx.action) {
        window.location.href = data.redirect || window.location.href;
        return;
      }
      if (typeof window.hibaToast === 'function') window.hibaToast(data.message || 'স্বাগতম!');
    } catch (err) {
      if (errBox) { errBox.textContent = 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।'; errBox.classList.remove('hidden'); }
    } finally {
      submit.dataset.busy = '';
      submit.classList.remove('opacity-60');
      submit.textContent = label;
    }
  });

  /* ---------- অতিথির ক্লিক ধরা ---------- */
  // যেসব বাটনে লগইন দরকার — ধরা পড়লে পপআপ খুলি, রিডাইরেক্ট নয়
  const needsAuth = 'a[href$="/login"], [data-guest-open]';

  document.addEventListener(
    'click',
    (e) => {
      if (replaying || e.isTrusted === false) return;
      if (window.HibaGuestAuth.isOpen()) return;
      const hit = e.target.closest(needsAuth);
      if (!hit) return;

      // অ্যাডমিন ইচ্ছা করলে পপআপ পুরো বন্ধ রাখতে পারেন (পুরোনো আচরণ)
      if (document.documentElement.dataset.guestPopup === '0') return;

      const trigger = hit.closest('[data-request-btn], [data-thanks-btn], [data-save-btn]') || hit;
      let action = hit.getAttribute('data-guest-open') || 'login';
      if (trigger?.hasAttribute('data-thanks-btn')) action = 'thanks';
      else if (trigger?.hasAttribute('data-save-btn')) action = 'save';

      e.preventDefault();
      open(action, trigger || hit);
    },
    true,
  );

  // অন্য স্ক্রিপ্ট চাইলে সরাসরি খুলতে পারে: window.HibaGuestAuth.open('request', btn)
})();
