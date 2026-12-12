/*
 * হীবা — সার্ভিস ওয়ার্কার (v21)
 *
 * উদ্দেশ্য: অ্যাপটি ফোনের হোম স্ক্রিনে বসানো যাবে এবং ইন্টারনেট দুর্বল থাকলেও
 * খোলা যাবে। ইচ্ছাকৃতভাবে খুব রক্ষণশীল:
 *   · শুধু GET রিকোয়েস্ট হ্যান্ডেল করে — পোস্ট/ডিলিট কখনো ধরা হয় না
 *   · লগইন, অ্যাডমিন, পেমেন্ট ও API ক্যাশে করে না (ব্যক্তিগত তথ্য ফোনে জমে না)
 *   · নেভিগেশন রিকোয়েস্ট: নেটওয়ার্ক আগে, ব্যর্থ হলে ক্যাশে/অফলাইন পাতা
 */

const CACHE = 'hiba-v21';
const OFFLINE_URL = '/offline';

const PRECACHE = [
  OFFLINE_URL,
  '/icons/icon-192.png',
  '/icons/icon-512.png',
  '/manifest.webmanifest',
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE).then((cache) => cache.addAll(PRECACHE)).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

/** ব্যক্তিগত/সংবেদনশীল পথ — কখনো ক্যাশে নয় */
function isPrivate(url) {
  const p = url.pathname;
  return (
    p.startsWith('/admin') ||
    p.startsWith('/api') ||
    p.startsWith('/login') ||
    p.startsWith('/register') ||
    p.startsWith('/logout') ||
    p.startsWith('/settings') ||
    p.startsWith('/dashboard') ||
    p.startsWith('/handovers') ||
    p.startsWith('/notifications') ||
    p.startsWith('/profile') ||
    p.startsWith('/payments') ||
    p.startsWith('/donations') ||
    p.startsWith('/location/')
  );
}

self.addEventListener('fetch', (event) => {
  const req = event.request;

  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  if (url.origin !== location.origin) return;
  if (isPrivate(url)) return;

  // পেজ নেভিগেশন — আগে নেটওয়ার্ক, না পেলে ক্যাশে, তাও না পেলে অফলাইন পাতা
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req)
        .then((res) => {
          const copy = res.clone();
          caches.open(CACHE).then((c) => c.put(req, copy)).catch(() => {});
          return res;
        })
        .catch(() => caches.match(req).then((hit) => hit || caches.match(OFFLINE_URL)))
    );
    return;
  }

  // স্ট্যাটিক ফাইল (বিল্ড হওয়া CSS/JS, আইকন, ফন্ট, ছবি) — ক্যাশে আগে
  if (/\.(css|js|png|jpg|jpeg|webp|svg|woff2?|ico)$/.test(url.pathname) ||
      url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/') || url.pathname.startsWith('/storage/')) {
    event.respondWith(
      caches.match(req).then((hit) => {
        if (hit) return hit;
        return fetch(req).then((res) => {
          const copy = res.clone();
          caches.open(CACHE).then((c) => c.put(req, copy)).catch(() => {});
          return res;
        }).catch(() => hit);
      })
    );
  }
});

/** খবর এলেই দেখাই — অ্যাপ বন্ধ থাকলেও নোটিফিকেশন আসবে (অ্যাডমিন চালু করলে) */
self.addEventListener('push', (event) => {
  let data = { title: 'হীবা', body: 'নতুন খবর আছে', url: '/' };
  try { if (event.data) data = { ...data, ...event.data.json() }; } catch (e) { /* প্লেইন টেক্সট হলে */ }
  event.waitUntil(
    self.registration.showNotification(data.title, {
      body: data.body,
      icon: '/icons/icon-192.png',
      badge: '/icons/icon-192.png',
      dir: 'ltr',
      lang: 'bn',
      vibrate: [90, 40, 90],
      data: { url: data.url || '/' },
    })
  );
});

self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  const target = event.notification.data?.url || '/';
  event.waitUntil(
    self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
      for (const client of list) {
        if (client.url.includes(location.origin) && 'focus' in client) {
          client.navigate(target);
          return client.focus();
        }
      }
      return self.clients.openWindow(target);
    })
  );
});
