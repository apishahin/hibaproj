    {{-- ৪. সেফ হাব --}}
    <section class="shell space-y-4">
      <x-section-heading title="{{ __t('সেফ হাব') }}" subtitle="নিরাপদ ও যাচাইকৃত হস্তান্তর কেন্দ্র (Safe Hubs)"
                        :link="route('hubs.index')" link-label="{{ __t('সব হাব দেখুন') }}" />
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
        @forelse ($nearbyHubs as $i => $hub)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col justify-between gap-4 h-full">
            <div class="space-y-2">
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-sm">
                  <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shield_person</span>
                  <span>{{ __t('যাচাইকৃত হাব') }}</span>
                </span>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ number_format(1.2 + $i * 2.6, 1) }} {{ __t('km দূরে') }}</span>
              </div>
              <h3 class="font-headline text-title-md text-on-surface">
                <a href="{{ route('hubs.show', $hub) }}" class="hover:text-primary">{{ place($hub) }}</a>
              </h3>
              <p class="font-body text-body-sm text-on-surface-variant">
                {{ $hub->address_landmark_bn ?? 'প্রধান সড়ক সংলগ্ন' }}, {{ place($hub->district, 'ঢাকা') }} {{ __t('• স্বেচ্ছাসেবী মধ্যস্থতাকারী (Mediator) উপস্থিত') }}
              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-outline-variant font-body text-body-sm text-on-surface-variant tabular-nums">
              <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-primary">schedule</span>
                <span>{{ $hub->operating_hours ?? 'সকাল ৯টা – বিকাল ৫টা' }}</span>
              </span>
              <span class="inline-flex items-center gap-1 text-primary font-medium">
                <span class="material-symbols-outlined">check_circle</span>
                <span>{{ __t('খোলা আছে') }}</span>
              </span>
            </div>
          </article>
        @empty
          <x-empty-state icon="location_off" title="{{ __t('কোনো হাব এখনো যোগ হয়নি') }}" body="প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।" />
        @endforelse
      </div>
    </section>
