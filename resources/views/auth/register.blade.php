@extends('layouts.public')

@section('content')
  <div class="py-10">
    <div class="max-w-lg mx-auto px-4 sm:px-6 space-y-6">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 pt-6 pb-4 text-center space-y-1.5">
          <h1 class="font-headline text-headline-md text-on-surface">{{ __t('হীবায় স্বাগতম') }}</h1>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('মর্যাদাপূর্ণ প্রতিবেশী সহযোগিতার নিরাপদ অ্যাকাউন্ট') }}</p>
        </div>

        <div class="px-6">
          <div class="grid grid-cols-2 gap-1.5 bg-surface-container p-1 rounded-xl" role="tablist" aria-label="{{ __t('লগইন বা নিবন্ধন') }}">
            <a href="{{ route('login') }}" class="text-on-surface-variant hover:text-on-surface rounded-lg py-2 font-label text-label-lg text-center">{{ __t('লগইন') }}</a>
            <span aria-selected="true" class="bg-surface-container-lowest text-on-surface shadow-sm rounded-lg py-2 font-label text-label-lg text-center">{{ __t('নিবন্ধন') }}</span>
          </div>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="p-6 space-y-4">
          @csrf
          <x-form.field name="name" label="{{ __t('পূর্ণ নাম') }}" required placeholder="{{ __t('আপনার পূর্ণ নাম লিখুন') }}" />

          <div class="space-y-2">
            <x-form.field name="phone" label="{{ __t('মোবাইল নম্বর') }}" type="tel" required placeholder="017XXXXXXXX"
                          hint="{{ __t('বাংলাদেশি ১১ সংখ্যার মোবাইল নম্বর (যেমন: 01712345678)') }}" />
            @if ($otpRequired ?? false)
              @if (session('otp_demo_code'))
                <div class="bg-primary-container text-on-primary-container rounded-xl px-3 py-2 font-label text-label-lg">
                  {{ __t('ডেমো OTP') }} {{ session('otp_demo_code') }}
                </div>
              @endif
              <div class="flex flex-wrap items-center gap-2">
                <button type="submit" form="otp-send-form"
                        class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-md">
                  <span class="material-symbols-outlined text-[18px]">sms</span> {{ __t('কোড পাঠান') }}
                </button>
                <span class="font-body text-body-sm text-on-surface-variant">{{ __t('কোড পাওয়ার পর নিচে লিখুন') }}</span>
              </div>
            @endif
          </div>

          <x-form.field name="email" label="{{ __t('ইমেইল (ঐচ্ছিক)') }}" type="email" placeholder="name@example.com" hint="{{ __t('পাসওয়ার্ড রিসেটের জন্য সহায়ক') }}" />

          <div class="space-y-1.5" data-strength>
            <label for="password" class="block font-label text-label-md text-on-surface">{{ __t('পাসওয়ার্ড') }} <span class="text-error">*</span></label>
            <div class="relative">
              <input id="password" name="password" type="password" autocomplete="new-password" placeholder="{{ __t('কমপক্ষে ৮ অক্ষরের পাসওয়ার্ড') }}"
                     class="w-full rounded-xl border @error('password') border-error @else border-outline-variant @enderror bg-surface pl-4 pr-11 py-2.5 font-body text-body-md">
              <button type="button" data-toggle-pw="password" aria-label="{{ __t('পাসওয়ার্ড দেখুন বা লুকান') }}" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
            <div class="grid grid-cols-4 gap-1.5 pt-1" aria-hidden="true">
              @foreach (range(1, 4) as $i)
                <div data-bar="{{ $i }}" class="h-1.5 rounded-full bg-surface-container-high transition-colors"></div>
              @endforeach
            </div>
            <p data-strength-label class="font-body text-body-sm text-on-surface-variant">{{ __t('শক্তি: কম') }}</p>
          </div>

          <x-form.field name="password_confirmation" label="{{ __t('পাসওয়ার্ড নিশ্চিত করুন') }}" type="password" required placeholder="{{ __t('আবার লিখুন') }}" />

          @if ($otpRequired ?? false)
            <x-form.field name="otp" label="{{ __t('যাচাই কোড (OTP)') }}" inputmode="numeric" required placeholder="{{ __t('৬ সংখ্যার কোড') }}"
                          hint="{{ __t('উপরের বাটনে চাপ দিয়ে কোড নিন — কোড ছাড়া নিবন্ধন সম্পন্ন হবে না') }}" />
          @endif

          <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="agree" value="1" required class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
            <span><a href="{{ route('legal.show', 'terms') }}" class="text-primary underline">{{ __t('ব্যবহারের শর্তাবলি') }}</a> ও <a href="{{ route('legal.show', 'charter') }}" class="text-primary underline">{{ __t('কমিউনিটি সনদ') }}</a> {{ __t('ও মেনে চলতে সম্মত।') }}</span>
          </label>

          <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg shadow-sm">{{ __t('অ্যাকাউন্ট খুলুন') }}</button>

          <p class="font-body text-body-sm text-on-surface-variant text-center">
            <span class="material-symbols-outlined text-[16px] align-middle text-primary">lock</span>
            {{ __t('আপনার ফোন নম্বর কখনো প্রকাশ্যে দেখানো হবে না।') }}
          </p>
        </form>

        @if ($otpRequired ?? false)
          <form id="otp-send-form" method="POST" action="{{ route('register.otp') }}" class="hidden">
            @csrf
            <input type="hidden" name="phone" id="otp-phone-mirror" value="">
          </form>
          <script>
            // "কোড পাঠান" বাটনে আসল ফোন নম্বরটি কপি করে পাঠানো হয়
            document.getElementById('otp-send-form')?.addEventListener('submit', function () {
              const phone = document.querySelector('input[name="phone"]');
              document.getElementById('otp-phone-mirror').value = phone ? phone.value : '';
            });
            document.querySelector('button[form="otp-send-form"]')?.addEventListener('click', function () {
              const phone = document.querySelector('input[name="phone"]');
              document.getElementById('otp-phone-mirror').value = phone ? phone.value : '';
            });
          </script>
        @endif
      </div>
    </div>
  </div>
@endsection
