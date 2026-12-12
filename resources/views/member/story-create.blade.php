@extends('layouts.member')

@section('content')
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <form method="POST" action="{{ route('stories.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <x-form.field name="title" label="{{ __t('শিরোনাম (ঐচ্ছিক)') }}" placeholder="{{ __t('যেমন: প্রথমবার সহায়তা পেয়ে যা বুঝলাম') }}" />
      <x-form.field name="body" label="{{ __t('আপনার গল্প') }}" type="textarea" required :rows="7" placeholder="{{ __t('অভিজ্ঞতা, অনুভূতি ও কৃতজ্ঞতা লিখুন…') }}" />
      <x-form.field name="category_id" label="{{ __t('বিভাগ (ঐচ্ছিক)') }}" type="select">
        <option value="">{{ __t('নির্বাচন করুন') }}</option>
        @foreach ($categories as $c)<option value="{{ $c->id }}">{{ place($c) }}</option>@endforeach
      </x-form.field>
      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="is_anonymous" value="1" checked class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span>{{ __t('আমার নাম গোপন রাখুন (একজন শুভানুধ্যায়ী হিসেবে দেখানো হবে)') }}</span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('গল্প জমা দিন') }}</button>
      <p class="font-body text-body-sm text-on-surface-variant text-center">{{ __t('গল্প মডারেটরের যাচাইয়ের পর প্রকাশিত হবে।') }}</p>
    </form>
  </div>
@endsection
