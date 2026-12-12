@extends('layouts.public')

@section('content')
  <div class="py-10">
    <div class="max-w-md mx-auto px-4 sm:px-6">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-6 space-y-5">
        <div class="text-center space-y-1.5">
          <div class="w-12 h-12 mx-auto rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
            <span class="material-symbols-outlined">key</span>
          </div>
          <h1 class="font-headline text-headline-md text-on-surface">{{ __t('নতুন পাসওয়ার্ড নির্ধারণ') }}</h1>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('শক্তিশালী একটি পাসওয়ার্ড দিন যা আগে ব্যবহার করেননি।') }}</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">
          <x-form.field name="email" label="{{ __t('ইমেইল') }}" type="email" required :value="$email" />
          <x-form.field name="password" label="{{ __t('নতুন পাসওয়ার্ড') }}" type="password" required hint="{{ __t('কমপক্ষে ৮ অক্ষর') }}" />
          <x-form.field name="password_confirmation" label="{{ __t('পাসওয়ার্ড নিশ্চিত করুন') }}" type="password" required />
          <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('পাসওয়ার্ড সংরক্ষণ করুন') }}</button>
        </form>
      </div>
    </div>
  </div>
@endsection
