@extends('layouts.member')

@section('content')
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="flex flex-wrap gap-2">
      @foreach (['all' => __t('সব'), 'donor' => __t('আমি দিয়েছি'), 'recipient' => __t('আমি পেয়েছি')] as $key => $label)
        <a href="{{ route('handovers.index', ['role' => $key]) }}"
           class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 font-label text-label-md border {{ $role === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>

    @if ($handovers->isEmpty())
      <x-empty-state icon="handshake" title="{{ __t('কোনো হস্তান্তর নেই') }}"
                     body="উপহার দেওয়া বা চাওয়া পূরণ হলে এখানে হস্তান্তরের অগ্রগতি দেখা যাবে।"
                     :action="route('listings.explore')" action-label="{{ __t('উপহার খুঁজুন') }}" />
    @else
      <div class="space-y-4">
        @foreach ($handovers as $handover)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
              <div class="space-y-1">
                <h2 class="font-headline text-title-md text-on-surface">{{ content_t($handover->listing->title ?? $handover->wish->title ?? 'উপহার') }}</h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                  {{ __t('রেফারেন্স') }} <span class="tabular-nums font-label text-on-surface">{{ $handover->reference_code }}</span>
                  • {{ $handover->place_type === 'custom_public' ? $handover->custom_place_name : place($handover->hub, 'হাব প্রস্তাব হয়নি') }}
                </p>
              </div>
              <div class="flex flex-wrap gap-2">
                <x-status-chip :tone="in_array($handover->status, ['completed']) ? 'success' : (in_array($handover->status, ['cancelled', 'no_show']) ? 'danger' : 'warning')">
                  {{ $handover->statusLabel() }}
                </x-status-chip>
              </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-3 font-body text-body-sm">
              <div><span class="text-on-surface-variant">{{ __t('দাতা') }}</span> <span class="text-on-surface">{{ $handover->donor->name }}</span></div>
              <div><span class="text-on-surface-variant">{{ __t('গ্রহীতা') }}</span> <span class="text-on-surface">{{ $handover->recipient->name }}</span></div>
              <div><span class="text-on-surface-variant">{{ __t('সময়') }}</span> <span class="text-on-surface tabular-nums">{{ (int) $handover->logistics_version === 0 && $handover->scheduled_at ? __t('পুরনো সময়—আবার নিশ্চিত করুন') : ($handover->date_pending ? __t('তারিখ পরে ঠিক হবে') : ($handover->scheduled_at?->isoFormat('D MMM YYYY, h:mm A') ?? __t('প্রস্তাব হয়নি'))) }}</span></div>
            </div>

            @if ($handover->status === 'cancelled' && filled($handover->cancellation_reason))
              <p class="rounded-lg border border-outline-variant bg-surface-container-low px-3 py-2 font-body text-body-sm text-on-surface-variant">
                <strong>{{ __t('অনুরোধের আপডেট') }}:</strong> {{ $handover->cancellation_reason }}
              </p>
            @endif

            <div class="flex flex-wrap gap-2 pt-1">
              <a href="{{ route('handovers.show', $handover) }}" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[16px]">visibility</span> {{ __t('বিস্তারিত') }}
              </a>
              @if (in_array($handover->status, ['scheduled', 'at_hub'], true) && $handover->logisticsMutuallyConfirmed() && $handover->donor_transfer_confirmed_at && $handover->recipient_transfer_confirmed_at)
                <a href="{{ route('handovers.pin', $handover) }}" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-4 py-2 font-label text-label-md"><span class="material-symbols-outlined text-[16px]">pin</span>{{ __t('শেষ PIN যাচাই') }}</a>
              @endif
            </div>
          </article>
        @endforeach
      </div>
      <div>{{ $handovers->links() }}</div>
    @endif
  </div>
@endsection
