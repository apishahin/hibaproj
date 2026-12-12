@extends('layouts.public')

@section('content')
  <div class="py-10">
    <div class="max-w-md mx-auto px-4 sm:px-6 space-y-6">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-6 space-y-5">
        <div class="text-center space-y-1.5">
          <div class="w-12 h-12 mx-auto rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
            <span class="material-symbols-outlined">lock_reset</span>
          </div>
          <h1 class="font-headline text-headline-md text-on-surface">{{ __t('পাসওয়ার্ড পুনরুদ্ধার') }}</h1>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('আপনার মোবাইল নম্বর বা ইমেইল দিন — আমরা রিসেট নির্দেশনা পাঠাবো।') }}</p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
          @csrf
          <x-form.field name="phone_or_email" label="{{ __t('মোবাইল নম্বর বা ইমেইল') }}" required placeholder="017XXXXXXXX বা name@example.com" />
          <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('নির্দেশনা পাঠান') }}</button>
          <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-1.5 text-on-surface-variant hover:text-primary font-label text-label-lg py-2">
            <span class="material-symbols-outlined">arrow_back</span> {{ __t('লগইনে ফিরুন') }}
          </a>
        </form>
      </div>
      <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4 flex gap-3">
        <span class="material-symbols-outlined text-primary">info</span>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('নিরাপত্তার জন্য রিসেট লিংক ১৫ মিনিট পর্যন্ত বৈধ থাকে। কোনো নির্দেশনা না পেলে সহায়তা ডেস্কে যোগাযোগ করুন।') }}</p>
      </div>
    </div>
  </div>
@endsection
