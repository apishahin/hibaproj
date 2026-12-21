{{--
  v25 — “সাথে সাথে” লোকেশন (instant):
  · জিও-বার, হেডার, পিকার — সবাই আগে localStorage → sessionStorage → সার্ভার-সেশন ক্রমে পড়ে,
    তাই আগে যাঁরা অনুমতি দিয়েছেন তাঁদের কাছে এলাকা/দূরত্ব সঙ্গে সঙ্গে দেখা যায় (আগে সাইটে ঢুকলেই
    কয়েক সেকেন্ড অপেক্ষা করতে হতো)
  · পটভূমিতে কেবল server/IP approximation চলে; GPS কখনো নিজে থেকে নয়, user স্পষ্টভাবে চাপলে চলে
  · দূরত্বের ব্যাজ (data-distance-for) ব্রাউজারেই হিসাব হয় — সেশন সেভ হওয়ার অপেক্ষা নেই
--}}
@once
<script>
  {{-- v25.3 — ফর্মে এলাকা-ক্যাসকেড থাকলে বিভাগ/জেলা/উপজেলার তালিকা পেজেই বসিয়ে দিই
       (gzip ~২০KB) — তখন ড্রপডাউনের প্রথম পেইন্টেও কোনো নেটওয়ার্ক অপেক্ষা থাকে না। --}}
  @if (request()->routeIs('listings.create', 'listings.edit', 'wishes.create', 'settings.profile'))
    window.__hibaGeoTree = @json(\App\Support\GeoData::bundle());
  @endif
  window.HibaGeo = (function () {
    var MEM = { lat: null, lng: null };
    var READY = false;

    function readJson(key) {
      try { return JSON.parse(localStorage.getItem(key) || sessionStorage.getItem(key) || 'null'); } catch (e) { return null; }
    }
    function writeJson(key, val) {
      try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
      try { sessionStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
    }

    function coords() {
      if (MEM.lat !== null) return MEM;
      var c = readJson('hiba_latlng');
      if (c && c.lat && c.lng) { MEM.lat = +c.lat; MEM.lng = +c.lng; }
      return MEM;
    }

    function km(aLat, aLng, bLat, bLng) {
      var R = 6371, dLat = (bLat - aLat) * Math.PI / 180, dLng = (bLng - aLng) * Math.PI / 180;
      var s1 = Math.sin(dLat / 2), s2 = Math.sin(dLng / 2);
      var h = s1 * s1 + Math.cos(aLat * Math.PI / 180) * Math.cos(bLat * Math.PI / 180) * s2 * s2;
      return 2 * R * Math.asin(Math.sqrt(h));
    }
    function pretty(n) {
      var v = n < 10 ? n.toFixed(1) : String(Math.round(n));
      if (document.documentElement.lang === 'bn') {
        v = v.replace(/\d/g, function (d) { return '০১২৩৪৫৬৭৮৯'[+d]; });
      }
      return v;
    }

    // কার্ড/তালিকার দূরত্বের ব্যাজ — সেশন সেভ হওয়ার অপেক্ষা ছাড়াই
    function paintDistances() {
      var c = coords();
      if (c.lat === null) return;
      document.querySelectorAll('[data-distance-lat][data-distance-lng]').forEach(function (el) {
        var lat = parseFloat(el.dataset.distanceLat), lng = parseFloat(el.dataset.distanceLng);
        if (!isFinite(lat) || !isFinite(lng)) return;
        var v = el.querySelector('[data-distance-value]') || el;
        var unit = el.querySelector('[data-distance-unit]');
        var value = pretty(km(c.lat, c.lng, lat, lng));
        if (unit) {
          unit.textContent = value;
        } else if (v.classList.contains('distance-only') || el.classList.contains('distance-badge')) {
          // v25.4 — একটাই টেক্সট নোড: “৩৪ কিমি” (আইকন নেই)
          v.textContent = value + ' ' + (el.dataset.kmLabel || 'কিমি');
        } else {
          v.textContent = value;
        }
        // v25.4 — দেখানো/লুকানোর একমাত্র মালিক এই ফাংশন (ক্লাসে display আর hidden একসাথে নয়)
        var only = el.querySelector('.distance-only');
        if (only) { only.classList.remove('hidden'); }
        el.classList.remove('hidden');
        el.classList.add('inline-flex');
      });
    }

    function paintLabels(loc) {
      if (!loc) return;
      var name = loc.district || loc.upazila || '';
      if (name) document.querySelectorAll('[data-geo-label]').forEach(function (el) { el.textContent = name; });
      document.querySelectorAll('[data-geo-bar]').forEach(function (el) { el.classList.remove('hidden'); });
      document.querySelectorAll('[data-geo-ask]').forEach(function (el) { el.classList.add('hidden'); });
    }

    // সার্ভার সেশন — আগে থেকে কিছু জানা থাকলে সঙ্গে সঙ্গে দেখাই
    function boot() {
      var c = coords();
      // v25.3 — আগে থেকেই lat/lng থাকলে সাথে সাথে আঁকি; পাশাপাশি সার্ভার-সেশনও যাচাই করি
      if (c.lat !== null) { paintDistances(); }
      fetch('/location/current', { headers: { Accept: 'application/json' }, cache: 'no-store' })
        .then(function (r) { return r.ok ? r.json() : {}; })
        .then(function (d) {
          var l = (d && d.location) || {};
          if (l.lat && l.lng) {
            MEM.lat = +l.lat; MEM.lng = +l.lng;
            writeJson('hiba_latlng', { lat: l.lat, lng: l.lng });
            paintDistances();
            paintLabels(l);
          }
          READY = true;
        })
        .catch(function () { READY = true; });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', boot);
    } else {
      boot();
    }
    document.addEventListener('hiba:geo-updated', function () { paintDistances(); });

    function readLoc() {
      try { return JSON.parse(localStorage.getItem('hiba_loc') || 'null'); } catch (e) { return null; }
    }

    return {
      coords: coords,
      /** v25.3 — সেভ করা এলাকা (পিকার/ক্যাসকেড আগে থেকেই দেখাতে পারে) */
      current: readLoc,
      setLocation: function (loc) {
        try { localStorage.setItem('hiba_loc', JSON.stringify(loc)); } catch (e) {}
        paintLabels(loc);
      },
      km: km,
      pretty: pretty,
      paintDistances: paintDistances,
      paintLabels: paintLabels,
      // v25.3 — অন্য কম্পোনেন্ট (ক্যাসকেড/পিকার) থেকে কোঅর্ডিনেট বসানোর ছোট API
      setCoords: function (lat, lng) {
        MEM.lat = +lat; MEM.lng = +lng;
        writeJson('hiba_latlng', { lat: MEM.lat, lng: MEM.lng });
        paintDistances();
        document.dispatchEvent(new CustomEvent('hiba:geo-updated'));
      },
      save: function (lat, lng) {
        MEM.lat = +lat; MEM.lng = +lng;
        writeJson('hiba_latlng', { lat: MEM.lat, lng: MEM.lng });
        paintDistances();
        document.dispatchEvent(new CustomEvent('hiba:geo-updated'));
      },
      ready: function () { return READY; },
    };
  })();
</script>
@endonce
