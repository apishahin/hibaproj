<?php
  $geo = session('geo');
  // v16 — পেজে ঢুকলেই অটো পপআপ আর কখনোই আসবে না; শুধু ইউজার নিজে বাটনে চাপলে খুলবে।
  // (অ্যাডমিন চাইলে geo.ask_on_first_visit আর geo.modal_autoopen দুটোই চালু রাখতে পারেন, ডিফল্ট বন্ধ)
  $autoAsk = setting_bool('geo.modal_autoopen', false) && setting_bool('geo.ask_on_first_visit', false) && empty($geo);
?>
<div x-data="hibaLocation(<?php echo e($autoAsk ? 'true' : 'false'); ?>)" x-init="init()">
  
  <div id="hiba-location-modal" x-show="open" x-cloak
       class="fixed inset-0 z-50 flex items-center justify-center p-4"
       @keydown.escape.window="open=false">
    <div class="absolute inset-0 bg-black/40" @click="open=false"></div>
    <div class="relative w-full max-w-lg rounded-2xl bg-surface-container-lowest border border-outline-variant shadow-xl p-5 space-y-4">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 class="font-headline text-title-md text-on-surface"><?php echo e(__t('আপনি কোথায় আছেন?')); ?></h2>
          <p class="font-body text-body-sm text-on-surface-variant"><?php echo e(__t('নিকটবর্তী উপহার ও হাব দেখাতে এলাকাটা দরকার।')); ?></p>
        </div>
        <button type="button" @click="open=false" class="w-9 h-9 rounded-lg hover:bg-surface-container text-on-surface-variant">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <div class="flex flex-wrap gap-2">
        <button type="button" @click="useGps()" :disabled="busy"
                class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2 font-label text-label-md disabled:opacity-60">
          <span class="material-symbols-outlined text-[18px]">my_location</span> <?php echo e(__t('আমার বসতি শনাক্ত করুন')); ?>

        </button>
        <button type="button" @click="open=false"
                class="inline-flex items-center gap-1.5 bg-surface-container text-on-surface rounded-xl px-4 py-2 font-label text-label-md">
          <?php echo e(__t('পরে দেখব')); ?>

        </button>
      </div>

      <div class="border-t border-outline-variant pt-3 space-y-2">
        <p class="font-label text-label-md text-on-surface"><?php echo e(__t('অথবা নিজে বেছে নিন')); ?></p>
        
        <select x-model="divisionId" @change="loadDistricts()" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
          <option value=""><?php echo e(__t('বিভাগ')); ?></option>
          <template x-for="d in divisions" :key="d.id"><option :value="String(d.id)" x-text="pick(d)"></option></template>
        </select>
        <select x-model="districtId" @change="loadUpazilas()" :disabled="!divisionId" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md disabled:opacity-60">
          <option value=""><?php echo e(__t('জেলা')); ?></option>
          <template x-for="d in districts" :key="d.id"><option :value="String(d.id)" x-text="pick(d)"></option></template>
        </select>
        <select x-model="upazilaId" :disabled="!districtId" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md disabled:opacity-60">
          <option value=""><?php echo e(__t('উপজেলা')); ?></option>
          <template x-for="u in upazilas" :key="u.id"><option :value="String(u.id)" x-text="pick(u)"></option></template>
        </select>
        <button type="button" @click="saveManual()" :disabled="!upazilaId || busy"
                class="w-full bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg disabled:opacity-50"><?php echo e(__t('সংরক্ষণ করুন')); ?></button>
      </div>

      <p class="font-body text-body-sm text-on-surface-variant" x-show="message" x-text="message"></p>
      <p class="font-body text-[11px] text-on-surface-variant"><?php echo e(__t('অবস্থান শুধু এলাকা ঠিক করতে ব্যবহৃত হয় — কোথাও প্রকাশ করা হয় না।')); ?></p>
    </div>
  </div>

  <script>
    function hibaLocation(autoAsk) {
      return {
        open: false, busy: false, message: '',
        divisions: [], districts: [], upazilas: [],
        divisionId: '', districtId: '', upazilaId: '',
        isEn: <?php echo e(app()->getLocale() === 'en' ? 'true' : 'false'); ?>, _geo: null,

        pick(row) { return row ? (this.isEn ? (row.name_en || row.name_bn) : (row.name_bn || row.name_en)) : ''; },

        init() {
          // v25.3 — হেডারের বাটন শুধু খোলে; তালিকা আগেই নামানো থাকলে সঙ্গে সঙ্গে দেখা যায়
          document.getElementById('hiba-loc-btn')?.addEventListener('click', (e) => { e.preventDefault(); this.open = true; this.boot(); });
          if (autoAsk) { setTimeout(() => { this.open = true; this.boot(); }, 1200); }
        },

        async boot() {
          const g = await this.geo();
          this.divisions = g.divisions || [];
          // সেশনে আগে থেকে এলাকা থাকলে সেটিই আগে বেছে দেখাই
          this.prefill();
        },

        /** একবারই নামা ট্রি — localStorage ক্যাশ, তাই দ্বিতীয়বার খোলা মাত্রই সব অপশন তৈরি */
        async geo() {
          if (this._geo) return this._geo;
          // পেজেই বসানো থাকলে (ফর্ম-পাতায়) একবারেই মেমোরিতে
          if (window.__hibaGeoTree) { this._geo = window.__hibaGeoTree; return this._geo; }
          let cached = null;
          try { cached = JSON.parse(localStorage.getItem('hiba_geo_tree') || 'null'); } catch (e) {}
          if (!cached || !cached.divisions || !cached.at || (Date.now() - cached.at) > 6 * 3600 * 1000) {
            const r = await fetch('<?php echo e(route('location.tree')); ?>', { headers: { Accept: 'application/json' } }).catch(() => null);
            const data = r && r.ok ? await r.json() : null;
            if (data && data.divisions) { cached = data; cached.at = Date.now(); try { localStorage.setItem('hiba_geo_tree', JSON.stringify(cached)); } catch (e) {} }
          }
          this._geo = cached || (window.__hibaGeoTree || { divisions: [], districts: [], upazilas: [] });
          return this._geo;
        },

        prefill() {
          const loc = window.HibaGeo?.current?.() || null;
          if (!loc) return;
          this.divisionId = loc.division_id ? String(loc.division_id) : '';
          this.districtId = loc.district_id ? String(loc.district_id) : '';
          this.upazilaId = loc.upazila_id ? String(loc.upazila_id) : '';
          this.sync(true);
        },

        sync(keep) {
          const g = this._geo || {};
          this.districts = this.divisionId ? (g.districts || []).filter(d => String(d.division_id) === String(this.divisionId)) : [];
          this.upazilas = this.districtId ? (g.upazilas || []).filter(u => String(u.district_id) === String(this.districtId)) : [];
          if (!keep) { this.districtId = ''; this.upazilaId = ''; }
        },

        loadDistricts() { this.districtId = ''; this.upazilaId = ''; this.sync(true); },
        loadUpazilas() { this.upazilaId = ''; this.sync(true); },

        async saveManual() {
          this.busy = true;
          const r = await fetch('<?php echo e(route('location.set')); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
            body: JSON.stringify({ upazila_id: this.upazilaId })
          });
          const data = await r.json().catch(() => ({}));
          this.busy = false;
          if (data.location) {
            this.applyLabel(data.location);
            window.HibaGeo?.paintLabels?.(data.location);
            window.HibaGeo?.setLocation?.(data.location);
            this.open = false;
            try { localStorage.setItem('hiba_loc', JSON.stringify(data.location)); } catch (e) {}
          } else { this.message = data.message || __t('এলাকা পাওয়া যায়নি।'); }
        },

        useGps() {
          if (!navigator.geolocation) { this.message = __t('এই ব্রাউজারে অবস্থান শনাক্ত করা যায় না।'); return; }
          this.busy = true;
          // v25.3 — ক্যাশ করা অবস্থান থাকলে আগে সেটা দিয়ে দেখাই, GPS এলে হালনাগাদ
          const quick = window.HibaGeo?.coords?.();
          if (quick && quick.lat !== null) this.sendGps(quick.lat, quick.lng);
          navigator.geolocation.getCurrentPosition(
            (pos) => this.sendGps(pos.coords.latitude, pos.coords.longitude),
            () => { this.busy = false; this.message = __t('অনুমতি দেওয়া হয়নি — নিজে বেছে নিন।'); },
            { timeout: 6000, maximumAge: 600000, enableHighAccuracy: false }
          );
        },

        async sendGps(lat, lng) {
          const r = await fetch('<?php echo e(route('location.detect')); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
            body: JSON.stringify({ lat: lat, lng: lng })
          }).catch(() => null);
          const data = r ? await r.json().catch(() => ({})) : {};
          this.busy = false;
          if (data.location) {
            this.applyLabel(data.location);
            window.HibaGeo?.setCoords?.(lat, lng);
            window.HibaGeo?.paintLabels?.(data.location);
            window.HibaGeo?.setLocation?.(data.location);
            try { localStorage.setItem('hiba_loc', JSON.stringify(data.location)); } catch (e) {}
            this.divisionId = data.location.division_id ? String(data.location.division_id) : '';
            this.districtId = data.location.district_id ? String(data.location.district_id) : '';
            this.upazilaId = data.location.upazila_id ? String(data.location.upazila_id) : '';
            this.sync(true);
            this.open = false;
          } else if (!this.message) {
            this.message = data.message || __t('কাছাকাছি এলাকা পাওয়া যায়নি — নিজে বেছে নিন।');
          }
        },

        applyLabel(loc) {
          document.querySelectorAll('[data-geo-label]').forEach(el => el.textContent = loc.district || loc.upazila || '');
        }
      };
    }
  </script>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/location-picker.blade.php ENDPATH**/ ?>