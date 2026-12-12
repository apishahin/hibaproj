
<?php
  $askGeo = setting_bool('auth.distance_prompt', true) && setting_bool('geo.distance_enabled', true) && empty(session('geo_latlng'));
?>

<div x-data="hibaGeoBar({ ask: <?php echo e($askGeo ? 'true' : 'false'); ?>, hasLocation: <?php echo e(session('geo.upazila_id') ? 'true' : 'false'); ?> })"
     x-init="init()" x-cloak>
  
  <div x-show="open" x-transition.opacity
       class="border-b border-primary/20 bg-primary-fixed/60">
    <div class="shell py-2 flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-3">
      <p class="font-body text-[13px] sm:text-body-sm text-on-surface flex-1 min-w-0 leading-snug">
        <span class="material-symbols-outlined text-primary text-[16px] align-middle mr-0.5">near_me</span>
        <?php echo e(__t('কাছের উপহারের দূরত্ব দেখতে অনুমতি দিন')); ?> <span class="text-on-surface-variant"><?php echo e(__t('ঠিকানা শেয়ার হয় না, শুধু দূরত্ব (কিমি)।')); ?></span>
      </p>
      <div class="flex items-center gap-1.5 shrink-0">
        <button type="button" @click="allow()" :disabled="busy"
                class="inline-flex items-center gap-1.5 rounded-lg bg-primary text-on-primary px-3 py-1.5 font-label text-[13px] hover:bg-primary-hover disabled:opacity-60">
          <span class="material-symbols-outlined text-[15px]" x-text="busy ? 'progress_activity' : 'my_location'">my_location</span>
          <span x-text="busy ? __t('খুঁজছি…') : __t('অনুমতি দিন')"><?php echo e(__t('অনুমতি দিন')); ?></span>
        </button>
        <button type="button" @click="dismiss()"
                class="rounded-lg px-2 py-1.5 font-label text-[13px] text-on-surface-variant hover:bg-surface-container"><?php echo e(__t('পরে')); ?></button>
      </div>
    </div>
  </div>

  
  <div x-show="!open && hasLoc" x-transition.opacity
       class="border-b border-outline-variant/60 bg-surface-container-low/70">
    <div class="shell py-1.5 flex items-center gap-2">
      <span class="material-symbols-outlined text-primary text-[16px]">near_me</span>
      <p class="font-body text-[12px] text-on-surface-variant flex-1 min-w-0 truncate">
        <?php echo e(__t('আপনার এলাকা')); ?> <span class="font-label text-on-surface" data-geo-label><?php echo e(\App\Support\Locale::text(session('geo.upazila') ?? session('geo.district'))); ?></span>
        <?php echo e(__t('· দূরত্ব চালু')); ?>

      </p>
      <button type="button" @click="allow()" class="font-label text-[12px] text-primary hover:underline"><?php echo e(__t('আবার শনাক্ত')); ?></button>
      <a href="<?php echo e(route('listings.explore')); ?>" class="font-label text-[12px] text-on-surface-variant hover:underline"><?php echo e(__t('এলাকা বদলান')); ?></a>
    </div>
  </div>
</div>

<?php if (! $__env->hasRenderedOnce('59bdfb3a-2ec7-4504-a403-b36bba87f8d5')): $__env->markAsRenderedOnce('59bdfb3a-2ec7-4504-a403-b36bba87f8d5'); ?>
<script>
  function hibaGeoBar(config) {
    return {
      open: false, busy: false, hasLoc: !!config.hasLocation,
      init() {
        // আগেই কোঅর্ডিনেট থাকলে আর কিছু লাগে না
        if (sessionStorage.getItem('hiba_latlng')) { this.hasLoc = true; return; }
        // সেশন/আইপি থেকে অবস্থান এলে সেটাই ব্যবহার করি — কোনো প্রম্পট ছাড়াই
        fetch('<?php echo e(url('/location/current')); ?>', { headers: { 'Accept': 'application/json' } })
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
        navigator.geolocation.getCurrentPosition(async (pos) => {
          const lat = pos.coords.latitude.toFixed(6), lng = pos.coords.longitude.toFixed(6);
          sessionStorage.setItem('hiba_latlng', JSON.stringify({ lat, lng }));
          localStorage.setItem('hiba_latlng', JSON.stringify({ lat, lng }));
          await fetch('<?php echo e(route('location.detect')); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
            body: JSON.stringify({ lat, lng, remember: true })
          }).catch(() => null);
          this.busy = false;
          this.open = false;
          this.hasLoc = true;
          window.location.reload();
        }, () => {
          this.busy = false;
          this.open = false;
          localStorage.setItem('hiba_geo_snooze', String(Date.now() + 7 * 864e5));
        }, { timeout: 9000, maximumAge: 600000 });
      },
      dismiss() {
        this.open = false;
        localStorage.setItem('hiba_geo_snooze', String(Date.now() + 7 * 864e5));
      }
    }
  }
</script>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/geo-access.blade.php ENDPATH**/ ?>