@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <form class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-5">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('স্টোরেজ ও মিডিয়া') }}</h2>
      <x-form.field name="driver" label="{{ __t('ড্রাইভার') }}" type="select">
        <option value="local">{{ __t('লোকাল (public/storage)') }}</option>
        <option value="s3">Amazon S3</option>
      </x-form.field>
      <x-form.field name="max_upload" label="{{ __t('সর্বোচ্চ আপলোড (MB)') }}" type="number" value="5" />
      <x-form.field name="image_quality" label="{{ __t('ইমেজ কম্প্রেশন (%)') }}" type="number" value="80" />
      <div class="bg-secondary-fixed border border-secondary/30 rounded-xl p-4 flex gap-3">
        <span class="material-symbols-outlined text-on-secondary-fixed">warning</span>
        <p class="font-body text-body-sm text-on-secondary-fixed">{{ __t('XAMPP-এ ছবি দেখাতে') }} <code>php artisan storage:link</code> {{ __t('একবার চালাতে হবে।') }}</p>
      </div>
      <button type="button" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">save</span> {{ __t('সংরক্ষণ') }}
      </button>
    </form>
  </div>
@endsection
