@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
    @if ($threads->isEmpty())
      <x-empty-state icon="forum" title="{{ __t('কোনো চ্যাট নেই') }}" body="হস্তান্তর শুরু হলে সমন্বয়ের চ্যাট এখানে দেখা যাবে।" />
    @else
      @foreach ($threads as $thread)
        <a href="{{ route('handovers.show', $thread) }}" class="flex items-center gap-4 bg-surface-container-lowest border border-outline-variant rounded-xl p-4 hover:bg-surface-container transition-colors">
          <div class="w-11 h-11 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined">handshake</span>
          </div>
          <div class="min-w-0 flex-1">
            <p class="font-label text-label-lg text-on-surface truncate">{{ content_t($thread->listing->title ?? $thread->wish->title ?? 'হস্তান্তর') }}</p>
            <p class="font-body text-body-sm text-on-surface-variant truncate">{{ $thread->messages->first()->body ?? 'কোনো বার্তা নেই' }}</p>
          </div>
          <span class="font-body text-body-sm text-on-surface-variant tabular-nums shrink-0">{{ $thread->updated_at->diffForHumans(null, true) }}</span>
        </a>
      @endforeach
      <div>{{ $threads->links() }}</div>
    @endif
  </div>
@endsection
