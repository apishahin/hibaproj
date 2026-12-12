@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-outline-variant">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('মধ্যস্থতাকারী') }}</h2>
      </div>
      <div class="overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr><th class="px-4 py-3">{{ __t('নাম') }}</th><th class="px-4 py-3">{{ __t('হস্তান্তর') }}</th><th class="px-4 py-3">{{ __t('ট্রাস্ট') }}</th><th class="px-4 py-3">{{ __t('অবস্থা') }}</th></tr>
        </thead>
        <tbody>
          @foreach ($mediators as $mediator)
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3 font-label text-on-surface">{{ content_t($mediator->name) }}</td>
              <td class="px-4 py-3 tabular-nums">{{ $mediator->mediated_handovers_count }}</td>
              <td class="px-4 py-3">{{ $mediator->trustLabel() }}</td>
              <td class="px-4 py-3"><x-status-chip :tone="$mediator->is_verified ? 'success' : 'warning'">{{ $mediator->is_verified ? 'যাচাইকৃত' : 'অযাচাইকৃত' }}</x-status-chip></td>
            </tr>
          @endforeach
        </tbody>
      </table>
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('হাব অনুযায়ী অ্যাসাইনমেন্ট') }}</h2>
      @foreach ($hubs as $hub)
        <div class="flex flex-wrap items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0 font-body text-body-sm">
          <span class="text-on-surface">{{ place($hub) }}</span>
          <span class="text-on-surface-variant">{{ $hub->mediator->name ?? 'মধ্যস্থতাকারী নির্ধারিত হয়নি' }}</span>
        </div>
      @endforeach
    </section>
  </div>
@endsection
