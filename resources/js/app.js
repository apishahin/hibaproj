import Alpine from 'alpinejs';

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
