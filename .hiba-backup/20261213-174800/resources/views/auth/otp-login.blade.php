@extends('layouts.public')

@section('content')
  <div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 space-y-5">
      <div class="space-y-1">
        <h1 class="font-headline text-headline-md text-on-surface">
          {{ ($linking ?? false) ? 'মোবাইল নম্বর যাচাই' : 'OTP দিয়ে প্রবেশ' }}
        </h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          @if ($linking ?? false)
            Google দিয়ে প্রবেশ করেছেন — নিরাপত্তার জন্য একবার মোবাইল নম্বর যাচাই করে নিন।
          @else
            মোবাইল নম্বর দিন — SMS-এ কোড পাঠানো হবে। অ্যাকাউন্ট না থাকলেও চলবে: যাচাই হলেই অ্যাকাউন্ট তৈরি হয়ে যাবে।
          @endif
        </p>
      </div>

      @if ($demoMode)
        <div class="bg-tertiary-container/50 border border-tertiary/30 rounded-xl p-3 font-body text-body-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">science</span>
          {{ __t('ডেমো মোড চালু — কোডটি স্ক্রিনেই দেখানো হবে (SMS যাবে না)।') }}
        </div>
      @endif

      @if (session('otp_demo_code'))
        <div class="bg-primary-container text-on-primary-container rounded-xl p-3 font-label text-label-lg">
          {{ __t('ডেমো OTP') }} {{ session('otp_demo_code') }}
        </div>
      @endif

      <form method="POST" action="{{ ($linking ?? false) ? route('otp.verify.phone.send') : route('otp.send') }}" class="space-y-4">
        @csrf
        <x-form.field name="phone" label="{{ __t('মোবাইল নম্বর') }}" placeholder="01712345678" required />
        <button class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">sms</span> {{ __t('কোড পাঠান') }}
        </button>
      </form>

      @unless ($linking ?? false)
        <p class="font-body text-body-sm text-on-surface-variant text-center">
          {{ __t('পাসওয়ার্ড দিয়ে প্রবেশ করতে') }} <a href="{{ route('login') }}" class="text-primary font-label">{{ __t('এখানে ক্লিক করুন') }}</a>
        </p>
      @endunless
    </div>
  </div>
@endsection
