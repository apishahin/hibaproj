@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ __t('বার্তা') }}</h1>
      <a href="{{ route('notifications.index') }}"
         class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px]">notifications</span> {{ __t('খবর দেখুন') }}
      </a>
    </div>

    @if ($handovers->isEmpty())
      <x-empty-state icon="forum" title="{{ __t('এখনো কোনো বার্তা নেই') }}"
                     body="কোনো উপহারের হস্তান্তর শুরু হলে দাতা ও গ্রহীতা এখানেই কথা বলতে পারবেন — ফোন নম্বর দিতে হবে না।" />
      <a href="{{ route('listings.explore') }}"
         class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">explore</span> {{ __t('উপহার খুঁজুন') }}
      </a>
    @else
      <ul class="divide-y divide-outline-variant rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden">
        @foreach ($handovers as $h)
          @php
            $partner = $h->donor_id === auth()->id() ? $h->recipient : $h->donor;
            $last = $h->lastMessage;
            $unread = (int) ($h->unread_messages_count ?? 0);
            $preview = $last
                ? (filled($last->body) ? \Illuminate\Support\Str::limit($last->body, 70) : __t(__t('📷 ছবি পাঠিয়েছেন')))
                : __t(__t('এখনো কোনো বার্তা হয়নি — শুভেচ্ছা জানিয়ে শুরু করুন'));
          @endphp
          <li>
            <a href="{{ route('handovers.show', $h) }}"
               class="flex items-start gap-3 px-4 py-3.5 hover:bg-surface-container transition-colors">
              <x-avatar :user="$partner" size="12" />
              <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-2">
                  <p class="font-label text-label-lg text-on-surface truncate">
                    {{ content_t($partner->name, 'সদস্য') }}
                    <span class="font-body text-[12px] text-on-surface-variant">· {{ content_t($h->listing->title ?? $h->wish->title ?? 'উপহার') }}</span>
                  </p>
                  <span class="font-body text-[11px] text-on-surface-variant shrink-0">
                    {{ $last?->created_at?->locale(app()->getLocale())->diffForHumans(short: true) }}
                  </span>
                </div>
                <p class="font-body text-body-sm {{ $unread ? 'text-on-surface font-medium' : 'text-on-surface-variant' }} truncate pt-0.5">
                  {{ $preview }}
                </p>
                <div class="flex items-center gap-1.5 pt-1">
                  <x-status-chip tone="neutral" icon="handshake" size="sm">{{ __t(\App\Models\Handover::STATUSES[$h->status] ?? $h->status) }}</x-status-chip>
                  @if ($unread)
                    <span class="inline-flex items-center gap-1 rounded-full bg-primary text-on-primary px-2 py-0.5 font-label text-[11px]">
                      {{ \App\Support\Locale::number($unread) }} {{ __t('নতুন') }}
                    </span>
                  @endif
                </div>
              </div>
              @if ($unread)
                <span class="w-2.5 h-2.5 rounded-full bg-primary mt-2 shrink-0" aria-label="{{ __t('অপঠিত') }}"></span>
              @endif
            </a>
          </li>
        @endforeach
      </ul>

      <div class="pt-2">{{ $handovers->links() }}</div>
    @endif
  </div>
@endsection
