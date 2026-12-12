@extends('layouts.public')

@section('content')
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">{{ $heading }}</h1>
      <p class="font-body text-body-md text-on-surface-variant">{{ $subheading }}</p>
    </div>

    <form method="POST" action="{{ route('safety.report.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <x-form.field name="category" label="{{ __t('ঘটনার ধরন') }}" type="select" required>
        <option value="harassment">{{ __t('হয়রানি বা অসম্মানজনক আচরণ') }}</option>
        <option value="fraud">{{ __t('প্রতারণা') }}</option>
        <option value="unsafe_location">{{ __t('অসুরক্ষিত স্থান') }}</option>
        <option value="other">{{ __t('অন্যান্য') }}</option>
      </x-form.field>
      <x-form.field name="reference_code" label="{{ __t('হস্তান্তর রেফারেন্স (যদি থাকে)') }}" placeholder="HB-XXXXXX" hint="{{ __t('নাহলে ফাঁকা রাখুন।') }}" />
      <x-form.field name="description" label="{{ __t('কী ঘটেছে বিস্তারিত') }}" type="textarea" required :rows="5" placeholder="{{ __t('ঘটনার সময়, স্থান ও বিবরণ লিখুন…') }}" />
      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="is_anonymous" value="1" class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span>{{ __t('আমার পরিচয় গোপন রাখুন') }}</span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">
        {{ __t('রিপোর্ট পাঠান') }}
      </button>
    </form>
  </div>
@endsection
