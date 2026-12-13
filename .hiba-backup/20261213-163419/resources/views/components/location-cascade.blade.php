@props(['prefix' => '', 'value' => null, 'required' => false])

@php
  $v = $value ?? (object) [];
  $divisionId = old('division_id', $v->division_id ?? null);
  $districtId = old('district_id', $v->district_id ?? null);
  $upazilaId  = old('upazila_id', $v->upazila_id ?? null);
  $unionId    = old('union_id', $v->union_id ?? null);
  $divisions  = \App\Models\Division::orderBy('name_bn')->get(['id', 'name_bn', 'name_en']);
  $districts  = $divisionId ? \App\Models\District::where('division_id', $divisionId)->orderBy('name_bn')->get(['id', 'name_bn']) : collect();
  $upazilas   = $districtId ? \App\Models\Upazila::where('district_id', $districtId)->orderBy('name_bn')->get(['id', 'name_bn']) : collect();
  $unions     = $upazilaId ? \App\Models\Union::where('upazila_id', $upazilaId)->orderBy('name_bn')->get(['id', 'name_bn', 'type']) : collect();
@endphp

{{-- v16 — বিভাগ → জেলা → উপজেলা → ইউনিয়ন/এলাকা (ক্যাসকেড) + নিজে থেকে এলাকা শনাক্ত --}}
<div x-data="hibaCascade({
        divisionId: '{{ $divisionId }}',
        districtId: '{{ $districtId }}',
        upazilaId: '{{ $upazilaId }}',
        unionId: '{{ $unionId }}'
     })" class="space-y-3">

  <div class="flex items-center justify-between gap-2">
    <p class="font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-[18px] text-primary">location_on</span> {{ __t("এলাকা") }}
      @if ($required)<span class="text-error">*</span>@endif
    </p>
    <button type="button" @click="detect()" :disabled="busy"
            class="inline-flex items-center gap-1 rounded-full border border-primary/40 bg-primary-fixed/50 px-3 py-1.5 font-label text-label-sm text-primary hover:bg-primary-fixed disabled:opacity-60">
      <span class="material-symbols-outlined text-[16px]" :class="busy ? 'animate-spin' : ''" x-text="busy ? 'progress_activity' : 'near_me'">near_me</span>
      <span x-text="busy ? __t('খুঁজছি…') : __t('আমার এলাকা শনাক্ত করুন')">{{ __t('আমার এলাকা শনাক্ত করুন') }}</span>
    </button>
  </div>

  <div class="grid grid-cols-2 gap-2 sm:gap-3">
    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t('বিভাগ') }}</span>
      <select name="division_id" x-model="divisionId" @change="loadDistricts()"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t('বিভাগ') }}</option>
        <template x-for="d in divisions" :key="d.id"><option :value="d.id" x-text="{{ app()->getLocale() === 'en' }} ? (d.name_en || d.name_bn) : d.name_bn"></option></template>
        @foreach ($divisions as $d)
          <option value="{{ $d->id }}" @selected($divisionId == $d->id)>{{ place($d) }}</option>
        @endforeach
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t('জেলা') }}</span>
      <select name="district_id" x-model="districtId" @change="loadUpazilas()"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t('জেলা') }}</option>
        <template x-for="d in districtList" :key="d.id"><option :value="d.id" x-text="{{ app()->getLocale() === 'en' }} ? (d.name_en || d.name_bn) : d.name_bn"></option></template>
        @foreach ($districts as $d)
          <option value="{{ $d->id }}" @selected($districtId == $d->id)>{{ place($d) }}</option>
        @endforeach
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t('উপজেলা / থানা') }}</span>
      <select name="upazila_id" x-model="upazilaId" @change="loadUnions()"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t('উপজেলা') }}</option>
        <template x-for="u in upazilaList" :key="u.id"><option :value="u.id" x-text="{{ app()->getLocale() === 'en' }} ? (u.name_en || u.name_bn) : u.name_bn"></option></template>
        @foreach ($upazilas as $u)
          <option value="{{ $u->id }}" @selected($upazilaId == $u->id)>{{ place($u) }}</option>
        @endforeach
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">{{ __t('ইউনিয়ন / পৌরসভা / এলাকা') }}</span>
      <select name="union_id" x-model="unionId"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">{{ __t('ইউনিয়ন / এলাকা') }}</option>
        <template x-for="u in unionList" :key="u.id"><option :value="u.id" x-text="{{ app()->getLocale() === 'en' }} ? (u.name_en || u.name_bn) : u.name_bn"></option></template>
        @foreach ($unions as $u)
          <option value="{{ $u->id }}" @selected($unionId == $u->id)>{{ place($u) }}</option>
        @endforeach
      </select>
    </label>
  </div>

  <input type="hidden" name="lat" :value="lat">
  <input type="hidden" name="lng" :value="lng">

  <p x-show="message" x-text="message" x-cloak class="font-body text-body-sm text-on-surface-variant"></p>
</div>

@once
<script>
  function hibaCascade(initial) {
    return {
      divisions: [], districtList: [], upazilaList: [], unionList: [],
      divisionId: initial.divisionId || '', districtId: initial.districtId || '',
      upazilaId: initial.upazilaId || '', unionId: initial.unionId || '',
      lat: '', lng: '', busy: false, message: '',
      detectedNames: {},

      init() {
        fetch('{{ url('/location/divisions') }}', { headers: { 'Accept': 'application/json' } })
          .then(r => r.ok ? r.json() : []).then(d => { this.divisions = d || []; }).catch(() => {});
        if (this.divisionId) this.loadDistricts(true);
        if (this.districtId) this.loadUpazilas(true);
        if (this.upazilaId) this.loadUnions(true);
        // v17 — ব্লেড থেকে আসা মান থাকলে সেগুলোও লিস্টে দেখাই, যাতে সিলেক্ট খালি না দেখায়
        if (this.divisionId && !this.divisions.length) {
          this.divisions = [{ id: this.divisionId, name_bn: '{{ optional(\App\Models\Division::find($divisionId))->name_bn }}' }];
        }

        // সেশনে আগে থেকে GPS নেওয়া থাকলে সেটাই ব্যবহার করি
        fetch('{{ url('/location/current') }}', { headers: { 'Accept': 'application/json' } })
          .then(r => r.ok ? r.json() : {}).then(d => {
            const l = d.location || {};
            if (l.lat && l.lng) { this.lat = l.lat; this.lng = l.lng; }
          }).catch(() => {});
      },
      // v20 — লিস্ট আসার আগেই মান ধরে রাখি, তাই সিলেক্টে সঠিক নাম দেখায় (আগে খালি দেখাত)
      async loadDistricts(keep) {
        if (!keep) { this.districtId = ''; this.upazilaId = ''; this.unionId = ''; }
        this.districtList = []; this.upazilaList = []; this.unionList = [];
        if (!this.divisionId) return;
        const r = await fetch(`/location/districts/${this.divisionId}`, { headers: { 'Accept': 'application/json' } }).catch(() => null);
        if (r && r.ok) {
          this.districtList = await r.json();
          if (this.districtId && !this.districtList.some(d => String(d.id) === String(this.districtId))) {
            this.districtList.unshift({ id: this.districtId, name_bn: this.detectedNames.district || __t('নির্বাচিত জেলা') });
          }
        }
      },
      async loadUpazilas(keep) {
        if (!keep) { this.upazilaId = ''; this.unionId = ''; }
        this.upazilaList = []; this.unionList = [];
        if (!this.districtId) return;
        const r = await fetch(`/location/upazilas/${this.districtId}`, { headers: { 'Accept': 'application/json' } }).catch(() => null);
        if (r && r.ok) {
          this.upazilaList = await r.json();
          if (this.upazilaId && !this.upazilaList.some(u => String(u.id) === String(this.upazilaId))) {
            this.upazilaList.unshift({ id: this.upazilaId, name_bn: this.detectedNames.upazila || __t('নির্বাচিত উপজেলা') });
          }
        }
      },
      async loadUnions(keep) {
        if (!keep) this.unionId = '';
        this.unionList = [];
        if (!this.upazilaId) return;
        const r = await fetch(`/location/unions/${this.upazilaId}`, { headers: { 'Accept': 'application/json' } }).catch(() => null);
        if (r && r.ok) {
          this.unionList = await r.json();
          if (this.unionId && !this.unionList.some(u => String(u.id) === String(this.unionId))) {
            this.unionList.unshift({ id: this.unionId, name_bn: this.detectedNames.union || __t('নির্বাচিত এলাকা') });
          }
        }
      },
      detect() {
        if (!navigator.geolocation) { this.message = __t('এই ব্রাউজারে অবস্থান শনাক্ত করা যায় না — নিজে বেছে নিন।'); return; }
        this.busy = true; this.message = '';
        navigator.geolocation.getCurrentPosition(async (pos) => {
          this.lat = pos.coords.latitude.toFixed(6);
          this.lng = pos.coords.longitude.toFixed(6);
          const r = await fetch('{{ route('location.detect') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ lat: this.lat, lng: this.lng, remember: false })
          }).catch(() => null);
          const data = r ? await r.json().catch(() => ({})) : {};
          this.busy = false;
          if (data.location) {
            const L = data.location;
            this.detectedNames = { district: L.district, upazila: L.upazila, union: L.union };
            this.divisionId = String(L.division_id || '');
            await this.loadDistricts(true);
            this.districtId = String(L.district_id || '');
            await this.loadUpazilas(true);
            this.upazilaId = String(L.upazila_id || '');
            await this.loadUnions(true);
            // v17 — উপজেলার ভেতরের ইউনিয়ন/এলাকাও নিজে থেকে বেছে নিই
            if (L.union_id) { this.unionId = String(L.union_id); }
            else if (this.unionList.length) { this.unionId = String(this.unionList[0].id); }
            this.message = __t('শনাক্ত হয়েছে: ') + [L.division, L.district, L.upazila, L.union].filter(Boolean).join(' › ') + __t(' — দরকার হলে বদলে নিন।');
          } else {
            this.message = data.message || __t('কাছাকাছি এলাকা পাওয়া যায়নি — নিজে বেছে নিন।');
          }
        }, () => { this.busy = false; this.message = __t('অনুমতি দেওয়া হয়নি — নিজে বেছে নিন।'); }, { timeout: 9000, maximumAge: 600000 });
      }
    }
  }
</script>
@endonce
