@extends('layouts.public')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">{{ __t('সেফ হাব ডিরেক্টরি') }}</h1>
      <p class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ __t('Safe Hub Directory • যাচাইকৃত নিরাপদ হস্তান্তর কেন্দ্র') }}</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      @foreach ([
        ['verified_user', __t('যাচাইকৃত হাব'), $hubs->count()],
        ['accessible', __t('হুইলচেয়ার প্রবেশ'), $hubs->where('has_wheelchair_access', true)->count()],
        ['videocam', __t('সিসিটিভি কভারেজ'), $hubs->where('has_cctv_coverage', true)->count()],
        ['schedule', __t('আজ খোলা'), $hubs->where('is_active', true)->count()],
      ] as [$icon, $label, $value])
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary">{{ $icon }}</span>
          <div class="font-display text-headline-md text-on-surface tabular-nums">{{ $value }}</div>
          <div class="font-body text-body-sm text-on-surface-variant">{{ $label }}</div>
        </div>
      @endforeach
    </div>

    @if ($hubs->isEmpty())
      <x-empty-state icon="location_off" title="{{ __t('কোনো হাব যোগ হয়নি') }}" body="প্রশাসক শীঘ্রই সেফ হাব যোগ করবেন।" />
    @else
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach ($hubs as $hub)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between gap-2">
                <x-status-chip tone="success" icon="shield_person">{{ __t('যাচাইকৃত হাব') }}</x-status-chip>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ __t('স্কোর') }} {{ number_format($hub->safety_audit_score, 1) }}/{{ \App\Support\Locale::number('5') }}</span>
              </div>
              <h2 class="font-headline text-title-md text-on-surface">
                <a href="{{ route('hubs.show', $hub) }}" class="hover:text-primary">{{ place($hub) }}</a>
              </h2>
              <p class="font-body text-body-sm text-on-surface-variant">{{ content_t($hub->address_landmark_bn ?? '', __t('প্রধান সড়ক সংলগ্ন')) }}, {{ place($hub->district, __t('ঢাকা')) }}</p>
              <div class="flex flex-wrap gap-1.5 pt-1">
                @foreach ($hub->accessibilityTags() as $tag)
                  <span class="inline-flex items-center gap-1 bg-surface-container text-on-surface-variant rounded-full px-2.5 py-0.5 font-label text-label-sm">{{ $tag }}</span>
                @endforeach
              </div>
            </div>
            <div class="pt-3 border-t border-outline-variant flex flex-wrap items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant">
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-primary">schedule</span>{{ content_t($hub->operating_hours) }}</span>
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-primary">person</span>{{ content_t($hub->mediator?->name ?? '', __t('মধ্যস্থতাকারী নির্ধারিত হয়নি')) }}</span>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </div>
@endsection
