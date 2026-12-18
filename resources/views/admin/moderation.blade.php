@extends('layouts.admin')

@section('content')
<div class="space-y-5">
  <header class="space-y-1">
    <h1 class="font-headline text-headline-sm text-on-surface">{{ __t('রিপোর্ট ও নিরাপত্তা') }}</h1>
    <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সদস্যদের রিপোর্ট পর্যালোচনা করুন, তদন্তে নিন, নিষ্পত্তি করুন বা খারিজ করুন।') }}</p>
  </header>

  <nav class="flex flex-wrap gap-2" aria-label="{{ __t('রিপোর্টের অবস্থা') }}">
    @foreach (['open' => __t('নতুন'), 'investigating' => __t('তদন্তাধীন'), 'resolved' => __t('নিষ্পত্তি'), 'dismissed' => __t('খারিজ'), 'all' => __t('সব')] as $key => $label)
      <a href="{{ route('admin.moderation', ['tab' => $key, 'q' => $search ?: null]) }}" @if($tab === $key) aria-current="page" @endif
         class="inline-flex min-h-10 items-center gap-2 rounded-full border px-4 py-2 font-label text-label-md {{ $tab === $key ? 'border-primary bg-primary text-on-primary' : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant' }}">
        {{ $label }} @if(isset($counts[$key]))<span class="rounded-full bg-black/10 px-2 tabular-nums">{{ $counts[$key] }}</span>@endif
      </a>
    @endforeach
  </nav>

  <form method="GET" action="{{ route('admin.moderation') }}" class="flex flex-col gap-2 sm:flex-row">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <label class="sr-only" for="report-search">{{ __t('রিপোর্ট খুঁজুন') }}</label>
    <input id="report-search" name="q" value="{{ $search }}" maxlength="100" placeholder="{{ __t('বর্ণনা বা রিপোর্টকারীর নাম দিয়ে খুঁজুন') }}"
           class="min-h-11 min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2 font-body text-body-sm">
    <button class="min-h-11 rounded-xl bg-primary px-5 py-2 font-label text-label-md text-on-primary">{{ __t('খুঁজুন') }}</button>
    @if($search)<a href="{{ route('admin.moderation',['tab'=>$tab]) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 py-2 font-label text-label-md">{{ __t('মুছুন') }}</a>@endif
  </form>

  <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এই তালিকায়') }} {{ $reports->total() }} {{ __t('টি রিপোর্ট') }}</p>
  <div class="space-y-3">
    @forelse($reports as $report)
      <article class="min-w-0 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
          <div class="min-w-0 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
              <h2 class="font-headline text-title-sm text-on-surface">{{ $report->reasonLabel() }}</h2>
              <x-status-chip :tone="in_array($report->severity, ['high','critical'], true) ? 'danger' : 'warning'">{{ __t($report->severity) }}</x-status-chip>
              <x-status-chip :tone="$report->status === 'resolved' ? 'success' : ($report->status === 'dismissed' ? 'neutral' : 'warning')">{{ $report->statusLabel() }}</x-status-chip>
            </div>
            <p class="whitespace-pre-line break-words font-body text-body-sm text-on-surface-variant">{{ $report->description ?: __t('কোনো বিবরণ দেওয়া হয়নি।') }}</p>
            <p class="font-body text-body-xs text-on-surface-variant">
              {{ $report->is_anonymous ? __t('নাম গোপন রাখা হয়েছে') : ($report->reporter?->name ?? __t('রিপোর্টকারী মুছে ফেলা হয়েছে')) }}
              · #{{ $report->id }} · {{ $report->created_at->locale(app()->getLocale())->diffForHumans() }}
            </p>
            @if($report->reportable)
              <p class="font-body text-body-xs text-on-surface-variant">{{ class_basename($report->reportable_type) }} #{{ $report->reportable_id }}</p>
              @if($report->reportable instanceof \App\Models\Listing)
                <a href="{{ auth()->user()->can('listings.approve') ? route('admin.review.show',$report->reportable) : route('listings.show',$report->reportable) }}" class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-sm text-primary"><span class="material-symbols-outlined text-[16px]">open_in_new</span>{{ __t('উপহার খুলুন') }}</a>
              @elseif($report->reportable instanceof \App\Models\Wish)
                <a href="{{ route('wishes.show',$report->reportable) }}" class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-sm text-primary"><span class="material-symbols-outlined text-[16px]">open_in_new</span>{{ __t('চাওয়া খুলুন') }}</a>
              @elseif($report->reportable instanceof \App\Models\Story)
                @can('stories.moderate')<a href="{{ route('admin.stories.review',['tab'=>'all','q'=>$report->reportable->title]) }}" class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-sm text-primary"><span class="material-symbols-outlined text-[16px]">open_in_new</span>{{ __t('গল্প খুঁজুন') }}</a>@endcan
              @endif
            @endif
            @if($report->resolution_note)
              <div class="rounded-xl border border-secondary/25 bg-secondary-container/25 p-3 text-body-sm"><strong>{{ __t('সিদ্ধান্তের নোট') }}:</strong> {{ $report->resolution_note }}</div>
            @endif
          </div>
        </div>

        <form method="POST" action="{{ route('admin.moderation.reports.update',$report) }}" class="mt-4 grid gap-2 border-t border-outline-variant pt-4 sm:grid-cols-[minmax(0,1fr)_auto]">
          @csrf @method('PUT')
          <label class="sr-only" for="report-note-{{ $report->id }}">{{ __t('অভ্যন্তরীণ নোট (ঐচ্ছিক)') }}</label>
          <input id="report-note-{{ $report->id }}" name="resolution_note" maxlength="1500" value="{{ $report->resolution_note }}" placeholder="{{ __t('সিদ্ধান্ত বা তদন্তের নোট (ঐচ্ছিক)') }}" class="min-h-11 min-w-0 rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
          <div class="flex flex-wrap gap-2 sm:justify-end">
            @if($report->status !== 'investigating')<button name="status" value="investigating" class="min-h-10 flex-1 rounded-lg border border-outline-variant px-3 py-2 font-label text-label-sm sm:flex-none">{{ __t('তদন্তে নিন') }}</button>@endif
            @if($report->status !== 'resolved')<button name="status" value="resolved" class="min-h-10 flex-1 rounded-lg bg-primary px-3 py-2 font-label text-label-sm text-on-primary sm:flex-none">{{ __t('নিষ্পত্তি') }}</button>@endif
            @if($report->status !== 'dismissed')<button name="status" value="dismissed" class="min-h-10 flex-1 rounded-lg border border-error px-3 py-2 font-label text-label-sm text-error sm:flex-none">{{ __t('খারিজ') }}</button>@endif
            @if(in_array($report->status,['resolved','dismissed'],true))<button name="status" value="open" class="min-h-10 flex-1 rounded-lg border border-outline-variant px-3 py-2 font-label text-label-sm sm:flex-none">{{ __t('আবার খুলুন') }}</button>@endif
          </div>
        </form>
      </article>
    @empty
      <x-empty-state icon="verified_user" title="{{ __t('এই তালিকায় কোনো রিপোর্ট নেই') }}" body="{{ __t('ফিল্টার বদলে দেখুন অথবা রিপোর্ট আসা পর্যন্ত অপেক্ষা করুন।') }}" />
    @endforelse
  </div>
  {{ $reports->links() }}
</div>
@endsection
