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
          <template x-for="d in divisions" :key="d.id"><option :value="d.id" x-text="<?php echo e(app()->getLocale() === 'en'); ?> ? (d.name_en || d.name_bn) : d.name_bn"></option></template>
        </select>
        <select x-model="districtId" @change="loadUpazilas()" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
          <option value=""><?php echo e(__t('জেলা')); ?></option>
          <template x-for="d in districts" :key="d.id"><option :value="d.id" x-text="<?php echo e(app()->getLocale() === 'en'); ?> ? (d.name_en || d.name_bn) : d.name_bn"></option></template>
        </select>
        <select x-model="upazilaId" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
          <option value=""><?php echo e(__t('উপজেলা')); ?></option>
          <template x-for="u in upazilas" :key="u.id"><option :value="u.id" x-text="<?php echo e(app()->getLocale() === 'en'); ?> ? (u.name_en || u.name_bn) : u.name_bn"></option></template>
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
        init() {
          document.getElementById('hiba-loc-btn')?.addEventListener('click', (e) => { e.preventDefault(); this.open = true; this.boot(); });
          if (autoAsk) { setTimeout(() => { this.open = true; this.boot(); }, 1200); }
        },
        async boot() {
          if (this.divisions.length) return;
          const r = await fetch('<?php echo e(url('/location/divisions')); ?>').catch(() => null);
          // বিভাগের লিস্ট কোনো রুট না থাকলে লোকেশন-সেট থেকেই শুরু
          if (r && r.ok) this.divisions = await r.json();
        },
        async loadDistricts() {
          this.districts = []; this.upazilas = []; this.districtId = ''; this.upazilaId = '';
          const r = await fetch(`/location/districts/${this.divisionId}`);
          if (r.ok) this.districts = await r.json();
        },
        async loadUpazilas() {
          this.upazilas = []; this.upazilaId = '';
          const r = await fetch(`/location/upazilas/${this.districtId}`);
          if (r.ok) this.upazilas = await r.json();
        },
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
            // v25 — পাতা রিলোড না করেই নাম/দূরত্ব আপডেট
            this.applyLabel(data.location);
            window.HibaGeo?.paintLabels?.(data.location);
            this.open = false;
          }
          else { this.message = data.message || __t('এলাকা পাওয়া যায়নি।'); }
        },
        useGps() {
          if (!navigator.geolocation) { this.message = __t('এই ব্রাউজারে অবস্থান শনাক্ত করা যায় না।'); return; }
          this.busy = true;
          navigator.geolocation.getCurrentPosition(async (pos) => {
            const r = await fetch('<?php echo e(route('location.detect')); ?>', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
              body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude })
            });
            const data = await r.json().catch(() => ({}));
            this.busy = false;
            if (data.location) {
            // v25 — পাতা রিলোড না করেই নাম/দূরত্ব আপডেট
            this.applyLabel(data.location);
            window.HibaGeo?.paintLabels?.(data.location);
            this.open = false;
          }
            else { this.message = data.message || __t('কাছাকাছি এলাকা পাওয়া যায়নি — নিজে বেছে নিন।'); }
          }, () => { this.busy = false; this.message = __t('অনুমতি দেওয়া হয়নি — নিজে বেছে নিন।'); }, { timeout: 8000 });
        },
        applyLabel(loc) {
          document.querySelectorAll('[data-geo-label]').forEach(el => el.textContent = loc.district || loc.upazila || '');
        }
      }
    }
  </script>
</div>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/location-picker.blade.php ENDPATH**/ ?>