@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-5 space-y-2">
      <h2 class="font-headline text-title-md text-on-primary-fixed inline-flex items-center gap-2">
        <span class="material-symbols-outlined">shield_person</span> {{ __t('মর্যাদাপূর্ণ চাওয়া') }}
      </h2>
      <p class="font-body text-body-sm text-on-primary-fixed">
        {{ __t('আপনার পূর্ণ নাম, ফোন নম্বর ও সঠিক ঠিকানা সম্পূর্ণ গোপন থাকবে। সহায়তা করবেন শুধু যাচাইকৃত প্রতিবেশী, মধ্যস্থতাকারীর মাধ্যমে।') }}
      </p>
    </div>
    @unless (setting_bool('wishes.auto_approve', false))
      <div class="rounded-xl border border-outline-variant bg-surface-container-low px-4 py-3 font-body text-body-sm text-on-surface-variant">{{ __t('চাওয়া জমা দেওয়ার পর মডারেটর যাচাই করবেন; অনুমোদনের পর এটি সর্বজনীন উইশলিস্টে দেখা যাবে।') }}</div>
    @endunless

    <form method="POST" action="{{ route('wishes.store') }}" enctype="multipart/form-data"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <x-form.field name="title" label="{{ __t('কী প্রয়োজন?') }}" required placeholder="{{ __t('যেমন: বয়স্ক মায়ের জন্য ভাঁজযোগ্য হুইলচেয়ার') }}" />
      <x-form.field name="story" label="{{ __t('পরিস্থিতি সংক্ষেপে') }}" type="textarea" required :rows="5"
                    placeholder="{{ __t('কেন এই জিনিসটি প্রয়োজন, কতদিনের জন্য — সম্মানের সাথে লিখুন।') }}" />

      {{-- v18 — কী চাই তার ছবি: গ্যালারি থেকে বা সরাসরি ক্যামেরা --}}
      <div class="space-y-2">
        <label class="block font-label text-label-md text-on-surface">{{ __t('ছবি (ঐচ্ছিক, সর্বোচ্চ ৩টি)') }}</label>
        <input id="wish-photos" name="photos[]" type="file" accept="image/*" multiple
               data-photo-input data-preview="wish-preview"
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md file:mr-3 file:rounded-lg file:border-0 file:bg-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md">
        <input id="wish-camera" type="file" accept="image/*" capture="environment" class="hidden"
               data-photo-input data-preview="wish-preview">
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="document.getElementById('wish-camera').click()"
                  class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px] text-primary">photo_camera</span> {{ __t('ক্যামেরা দিয়ে তুলুন') }}
          </button>
          <span class="font-body text-[12px] text-on-surface-variant self-center">
            {{ __t('বড় ছবি নিজে থেকেই ছোট হয়ে যাবে — কোয়ালিটি ঠিক রেখে স্টোরেজ বাঁচবে।') }}
          </span>
        </div>
        <div id="wish-preview" class="grid grid-cols-3 gap-2"></div>
        @error('photos.*')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="category_id" label="{{ __t('বিভাগ') }}" type="select">
          <option value="">{{ __t('নির্বাচন করুন') }}</option>
          @foreach ($categories as $c)<option value="{{ $c->id }}">{{ place($c) }}</option>@endforeach
        </x-form.field>
        <x-form.field name="urgency" label="{{ __t('জরুরি মাত্রা') }}" type="select" required>
          @foreach (\App\Models\Wish::URGENCIES as $k => $v)<option value="{{ $k }}" @selected(old('urgency') === $k)>{{ __t($v) }}</option>@endforeach
        </x-form.field>
      </div>

      {{-- v18 — চার ধাপের এলাকা + নিজে থেকে শনাক্ত --}}
      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-low/40 p-4 space-y-2">
        <x-location-cascade :value="null" />
        <p class="font-body text-[12px] text-on-surface-variant">
          {{ __t('“আমার এলাকা শনাক্ত করুন” চাপলে নিকটবর্তী বিভাগ › জেলা › উপজেলা › ইউনিয়ন নিজে বেছে নেবে — তখন কাছের দাতারা আপনার চাওয়াটি আগে দেখবেন। পরিচয় গোপনই থাকবে।') }}
        </p>
      </div>

      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="is_anonymous" value="1" checked class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span>{{ __t('আমার পরিচয় গোপন রাখুন (সুপারিশকৃত)') }}</span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('চাওয়া প্রকাশ করুন') }}</button>
    </form>
  </div>
@endsection
