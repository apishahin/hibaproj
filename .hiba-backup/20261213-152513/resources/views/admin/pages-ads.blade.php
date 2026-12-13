@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('পেজ দৃশ্যমানতা') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('হোম, এক্সপ্লোর, উইশলিস্ট, ক্যাম্পেইন, স্টোরি — কোন পেজ পাবলিকভাবে দেখানো হবে তা নিয়ন্ত্রণ করুন।') }}</p>
      <div class="grid sm:grid-cols-2 gap-2">
        @foreach ([__t('হোম'), __t('এক্সপ্লোর'), __t('উইশলিস্ট'), __t('ক্যাম্পেইন'), __t('গল্প'), __t('প্রভাব ও স্বচ্ছতা')] as $page)
          <label class="flex items-center justify-between border border-outline-variant rounded-xl px-4 py-3 font-body text-body-sm">
            <span>{{ $page }}</span>
            <input type="checkbox" checked class="w-4 h-4 rounded border-outline text-primary">
          </label>
        @endforeach
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('বিজ্ঞাপন ও স্পনসর') }}</h2>
      @forelse ($settings as $setting)
        <div class="bg-surface-container rounded-xl p-3">
          <p class="font-label text-label-md text-on-surface">{{ $setting->key }}</p>
          <p class="font-body text-body-sm text-on-surface-variant">{{ json_encode($setting->value, JSON_UNESCAPED_UNICODE) }}</p>
        </div>
      @empty
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('কোনো বিজ্ঞাপন কনফিগার করা নেই — প্ল্যাটফর্ম বিজ্ঞাপনমুক্ত।') }}</p>
      @endforelse
    </section>
  </div>
@endsection
