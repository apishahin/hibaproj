{{--
  ইমপ্যাক্ট লেআউট — "সম্প্রদায়ের সেফ হাব"।
  মার্কেটপ্লেসের হাব-কার্ডের মতো নয়: এখানে গল্প-ধাঁচে বড় কার্ড, ছবি-ব্লক ও মানুষ-কেন্দ্রিক লেখা।
--}}
<section class="w-full">
  <div class="shell space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-2">
      <div>
        <h2 class="font-headline text-title-md sm:text-headline-sm text-on-surface font-bold">{{ __t('সম্প্রদায়ের সেফ হাব') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('যেখানে প্রতিবেশীরা দেখা করেন — মধ্যস্থতাকারীর উপস্থিতিতে') }}</p>
      </div>
      <a href="{{ route('hubs.index') }}" class="font-label text-label-md text-primary inline-flex items-center gap-1">
        {{ __t('সব হাব') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
      </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @forelse (($hubs ?? collect())->take(3) as $hub)
        <a href="{{ route('hubs.show', $hub) }}"
           class="group relative overflow-hidden rounded-2xl border border-outline-variant/60 bg-gradient-to-br from-primary-container to-primary text-on-primary p-5 min-h-[11rem] flex flex-col justify-between shadow-sm hover:shadow-lg transition-shadow">
          <span class="material-symbols-outlined text-[34px] text-secondary-fixed">location_city</span>
          <div class="space-y-1">
            <p class="font-headline text-title-md font-bold leading-snug">{{ place($hub) }}</p>
            <p class="font-body text-body-sm text-primary-fixed-dim inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[15px]">pin_drop</span>
              {{ place($hub->district, '') }} · {{ $hub->operating_hours ?? 'সকাল–বিকাল' }}
            </p>
            <p class="font-label text-label-sm text-secondary-fixed inline-flex items-center gap-1 pt-1">
              {{ __t('হাবের বিস্তারিত') }} <span class="material-symbols-outlined text-[15px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
            </p>
          </div>
        </a>
      @empty
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো সক্রিয় সেফ হাব যোগ করা হয়নি।') }}</p>
      @endforelse
    </div>
  </div>
</section>
