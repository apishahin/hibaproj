@extends('layouts.public')

@section('content')
  <div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 space-y-5">
      <h1 class="font-headline text-headline-md text-on-surface">{{ __t('OTP যাচাই') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">{{ $phone }} {{ __t('নম্বরে পাঠানো কোডটি লিখুন।') }}</p>

      <form method="POST" action="{{ route('otp.verify') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="phone" value="{{ $phone }}">
        <x-form.field name="code" label="{{ __t('কোড') }}" placeholder="{{ __t('৬ সংখ্যার কোড') }}" required autocomplete="one-time-code" />
        <button class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">verified_user</span> {{ __t('যাচাই করুন') }}
        </button>
      </form>

      <a href="{{ route('otp.form') }}" class="font-body text-body-sm text-primary font-label">{{ __t('নতুন কোড চাই') }}</a>
    </div>
  </div>
@endsection
