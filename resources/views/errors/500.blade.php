@extends('layouts.public')
@section('content')
  <div class="max-w-lg mx-auto px-4 sm:px-6 py-16 text-center space-y-5">
    <div class="w-20 h-20 mx-auto rounded-full bg-secondary-fixed flex items-center justify-center">
      <span class="material-symbols-outlined text-on-secondary-fixed" style="font-size:44px;">report</span>
    </div>
    <h1 class="font-display text-display-lg-mobile text-on-surface">{{ __t('৫০০ — সার্ভারে সমস্যা') }}</h1>
    <p class="font-body text-body-md text-on-surface-variant">{{ __t('কিছু একটা ভুল হয়েছে। আমরা বিষয়টি দেখছি — কিছুক্ষণ পর আবার চেষ্টা করুন।') }}</p>
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">{{ __t('হোমে ফিরুন') }}</a>
  </div>
@endsection
