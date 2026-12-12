{{-- মার্কেটপ্লেস/ইমপ্যাক্ট লেআউটের বড় আবেদন-ব্যানার --}}
<div class="shell">
<section class="relative overflow-hidden rounded-2xl border border-outline-variant bg-gradient-to-br from-primary to-primary-container text-on-primary">
  <div class="absolute inset-0 opacity-[.12]"
       style="background-image:radial-gradient(circle at 20% 20%, #fff 0 2px, transparent 2px); background-size: 28px 28px;"></div>
  <div class="relative px-6 py-12 lg:px-14 lg:py-16 max-w-3xl space-y-5">
    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 font-label text-label-md">
      <span class="material-symbols-outlined text-[16px]">volunteer_activism</span>
      {{ \App\Support\Locale::text(settings('home.impact_badge'), 'প্রতিবেশী সহযোগিতা, মর্যাদার সাথে') }}
    </span>
    <h1 class="font-display text-display-lg leading-tight">{{ \App\Support\Locale::text(settings('home.impact_title'), 'যা প্রয়োজন, তা কাছেই আছে — কারো অবহেলায় নয়') }}</h1>
    <p class="font-body text-body-lg text-on-primary/90">{{ \App\Support\Locale::text(settings('home.impact_body'), 'প্রতিবেশীর হাতে তুলে দিন মর্যাদার সাথে। কোনো টাকা লাগে না, শুধু একটি ছোট সিদ্ধান্ত।') }}</p>
    <div class="flex flex-wrap gap-3 pt-1">
      <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-surface-container-lowest text-primary px-5 py-3 font-label text-label-lg hover:bg-white">
        <span class="material-symbols-outlined">add_circle</span> {{ __t('উপহার দিন') }}
      </a>
      <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/40 px-5 py-3 font-label text-label-lg hover:bg-white/10">
        <span class="material-symbols-outlined">explore</span> {{ __t('উপহার খুঁজুন') }}
      </a>
    </div>
  </div>
</section>
</div>
