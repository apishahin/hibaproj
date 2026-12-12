@extends('layouts.public')

@section('content')
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
      <a href="{{ route('campaigns.index') }}" class="hover:text-primary">{{ __t('ক্যাম্পেইনসমূহ') }}</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface">{{ content_t($campaign->title) }}</span>
    </nav>

    @if ($campaign->status !== 'active')
      <div class="bg-secondary-fixed border border-secondary/30 rounded-xl p-4 flex gap-3">
        <span class="material-symbols-outlined text-on-secondary-fixed">lock</span>
        <p class="font-body text-body-sm text-on-secondary-fixed">{{ __t('এই ক্যাম্পেইনটি সমাপ্ত হয়েছে (Read-Only)। নতুন প্রতিশ্রুতি গ্রহণ করা হচ্ছে না; স্বচ্ছতা প্রতিবেদন দেখার জন্য উন্মুক্ত।') }}</p>
      </div>
    @endif

    <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 space-y-5">
      <div class="flex flex-wrap items-center gap-2">
        <x-status-chip :tone="$campaign->status === 'active' ? 'success' : 'neutral'" icon="play_circle">{{ $campaign->status === 'active' ? 'চলমান ক্যাম্পেইন' : 'সমাপ্ত' }}</x-status-chip>
        @if ($campaign->ends_at)<x-status-chip tone="warning" icon="schedule">{{ $campaign->ends_at->isoFormat('D MMMM YYYY') }} পর্যন্ত</x-status-chip>@endif
      </div>
      <h1 class="font-headline text-headline-lg text-on-surface">{{ content_t($campaign->title) }}</h1>
      <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line">{{ $campaign->description ?? $campaign->summary }}</p>

      <div class="space-y-2 pt-2">
        <div class="h-3 rounded-full bg-surface-container-high overflow-hidden">
          <div class="h-full bg-primary" style="width: {{ $campaign->progressPercent() }}%"></div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant tabular-nums">
          <span>{{ __t('সংগৃহীত') }} <strong class="text-on-surface">৳ {{ number_format((float) $campaign->raised_amount) }}</strong></span>
          <span>{{ __t('লক্ষ্য: ৳') }} {{ number_format((float) $campaign->target_amount) }}</span>
          <span>{{ $campaign->current_pledges }} / {{ $campaign->target_pledges }} {{ __t('প্রতিশ্রুতি') }}</span>
        </div>
      </div>

      @if ($campaign->status === 'active')
        <a href="{{ route('donations.create', ['campaign' => $campaign->id]) }}" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg">
          <span class="material-symbols-outlined">handshake</span> {{ __t('সহযোগিতা করুন') }}
        </a>
      @endif
    </article>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">receipt_long</span> {{ __t('স্বচ্ছ লেজার (সর্বশেষ)') }}
      </h2>
      @forelse ($ledger as $donation)
        <div class="flex items-center justify-between gap-3 py-2 border-b border-outline-variant last:border-0 font-body text-body-sm">
          <span class="text-on-surface-variant tabular-nums">{{ $donation->created_at->isoFormat('D MMM, HH:mm') }}</span>
          <span class="text-on-surface">{{ $donation->is_anonymous ? __t('নাম প্রকাশে অনিচ্ছুক') : content_t($donation->user->name ?? '', __t('সহযোগী')) }}</span>
          <span class="text-on-surface-variant tabular-nums">{{ $donation->maskedTransaction() }}</span>
          <span class="font-label text-label-lg text-primary tabular-nums">৳ {{ number_format((float) $donation->amount) }}</span>
        </div>
      @empty
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো লেজার এন্ট্রি নেই।') }}</p>
      @endforelse
    </section>
  </div>
@endsection
