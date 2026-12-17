    {{-- ৬. প্রভাব কাউন্টার --}}
    <section class="shell">
      <div class="bg-primary text-on-primary rounded-xl p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h2 class="font-headline text-headline-md text-on-primary">{{ __t('আমাদের সম্মিলিত প্রভাব') }}</h2>
          <span class="bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">{{ __t('লাইভ') }}</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          @foreach ([
            [number_format($stats['handovers']), __t('উপহার হস্তান্তর')],
            [number_format($stats['members']), __t('সক্রিয় সদস্য')],
            [$stats['hubs'], __t('সেফ হাব')],
          ] as $stat)
            <div class="bg-primary-container rounded-xl p-5 space-y-1">
              <div class="font-display text-display-lg-mobile text-on-primary tabular-nums">{{ $stat[0] }}</div>
              <div class="font-body text-body-md text-on-primary-container">{{ $stat[1] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
