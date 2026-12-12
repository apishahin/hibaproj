@extends('layouts.public')
@section('content')
  <div class="max-w-lg mx-auto px-4 sm:px-6 py-16 text-center space-y-5">
    <div class="w-20 h-20 mx-auto rounded-full bg-error-container flex items-center justify-center">
      <span class="material-symbols-outlined text-error" style="font-size:44px;">lock</span>
    </div>
    <h1 class="font-display text-display-lg-mobile text-on-surface">{{ __t('৪০৩ — অনুমতি নেই') }}</h1>
    <p class="font-body text-body-md text-on-surface-variant">{{ __t('এই পাতাটি দেখার অনুমতি আপনার অ্যাকাউন্টে নেই। প্রয়োজনে সহায়তা ডেস্কে যোগাযোগ করুন।') }}</p>
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">{{ __t('হোমে ফিরুন') }}</a>
  </div>
@endsection
