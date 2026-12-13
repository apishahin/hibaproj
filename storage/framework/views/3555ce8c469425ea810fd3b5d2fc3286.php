<?php $__env->startSection('content'); ?>
<div class="shell py-5 sm:py-8 space-y-4">

  <div class="flex flex-wrap items-end justify-between gap-3">
    <div class="space-y-1">
      <nav class="flex items-center gap-1 font-body text-bilingual-hint text-on-surface-variant" aria-label="<?php echo e(__t('ব্রেডক্রাম্ব')); ?>">
        <a href="<?php echo e(route('home')); ?>" class="hover:text-primary"><?php echo e(__t('হোম')); ?></a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface"><?php echo e(__t('ম্যাপ')); ?></span>
      </nav>
      <h1 class="font-headline text-headline-md text-on-surface font-bold"><?php echo e(__t('ম্যাপে উপহার')); ?></h1>
      <p class="font-body text-body-sm text-on-surface-variant">
        <?php echo e(\App\Support\Locale::number(count($points))); ?><?php echo e(__t('টি উপহার ও')); ?> <?php echo e(\App\Support\Locale::number(count($hubs))); ?><?php echo e(__t('টি সেফ হাব ম্যাপে। পিনে চাপ দিলে বিস্তারিত দেখাবে — দূরত্ব জানতে “আমার অবস্থান” চাপুন।')); ?>

      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="<?php echo e(route('listings.explore')); ?>"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px]">grid_view</span> <?php echo e(__t('তালিকায় দেখুন')); ?>

      </a>
      <button type="button" data-map-locate
              class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2.5 font-label text-label-lg hover:bg-primary-hover">
        <span class="material-symbols-outlined text-[18px]">my_location</span> <?php echo e(__t('আমার অবস্থান')); ?>

      </button>
    </div>
  </div>

  
  <form id="map-search" method="GET" action="<?php echo e(route('map')); ?>"
        class="flex flex-wrap items-center gap-2 rounded-2xl border border-outline-variant bg-surface-container-lowest p-3">
    <div class="relative flex-1 min-w-[12rem]">
      <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
      <input name="q" value="<?php echo e($filters['q'] ?? ''); ?>" placeholder="<?php echo e(__t('উপহারের নাম লিখে খুঁজুন…')); ?>"
             class="w-full rounded-lg border border-outline-variant bg-surface pl-8 pr-2.5 py-2 font-body text-body-sm">
    </div>
    <input name="category" type="hidden" value="<?php echo e($filters['category'] ?? ''); ?>">
    <div class="flex flex-wrap gap-1.5">
      <button type="button" data-map-cat="" class="map-chip rounded-full border px-3 py-1.5 font-label text-label-md <?php echo e(empty($filters['category']) ? 'bg-primary text-on-primary border-primary' : 'border-outline-variant text-on-surface-variant'); ?>"><?php echo e(__t('সব')); ?></button>
      <?php $__currentLoopData = \App\Models\Category::active()->orderBy('name_bn')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button type="button" data-map-cat="<?php echo e($c->slug); ?>"
                class="map-chip rounded-full border px-3 py-1.5 font-label text-label-md <?php echo e(($filters['category'] ?? '') === $c->slug ? 'bg-primary text-on-primary border-primary' : 'border-outline-variant text-on-surface-variant'); ?>"><?php echo e(place($c)); ?></button>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
      <span class="material-symbols-outlined text-[18px]">search</span> <?php echo e(__t('খুঁজুন')); ?>

    </button>
  </form>

  <div class="rounded-2xl border border-outline-variant overflow-hidden bg-surface-container-low">
    <div id="hiba-map"
         class="relative w-full h-[68vh] min-h-[420px] touch-none select-none cursor-grab"
         data-points="<?php echo e(json_encode($points, JSON_UNESCAPED_UNICODE)); ?>"
         data-hubs="<?php echo e(json_encode($hubs, JSON_UNESCAPED_UNICODE)); ?>"
         data-user-lat="<?php echo e($userLat); ?>"
         data-user-lng="<?php echo e($userLng); ?>"
         data-endpoint="<?php echo e(route('map.data')); ?>"
         data-category="<?php echo e($filters['category'] ?? ''); ?>">
      <div class="absolute inset-0 bg-surface-container" data-map-canvas></div>

      
      <div class="absolute top-3 right-3 flex flex-col gap-1.5 z-20">
        <button type="button" data-map-zoom="1" aria-label="<?php echo e(__t('জুম বাড়ান')); ?>"
                class="w-10 h-10 rounded-lg bg-surface-container-lowest border border-outline-variant shadow font-label text-label-lg hover:bg-surface-container">＋</button>
        <button type="button" data-map-zoom="-1" aria-label="<?php echo e(__t('জুম কমান')); ?>"
                class="w-10 h-10 rounded-lg bg-surface-container-lowest border border-outline-variant shadow font-label text-label-lg hover:bg-surface-container">−</button>
      </div>

      <div class="absolute bottom-2 left-2 z-20 rounded-lg bg-surface-container-lowest/90 border border-outline-variant px-2 py-1 font-body text-[11px] text-on-surface-variant">
        <?php echo e(__t('© OpenStreetMap অবদানকারী')); ?>

      </div>

      
      <div data-map-card class="hidden absolute bottom-3 left-3 right-3 sm:right-auto sm:w-80 z-20 rounded-xl bg-surface-container-lowest border border-outline-variant shadow-lg p-3 space-y-2"></div>
    </div>
  </div>

  <div class="flex flex-wrap items-center gap-3 font-body text-body-sm text-on-surface-variant">
    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-primary inline-block"></span> <?php echo e(__t('উপহার')); ?></span>
    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-secondary inline-block"></span> <?php echo e(__t('সেফ হাব')); ?></span>
    <span id="hiba-map-count" class="text-on-surface-variant"></span>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(() => {
  const el = document.getElementById('hiba-map');
  if (!el) return;

  let listings = JSON.parse(el.dataset.points || '[]');
  const hubs = JSON.parse(el.dataset.hubs || '[]');
  const canvas = el.querySelector('[data-map-canvas]');
  const card = el.querySelector('[data-map-card]');
  const countEl = document.getElementById('hiba-map-count');

  const TILE = 256;
  const proj = (lat, lng, z) => {
    const scale = TILE * Math.pow(2, z);
    const x = (lng + 180) / 360 * scale;
    const s = Math.sin(lat * Math.PI / 180);
    const y = (0.5 - Math.log((1 + s) / (1 - s)) / (4 * Math.PI)) * scale;
    return { x, y };
  };

  const unproj = (x, y, z) => {
    const scale = TILE * Math.pow(2, z);
    const lng = x / scale * 360 - 180;
    const n = Math.PI - 2 * Math.PI * y / scale;
    const lat = 180 / Math.PI * Math.atan(0.5 * (Math.exp(n) - Math.exp(-n)));
    return { lat, lng };
  };

  // v25.2 — OSM টাইল সার্ভার ভগ্নাংশ জুম (6.95) গ্রহণ করে না (HTTP 400), ফলে ম্যাপ ফাঁকা হয়ে যেত।
  // সমাধান: হিসাব-নিকাশ ভগ্নাংশ জুমেই হয়, কিন্তু টাইল সবসময় নিকটতম পূর্ণ জুমে আনা হয়
  // এবং টাইলের মাপ ভগ্নাংশ অনুপাতে বড়/ছোট করে বসানো হয় — ফলে বাংলাদেশ ঠিকভাবে ফিটও হয়, টাইলও আসে।
  const TILE_AT = (z) => Math.round(z);
  const TILE_SCALE = (z) => TILE * Math.pow(2, z - TILE_AT(z));

  // v25 — ম্যাপে কেবল বাংলাদেশ: দেশের বাইরে সরানো যাবে না, আর জুম-আউট করলে পুরো দেশ একসাথে দেখা যাবে
  const BD = { minLat: 20.55, maxLat: 26.7, minLng: 87.95, maxLng: 92.72 };
  // ডিবাগ/পরীক্ষার জন্য ছোট হুক (কোনো UI নেই)
  window.hibaMapDebug = () => ({ zoom, center, minZoom: minZoom(), fit: fitZoom(), w: el.clientWidth, h: el.clientHeight });
  const BD_CENTER = { lat: 23.685, lng: 90.356 };

  // পর্দার মাপ অনুযায়ী কেন্দ্র এমনভাবে আটকাই যেন দেখা-অঞ্চল কখনো দেশের বাইরে চলে না
  const clampCenter = (c) => {
    const w = el.clientWidth || 360;
    const h = el.clientHeight || 480;
    const p = proj(c.lat, c.lng, zoom);
    const yTop = proj(BD.maxLat, 0, zoom).y;   // উত্তরের প্রান্ত (ছোট y)
    const yBottom = proj(BD.minLat, 0, zoom).y; // দক্ষিণের প্রান্ত (বড় y)
    const scale = TILE * Math.pow(2, zoom);

    let y = p.y;
    if (yBottom + h / 2 > yTop - h / 2) {          // দেশের চেয়ে পর্দা বড় → কেন্দ্র মাঝখানে
      y = (yTop + yBottom) / 2;
    } else {
      y = Math.min(yBottom - h / 2, Math.max(yTop + h / 2, y));
    }

    let x = p.x;
    const xLeft = (BD.minLng + 180) / 360 * scale;
    const xRight = (BD.maxLng + 180) / 360 * scale;
    if (xRight + w / 2 > xLeft - w / 2) {
      x = (xLeft + xRight) / 2;
    } else {
      x = Math.min(xRight - w / 2, Math.max(xLeft + w / 2, x));
    }

    return unproj(x, y, zoom);
  };
  const MAX_ZOOM = 17;
  let zoom = 7; // নিচে পর্দার মাপ দেখে ঠিক হবে (fitZoom)
  const BD_FIT_MIN = 6;   // বাংলাদেশ পুরোটা একসাথে দেখানোর জন্য সর্বনিম্ন জুম

  // v25.2 — পুরো বাংলাদেশ যত বড় করে ধরে, ঠিক ততটুকুই জুম (আগে চারদিকে অনেক বাড়তি জায়গা থাকত,
  // ফলে দেশ ছোট দেখাত)। এখানে দুই দিকের জুমের ছোটটি নেওয়া হয়, মাত্র ৬% মার্জিন রেখে।
  const FIT_PAD = 0.94;
  function fitZoom(dry) {
    const w = (dry ? dry.w : el.clientWidth) || 360;
    const h = (dry ? dry.h : el.clientHeight) || 480;
    const xSpan = ((BD.maxLng - BD.minLng) / 360) * TILE;            // zoom 0-এ প্রস্থ (px)
    const ySpan = proj(BD.minLat, 0, 0).y - proj(BD.maxLat, 0, 0).y;   // zoom 0-এ উচ্চতা (px)
    return Math.min(Math.log2((w * FIT_PAD) / Math.max(xSpan, 0.001)), Math.log2((h * FIT_PAD) / Math.max(ySpan, 0.001)));
  }
  // সর্বনিম্ন জুম = পুরো দেশ ধরে যাওয়া জুম (এর চেয়ে ছোট করলে দেশের বাইরে চলে যেত)
  function minZoom() {
    return Math.min(MAX_ZOOM - 4, fitZoom());
  }

  // শুরুতে পুরো বাংলাদেশ একসাথে
  const inBd = (lat, lng) => lat >= BD.minLat && lat <= BD.maxLat && lng >= BD.minLng && lng <= BD.maxLng;
  const startLat = parseFloat(el.dataset.userLat);
  const startLng = parseFloat(el.dataset.userLng);
  zoom = Math.min(MAX_ZOOM, fitZoom());
  let center = clampCenter(
    Number.isFinite(startLat) && Number.isFinite(startLng) && inBd(startLat, startLng)
      ? { lat: startLat, lng: startLng }
      : BD_CENTER
  );

  function render() {
    // v25.2 — আগে zoom ঠিক, পরে center আটকাই (আগে উল্টো হতো, তাই প্রথম রেন্ডারে
    // দেখা-অঞ্চল দেশের বাইরে চলে যেত এবং ফাঁকা জায়গা দেখা যেত)
    zoom = Math.max(minZoom(), Math.min(MAX_ZOOM, zoom));
    center = clampCenter(center);
    const w = el.clientWidth;
    const h = el.clientHeight;
    const c = proj(center.lat, center.lng, zoom);
    const originX = c.x - w / 2;
    const originY = c.y - h / 2;

    canvas.innerHTML = '';

    // টাইল (ইন্টারনেট না থাকলে খালি থেকে যাবে — পিন তবু দেখা যাবে)
    // v25.2 — জুম পূর্ণ সংখ্যায় নেমে আসে, টাইলের মাপ ভগ্নাংশ অনুপাতে স্কেল হয় (নিচে TS)
    const tz = TILE_AT(zoom);
    const TS = TILE_SCALE(zoom);
    const max = Math.pow(2, tz);
    const x0 = Math.floor(originX / TS);
    const x1 = Math.floor((originX + w) / TS);
    const y0 = Math.floor(originY / TS);
    const y1 = Math.floor((originY + h) / TS);

    for (let x = x0; x <= x1; x++) {
      for (let y = y0; y <= y1; y++) {
        if (y < 0 || y >= max) continue;
        const tx = ((x % max) + max) % max;
        const img = document.createElement('img');
        // অক্ষাংশ-ভিত্তিক ব্যবহার নয়: OSM—এর নিয়ম মানা হয়, নিজের সার্ভার হলে সেটিংসে বদলানো যাবে
        img.src = `https://tile.openstreetmap.org/${tz}/${tx}/${y}.png`;
        img.alt = '';
        img.loading = 'lazy';
        img.className = 'absolute pointer-events-none';
        img.style.width = img.style.height = (TS + 1) + 'px';
        img.style.left = (x * TS - originX) + 'px';
        img.style.top = (y * TS - originY) + 'px';
        img.onerror = () => { img.style.display = 'none'; };
        canvas.appendChild(img);
      }
    }

    // v21 — ক্লাস্টারিং: কাছাকাছি পিনগুলো একসাথে একটি গুচ্ছ হয়ে দেখায়
    const CLUSTER_PX = 44;

    const plot = (list, kind) => {
      let visible = 0;

      // ১) পর্দার অবস্থান হিসাব করি
      const items = [];
      list.forEach((p) => {
        const q = proj(p.lat, p.lng, zoom);
        const left = q.x - originX;
        const top = q.y - originY;
        if (left < -60 || top < -60 || left > w + 60 || top > h + 60) return;
        items.push({ p, left, top });
      });

      // ২) কাছাকাছি পিন একসাথে করি (সরল গ্রিড-ভিত্তিক গুচ্ছ)
      const clusters = [];
      items.forEach((it) => {
        const hit = clusters.find((c) => Math.abs(c.left - it.left) < CLUSTER_PX && Math.abs(c.top - it.top) < CLUSTER_PX);
        if (hit) {
          hit.items.push(it.p);
          hit.left = (hit.left * (hit.items.length - 1) + it.left) / hit.items.length;
          hit.top = (hit.top * (hit.items.length - 1) + it.top) / hit.items.length;
        } else {
          clusters.push({ left: it.left, top: it.top, items: [it.p], kind });
        }
      });

      // ৩) আঁকি
      clusters.forEach((c) => {
        visible += c.items.length;

        if (c.items.length === 1) {
          const p = c.items[0];
          const pin = document.createElement('button');
          pin.type = 'button';
          pin.className = 'absolute z-10 -translate-x-1/2 -translate-y-full rounded-full shadow-md border-2 border-white ' +
            (kind === 'hub' ? 'bg-secondary' : 'bg-primary') + ' w-6 h-6 hover:scale-110 transition-transform';
          pin.style.left = c.left + 'px';
          pin.style.top = c.top + 'px';
          pin.setAttribute('aria-label', p.title || p.name);
          pin.addEventListener('click', (ev) => { ev.stopPropagation(); showCard(p, kind); });
          canvas.appendChild(pin);
          return;
        }

        // গুচ্ছ বাটন — চাপলে সেই জায়গায় জুম করে ভেঙে যায়
        const size = Math.min(56, 30 + c.items.length * 2);
        const group = document.createElement('button');
        group.type = 'button';
        group.className = 'absolute z-10 -translate-x-1/2 -translate-y-1/2 rounded-full shadow-lg border-2 border-white font-label ' +
          (kind === 'hub' ? 'bg-secondary text-on-secondary' : 'bg-primary text-on-primary');
        group.style.left = c.left + 'px';
        group.style.top = c.top + 'px';
        group.style.width = group.style.height = size + 'px';
        group.style.fontSize = Math.max(11, Math.min(15, size / 3.6)) + 'px';
        group.textContent = c.items.length;
        group.setAttribute('aria-label', c.items.length + __t('টি পিন — জুম করে দেখুন'));
        group.addEventListener('click', (ev) => {
          ev.stopPropagation();
          const avgLat = c.items.reduce((s, i) => s + i.lat, 0) / c.items.length;
          const avgLng = c.items.reduce((s, i) => s + i.lng, 0) / c.items.length;
          center = clampCenter({ lat: avgLat, lng: avgLng });
          zoom = Math.min(MAX_ZOOM, zoom + 2);
          render();
          showCard({ title: __t('এই এলাকায় ') + c.items.length + __t('টি ') + (kind === 'hub' ? __t('হাব') : __t('উপহার')),
                     name: __t('এই এলাকায় ') + c.items.length + __t('টি ') + (kind === 'hub' ? __t('হাব') : __t('উপহার')),
                     address: '', url: null }, kind === 'hub' ? 'hub' : 'listing-list', c.items);
        });
        canvas.appendChild(group);
      });

      return visible;
    };

    const v1 = plot(listings, 'listing');
    const v2 = plot(hubs, 'hub');
    // v25 — ভাষা অনুযায়ী কাউন্টার (তিন টুকরো করে অনুবাদ, তাই সংখ্যা মিলিয়ে যায়)
    countEl.textContent = __t('এই দৃশ্যে ') + v1 + __t('টি উপহার, ') + v2 + __t('টি হাব · জুম ') + zoom.toFixed(1);
  }

  function showCard(p, kind, list) {
    card.innerHTML = '';
    const title = document.createElement('p');
    title.className = 'font-label text-label-lg text-on-surface';
    title.textContent = p.title || p.name;
    const meta = document.createElement('p');
    meta.className = 'font-body text-body-sm text-on-surface-variant';
    meta.textContent = kind === 'hub'
      ? (p.address || __t('সেফ হাব'))
      : [p.category, p.district].filter(Boolean).join(' · ');
    card.append(title, meta);

    // গুচ্ছের ভেতরের তালিকা — প্রতিটি উপহারের লিংক
    if (list && list.length) {
      const ul = document.createElement('ul');
      ul.className = 'max-h-40 overflow-y-auto space-y-1 pt-1';
      list.slice(0, 12).forEach((item) => {
        const li = document.createElement('li');
        const a = document.createElement('a');
        a.href = item.url || '#';
        a.className = 'flex items-center justify-between gap-2 rounded-lg px-2 py-1 font-body text-body-sm hover:bg-surface-container text-on-surface';
        a.innerHTML = '<span class="truncate"></span><span class="material-symbols-outlined text-[16px] text-primary shrink-0">chevron_right</span>';
        a.querySelector('span').textContent = item.title || item.name || __t('উপহার');
        li.appendChild(a);
        ul.appendChild(li);
      });
      if (list.length > 12) {
        const more = document.createElement('li');
        more.className = 'font-body text-[12px] text-on-surface-variant px-2 pt-1';
        more.textContent = `আরও ${list.length - 12}টি — জুম করে দেখুন`;
        ul.appendChild(more);
      }
      card.appendChild(ul);
    }

    if (kind === 'listing') {
      const a = document.createElement('a');
      a.href = p.url;
      a.className = 'inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-3 py-2 font-label text-label-md';
      a.innerHTML = __t('<span class="material-symbols-outlined text-[16px]">visibility</span> বিস্তারিত দেখুন');
      card.appendChild(a);
    }

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'absolute top-2 right-2 text-on-surface-variant hover:text-on-surface';
    close.setAttribute('aria-label', __t('বন্ধ'));
    close.innerHTML = '<span class="material-symbols-outlined text-[18px]">close</span>';
    close.addEventListener('click', (e) => { e.stopPropagation(); card.classList.add('hidden'); });
    card.appendChild(close);
    card.classList.remove('hidden');
  }

  // ড্র্যাগ করে সরানো
  let drag = null;
  el.addEventListener('pointerdown', (e) => {
    if (e.target.closest('button, a')) return;
    drag = { x: e.clientX, y: e.clientY, center: { ...center } };
    el.setPointerCapture(e.pointerId);
    el.classList.add('cursor-grabbing');
  });
  el.addEventListener('pointermove', (e) => {
    if (!drag) return;
    const c = proj(drag.center.lat, drag.center.lng, zoom);
    const moved = unproj(c.x - (e.clientX - drag.x), c.y - (e.clientY - drag.y), zoom);
    center = clampCenter(moved);
    render();
  });
  const endDrag = () => { drag = null; el.classList.remove('cursor-grabbing'); };
  el.addEventListener('pointerup', endDrag);
  el.addEventListener('pointercancel', endDrag);

  // জুম
  el.querySelectorAll('[data-map-zoom]').forEach((btn) => {
    btn.addEventListener('click', () => {
      zoom = Math.max(minZoom(), Math.min(MAX_ZOOM, zoom + parseInt(btn.dataset.mapZoom, 10)));
      render();
    });
  });

  // স্ক্রল-জুম (শুধু Ctrl/⌘ চাপলে — পেজ স্ক্রল আটকাতে না)
  el.addEventListener('wheel', (e) => {
    if (!e.ctrlKey && !e.metaKey) return;
    e.preventDefault();
    zoom = Math.max(minZoom(), Math.min(MAX_ZOOM, zoom + (e.deltaY < 0 ? 1 : -1)));
    render();
  }, { passive: false });

  // আমার অবস্থান — সম্মতি দিলে তবেই
  document.querySelector('[data-map-locate]')?.addEventListener('click', () => {
    if (!navigator.geolocation) return;
    navigator.geolocation.getCurrentPosition((pos) => {
      const got = { lat: pos.coords.latitude, lng: pos.coords.longitude };
      center = inBd(got.lat, got.lng) ? got : BD_CENTER;
      zoom = inBd(got.lat, got.lng) ? 12 : minZoom();
      render();
      showCard({ title: __t('আপনার অবস্থান'), name: __t('আপনার অবস্থান'), address: '' }, 'hub');
    }, () => {
      window.hibaToast?.(__t('অবস্থান পাওয়া যায়নি — ব্রাউজারের অনুমতি দেখুন।'), true);
    }, { timeout: 8000 });
  });

  // v21 — খোঁজা/ক্যাটাগরি বদলালে সার্ভার থেকে নতুন পয়েন্ট আনি (পেজ রিলোড ছাড়াই)
  const endpoint = el.dataset.endpoint;
  let activeCat = el.dataset.category || '';

  async function refetch(params) {
    try {
      const qs = new URLSearchParams(params).toString();
      const res = await fetch(`${endpoint}?${qs}`, { headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      const data = await res.json();
      listings = data.listings || [];
      card.classList.add('hidden');
      render();
    } catch (e) {
      window.hibaToast?.(__t('আবার চেষ্টা করুন — সংযোগ পাওয়া যায়নি।'), true);
    }
  }

  const form = document.getElementById('map-search');
  const qInput = form?.querySelector('input[name="q"]');
  const catInput = form?.querySelector('input[name="category"]');

  form?.addEventListener('submit', (e) => {
    e.preventDefault();
    refetch({ q: qInput?.value || '', category: activeCat });
  });

  form?.querySelectorAll('[data-map-cat]').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeCat = btn.dataset.mapCat || '';
      if (catInput) catInput.value = activeCat;
      form.querySelectorAll('[data-map-cat]').forEach((b) => {
        const on = (b.dataset.mapCat || '') === activeCat;
        b.classList.toggle('bg-primary', on);
        b.classList.toggle('text-on-primary', on);
        b.classList.toggle('border-primary', on);
        b.classList.toggle('border-outline-variant', !on);
        b.classList.toggle('text-on-surface-variant', !on);
      });
      refetch({ q: qInput?.value || '', category: activeCat });
    });
  });

  window.addEventListener('resize', render);
  render();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/public/map.blade.php ENDPATH**/ ?>