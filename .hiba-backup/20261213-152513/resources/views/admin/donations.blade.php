@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    {{-- উপরে: মোট হিসাব --}}
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
      @foreach ([
          [__t('সবুজ যাচাইকৃত'), $totals['completed'], 'payments', 'text-primary'],
          [__t('অপেক্ষমাণ'), $totals['pending'], 'hourglass_top', 'text-secondary'],
          [__t('ফেরত দেওয়া হয়েছে'), $totals['refunded'] ?? 0, 'undo', 'text-error'],
          [__t('অনুমোদনের অপেক্ষায় রিফান্ড'), $totals['refund_pending'] ?? 0, 'pending_actions', 'text-tertiary'],
      ] as [$label, $value, $icon, $color])
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined {{ $color }}">{{ $icon }}</span>
          <div class="font-display text-headline-md text-on-surface tabular-nums">{{ is_numeric($value) ? number_format((float) $value) : $value }}</div>
          <div class="font-body text-body-sm text-on-surface-variant">{{ $label }}</div>
        </div>
      @endforeach
    </div>

    @if (session('error'))
      <div class="rounded-xl border border-error/40 bg-error-container/30 px-4 py-3 font-body text-body-sm text-on-surface">{{ session('error') }}</div>
    @endif

    {{-- v23 — অপেক্ষমাণ রিফান্ডের আবেদন --}}
    @if (($pendingRefunds ?? collect())->isNotEmpty())
      <section class="rounded-xl border border-tertiary/40 bg-tertiary-container/10 p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-tertiary">pending_actions</span>
          {{ __t('অনুমোদনের অপেক্ষায়') }} {{ \App\Support\Locale::number($pendingRefunds->count()) }}{{ __t('টি রিফান্ড') }}
        </h2>

        <div class="space-y-3">
          @foreach ($pendingRefunds as $refund)
            <div class="rounded-xl bg-surface-container-lowest border border-outline-variant p-4 space-y-2">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <p class="font-label text-label-lg text-on-surface">
                    {{ $refund->donation?->reference }} · {{ $refund->donation?->user?->name ?? 'সদস্য' }}
                    <span class="font-body text-[12px] text-on-surface-variant">({{ $refund->donation?->gatewayLabel() }})</span>
                  </p>
                  <p class="font-body text-body-sm text-on-surface-variant">
                    {{ __t('আবেদন') }} <strong class="text-on-surface">৳ {{ \App\Support\Locale::number(number_format((float) $refund->amount)) }}</strong>
                    {{ __t('· অনুদান ৳') }} {{ \App\Support\Locale::number(number_format((float) $refund->donation?->amount)) }}
                    {{ __t('· বাকি ৳') }} {{ \App\Support\Locale::number(number_format((float) ($refund->donation?->refundableAmount() ?? 0))) }}
                  </p>
                  @if ($refund->reason)
                    <p class="font-body text-[12px] text-on-surface-variant">{{ __t('কারণ') }} {{ $refund->reason }}</p>
                  @endif
                  <p class="font-body text-[11px] text-on-surface-variant">
                    {{ $refund->method === 'gateway' ? __t('গেটওয়ে API দিয়ে ফেরত') : __t('ম্যানুয়াল (বিকাশ/ব্যাংক)') }}
                    · {{ $refund->created_at->locale(app()->getLocale())->diffForHumans() }}
                  </p>
                </div>

                <div class="flex flex-wrap gap-2">
                  <form method="POST" action="{{ route('admin.refunds.approve', $refund) }}" class="flex flex-wrap items-end gap-2">
                    @csrf
                    @if ($refund->method === 'manual')
                      <input name="reference_no" placeholder="{{ __t('বিকাশ/ব্যাংক ট্রানজেকশন নম্বর') }}" maxlength="60"
                             class="rounded-lg border border-outline-variant bg-surface px-2.5 py-1.5 font-body text-[13px] w-56">
                    @endif
                    <button class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3.5 py-1.5 font-label text-label-md">
                      <span class="material-symbols-outlined text-[16px]">check</span> {{ __t('অনুমোদন') }}
                    </button>
                  </form>
                  <form method="POST" action="{{ route('admin.refunds.reject', $refund) }}">
                    @csrf
                    <input type="hidden" name="reason" value="প্রশাসন কর্তৃক বাতিল">
                    <button class="inline-flex items-center gap-1 rounded-lg border border-error/50 text-error px-3.5 py-1.5 font-label text-label-md hover:bg-error/10">
                      <span class="material-symbols-outlined text-[16px]">close</span> {{ __t('বাতিল') }}
                    </button>
                  </form>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </section>
    @endif

    {{-- অনুদানের তালিকা --}}
    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-4 py-3">{{ __t('লেনদেন') }}</th>
            <th class="px-4 py-3">{{ __t('সহযোগী') }}</th>
            <th class="px-4 py-3">{{ __t('মাধ্যম') }}</th>
            <th class="px-4 py-3">{{ __t('পরিমাণ') }}</th>
            <th class="px-4 py-3">{{ __t('অবস্থা') }}</th>
            <th class="px-4 py-3 text-right">{{ __t('কার্যক্রম') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($donations as $donation)
            <tr class="border-t border-outline-variant/60 align-top">
              <td class="px-4 py-3 font-label tabular-nums">
                {{ $donation->transaction_id }}<br>
                <span class="text-on-surface-variant text-[11px]">{{ $donation->created_at->isoFormat('D MMM YYYY') }}</span>
              </td>
              <td class="px-4 py-3">
                {{ $donation->is_anonymous ? __t('নাম গোপন') : content_t($donation->user->name ?? '', '—') }}
                @if ($donation->campaign)
                  <span class="block text-[11px] text-on-surface-variant">{{ $donation->campaign->title }}</span>
                @endif
              </td>
              <td class="px-4 py-3">{{ $donation->gatewayLabel() }}</td>
              <td class="px-4 py-3 tabular-nums">
                ৳ {{ number_format((float) $donation->amount) }}
                @php($refunded = (float) ($donation->refund_amount ?? 0))
                @if ($refunded > 0)
                  <span class="block text-[11px] text-error">{{ __t('ফেরত ৳') }} {{ number_format($refunded) }}</span>
                @endif
              </td>
              <td class="px-4 py-3">
                <x-status-chip :tone="match($donation->status) { 'completed' => 'success', 'failed' => 'danger', 'refunded' => 'neutral', default => 'warning' }">
                  {{ $donation->statusLabel() }}
                </x-status-chip>
              </td>
              <td class="px-4 py-3">
                <div class="flex flex-col items-end gap-1.5">
                  @if ($donation->status !== 'completed')
                    <form method="POST" action="{{ route('admin.donations.verify', $donation) }}">
                      @csrf
                      <button class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md">{{ __t('যাচাই করুন') }}</button>
                    </form>
                  @endif

                  {{-- v23 — রিফান্ড (শুধু যাচাইকৃত ও কিছু টাকা বাকি থাকলে) --}}
                  @if ($donation->isRefundable() && ($refundSettings['enabled'] ?? true))
                    <details class="relative">
                      <summary class="list-none cursor-pointer inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-md hover:bg-surface-container">
                        <span class="material-symbols-outlined text-[16px]">currency_exchange</span> {{ __t('ফেরত দিন') }}
                      </summary>
                      <form method="POST" action="{{ route('admin.donations.refund', $donation) }}"
                            class="absolute right-0 z-20 mt-1 w-64 rounded-xl border border-outline-variant bg-surface-container-lowest shadow-lg p-3 space-y-2 text-left">
                        @csrf
                        <label class="block font-body text-[12px] text-on-surface-variant">{{ __t('পরিমাণ') }}
                          <input name="amount" type="number" step="0.01" min="1" max="{{ $donation->refundableAmount() }}"
                                 value="{{ number_format($donation->refundableAmount(), 2, '.', '') }}"
                                 class="mt-0.5 w-full rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-[13px]">
                        </label>
                        <label class="block font-body text-[12px] text-on-surface-variant">{{ __t('পদ্ধতি') }}
                          <select name="method" class="mt-0.5 w-full rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-[13px]">
                            <option value="gateway">{{ __t('গেটওয়ে API (UddoktaPay)') }}</option>
                            <option value="manual">{{ __t('ম্যানুয়াল (বিকাশ/ব্যাংক)') }}</option>
                          </select>
                        </label>
                        <label class="block font-body text-[12px] text-on-surface-variant">{{ __t('কারণ') }}
                          <input name="reason" required maxlength="300" placeholder="{{ __t('সদস্যের অনুরোধে') }}"
                                 class="mt-0.5 w-full rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-[13px]">
                        </label>
                        <button class="w-full inline-flex items-center justify-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md">
                          {{ __t('রিফান্ড শুরু করুন') }}
                        </button>
                        <p class="font-body text-[11px] text-on-surface-variant">
                          {{ $refundSettings['approval'] ? __t('অনুমোদনের অপেক্ষায় থাকবে।') : __t('সাথে সাথেই প্রসেস হবে।') }}
                        </p>
                      </form>
                    </details>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div>{{ $donations->links() }}</div>

    {{-- রিফান্ডের সাম্প্রতিক ইতিহাস --}}
    @if (($refundHistory ?? collect())->isNotEmpty())
      <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
        <h2 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[20px]">history</span> {{ __t('সাম্প্রতিক রিফান্ড') }}
        </h2>
        <ul class="divide-y divide-outline-variant font-body text-body-sm">
          @foreach ($refundHistory as $refund)
            <li class="py-2 flex flex-wrap items-center justify-between gap-2">
              <span class="text-on-surface">
                {{ $refund->donation?->reference }} {{ __t('· ৳') }} {{ \App\Support\Locale::number(number_format((float) $refund->amount)) }}
                <span class="text-on-surface-variant">· {{ $refund->method === 'gateway' ? 'গেটওয়ে' : 'ম্যানুয়াল' }} · {{ $refund->processed_at?->locale(app()->getLocale())->diffForHumans() ?? $refund->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
                @if ($refund->gateway_ref)
                  <span class="block text-[11px] text-on-surface-variant">{{ __t('রেফ') }} {{ $refund->gateway_ref }}</span>
                @endif
                @if ($refund->failure_reason)
                  <span class="block text-[11px] text-error">{{ $refund->failure_reason }}</span>
                @endif
              </span>
              <x-status-chip :tone="$refund->status === 'completed' ? 'success' : 'danger'">{{ $refund->statusLabel() }}</x-status-chip>
            </li>
          @endforeach
        </ul>
      </section>
    @endif
  </div>
@endsection
