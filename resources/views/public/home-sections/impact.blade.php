{{-- সম্মিলিত প্রভাব — অ্যাডমিনের বাছাই করা live ও custom পরিসংখ্যান --}}
<section class="shell">
  <div class="bg-primary text-on-primary rounded-2xl p-6 sm:p-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="space-y-1">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 font-label text-label-sm text-on-primary/90"><span class="h-2 w-2 rounded-full bg-emerald-300"></span>{{ __t('লাইভ পরিসংখ্যান') }}</span>
        <h2 class="font-headline text-headline-md text-on-primary">{{ __t('আমাদের সম্মিলিত প্রভাব') }}</h2>
      </div>
      @if (setting('community.directory_visibility', 'public') !== 'hidden')
        <a href="{{ route('community.directory') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/30 px-4 py-2.5 font-label text-label-md hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
          <span class="material-symbols-outlined text-[20px]">diversity_3</span>{{ __t('আমাদের মানুষগুলো') }}<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
      @endif
    </div>
    @if (count($impactMetrics ?? []))
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($impactMetrics as $metric)
          <div class="min-h-28 bg-primary-container rounded-xl p-5 flex items-start gap-3">
            <span class="material-symbols-outlined text-on-primary-container/90 mt-1">{{ $metric['icon'] }}</span>
            <div class="space-y-1">
              <div class="font-display text-display-lg-mobile text-on-primary tabular-nums">{{ number_format($metric['value']) }}</div>
              <div class="font-body text-body-md text-on-primary-container">{{ $metric['label'] }}</div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <p class="rounded-xl bg-white/10 px-5 py-4 text-on-primary/85">{{ __t('পরিসংখ্যান শিগগিরই এখানে দেখানো হবে।') }}</p>
    @endif
  </div>
</section>
