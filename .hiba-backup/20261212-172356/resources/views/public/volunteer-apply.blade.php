@extends('layouts.public')

@section('content')
  <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="space-y-1">
      <h1 class="font-headline text-headline-lg text-on-surface">{{ __t('স্বেচ্ছাসেবী / মধ্যস্থতাকারী আবেদন') }}</h1>
      <p class="font-body text-body-md text-on-surface-variant">{{ __t('সেফ হাবে হস্তান্তর পরিচালনা ও যাচাইয়ে আমাদের সাথে যোগ দিন।') }}</p>
    </div>

    <form method="POST" action="{{ route('volunteer.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <x-form.field name="full_name" label="{{ __t('পূর্ণ নাম') }}" required :value="auth()->user()->name ?? null" />
      <x-form.field name="phone" label="{{ __t('মোবাইল নম্বর') }}" required placeholder="017XXXXXXXX" hint="{{ __t('১১ সংখ্যার বাংলাদেশি নম্বর') }}" :value="auth()->user()->phone ?? null" />
      <x-form.field name="email" label="{{ __t('ইমেইল (ঐচ্ছিক)') }}" type="email" :value="auth()->user()->email ?? null" />
      <x-form.field name="role_type" label="{{ __t('আপনি কী হিসেবে যোগ দিতে চান?') }}" type="select" required>
        <option value="volunteer">{{ __t('স্বেচ্ছাসেবক') }}</option>
        <option value="mediator">{{ __t('মধ্যস্থতাকারী (Mediator)') }}</option>
      </x-form.field>
      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="division_id" label="{{ __t('বিভাগ') }}" type="select">
          <option value="">{{ __t('নির্বাচন করুন') }}</option>
          @foreach ($divisions as $d)
            <option value="{{ $d->id }}">{{ place($d) }}</option>
          @endforeach
        </x-form.field>
        <x-form.field name="district_id" label="{{ __t('জেলা') }}" type="select">
          <option value="">{{ __t('নির্বাচন করুন') }}</option>
          @foreach ($districts as $d)
            <option value="{{ $d->id }}">{{ place($d) }}</option>
          @endforeach
        </x-form.field>
      </div>

      <fieldset class="space-y-2">
        <legend class="font-label text-label-md text-on-surface">{{ __t('কোন দিনগুলোতে সময় দিতে পারবেন?') }} <span class="text-error">*</span></legend>
        <div class="flex flex-wrap gap-3">
          @foreach (\App\Models\VolunteerApplication::$availabilityOptions as $key => $label)
            <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
              <input type="checkbox" name="availability_days[]" value="{{ $key }}" class="w-4 h-4 rounded border-outline text-primary">{{ $label }}
            </label>
          @endforeach
        </div>
        @error('availability_days')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
      </fieldset>

      <x-form.field name="motivation" label="{{ __t('কেন যোগ দিতে চান?') }}" type="textarea" required :rows="4" placeholder="{{ __t('আপনার অভিজ্ঞতা ও উদ্দেশ্য লিখুন…') }}" />

      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="agree" value="1" required class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span>{{ __t('আমি') }} <a href="{{ route('legal.show', 'charter') }}" class="text-primary underline">{{ __t('কমিউনিটি সনদ') }}</a> {{ __t('মেনে চলতে সম্মত।') }}</span>
      </label>

      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('আবেদন পাঠান') }}</button>
    </form>
  </div>
@endsection
