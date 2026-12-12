<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['prefix' => '', 'value' => null, 'required' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['prefix' => '', 'value' => null, 'required' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
  $v = $value ?? (object) [];
  $divisionId = old('division_id', $v->division_id ?? null);
  $districtId = old('district_id', $v->district_id ?? null);
  $upazilaId  = old('upazila_id', $v->upazila_id ?? null);
  $unionId    = old('union_id', $v->union_id ?? null);
  $divisions  = \App\Models\Division::orderBy('name_bn')->get(['id', 'name_bn']);
  $districts  = $divisionId ? \App\Models\District::where('division_id', $divisionId)->orderBy('name_bn')->get(['id', 'name_bn']) : collect();
  $upazilas   = $districtId ? \App\Models\Upazila::where('district_id', $districtId)->orderBy('name_bn')->get(['id', 'name_bn']) : collect();
  $unions     = $upazilaId ? \App\Models\Union::where('upazila_id', $upazilaId)->orderBy('name_bn')->get(['id', 'name_bn', 'type']) : collect();
?>


<div x-data="hibaCascade({
        divisionId: '<?php echo e($divisionId); ?>',
        districtId: '<?php echo e($districtId); ?>',
        upazilaId: '<?php echo e($upazilaId); ?>',
        unionId: '<?php echo e($unionId); ?>'
     })" class="space-y-3">

  <div class="flex items-center justify-between gap-2">
    <p class="font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-[18px] text-primary">location_on</span> এলাকা
      <?php if($required): ?><span class="text-error">*</span><?php endif; ?>
    </p>
    <button type="button" @click="detect()" :disabled="busy"
            class="inline-flex items-center gap-1 rounded-full border border-primary/40 bg-primary-fixed/50 px-3 py-1.5 font-label text-label-sm text-primary hover:bg-primary-fixed disabled:opacity-60">
      <span class="material-symbols-outlined text-[16px]" :class="busy ? 'animate-spin' : ''" x-text="busy ? 'progress_activity' : 'near_me'">near_me</span>
      <span x-text="busy ? 'খুঁজছি…' : 'আমার এলাকা শনাক্ত করুন'">আমার এলাকা শনাক্ত করুন</span>
    </button>
  </div>

  <div class="grid grid-cols-2 gap-2 sm:gap-3">
    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">বিভাগ</span>
      <select name="division_id" x-model="divisionId" @change="loadDistricts()"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">বিভাগ</option>
        <template x-for="d in divisions" :key="d.id"><option :value="d.id" x-text="d.name_bn"></option></template>
        <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($d->id); ?>" <?php if($divisionId == $d->id): echo 'selected'; endif; ?>><?php echo e($d->name_bn); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">জেলা</span>
      <select name="district_id" x-model="districtId" @change="loadUpazilas()"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">জেলা</option>
        <template x-for="d in districtList" :key="d.id"><option :value="d.id" x-text="d.name_bn"></option></template>
        <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($d->id); ?>" <?php if($districtId == $d->id): echo 'selected'; endif; ?>><?php echo e($d->name_bn); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">উপজেলা / থানা</span>
      <select name="upazila_id" x-model="upazilaId" @change="loadUnions()"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">উপজেলা</option>
        <template x-for="u in upazilaList" :key="u.id"><option :value="u.id" x-text="u.name_bn"></option></template>
        <?php $__currentLoopData = $upazilas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u->id); ?>" <?php if($upazilaId == $u->id): echo 'selected'; endif; ?>><?php echo e($u->name_bn); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>

    <label class="block">
      <span class="block font-body text-[12px] text-on-surface-variant mb-1">ইউনিয়ন / পৌরসভা / এলাকা</span>
      <select name="union_id" x-model="unionId"
              class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
        <option value="">ইউনিয়ন / এলাকা</option>
        <template x-for="u in unionList" :key="u.id"><option :value="u.id" x-text="u.name_bn"></option></template>
        <?php $__currentLoopData = $unions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u->id); ?>" <?php if($unionId == $u->id): echo 'selected'; endif; ?>><?php echo e($u->name_bn); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>
  </div>

  <input type="hidden" name="lat" :value="lat">
  <input type="hidden" name="lng" :value="lng">

  <p x-show="message" x-text="message" x-cloak class="font-body text-body-sm text-on-surface-variant"></p>
</div>

<?php if (! $__env->hasRenderedOnce('a22a2315-503c-44c1-9a4c-d360b2d4f7a5')): $__env->markAsRenderedOnce('a22a2315-503c-44c1-9a4c-d360b2d4f7a5'); ?>
<script>
  function hibaCascade(initial) {
    return {
      divisions: [], districtList: [], upazilaList: [], unionList: [],
      divisionId: initial.divisionId || '', districtId: initial.districtId || '',
      upazilaId: initial.upazilaId || '', unionId: initial.unionId || '',
      lat: '', lng: '', busy: false, message: '',

      init() {
        fetch('<?php echo e(url('/location/divisions')); ?>', { headers: { 'Accept': 'application/json' } })
          .then(r => r.ok ? r.json() : []).then(d => { this.divisions = d || []; }).catch(() => {});
        if (this.divisionId) this.loadDistricts(true);
        if (this.districtId) this.loadUpazilas(true);
        if (this.upazilaId) this.loadUnions(true);

        // সেশনে আগে থেকে GPS নেওয়া থাকলে সেটাই ব্যবহার করি
        fetch('<?php echo e(url('/location/current')); ?>', { headers: { 'Accept': 'application/json' } })
          .then(r => r.ok ? r.json() : {}).then(d => {
            const l = d.location || {};
            if (l.lat && l.lng) { this.lat = l.lat; this.lng = l.lng; }
          }).catch(() => {});
      },
      async loadDistricts(keep) {
        if (!keep) { this.districtId = ''; this.upazilaId = ''; this.unionId = ''; }
        this.districtList = []; this.upazilaList = []; this.unionList = [];
        if (!this.divisionId) return;
        const r = await fetch(`/location/districts/${this.divisionId}`, { headers: { 'Accept': 'application/json' } }).catch(() => null);
        if (r && r.ok) this.districtList = await r.json();
      },
      async loadUpazilas(keep) {
        if (!keep) { this.upazilaId = ''; this.unionId = ''; }
        this.upazilaList = []; this.unionList = [];
        if (!this.districtId) return;
        const r = await fetch(`/location/upazilas/${this.districtId}`, { headers: { 'Accept': 'application/json' } }).catch(() => null);
        if (r && r.ok) this.upazilaList = await r.json();
      },
      async loadUnions(keep) {
        if (!keep) this.unionId = '';
        this.unionList = [];
        if (!this.upazilaId) return;
        const r = await fetch(`/location/unions/${this.upazilaId}`, { headers: { 'Accept': 'application/json' } }).catch(() => null);
        if (r && r.ok) this.unionList = await r.json();
      },
      detect() {
        if (!navigator.geolocation) { this.message = 'এই ব্রাউজারে অবস্থান শনাক্ত করা যায় না — নিজে বেছে নিন।'; return; }
        this.busy = true; this.message = '';
        navigator.geolocation.getCurrentPosition(async (pos) => {
          this.lat = pos.coords.latitude.toFixed(6);
          this.lng = pos.coords.longitude.toFixed(6);
          const r = await fetch('<?php echo e(route('location.detect')); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
            body: JSON.stringify({ lat: this.lat, lng: this.lng, remember: false })
          }).catch(() => null);
          const data = r ? await r.json().catch(() => ({})) : {};
          this.busy = false;
          if (data.location) {
            this.divisionId = String(data.location.division_id || '');
            await this.loadDistricts(true);
            this.districtId = String(data.location.district_id || '');
            await this.loadUpazilas(true);
            this.upazilaId = String(data.location.upazila_id || '');
            await this.loadUnions(true);
            this.message = 'শনাক্ত হয়েছে: ' + (data.location.upazila || data.location.district || '') + ' — দরকার হলে বদলে নিন।';
          } else {
            this.message = data.message || 'কাছাকাছি এলাকা পাওয়া যায়নি — নিজে বেছে নিন।';
          }
        }, () => { this.busy = false; this.message = 'অনুমতি দেওয়া হয়নি — নিজে বেছে নিন।'; }, { timeout: 9000, maximumAge: 600000 });
      }
    }
  }
</script>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/components/location-cascade.blade.php ENDPATH**/ ?>