@props(['prefix' => '', 'value' => null, 'required' => false, 'labels' => [], 'areaLabel' => null, 'detectLabel' => 'আমার এলাকা শনাক্ত করুন', 'detectBusyLabel' => 'খুঁজছি…'])

@php
  $v = $value ?? (object) [];
  $labels = array_merge(['division' => 'বিভাগ', 'district' => 'জেলা', 'upazila' => 'উপজেলা / থানা', 'union' => 'ইউনিয়ন / পৌরসভা / এলাকা'], is_array($labels) ? $labels : []);
  $areaLabel = $areaLabel ?: 'এলাকা';
  $detectLabel = $detectLabel === 'আমার এলাকা শনাক্ত করুন' ? __t($detectLabel) : $detectLabel;
  $detectBusyLabel = $detectBusyLabel === 'খুঁজছি…' ? __t($detectBusyLabel) : $detectBusyLabel;
  $divisionId = old('division_id', $v->division_id ?? null);
  $districtId = old('district_id', $v->district_id ?? null);
  $upazilaId  = old('upazila_id', $v->upazila_id ?? null);
  $unionId    = old('union_id', $v->union_id ?? null);

  // v25.3 — সব তালিকা ক্যাশ থেকে (একবারই ডেটাবেস পড়া হয়, ৭ দিন)
  $divisions = \App\Support\GeoData::divisions();
  $districts = $divisionId ? \App\Support\GeoData::districts((int) $divisionId) : [];
  $upazilas  = $districtId ? \App\Support\GeoData::upazilas((int) $districtId) : [];
  $unions    = $upazilaId ? array_values(array_filter(\App\Support\GeoData::unions(), fn ($u) => $u['upazila_id'] === (int) $upazilaId)) : [];

  // ভাষা অনুযায়ী নাম — আগে শুধু name_bn বসত, তাই ইংরেজি সাইটেও বাংলা দেখাত
  $nm = fn ($row) => \App\Support\Locale::text($row['name_en'] ?? null, $row['name_bn'] ?? '');
  $isEn = app()->getLocale() === 'en';
  $shown = fn ($row) => $isEn ? ($row['name_en'] ?: $row['name_bn']) : $row['name_bn'];
@endphp

{{-- v16 — বিভাগ → জেলা → উপজেলা → ইউনিয়ন/এলাকা (ক্যাসকেড) + নিজে থেকে এলাকা শনাক্ত --}}
<div x-data="hibaCascade({
        divisionId: '{{ $divisionId }}',
        districtId: '{{ $districtId }}',
        upazilaId: '{{ $upazilaId }}',
        unionId: '{{ $unionId }}',
        detectLabel: @js($detectLabel),
        detectBusyLabel: @js($detectBusyLabel)
     })" class="space-y-3">

  <div class="flex items-center justify-between gap-2">
    <p class="font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-[18px] text-primary">location_on</span> {{ __t($areaLabel) }}
      @if ($required)<span class="text-error">*</span>@endif
    </p>
    <button type="button" @click="detect()" :disabled="busy"
            class="inline-flex items-center gap-1 rounded-full border border-primary/40 bg-primary-fixed/50 px-3 py-1.5 font-label text-label-sm text-primary hover:bg-primary-fixed disabled:opacity-60">
      <span class="material-symbols-outlined text-[16px]" :class="busy ? 'animate-spin' : ''" x-text="busy ? 'progress_activity' : 'near_me'">near_me</span>
      <span x-text="busy ? detectBusyLabel : detectLabel">{{ $detectLabel }}</span>
    </button>
  </div>

  <div class="grid grid-cols-2 gap-2 sm:gap-3">
    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t($labels['division']) }}</span>
      <select name="division_id" x-model="divisionId" @change="loadDistricts()" @if ($required) required @endif
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t($labels['division']) }}</option>
        {{-- v25.3 — অপশন সব x-for থেকে আসে (আগে ব্লেড-লুপেও হতো → ডুপ্লিকেট ও খালি অপশন) --}}
        <template x-for="d in divisions" :key="d.id"><option :value="String(d.id)" x-text="pick(d)"></option></template>
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t($labels['district']) }}</span>
      <select name="district_id" x-model="districtId" @change="loadUpazilas()" @if ($required) required @endif
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t($labels['district']) }}</option>
        <template x-for="d in districtList" :key="d.id"><option :value="String(d.id)" x-text="pick(d)"></option></template>
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t($labels['upazila']) }}</span>
      <select name="upazila_id" x-model="upazilaId" @change="loadUnions()"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t($labels['upazila']) }}</option>
        <template x-for="u in upazilaList" :key="u.id"><option :value="String(u.id)" x-text="pick(u)"></option></template>
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t($labels['union']) }}</span>
      <select name="union_id" x-model="unionId"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t($labels['union']) }}</option>
        <template x-for="u in unionList" :key="u.id"><option :value="String(u.id)" x-text="pick(u)"></option></template>
      </select>
    </label>
  </div>

  <input type="hidden" name="lat" :value="lat">
  <input type="hidden" name="lng" :value="lng">

  <p x-show="message" x-text="message" x-cloak class="font-body text-body-sm text-on-surface-variant"></p>
</div>

@once
<script>
  /**
   * v25.3 — “সাথে সাথে” ক্যাসকেড।
   *
   * আগে: বিভাগ বদলালে `fetch('/location/districts/…')` → জেলা আসা পর্যন্ত অপেক্ষা,
   *      তারপর উপজেলা, তারপর ইউনিয়ন — তিন ধাপে তিনবার নেটওয়ার্ক (মোবাইলে ১–৩ সেকেন্ড)।
   * এখন: বিভাগ/জেলা/উপজেলা **একবারেই** ব্রাউজারে নামানো হয় (~২০KB gzip, ক্যাশে),
   *      তাই বাছাই করার সাথে সাথেই পরের ড্রপডাউন ভরে যায় — কোনো অপেক্ষা নেই।
   *      ইউনিয়ন (৪,৫৪০) প্রথমবারেই একবার আনা হয়, তারপর ক্যাশ।
   */
  function hibaCascade(initial) {
    return {
      divisions: [], districtList: [], upazilaList: [], unionList: [],
      divisionId: initial.divisionId || '', districtId: initial.districtId || '',
      upazilaId: initial.upazilaId || '', unionId: initial.unionId || '',
      lat: '', lng: '', busy: false, message: '',
      detectedNames: {}, isEn: {{ app()->getLocale() === 'en' ? 'true' : 'false' }},
      _geo: null, _unions: null, _booted: false,

      pick(row) {
        if (!row) return '';
        return this.isEn ? (row.name_en || row.name_bn || '') : (row.name_bn || row.name_en || '');
      },

      uniqueRows(rows) {
        const ids = new Set();
        const labels = new Set();
        return (Array.isArray(rows) ? rows : []).filter((row) => {
          const id = String(row?.id ?? '');
          const label = String(this.pick(row) || '').normalize('NFC').replace(/\s+/gu, ' ').trim().toLocaleLowerCase();
          if (!id || ids.has(id) || !label || labels.has(label)) return false;
          ids.add(id);
          labels.add(label);
          return true;
        });
      },

      addSelectedUnion(keep) {
        if (!keep || !this.unionId || this.unionList.some(u => String(u.id) === String(this.unionId))) return;
        const selected = { id: String(this.unionId), name_bn: this.detectedNames.union || __t('নির্বাচিত এলাকা') };
        this.unionList = this.uniqueRows([selected, ...this.unionList]);
      },

      async init() {
        // ১) সাথে সাথে ব্লেড থেকে আসা মান দেখাই (নেটওয়ার্কের অপেক্ষা নেই)
        this.prefill();

        // ২) বর্তমান লোকেশন ও পূর্ণ ক্যাসকেড সমান্তরালে—একটি রিকোয়েস্টের জন্য অন্যটি অপেক্ষা করে না।
        const currentPromise = fetch('{{ url('/location/current') }}', { headers: { Accept: 'application/json' } })
          .then(r => r.ok ? r.json() : {}).then(d => {
            const l = d.location || {};
            if (l.lat && l.lng) { this.lat = l.lat; this.lng = l.lng; }
            if (l.division_id && !this.divisionId) { this.applyLocation(l, true); }
          }).catch(() => {});
        const g = await this.geo();
        this.divisions = g.divisions || [];
        this.syncLists(true);
        await currentPromise;
      },

      /** ব্লেডের মান বসিয়ে তালিকাগুলো তৈরি (প্রথম রেন্ডারেই সঠিক নাম) */
      prefill() {
        const seed = {
          divisions: @json($divisions),
          districts: @json($districts),
          upazilas: @json($upazilas),
          unions: @json($unions),
        };
        this._seed = seed;
        this.divisions = seed.divisions || [];
        this.districtList = seed.districts || [];
        this.upazilaList = seed.upazilas || [];
        this.unionList = seed.unions || [];
      },

      /** একবারই নামা ট্রি (localStorage/sessionStorage-এ ক্যাশ) */
      async geo() {
        if (this._geo) return this._geo;
        if (window.__hibaGeoTree) { this._geo = window.__hibaGeoTree; return this._geo; }
        let cached = null;
        try { cached = JSON.parse(localStorage.getItem('hiba_geo_tree_v2') || 'null'); } catch (e) {}
        if (!cached || !cached.divisions || !cached.at || (Date.now() - cached.at) > 6 * 3600 * 1000) {
          const r = await fetch('{{ route('location.tree') }}', { headers: { Accept: 'application/json' } }).catch(() => null);
          const data = r && r.ok ? await r.json() : null;
          if (data && data.divisions) {
            cached = data;
            cached.at = Date.now();
            try { localStorage.setItem('hiba_geo_tree_v2', JSON.stringify(cached)); } catch (e) {}
          }
        }
        this._geo = cached || { divisions: this._seed?.divisions || [], districts: this._seed?.districts || [], upazilas: this._seed?.upazilas || [] };
        return this._geo;
      },

      /** বর্তমান divisionId/districtId অনুযায়ী তালিকা ভরা — সবই মেমোরি থেকে, শূন্য অপেক্ষা */
      syncLists(keep) {
        const g = this._geo || {};
        const divs = (g.divisions && g.divisions.length) ? g.divisions : (this._seed?.divisions || []);
        const dists = (g.districts && g.districts.length) ? g.districts : (this._seed?.districts || []);
        const upas = (g.upazilas && g.upazilas.length) ? g.upazilas : (this._seed?.upazilas || []);

        if (!this.divisions.length) this.divisions = divs;
        this.districtList = this.divisionId ? dists.filter(d => String(d.division_id) === String(this.divisionId)) : [];
        this.upazilaList = this.districtId ? upas.filter(u => String(u.district_id) === String(this.districtId)) : [];

        if (keep) {
          // সংরক্ষিত মান তালিকায় না থাকলে (পুরোনো/মুছে ফেলা) তবু দেখাই
          if (this.districtId && !this.districtList.some(d => String(d.id) === String(this.districtId))) {
            this.districtList.unshift({ id: this.districtId, name_bn: this.detectedNames.district || __t('নির্বাচিত জেলা') });
          }
          if (this.upazilaId && !this.upazilaList.some(u => String(u.id) === String(this.upazilaId))) {
            this.upazilaList.unshift({ id: this.upazilaId, name_bn: this.detectedNames.upazila || __t('নির্বাচিত উপজেলা') });
          }
          if (this.unionId) this.loadUnions(true);
        }
      },

      /** বিভাগ বদল — সাথে সাথে জেলার তালিকা (কোনো await নেই) */
      loadDistricts(keep) {
        if (!keep) { this.districtId = ''; this.upazilaId = ''; this.unionId = ''; }
        this.syncLists(keep);
      },

      /** জেলা বদল — সাথে সাথে উপজেলার তালিকা */
      loadUpazilas(keep) {
        if (!keep) { this.upazilaId = ''; this.unionId = ''; }
        this.syncLists(keep);
      },

      /**
       * ইউনিয়ন — এক উপজেলার তালিকা (~৩০–১২০টি) সার্ভারে ক্যাশ থেকে আসে, তাই দ্রুত।
       * একবার আনা হলে সেই উপজেলার জন্য ব্রাউজারেও মনে রাখা হয় (দ্বিতীয়বার শূন্য অপেক্ষা)।
       * (সব ৫,৫৪০ ইউনিয়ন একসাথে নামানো হয় না — মোবাইলের ডেটা বাঁচাতে)
       */
      async loadUnions(keep) {
        if (!keep) { this.unionId = ''; this.unionList = []; }
        if (!this.upazilaId) { this.unionList = []; return; }

        // Reuse Blade-seeded unions only for their original upazila; on a parent change fetch that parent's rows.
        const seededUnions = (this._seed?.unions || []).filter(u => String(u.upazila_id) === String(this.upazilaId));
        if (!this._unions && seededUnions.length) {
          this.unionList = this.uniqueRows(seededUnions);
          this.addSelectedUnion(keep);
          return;
        }

        this._unionMemo = this._unionMemo || {};
        const key = String(this.upazilaId);
        if (!this._unionMemo[key]) {
          const r = await fetch('{{ url('/location/unions') }}/' + key, { headers: { Accept: 'application/json' } }).catch(() => null);
          this._unionMemo[key] = r && r.ok ? await r.json() : [];
        }
        // এর মধ্যে ব্যবহারকারী আরেক উপজেলা বেছে নিলে পুরোনো উত্তর ফেলে দিই
        if (String(this.upazilaId) !== key) return;
        this.unionList = this.uniqueRows(this._unionMemo[key]);
        this.addSelectedUnion(keep);
      },

      /** শনাক্ত করা লোকেশন বসানো (lat/lng সহ) */
      applyLocation(L, quiet) {
        this.detectedNames = { district: L.district, upazila: L.upazila, union: L.union };
        this.divisionId = String(L.division_id || '');
        this.districtId = String(L.district_id || '');
        this.upazilaId = String(L.upazila_id || '');
        this.syncLists(true);
        if (L.union_id) this.unionId = String(L.union_id);
        this.loadUnions(true);
        if (!quiet) {
          this.message = __t('শনাক্ত হয়েছে: ') + [L.division, L.district, L.upazila].filter(Boolean).join(' › ') + __t(' — দরকার হলে বদলে নিন।');
        }
      },

      detect() {
        if (!navigator.geolocation) { this.message = __t('এই ব্রাউজারে অবস্থান শনাক্ত করা যায় না — নিজে বেছে নিন।'); return; }
        this.busy = true; this.message = '';
        // v25.3 — আগে ক্যাশ করা অবস্থান থাকলে সাথে সাথে বসাই, তারপর নির্ভুল GPS দিয়ে হালনাগাদ
        const quick = window.HibaGeo?.coords?.();
        if (quick && quick.lat !== null) { this.lat = quick.lat; this.lng = quick.lng; this.lookup(); }
        navigator.geolocation.getCurrentPosition((pos) => {
          this.lat = pos.coords.latitude.toFixed(6);
          this.lng = pos.coords.longitude.toFixed(6);
          this.lookup();
        }, () => { this.busy = false; if (!this.message) this.message = __t('অনুমতি দেওয়া হয়নি — নিজে বেছে নিন।'); },
        { timeout: 6000, maximumAge: 600000, enableHighAccuracy: false });
      },

      async lookup() {
        const r = await fetch('{{ route('location.detect') }}', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
          body: JSON.stringify({ lat: this.lat, lng: this.lng, remember: false })
        }).catch(() => null);
        const data = r ? await r.json().catch(() => ({})) : {};
        this.busy = false;
        if (data.location) {
          window.HibaGeo?.setCoords?.(this.lat, this.lng);
          this.applyLocation(data.location);
        } else if (!this.message) {
          this.message = data.message || __t('কাছাকাছি এলাকা পাওয়া যায়নি — নিজে বেছে নিন।');
        }
      }
    };
  }
</script>
@endonce