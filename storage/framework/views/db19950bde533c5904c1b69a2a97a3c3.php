
<?php if (! $__env->hasRenderedOnce('93ae18a0-9363-46fb-91c2-1cc08bab130d')): $__env->markAsRenderedOnce('93ae18a0-9363-46fb-91c2-1cc08bab130d'); ?>
<script>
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
        if (unit) {
          unit.textContent = pretty(km(c.lat, c.lng, lat, lng));
        } else {
          v.textContent = pretty(km(c.lat, c.lng, lat, lng));
        }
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
      if (c.lat !== null) { paintDistances(); return; }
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

    return {
      coords: coords,
      km: km,
      pretty: pretty,
      paintDistances: paintDistances,
      paintLabels: paintLabels,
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
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/geo-instant.blade.php ENDPATH**/ ?>