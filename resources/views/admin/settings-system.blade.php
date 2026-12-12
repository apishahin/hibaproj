@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      @foreach ($groups as $key => $g)
        <a href="{{ url('/admin/settings/' . $key) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  {{ $key === ($group ?? '') ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container' }}">
          <span class="material-symbols-outlined text-[18px]">{{ $g['icon'] }}</span> {{ __t($g['label']) }}
        </a>
      @endforeach
      <span class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border bg-primary text-on-primary border-primary">
        <span class="material-symbols-outlined text-[18px]">health_and_safety</span> {{ __t('সিস্টেম হেলথ') }}
      </span>
    </div>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('সিস্টেম হেলথ') }}</h2>
      @foreach ($checks as $check)
        @php([$label, $state, $note] = $check)
        <div class="flex flex-wrap items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0 font-body text-body-sm">
          <span class="text-on-surface font-label">{{ $label }}</span>
          <span class="text-on-surface-variant">{{ $note }}</span>
          <x-status-chip :tone="$state === 'সবুজ' ? 'success' : 'warning'" :icon="$state === 'সবুজ' ? 'check_circle' : 'warning'">{{ $state }}</x-status-chip>
        </div>
      @endforeach
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 grid sm:grid-cols-3 gap-4 font-body text-body-sm">
      <div><p class="text-on-surface-variant">Laravel</p><p class="font-label text-on-surface tabular-nums">{{ app()->version() }}</p></div>
      <div><p class="text-on-surface-variant">PHP</p><p class="font-label text-on-surface tabular-nums">{{ PHP_VERSION }}</p></div>
      <div><p class="text-on-surface-variant">{{ __t('এনভায়রনমেন্ট') }}</p><p class="font-label text-on-surface">{{ app()->environment() }}</p></div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('রক্ষণাবেক্ষণ') }}</h2>
      <div class="flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan cache:clear</span>
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan config:cache</span>
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan queue:work</span>
      </div>
    </section>
  </div>
@endsection
