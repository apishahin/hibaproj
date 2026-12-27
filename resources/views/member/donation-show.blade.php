@extends('layouts.member')

@section('content')
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-headline text-headline-sm text-on-surface">{{ __t('অনুদানের অবস্থা') }}</h1>
        @php
          $badge = [
            'pending' => [__t(__t('অপেক্ষমাণ')), 'hourglass_top', 'bg-secondary-fixed text-on-secondary-fixed'],
            'completed' => [__t(__t('সম্পন্ন')), 'check_circle', 'bg-primary-fixed text-on-primary-fixed'],
            'failed' => [__t(__t('ব্যর্থ')), 'error', 'bg-error-container text-on-error-container'],
            'refunded' => [__t(__t('ফেরত')), 'undo', 'bg-surface-container-high text-on-surface'],
          ][$donation->status] ?? [__t(__t('অজানা')), 'help', 'bg-surface-container-high text-on-surface'];
        @endphp
        <span class="inline-flex items-center gap-1 {{ $badge[2] }} rounded-full px-3 py-1 font-label text-label-sm">
          <span class="material-symbols-outlined text-[16px]">{{ $badge[1] }}</span> {{ $badge[0] }}
        </span>
      </div>

      <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
        <div><dt class="text-on-surface-variant">{{ __t('রেফারেন্স') }}</dt><dd class="text-on-surface font-label tabular-nums">{{ $donation->reference }}</dd></div>
        <div><dt class="text-on-surface-variant">{{ __t('লেনদেন আইডি') }}</dt><dd class="text-on-surface font-label tabular-nums">{{ $donation->maskedTransaction() }}</dd></div>
        <div>
          <dt class="text-on-surface-variant">{{ __t('পরিমাণ') }}</dt>
          <dd class="text-on-surface font-display text-title-md tabular-nums">
            ৳ {{ number_format((float) $donation->amount) }}
            @if ((float) ($donation->refund_amount ?? 0) > 0)
              <span class="block font-body text-[12px] text-error">{{ __t('এর মধ্যে ফেরত ৳') }} {{ \App\Support\Locale::number(number_format((float) $donation->refund_amount)) }}</span>
            @endif
          </dd>
        </div>
        <div><dt class="text-on-surface-variant">{{ __t('মাধ্যম') }}</dt><dd class="text-on-surface">{{ $donation->gatewayLabel() }}</dd></div>
        <div><dt class="text-on-surface-variant">{{ __t('ক্যাম্পেইন') }}</dt><dd class="text-on-surface">{{ $donation->campaign?->title ?? 'সাধারণ তহবিল' }}</dd></div>
        <div><dt class="text-on-surface-variant">{{ __t('সময়') }}</dt><dd class="text-on-surface">{{ $donation->created_at->isoFormat('D MMM YYYY, HH:mm') }}</dd></div>
      </dl>

      @php($redirectError = data_get($donation->payload, 'redirect_error'))
      @if ($donation->status === 'pending' && $donation->gateway !== 'manual' && filled($redirectError))
        <div role="alert" class="rounded-xl border border-error/30 bg-error-container/50 p-4 font-body text-body-sm text-on-error-container">
          {{ __t('পেমেন্ট শুরু করা যায়নি') }}: {{ $redirectError }}
        </div>
      @endif

      @if ($donation->status === 'pending' && $donation->gateway !== 'manual')
        <a href="{{ route('payments.start', $donation->reference) }}"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">payments</span> {{ __t('পেমেন্ট চালিয়ে যান') }}
        </a>
      @endif

      @if ($donation->gateway === 'manual' && $donation->status === 'pending')
        <div class="bg-secondary-container/40 border border-secondary/20 rounded-xl p-4 font-body text-body-sm text-on-surface">
          {{ __t('বিকাশ (ম্যানুয়াল)') }} <strong class="font-label">01700-000000</strong> {{ __t('নম্বরে') }} <strong>৳ {{ number_format((float) $donation->amount) }}</strong> {{ __t('পাঠিয়ে রেফারেন্স') }} <strong class="font-label">{{ $donation->reference }}</strong> {{ __t('লিখে দিন। প্রশাসন যাচাই করে লেজারে প্রকাশ করবেন।') }}
        </div>
      @endif

      @if ($donation->status === 'completed' && $donation->published_to_public_ledger)
        <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px] text-primary">receipt_long</span>
          {{ __t('লেনদেনটি সর্বজনীন লেজারে প্রকাশিত হয়েছে (') }}{{ $donation->is_anonymous ? 'নাম গোপন' : $donation->user?->name }})
        </p>
      @endif

      <div class="flex flex-wrap gap-3 pt-1">
        <a href="{{ route('donations.create') }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">add_circle</span> {{ __t('আরও সহযোগিতা') }}
        </a>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-primary font-label text-label-lg px-2 py-2.5">{{ __t('ড্যাশবোর্ডে ফিরুন') }}</a>
      </div>
    </div>

    {{-- v23 — ফেরতের ইতিহাস --}}
    @if ($refunds->isNotEmpty())
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
        <h2 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[20px]">undo</span> {{ __t('ফেরতের ইতিহাস') }}
        </h2>
        <ul class="divide-y divide-outline-variant font-body text-body-sm">
          @foreach ($refunds as $refund)
            <li class="py-2 flex flex-wrap items-center justify-between gap-2">
              <span class="text-on-surface">
                ৳ {{ \App\Support\Locale::number(number_format((float) $refund->amount)) }}
                <span class="text-on-surface-variant">· {{ $refund->created_at->isoFormat('D MMM YYYY') }}</span>
                @if ($refund->failure_reason)
                  <span class="block text-[12px] text-error">{{ $refund->failure_reason }}</span>
                @endif
              </span>
              <x-status-chip :tone="$refund->status === 'completed' ? 'success' : ($refund->status === 'failed' ? 'danger' : 'warning')">
                {{ $refund->statusLabel() }}
              </x-status-chip>
            </li>
          @endforeach
        </ul>
      </section>
    @endif

    {{-- v23 — অনুদান ফেরত চাওয়া --}}
    @if ($refundsEnabled && $donation->isRefundable() && $donation->user_id === auth()->id())
      @php($refundable = optional($refundAvailable)->valueOf() ?? $refundAvailable ?? 0)
      @if ($refundAvailable <= 0)
        <div class="rounded-xl border border-outline-variant bg-surface-container p-4 font-body text-body-sm text-on-surface-variant">
          {{ __t('আপনার একটি ফেরতের আবেদন এখনো প্রশাসনের অনুমোদনের অপেক্ষায় আছে — সেটি নিষ্পত্তি হলে আবার আবেদন করতে পারবেন।') }}
        </div>
      @endif
      <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-6 space-y-4" x-data="{ open: false }">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div>
            <h2 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-[20px]">currency_exchange</span> {{ __t('অনুদান ফেরত চাই') }}
            </h2>
            <p class="font-body text-body-sm text-on-surface-variant pt-1">
              {{ __t('এখন ফেরত নেওয়া যাবে সর্বোচ্চ') }} <strong class="text-on-surface">৳ {{ \App\Support\Locale::number(number_format($refundable)) }}</strong>।
              @if (\App\Services\Payment\RefundService::needsApproval())
                প্রশাসনের অনুমোদনের পর টাকা ফিরবে।
              @endif
            </p>
          </div>
          <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'" @if ($refundAvailable <= 0) hidden @endif
                  class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2 font-label text-label-md hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
            <span x-text="open ? __t('বন্ধ করুন') : __t('আবেদন করুন')">{{ __t('আবেদন করুন') }}</span>
          </button>
        </div>

        <form x-show="open" x-cloak method="POST" action="{{ route('donations.refund.store', $donation->reference) }}" class="space-y-4 pt-2 border-t border-outline-variant" @if ($refundAvailable <= 0) hidden @endif>
          @csrf
          <div class="grid sm:grid-cols-2 gap-4">
            <x-form.field name="amount" label="{{ __t('ফেরতের পরিমাণ (৳)') }}" type="number" :value="number_format($refundable, 2, '.', '')" required
                          :hint="__t('সর্বোচ্চ ') . $refundable . __t(' — আংশিকও চাইতে পারেন')" />
            <label class="block space-y-1">
              <span class="block font-label text-label-md text-on-surface">{{ __t('কীভাবে ফেরত চান') }}</span>
              <select name="method" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
                <option value="gateway">{{ __t('যে মাধ্যমে দিয়েছিলাম (UddoktaPay)') }}</option>
                <option value="manual">{{ __t('বিকাশ/ব্যাংকে সরাসরি (প্রশাসন পাঠাবেন)') }}</option>
              </select>
            </label>
          </div>
          <x-form.field name="reason" label="{{ __t('কারণ') }}" required hint="{{ __t('যেমন: ভুল করে দুবার পাঠিয়েছি / ক্যাম্পেইন বাতিল হয়েছে') }}" />
          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">send</span> {{ __t('ফেরতের আবেদন পাঠান') }}
          </button>
        </form>
      </section>
    @endif
  </div>
@endsection
