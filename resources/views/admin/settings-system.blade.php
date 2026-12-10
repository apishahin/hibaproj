@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">সিস্টেম হেলথ</h2>
      @foreach ($checks as [$label, $state, $note])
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
      <div><p class="text-on-surface-variant">এনভায়রনমেন্ট</p><p class="font-label text-on-surface">{{ app()->environment() }}</p></div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">রক্ষণাবেক্ষণ</h2>
      <div class="flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan cache:clear</span>
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan config:cache</span>
        <span class="inline-flex items-center gap-1.5 bg-surface-container rounded-lg px-4 py-2 font-label text-label-md">php artisan queue:work</span>
      </div>
    </section>
  </div>
@endsection
