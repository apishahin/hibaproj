@extends('layouts.admin')

@section('content')
  <div class="grid md:grid-cols-2 gap-4">
    @foreach ($partners as $partner)
      <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-2">
        <div class="flex items-center justify-between gap-2">
          <h2 class="font-headline text-title-md text-on-surface">{{ $partner->name }}</h2>
          <x-status-chip :tone="$partner->is_verified ? 'success' : 'warning'">{{ $partner->is_verified ? 'যাচাইকৃত' : 'অযাচাইকৃত' }}</x-status-chip>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $partner->description }}</p>
        <p class="font-body text-body-sm text-on-surface-variant">
          ধরন: {{ $partner->type }} • জেলা: {{ implode(', ', $partner->districts ?? []) }}
        </p>
      </article>
    @endforeach
  </div>
  <div class="pt-4">{{ $partners->links() }}</div>
@endsection
