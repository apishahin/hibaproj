{{--
  নাগরিক হিরো — hibav2 (github.com/apishahin/hibav2) রিপোর páginas/home/index.blade.php থেকে
  আনা ডিজাইন: লাইভ-ডট ribbon, asymmetric 7/5 গ্রিড, বাঁয়ে লেখা + ডানে "লাইভ উপহার প্রবাহ" কার্ড।
  রেসপন্সিভ নিয়ম: মোবাইলে এক কলাম, md-তে দুই কলাম, lg-তে ৭/৫ — আর কোনো ফিক্সড px প্রস্থ নেই।
--}}
@php
  $m = $civicMetrics ?? ['gifts' => 0, 'handovers' => 0, 'members' => 0, 'hubs' => 0];
  $note = $civicNewestStory ?? null;
  $photo = $civicPhoto ?? null;
  $primary = \App\Models\Listing::approved()->count();
@endphp

<section class="relative w-full overflow-hidden bg-gradient-to-b from-surface-container-low via-surface to-surface">
  {{-- নরম আলেয়ার দাগ — পুরো সেকশন কেটে বাইরে যায় না --}}
  <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-primary-fixed/30 blur-3xl"></div>
  <div class="pointer-events-none absolute top-16 -right-24 w-80 h-80 rounded-full bg-secondary-fixed/25 blur-3xl"></div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">

    {{-- লাইভ স্ট্যাটাস ribbon --}}
    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
      <span class="inline-flex items-center gap-2 rounded-full bg-surface-container-lowest px-3 py-1.5 shadow-sm">
        <span class="w-2.5 h-2.5 rounded-full bg-primary animate-pulse"></span>
        <span class="font-label text-label-sm font-semibold uppercase tracking-wide text-primary">নাগরিক পারস্পরিক সহায়তা নেটওয়ার্ক</span>
        <span class="hidden sm:inline text-outline-variant">•</span>
        <span class="hidden sm:inline font-body text-body-sm text-on-surface-variant">Civic mutual aid</span>
      </span>
      <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-high/80 px-3 py-1.5 shadow-sm">
        <span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
        <span class="font-label text-label-md text-on-surface font-semibold">সক্রিয় হাব</span>
        <span class="font-label text-label-sm text-on-surface-variant bg-surface-container-lowest px-2 py-0.5 rounded-full">
          {{ \App\Support\Locale::number($primary) }} উপহার প্রস্তুত
        </span>
      </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">

      {{-- লেখা --}}
      <div class="lg:col-span-7 space-y-5 min-w-0">
        <div class="space-y-2">
          <span class="font-label text-label-sm uppercase tracking-wider text-primary font-bold">যা পারেন দিন, যা দরকার তা মর্যাদায় নিন</span>
          <h1 class="font-headline text-[clamp(1.75rem,6vw,3rem)] leading-tight text-on-surface font-bold tracking-tight">
            যা প্রয়োজন, তা কাছেই আছে
          </h1>
          <p class="font-title text-title-md sm:text-headline-sm text-primary-container font-medium">
            সম্মান ও ভালোবাসায় মুক্ত উপহারের নাগরিক মেলবন্ধন
          </p>
          <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant max-w-xl leading-relaxed">
            টাকা নেই, ফি নেই, লজ্জা নেই — শুধু প্রতিবেশীর হাত থেকে প্রতিবেশীর হাতে।
            যাচাইকৃত সেফ হাবে ৬-সংখ্যার PIN-এ সম্পন্ন হয় প্রতিটি হস্তান্তর।
          </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3">
          <a href="{{ route('listings.create') }}"
             class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-container text-on-primary px-6 py-3 font-label text-label-lg shadow-md hover:bg-primary hover:shadow-lg transition-all">
            <span class="material-symbols-outlined text-[22px]">volunteer_activism</span> উপহার দিন
          </a>
          <a href="{{ route('listings.explore') }}"
             class="inline-flex items-center justify-center gap-2 rounded-xl bg-surface-container-lowest text-on-surface px-6 py-3 font-label text-label-lg shadow-sm hover:bg-surface-container-high transition-all">
            <span class="material-symbols-outlined text-[20px] text-primary">search</span> উপহার দেখুন
          </a>
        </div>

        {{-- বিশ্বাস-ব্যাজ --}}
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-on-surface-variant pt-1">
          <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[20px]">verified_user</span><span class="font-label text-label-sm font-semibold">৬-সংখ্যার হস্তান্তর PIN</span></span>
          <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-secondary text-[20px]">handshake</span><span class="font-label text-label-sm font-semibold">সমান মর্যাদার নিশ্চয়তা</span></span>
          <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[20px]">money_off</span><span class="font-label text-label-sm font-semibold">শতভাগ বিনামূল্যে</span></span>
        </div>
      </div>

      {{-- লাইভ উপহার প্রবাহ কার্ড --}}
      <div class="lg:col-span-5 min-w-0">
        <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden">
          <div class="flex items-center justify-between gap-2 bg-surface-container-low px-4 py-3">
            <div class="flex items-center gap-2 min-w-0">
              <span class="w-3 h-3 rounded-full bg-primary shrink-0"></span>
              <span class="font-label text-label-md text-on-surface font-bold uppercase tracking-wide truncate">লাইভ উপহার প্রবাহ</span>
            </div>
            <span class="font-body text-bilingual-hint text-on-surface-variant font-medium shrink-0">{{ session('geo.district') ?? 'ঢাকা' }}</span>
          </div>

          <div class="p-4 space-y-3">
            <div class="relative rounded-xl overflow-hidden aspect-[16/10] bg-surface-container">
              @if ($photo)
                <img src="{{ $photo }}" alt="সদ্য হস্তান্তরিত উপহার" loading="eager" class="w-full h-full object-cover">
              @else
                <div class="w-full h-full flex items-center justify-center">
                  <span class="material-symbols-outlined text-[56px] text-outline">volunteer_activism</span>
                </div>
              @endif
              <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-primary-container text-on-primary px-2 py-1 font-label text-label-sm font-bold shadow-md">
                <span class="material-symbols-outlined text-[14px]">check_circle</span> হস্তান্তর সম্পন্ন
              </span>
            </div>

            <div class="grid grid-cols-2 gap-2">
              <div class="rounded-xl bg-surface-container-low px-3 py-2">
                <p class="font-display text-title-md text-primary leading-none">{{ \App\Support\Locale::number($m['handovers'] ?? 0) }}</p>
                <p class="font-body text-bilingual-hint text-on-surface-variant">সম্পন্ন হস্তান্তর</p>
              </div>
              <div class="rounded-xl bg-surface-container-low px-3 py-2">
                <p class="font-display text-title-md text-secondary leading-none">{{ \App\Support\Locale::number($m['hubs'] ?? 0) }}</p>
                <p class="font-body text-bilingual-hint text-on-surface-variant">সক্রিয় সেফ হাব</p>
              </div>
            </div>

            @if ($note)
              <div class="bg-surface-container-low p-3 rounded-xl flex items-start gap-3">
                <div class="w-9 h-9 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center shrink-0 font-label text-label-lg font-bold">
                  {{ mb_substr($note->author?->name ?? 'হ', 0, 1) }}
                </div>
                <div class="min-w-0">
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="font-label text-label-md font-bold text-on-surface truncate">{{ $note->author?->name ?? 'একজন প্রতিবেশী' }}</span>
                    <span class="font-body text-bilingual-hint text-on-surface-variant">• {{ $note->created_at?->diffForHumans() }}</span>
                  </div>
                  <p class="font-body text-body-sm text-on-surface-variant italic line-clamp-3">“{{ \Illuminate\Support\Str::limit($note->body ?? '', 140) }}”</p>
                  <a href="{{ route('stories.index') }}" class="mt-1 inline-block font-label text-label-sm text-primary font-medium hover:underline">সব গল্প দেখুন</a>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
