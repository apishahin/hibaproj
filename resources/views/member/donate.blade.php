@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary text-on-primary rounded-xl p-6 space-y-2">
      <span class="inline-flex items-center gap-1.5 bg-primary-container text-on-primary-container rounded-full px-3 py-1 font-label text-label-sm">
        <span class="material-symbols-outlined text-[16px]">verified_user</span> {{ __t('প্রশাসন নিয়ন্ত্রিত স্বচ্ছ তহবিল') }}
      </span>
      <h1 class="font-headline text-headline-md">{{ __t('কমিউনিটি তহবিল ও স্বচ্ছ সহযোগিতা') }}</h1>
      <p class="font-body text-body-sm text-on-primary-container">{{ __t('সেফ হাব পরিচালনা, জরুরি চিকিৎসা উপকরণ ও প্রতিবেশী ক্যাম্পেইন সচল রাখতে আপনার সামর্থ্য অনুযায়ী অংশ নিন।') }}</p>
    </div>

    <form method="POST" action="{{ route('donations.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <fieldset class="space-y-3">
        <legend class="font-label text-label-md text-on-surface">{{ __t('সহযোগিতার পরিমাণ নির্বাচন করুন') }}</legend>
        <div class="grid grid-cols-3 gap-2">
          @foreach (array_intersect_key([100 => __t('প্রাথমিক'), 500 => __t('জনপ্রিয়'), 1000 => __t('পরিবার কিট')], array_flip($presetDonationAmounts)) as $amount => $label)
            <label class="border border-outline-variant rounded-xl p-4 text-center cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed">
              <input type="radio" name="amount" value="{{ $amount }}" @checked(old('amount') == $amount) class="sr-only">
              <span class="block font-display text-title-md text-on-surface tabular-nums">৳ {{ $amount }}</span>
              <span class="block font-body text-body-sm text-on-surface-variant">{{ $label }}</span>
            </label>
          @endforeach
        </div>
        <x-form.field name="custom_amount" label="{{ __t('কাস্টম পরিমাণ (BDT)') }}" type="number" :min="$minDonationAmount" :max="$maxDonationAmount" step="1"
                      :hint="__t('সর্বনিম্ন ৳') . number_format($minDonationAmount) . __t(' থেকে সর্বোচ্চ ৳') . number_format($maxDonationAmount) . __t(' পর্যন্ত দিন।')" />
      </fieldset>

      <x-form.field name="gateway" label="{{ __t('পেমেন্ট মাধ্যম') }}" type="select" required
                    hint="{{ $liveMode ? 'লাইভ গেটওয়ে চালু আছে।' : 'এখন স্যান্ডবক্স (ডেমো) মোডে — কোনো বাস্তব টাকা কাটবে না।' }}">
        @if ($uddoktaEnabled)
          <option value="uddoktapay" @selected(old('gateway') === 'uddoktapay')>{{ __t('UddoktaPay — বিকাশ / নগদ / রকেট / উপায় / ব্যাংক') }}</option>
        @endif
        @if ($bkashAvailable)
          <option value="bkash" @selected(old('gateway') === 'bkash')>{{ __t('বিকাশ (সরাসরি)') }}</option>
        @endif
        @if ($sslcommerzAvailable)
          <option value="sslcommerz" @selected(old('gateway') === 'sslcommerz')>{{ __t('SSLCommerz (কার্ড/নেট ব্যাংকিং)') }}</option>
        @endif
        <option value="manual">{{ __t('বিকাশে সরাসরি পাঠাব (ম্যানুয়াল যাচাই)') }}</option>
      </x-form.field>

      <x-form.field name="campaign_id" label="{{ __t('ক্যাম্পেইন (ঐচ্ছিক)') }}" type="select">
        <option value="">{{ __t('সাধারণ তহবিল') }}</option>
        @foreach ($campaigns as $campaign)<option value="{{ $campaign->id }}" @selected(request('campaign') == $campaign->id)>{{ content_t($campaign->title) }}</option>@endforeach
      </x-form.field>

      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="is_anonymous" value="1" class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span>{{ __t('সর্বজনীন লেজারে আমার নাম গোপন রাখুন') }}</span>
      </label>

      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('সহযোগিতা নিশ্চিত করুন') }}</button>
      <p class="font-body text-body-sm text-on-surface-variant text-center inline-flex items-center justify-center gap-1 w-full">
        <span class="material-symbols-outlined text-[16px]">lock</span> {{ __t('প্রতিটি লেনদেন যাচাইয়ের পর সর্বজনীন লেজারে প্রকাশিত হয়') }}
      </p>
    </form>
  </div>
@endsection
