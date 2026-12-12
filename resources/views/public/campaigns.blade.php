@extends('layouts.public')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">{{ __t('সম্মিলিত ক্যাম্পেইনসমূহ') }}</h1>
      <p class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ __t('Community Campaigns • সম্মিলিত প্রতিবেশী উদ্যোগ') }}</p>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
      @foreach ([
        ['campaign', __t('চলমান ক্যাম্পেইন'), $campaigns->where('status', 'active')->count()],
        ['payments', __t('মোট সংগৃহীত'), '৳ '.number_format((float) $totalRaised, 0, '.', ',')],
        ['group', __t('মোট সহযোগী'), number_format($totalDonors)],
      ] as $s)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary">{{ $s[0] }}</span>
          <div class="font-display text-headline-md text-on-surface tabular-nums">{{ $s[2] }}</div>
          <div class="font-body text-body-sm text-on-surface-variant">{{ $s[1] }}</div>
        </div>
      @endforeach
    </div>

    @if ($campaigns->isEmpty())
      <x-empty-state icon="campaign" title="{{ __t('এখন কোনো ক্যাম্পেইন নেই') }}" body="প্রশাসক নতুন ক্যাম্পেইন চালু করলে এখানে দেখা যাবে।" />
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($campaigns as $campaign)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col h-full">
            <div class="h-40 bg-primary-fixed flex items-center justify-center">
              <span class="material-symbols-outlined text-primary" style="font-size:56px;">campaign</span>
            </div>
            <div class="p-5 flex-1 flex flex-col gap-3">
              <div class="flex items-center justify-between gap-2">
                <x-status-chip :tone="$campaign->status === 'active' ? 'success' : 'neutral'" icon="schedule">
                  {{ $campaign->status === 'active' ? ($campaign->ends_at ? abs((int) $campaign->ends_at->diffInDays(now())).' '.__t('দিন বাকি') : __t('চলমান')) : __t('সমাপ্ত') }}
                </x-status-chip>
              </div>
              <h2 class="font-headline text-title-md text-on-surface">
                <a href="{{ route('campaigns.show', $campaign) }}" class="hover:text-primary">{{ content_t($campaign->title) }}</a>
              </h2>
              <p class="font-body text-body-sm text-on-surface-variant line-clamp-3">{{ content_t($campaign->summary) }}</p>
              <div class="mt-auto space-y-2">
                <div class="h-2 rounded-full bg-surface-container-high overflow-hidden">
                  <div class="h-full bg-primary" style="width: {{ $campaign->progressPercent() }}%"></div>
                </div>
                <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                  ৳ {{ number_format((float) $campaign->raised_amount) }} / ৳ {{ number_format((float) $campaign->target_amount) }} ({{ $campaign->progressPercent() }}%)
                </p>
                <a href="{{ route('campaigns.show', $campaign) }}" class="w-full inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
                  {{ __t('বিস্তারিত দেখুন') }}
                </a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
      <div>{{ $campaigns->links() }}</div>
    @endif
  </div>
@endsection
