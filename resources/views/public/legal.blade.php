@extends('layouts.public')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">{{ $heading }}</h1>
      <p class="font-body text-body-md text-on-surface-variant">{{ $lede }}</p>
    </div>

    @if ($page === 'partners')
      <div class="grid sm:grid-cols-2 gap-4">
        @forelse ($partners as $partner)
          <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-2">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-title-md text-on-surface">{{ $partner->name }}</h2>
              @if ($partner->is_verified)<x-status-chip tone="success" icon="verified">{{ __t('যাচাইকৃত') }}</x-status-chip>@endif
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">{{ content_t($partner->description) }}</p>
          </div>
        @empty
          <x-empty-state icon="handshake" title="{{ __t('কোনো সহযোগী সংস্থা নেই') }}" />
        @endforelse
      </div>
    @else
      <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 space-y-4 font-body text-body-md text-on-surface-variant">
        @foreach ($sections as $section)
          <section class="space-y-2">
            <h2 class="font-headline text-title-md text-on-surface">{{ $section['title'] }}</h2>
            <p>{{ $section['body'] }}</p>
          </section>
        @endforeach
      </article>
    @endif
  </div>
@endsection
