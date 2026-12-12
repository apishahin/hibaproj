@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <form class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-5">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('লগইন ও অথ সেটিংস') }}</h2>
      <x-form.field name="max_attempts" label="{{ __t('সর্বোচ্চ ভুল চেষ্টা') }}" type="number" value="5" hint="{{ __t('এরপর অ্যাকাউন্ট সাময়িকভাবে লক হবে') }}" />
      <x-form.field name="lockout_minutes" label="{{ __t('লক সময় (মিনিট)') }}" type="number" value="15" />
      <x-form.field name="session_lifetime" label="{{ __t('সেশন মেয়াদ (মিনিট)') }}" type="number" value="120" />
      <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" checked class="w-4 h-4 rounded border-outline text-primary"> {{ __t('টু-ফ্যাক্টর অথ (OTP) বাধ্যতামূলক করুন') }}
      </label>
      <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" checked class="w-4 h-4 rounded border-outline text-primary"> {{ __t('নতুন ডিভাইসে লগইনে ইমেইল নোটিফিকেশন') }}
      </label>
      <button type="button" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">save</span> {{ __t('সংরক্ষণ') }}
      </button>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('নোট: এই সেটিংসগুলো') }} <code>platform_settings</code> {{ __t('টেবিলে সংরক্ষিত হয়; কার্যকর করতে') }} <code>config/hiba.php</code> {{ __t('এ ম্যাপ করুন।') }}</p>
    </form>
  </div>
@endsection
