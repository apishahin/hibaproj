@extends('layouts.admin')

@section('content')
  <div class="space-y-4">
    @forelse ($applications as $application)
      <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div class="space-y-1">
            <h2 class="font-headline text-title-md text-on-surface">{{ $application->full_name }}</h2>
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ $application->roleLabel() }} • {{ $application->phone }} • {{ place($application->district, 'এলাকা নেই') }}
            </p>
          </div>
          <x-status-chip :tone="$application->status === 'approved' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'warning')">
            {{ __t(\App\Models\VolunteerApplication::STATUSES[$application->status]) }}
          </x-status-chip>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $application->motivation }}</p>
        @if ($application->status === 'pending')
          <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.applications.approve', $application) }}">
              @csrf
              <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ __t('অনুমোদন') }}
              </button>
            </form>
            <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="flex gap-2">
              @csrf
              <input name="review_note" maxlength="300" placeholder="{{ __t('কারণ (ঐচ্ছিক)') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm w-48">
              <button class="inline-flex items-center gap-1.5 bg-error text-on-error rounded-lg px-4 py-2 font-label text-label-md">{{ __t('প্রত্যাখ্যান') }}</button>
            </form>
          </div>
        @endif
      </article>
    @empty
      <x-empty-state icon="assignment_ind" title="{{ __t('কোনো আবেদন নেই') }}" />
    @endforelse
    <div>{{ $applications->links() }}</div>
  </div>
@endsection
