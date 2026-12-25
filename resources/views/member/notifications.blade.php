@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
    <form method="POST" action="{{ route('notifications.read-all') }}" class="flex justify-end">
      @csrf
      <button class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">done_all</span> {{ __t('সব পঠিত হিসেবে চিহ্নিত করুন') }}
      </button>
    </form>

    @if ($notifications->isEmpty())
      <x-empty-state icon="notifications" title="{{ __t('কোনো নোটিফিকেশন নেই') }}" body="হস্তান্তর অনুমোদন, বার্তা বা চাওয়া মিলে গেলে এখানে জানানো হবে।" />
    @else
      <div class="space-y-2">
        @foreach ($notifications as $notification)
          @php $data = $notification->data; @endphp
          <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex gap-3 {{ $notification->read_at ? '' : 'border-l-4 border-l-primary' }}">
            <span class="material-symbols-outlined text-primary">{{ $data['icon'] ?? 'notifications' }}</span>
            <div class="space-y-1 flex-1 min-w-0">
              @if ($notification->safe_url)
                <a href="{{ route('notifications.open', $notification->id) }}" class="block rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
                  <span class="block font-label text-label-lg text-on-surface">{{ content_t($data['title'] ?? '', __t('নোটিফিকেশন')) }}</span>
                  <span class="block font-body text-body-sm text-on-surface-variant">{{ content_t($data['body'] ?? '') }}</span>
                  <span class="mt-1 inline-flex items-center gap-1 font-label text-label-sm text-primary">{{ __t('বিস্তারিত দেখুন') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span></span>
                </a>
              @else
                <p class="font-label text-label-lg text-on-surface">{{ content_t($data['title'] ?? '', __t('নোটিফিকেশন')) }}</p>
                <p class="font-body text-body-sm text-on-surface-variant">{{ content_t($data['body'] ?? '') }}</p>
              @endif
              <span class="block font-body text-body-sm text-on-surface-variant tabular-nums">{{ $notification->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
            </div>
            @unless ($notification->read_at)
              <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0 self-center">
                @csrf
                <button type="submit" class="rounded-lg border border-outline-variant px-2.5 py-1.5 font-label text-label-sm text-on-surface-variant hover:bg-surface-container">{{ __t('পঠিত') }}</button>
              </form>
            @endunless
          </div>
        @endforeach
      </div>
      <div>{{ $notifications->links() }}</div>
    @endif
  </div>
@endsection
