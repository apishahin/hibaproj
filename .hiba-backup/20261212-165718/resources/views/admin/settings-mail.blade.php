@extends('layouts.admin')

@section('content')
  <form class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-5">
    <h2 class="font-headline text-title-md text-on-surface">{{ __t('মেইল / SMTP সেটিংস') }}</h2>
    <div class="grid sm:grid-cols-2 gap-4">
      <x-form.field name="host" label="SMTP Host" value="smtp.mailtrap.io" />
      <x-form.field name="port" label="Port" type="number" value="2525" />
      <x-form.field name="username" label="Username" value="" />
      <x-form.field name="password" label="Password" type="password" value="" />
      <x-form.field name="from_address" label="{{ __t('প্রেরকের ইমেইল') }}" type="email" value="no-reply@hiba.test" />
      <x-form.field name="from_name" label="{{ __t('প্রেরকের নাম') }}" value="হীবা (Hiba)" />
    </div>
    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4 font-body text-body-sm text-on-surface-variant">
      {{ __t('XAMPP-এ ডিফল্ট') }} <code>mail</code> {{ __t('ড্রাইভার ব্যবহার করলে লোকাল মেইল সার্ভার না থাকায় পাঠানো যাবে না। টেস্টিংয়ের জন্য') }} <code>log</code> {{ __t('ড্রাইভার ব্যবহার করুন (storage/logs/laravel.log-এ মেইল দেখা যাবে)।') }}
    </div>
    <button type="button" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
      <span class="material-symbols-outlined">send</span> {{ __t('টেস্ট মেইল পাঠান') }}
    </button>
  </form>
@endsection
