@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
      @foreach ([
        ['group', __t('সদস্য'), number_format($metrics['members']), 'admin.users'],
        ['fact_check', __t('মডারেশনে অপেক্ষমাণ'), number_format($metrics['listingsPending']), 'admin.moderation'],
        ['card_giftcard', __t('সক্রিয় উপহার'), number_format($metrics['listingsLive']), 'admin.moderation'],
        ['redeem', __t('সম্পন্ন হস্তান্তর'), number_format($metrics['handovers']), 'admin.analytics'],
        ['payments', __t('মোট তহবিল (৳)'), number_format((float) $metrics['raised']), 'admin.donations'],
        ['report', __t('খোলা রিপোর্ট'), number_format($metrics['reports']), 'admin.moderation'],
      ] as [$icon, $label, $value, $route])
        <a href="{{ route($route) }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1 hover:bg-surface-container transition-colors">
          <span class="material-symbols-outlined text-primary">{{ $icon }}</span>
          <div class="font-display text-headline-md text-on-surface tabular-nums">{{ $value }}</div>
          <div class="font-body text-body-sm text-on-surface-variant">{{ $label }}</div>
        </a>
      @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('সাপ্তাহিক হস্তান্তর') }}</h2>
        <div class="flex items-end gap-2">
          @foreach ($weekly as $day)
            @php $max = max(1, $weekly->max('count')); @endphp
            <div class="flex-1 flex flex-col items-center gap-1">
              <span class="font-label text-label-sm tabular-nums text-on-surface">{{ $day['count'] }}</span>
              <div class="w-full h-24 bg-surface-container-high rounded flex items-end overflow-hidden">
                <div class="w-full rounded-t bg-primary" style="height: {{ max(8, (int) round($day['count'] / $max * 100)) }}%"></div>
              </div>
              <span class="font-body text-body-sm text-on-surface-variant">{{ mb_substr($day['day'], 0, 3) }}</span>
            </div>
          @endforeach
        </div>
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('মডারেশন কিউ') }}</h2>
          <a href="{{ route('admin.moderation') }}" class="font-label text-label-md text-primary">{{ __t('সব দেখুন →') }}</a>
        </div>
        @forelse ($queue as $listing)
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0">
            <div class="min-w-0 flex-1">
              <p class="font-label text-label-lg text-on-surface truncate">{{ content_t($listing->title) }}</p>
              <p class="font-body text-body-sm text-on-surface-variant">{{ $listing->donor->name }} • {{ $listing->created_at->locale(app()->getLocale())->diffForHumans() }}</p>
            </div>
            <form method="POST" action="{{ route('admin.moderation.approve', $listing) }}">
              @csrf
              <button class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md">
                <span class="material-symbols-outlined text-[16px]">check</span> {{ __t('অনুমোদন') }}
              </button>
            </form>
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('কিউ খালি — সব তালিকা পর্যালোচিত।') }}</p>
        @endforelse
      </section>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">history</span> {{ __t('সাম্প্রতিক অডিট লগ') }}
        </h2>
        <a href="{{ route('admin.audit-logs') }}" class="font-label text-label-md text-primary">{{ __t('পূর্ণ লেজার →') }}</a>
      </div>
      @foreach ($recentAudit as $log)
        <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 py-1.5 border-b border-outline-variant/60 last:border-0 font-body text-body-sm">
          <span class="font-label text-label-md text-on-surface break-all">{{ $log->action }}</span>
          <span class="text-on-surface-variant">{{ $log->actor->name ?? 'সিস্টেম' }}</span>
          <span class="text-on-surface-variant tabular-nums">{{ $log->created_at->isoFormat('D MMM, HH:mm') }}</span>
        </div>
      @endforeach
    </section>
  </div>
@endsection
