@extends('layouts.public')

@section('content')
<div class="shell py-10">
  <div class="max-w-xl mx-auto text-center space-y-4">
    <div class="w-20 h-20 rounded-full bg-surface-container mx-auto flex items-center justify-center">
      <span class="material-symbols-outlined text-primary" style="font-size:40px;">wifi_off</span>
    </div>
    <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ __t('ইন্টারনেট নেই') }}</h1>
    <p class="font-body text-body-md text-on-surface-variant">
      {{ __t('আপনি অফলাইনে আছেন — সংযোগ ফিরে এলে এই পাতাটি নিজেই আবার কাজ করবে। ইতিমধ্যে আগে দেখা উপহারের পাতা খুলতে পারবেন।') }}
    </p>
    <div class="flex flex-wrap justify-center gap-2 pt-2">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">refresh</span> {{ __t('আবার চেষ্টা করুন') }}
      </a>
      <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-lg">
        {{ __t('উপহার খুঁজুন') }}
      </a>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant">
      {{ __t('জরুরি সহায়তা') }} {{ setting('site.support_phone', '') ?: '০৯৬১১-২৩৪৫৬৭' }}
    </p>
  </div>
</div>
@endsection
