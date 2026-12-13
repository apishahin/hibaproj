{{--
  v17 — লোকেশন অ্যাক্সেস (সব পেজে, সাইটে ঢুকলেই একবারই জিজ্ঞেস):
  · কোনো পপআপ মোডাল নেই — শুধু পাতার উপরে সরু একটি বার
  · ব্রাউজারকে জিজ্ঞেস করার আগে সেশন/আইপি থেকে চেষ্টা করে (তাই বারবার প্রম্পট আসে না)
  · ইউজার "অনুমতি" দিলে lat/lng সেশনে ও প্রোফাইলে সেভ হয় → সব জায়গায় দূরত্ব/এলাকা অটো
  · ইউজার চাইলে "এলাকা বদলান" দিয়ে নিজে বেছে নিতে পারে
--}}
@php
  $askGeo = setting_bool('auth.distance_prompt', true) && setting_bool('geo.distance_enabled', true) && empty(session('geo_latlng'));
@endphp

<div x-data="hibaGeoBar({ ask: {{ $askGeo ? 'true' : 'false' }}, hasLocation: {{ session('geo.upazila_id') ? 'true' : 'false' }} })"
     x-init="init()" x-cloak>
  {{-- সরু বার: শুধু অনুমতি চাওয়ার জন্য, একবারই --}}
  <div x-show="open" x-transition.opacity
       class="border-b border-primary/20 bg-primary-fixed/60">
    <div class="shell py-2 flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-3">
      <p class="font-body text-[13px] sm:text-body-sm text-on-surface flex-1 min-w-0 leading-snug">
        <span class="material-symbols-outlined text-primary text-[16px] align-middle mr-0.5">near_me</span>
        {{ __t('কাছের উপহারের দূরত্ব দেখতে অনুমতি দিন') }} <span class="text-on-surface-variant">{{ __t('ঠিকানা শেয়ার হয় না, শুধু দূরত্ব (কিমি)।') }}</span>
      </p>
      <div class="flex items-center gap-1.5 shrink-0">
        <button type="button" @click="allow()" :disabled="busy"
                class="inline-flex items-center gap-1.5 rounded-lg bg-primary text-on-primary px-3 py-1.5 font-label text-[13px] hover:bg-primary-hover disabled:opacity-60">
          <span class="material-symbols-outlined text-[15px]" x-text="busy ? 'progress_activity' : 'my_location'">my_location</span>
          <span x-text="busy ? __t('খুঁজছি…') : __t('অনুমতি দিন')">{{ __t('অনুমতি দিন') }}</span>
        </button>
        <button type="button" @click="dismiss()"
                class="rounded-lg px-2 py-1.5 font-label text-[13px] text-on-surface-variant hover:bg-surface-container">{{ __t('পরে') }}</button>
      </div>
    </div>
  </div>

  {{-- সেট হয়ে গেলে: ছোট চিপ, চাইলে এলাকা বদলানো যায় --}}
  <div x-show="!open && hasLoc" x-transition.opacity
       class="border-b border-outline-variant/60 bg-surface-container-low/70">
    <div class="shell py-1.5 flex items-center gap-2">
      <span class="material-symbols-outlined text-primary text-[16px]">near_me</span>
      <p class="font-body text-[12px] text-on-surface-variant flex-1 min-w-0 truncate">
        {{ __t('আপনার এলাকা') }} <span class="font-label text-on-surface" data-geo-label>{{ \App\Support\Locale::text(session('geo.upazila') ?? session('geo.district')) }}</span>
        {{ __t('· দূরত্ব চালু') }}
      </p>
      <button type="button" @click="allow()" class="font-label text-[12px] text-primary hover:underline">{{ __t('আবার শনাক্ত') }}</button>
      <a href="{{ route('listings.explore') }}" class="font-label text-[12px] text-on-surface-variant hover:underline">{{ __t('এলাকা বদলান') }}</a>
    </div>
  </div>
</div>

@once
<script>
  function hibaGeoBar(config) {
    return {
      open: false, busy: false, hasLoc: !!config.hasLocation,
      init() {
        // v25.3 — আগের বারে শনাক্ত করা এলাকা (নাম সহ) থাকলে সঙ্গে সঙ্গে দেখাই
        const saved = window.HibaGeo?.current?.();
        if (saved && (saved.upazila || saved.district)) {
          window.HibaGeo?.paintLabels?.(saved);
          this.hasLoc = true;
        }
        // v25 — আগেই কোঅর্ডিনেট থাকলে সঙ্গে সঙ্গে চিপ দেখাই (কোনো নেটওয়ার্ক অপেক্ষা নেই)
        const cached = window.HibaGeo?.coords?.();
        if (cached && cached.lat !== null) {
          this.hasLoc = true;
          window.HibaGeo.paintDistances();
          return;
        }
        if (sessionStorage.getItem('hiba_latlng') || localStorage.getItem('hiba_latlng')) { this.hasLoc = true; return; }
        // সেশন/আইপি থেকে অবস্থান এলে সেটাই ব্যবহার করি — কোনো প্রম্পট ছাড়াই
        fetch('{{ url('/location/current') }}', { headers: { 'Accept': 'application/json' } })
          .then(r => r.ok ? r.json() : {})
          .then(d => {
            const l = d.location || {};
            if (l.lat && l.lng) {
              localStorage.setItem('hiba_latlng', JSON.stringify({ lat: l.lat, lng: l.lng }));
              sessionStorage.setItem('hiba_latlng', JSON.stringify({ lat: l.lat, lng: l.lng }));
              this.hasLoc = true;
              return;
            }
            // একবার "পরে" বললে ৭ দিন আর জিজ্ঞেস করি না
            const snoozed = Number(localStorage.getItem('hiba_geo_snooze') || 0);
            if (config.ask && Date.now() > snoozed) { this.open = true; }
          }).catch(() => { if (config.ask) this.open = true; });
      },
      allow() {
        if (!navigator.geolocation) { this.open = false; return; }
        this.busy = true;
        // v25.3 — আগের এলাকা থাকলে লেবেল আগেই বসাই (ফাঁকা “আপনার এলাকা” দেখা যাবে না)
        const savedLoc = window.HibaGeo?.current?.();
        if (savedLoc) { window.HibaGeo?.paintLabels?.(savedLoc); }
        // v25 — আগে থেকে সংরক্ষিত কোঅর্ডিনেট থাকলে GPS-এর অপেক্ষা ছাড়াই সঙ্গে সঙ্গে দেখাই
        const cached = window.HibaGeo?.coords?.();
        if (cached && cached.lat !== null) {
          window.HibaGeo.paintDistances();
          this.hasLoc = true;
          this.open = false;
        }
        navigator.geolocation.getCurrentPosition(async (pos) => {
          const lat = pos.coords.latitude.toFixed(6), lng = pos.coords.longitude.toFixed(6);
          // ব্রাউজারেই সংরক্ষণ + দূরত্বের ব্যাজ当即 আপডেট (আর পাতা রিলোড নয়)
          window.HibaGeo?.save?.(lat, lng);
          this.busy = false;
          this.open = false;
          this.hasLoc = true;
          try {
            const res = await fetch('{{ route('location.detect') }}', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
              body: JSON.stringify({ lat, lng, remember: true })
            });
            const data = await res.json().catch(() => ({}));
            if (data.location) {
              window.HibaGeo?.paintLabels?.(data.location);
            }
          } catch (e) { /* নেটওয়ার্ক সমস্যা — লোকাল কোঅর্ডিনেট তবু কাজ করবে */ }
        }, async () => {
          // v25.3 — GPS না পেলে সার্ভারের (সেশন/IP) এলাকা দিয়েই চালাই, বার লুকিয়ে ফেলি না
          this.busy = false;
          this.open = false;
          localStorage.setItem('hiba_geo_snooze', String(Date.now() + 7 * 864e5));
          const d = await fetch('{{ url('/location/current') }}', { headers: { Accept: 'application/json' } })
            .then(r => r.ok ? r.json() : {}).catch(() => ({}));
          if (d?.location?.upazila) {
            window.HibaGeo?.setLocation?.(d.location);
            window.HibaGeo?.paintLabels?.(d.location);
            this.hasLoc = true;
          }
        }, { timeout: 6000, maximumAge: 600000, enableHighAccuracy: false });
      },
      dismiss() {
        this.open = false;
        localStorage.setItem('hiba_geo_snooze', String(Date.now() + 7 * 864e5));
      }
    }
  }
</script>
@endonce
