@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('অনুমোদনের অপেক্ষায় তালিকা') }}</h2>
        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ __t('মোট') }} {{ $pending->total() }}</span>
      </div>
      @forelse ($pending as $listing)
        <article class="p-5 border-b border-outline-variant/60 last:border-0 space-y-3">
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1">
              <h3 class="font-headline text-title-md text-on-surface">{{ content_t($listing->title) }}</h3>
              <p class="font-body text-body-sm text-on-surface-variant">
                {{ $listing->donor->name }} • {{ place($listing->category) }} • {{ place($listing->district, '—') }}
                • {{ $listing->created_at->locale(app()->getLocale())->diffForHumans() }}
              </p>
            </div>
            <x-status-chip tone="warning" icon="schedule">{{ __t('পর্যালোচনার অপেক্ষায়') }}</x-status-chip>
          </div>
          <p class="font-body text-body-sm text-on-surface-variant line-clamp-2">{{ content_t($listing->description) }}</p>
          <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.moderation.approve', $listing) }}">
              @csrf
              <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ __t('অনুমোদন') }}
              </button>
            </form>
            <form method="POST" action="{{ route('admin.moderation.reject', $listing) }}" class="flex gap-2">
              @csrf
              <input name="reason" required maxlength="300" placeholder="{{ __t('প্রত্যাখ্যানের কারণ…') }}"
                     class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm w-56">
              <button class="inline-flex items-center gap-1.5 bg-error text-on-error rounded-lg px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">block</span> {{ __t('প্রত্যাখ্যান') }}
              </button>
            </form>
          </div>
        </article>
      @empty
        <p class="p-6 font-body text-body-sm text-on-surface-variant">{{ __t('কিউ খালি — সব তালিকা পর্যালোচিত।') }}</p>
      @endforelse
    </section>

    {{-- অভিযোগ --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-outline-variant">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('নিরাপত্তা ও অপব্যবহার রিপোর্ট') }}</h2>
      </div>
      @forelse ($reports as $report)
        <div class="p-5 border-b border-outline-variant/60 last:border-0 flex flex-wrap items-start justify-between gap-3">
          <div class="space-y-1 min-w-0">
            <p class="font-label text-label-lg text-on-surface">{{ $report->reasonLabel() }}</p>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2">{{ content_t($report->description) }}</p>
            <p class="font-body text-body-xs text-on-surface-variant">{{ $report->reporter->name ?? 'নাম গোপন' }} • {{ $report->created_at->locale(app()->getLocale())->diffForHumans() }}</p>
          </div>
          <x-status-chip :tone="$report->severity === 'high' || $report->severity === 'critical' ? 'danger' : 'warning'">{{ $report->severity }}</x-status-chip>
        </div>
      @empty
        <p class="p-6 font-body text-body-sm text-on-surface-variant">{{ __t('কোনো খোলা রিপোর্ট নেই।') }}</p>
      @endforelse
    </section>

    {{-- গল্প --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('পর্যালোচনার অপেক্ষায় গল্প') }}</h2>
      @forelse ($stories as $story)
        <div class="flex items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0">
          <p class="font-body text-body-sm text-on-surface truncate">{{ content_t($story->title, \Illuminate\Support\Str::limit($story->body, 60)) }}</p>
          <span class="font-body text-body-sm text-on-surface-variant tabular-nums shrink-0">{{ $story->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
        </div>
      @empty
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('কোনো অপেক্ষমাণ গল্প নেই।') }}</p>
      @endforelse
    </section>
  </div>
@endsection
