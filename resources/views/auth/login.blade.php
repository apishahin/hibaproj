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
            <span aria-selected="true" class="bg-surface-container-lowest text-on-surface shadow-sm rounded-lg py-2 font-label text-label-lg text-center">{{ __t('লগইন') }}</span>
            <a href="{{ route('register') }}" class="text-on-surface-variant hover:text-on-surface rounded-lg py-2 font-label text-label-lg text-center">{{ __t('নিবন্ধন') }}</a>
          </div>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="p-6 space-y-5">
          @csrf
          @if ($errors->any())
            <div class="bg-error-container/30 border border-error/40 rounded-xl p-4 flex gap-2" role="alert">
              <span class="material-symbols-outlined text-error text-[20px]">lock_clock</span>
              <div class="font-body text-body-sm text-on-surface space-y-1">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
              </div>
            </div>
          @endif

          @php
            $showPassword = setting_bool('auth.password', true) && ! setting_bool('auth.otp_only');
            $showOtp = setting_bool('auth.otp', true);
            $showGoogle = setting_bool('auth.google') && filled(setting('auth.google_client_id'));
            $googleOnly = setting_bool('auth.google_only');
          @endphp

          @unless ($showPassword)
            <p class="font-body text-body-sm text-on-surface-variant rounded-xl bg-surface-container px-4 py-3">
              {{ __t('পাসওয়ার্ড লগইন') }} {{ $googleOnly ? 'Google দিয়ে' : 'মোবাইল OTP দিয়ে' }} {{ __t('বন্ধ রাখা হয়েছে — নিচের অপশন ব্যবহার করুন।') }}
            </p>
          @endunless

          @if ($showPassword)
          <div class="space-y-1.5">
            <label for="identifier" class="block font-label text-label-md text-on-surface">{{ __t('মোবাইল নম্বর বা ইমেইল') }}</label>
            <input id="identifier" name="identifier" type="text" autocomplete="username" value="{{ old('identifier') }}"
                   placeholder="017XXXXXXXX বা name@example.com"
                   class="w-full rounded-xl border @error('identifier') border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20">
          </div>

          <div class="space-y-1.5">
            <label for="password" class="block font-label text-label-md text-on-surface">{{ __t('পাসওয়ার্ড') }}</label>
            <div class="relative">
              <input id="password" name="password" type="password" autocomplete="current-password" placeholder="{{ __t('আপনার পাসওয়ার্ড লিখুন') }}"
                     class="w-full rounded-xl border @error('password') border-error @else border-outline-variant @enderror bg-surface pl-4 pr-11 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20">
              <button type="button" data-toggle-pw="password" aria-label="{{ __t('পাসওয়ার্ড দেখুন বা লুকান') }}"
                      class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
              <input id="remember" name="remember" type="checkbox" value="1" class="w-4 h-4 rounded border-outline text-primary focus:ring-primary">
              <label for="remember" class="font-body text-body-sm text-on-surface">{{ __t('মনে রাখুন') }}</label>
            </div>
            <a href="{{ route('password.request') }}" class="font-label text-label-md text-primary hover:underline">{{ __t('পাসওয়ার্ড ভুলে গেছেন?') }}</a>
          </div>

          <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg shadow-sm">{{ __t('লগইন করুন') }}</button>
          @endif

          @if ($showOtp || $showGoogle)
          <div class="relative flex items-center py-1">
            <div class="flex-grow border-t border-outline-variant"></div>
            <span class="shrink mx-3 font-label text-label-sm text-on-surface-variant">{{ __t('অথবা') }}</span>
            <div class="flex-grow border-t border-outline-variant"></div>
          </div>
          @endif

          @if ($showOtp)
            <a href="{{ route('otp.form') }}"
               class="w-full inline-flex items-center justify-center gap-2 bg-secondary-container/40 hover:bg-secondary-container/70 border border-secondary/30 text-on-surface rounded-xl py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined text-secondary">smartphone</span>
              <span>{{ __t('মোবাইল নম্বর + OTP দিয়ে লগইন') }}</span>
            </a>
          @endif

          @if ($showGoogle)
            <a href="{{ route('auth.google') }}"
               class="w-full inline-flex items-center justify-center gap-2 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface rounded-xl py-2.5 font-label text-label-lg">
              <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.5 12.3c0-.9-.1-1.5-.2-2.2H12v4.2h6.5c-.1 1.1-.8 2.7-2.4 3.8l-.1.1 3.5 2.7.2.1c2.2-2 3.8-5 3.8-8.7"/>
                <path fill="#34A853" d="M12 24c3.1 0 5.7-1 7.6-2.8l-3.6-2.8c-1 .7-2.3 1.2-4 1.2-3 0-5.6-2-6.5-4.8l-.1.1-3.6 2.8-.1.1C3.6 21.3 7.5 24 12 24"/>
                <path fill="#FBBC05" d="M5.5 14.8c-.2-.7-.4-1.5-.4-2.3s.1-1.6.4-2.3l-.1-.1L1.7 7.2l-.1.1C.6 9 .2 10.5.2 12.5s.4 3.4 1.4 5.2l3.9-2.9"/>
                <path fill="#EA4335" d="M12 4.8c2.1 0 3.6.9 4.4 1.7l3.2-3.1C17.7 1.6 15.1.5 12 .5 7.5.5 3.6 3.2 1.6 7.3l3.9 2.9C6.4 6.8 9 4.8 12 4.8"/>
              </svg>
              <span>{{ __t('Google দিয়ে লগইন') }}</span>
            </a>
          @endif

          @if ($showOtp || $showGoogle)
          <div class="relative flex items-center py-1">
            <div class="flex-grow border-t border-outline-variant"></div>
            <span class="shrink mx-3 font-label text-label-sm text-on-surface-variant">{{ __t('অথবা') }}</span>
            <div class="flex-grow border-t border-outline-variant"></div>
          </div>
          @endif

          <a href="{{ route('listings.explore') }}" class="w-full inline-flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high border border-outline-variant text-on-surface rounded-xl py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-primary">explore</span>
            <span>{{ __t('অতিথি হিসেবে দেখুন') }}</span>
          </a>

          <p class="font-body text-body-sm text-on-surface-variant text-center pt-1">
            {{ __t('ডেমো অ্যাকাউন্ট:') }} <span class="font-label text-on-surface">admin@hiba.test</span> / <span class="font-label text-on-surface">password</span>
          </p>
        </form>
      </div>
    </div>
  </div>
@endsection
