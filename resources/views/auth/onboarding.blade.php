@extends('layouts.public')

@section('content')
  <div class="py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 space-y-6">
      <div class="text-center space-y-2">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-primary text-on-primary flex items-center justify-center">
          <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
        </div>
        <h1 class="font-headline text-headline-md text-on-surface">{{ __t('স্বাগতম') }} {{ auth()->user()->name }}!</h1>
        <p class="font-body text-body-md text-on-surface-variant">{{ __t('শুরু করার আগে কয়েকটি তথ্য দিয়ে নিন — মাত্র ১ মিনিট।') }}</p>
      </div>

      <div class="bg-primary-fixed border border-primary/20 rounded-xl p-5 space-y-2">
        <h2 class="font-headline text-title-md text-on-primary-fixed inline-flex items-center gap-2">
          <span class="material-symbols-outlined">verified_user</span> {{ __t('মর্যাদার অঙ্গীকার') }}
        </h2>
        <p class="font-body text-body-sm text-on-primary-fixed">{{ __t('হীবায় প্রত্যেকে সম্মানের সাথে কথা বলবেন। সহায়তা গ্রহীতা কখনো অপমানিত হবেন না, কারো পরিচয় অনুমতি ছাড়া শেয়ার হবে না।') }}</p>
      </div>

      <form method="POST" action="{{ route('onboarding.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
        @csrf
        <x-form.field name="division_id" label="{{ __t('বিভাগ') }}" type="select" required>
          <option value="">{{ __t('নির্বাচন করুন') }}</option>
          @foreach ($divisions as $d)<option value="{{ $d->id }}" @selected(old('division_id') == $d->id)>{{ place($d) }}</option>@endforeach
        </x-form.field>
        <x-form.field name="district_id" label="{{ __t('জেলা') }}" type="select" required>
          <option value="">{{ __t('নির্বাচন করুন') }}</option>
          @foreach (\App\Models\District::orderBy('name_bn')->get() as $d)<option value="{{ $d->id }}" @selected(old('district_id') == $d->id)>{{ place($d) }}</option>@endforeach
        </x-form.field>

        <fieldset class="space-y-2">
          <legend class="font-label text-label-md text-on-surface">{{ __t('আপনি কী করতে চান?') }} <span class="text-error">*</span></legend>
          <div class="grid sm:grid-cols-3 gap-2">
            @foreach (['give' => [__t('উপহার দিতে'), 'volunteer_activism'], 'receive' => [__t('সহায়তা নিতে'), 'volunteer_activism'], 'both' => [__t('দুটোই'), 'swap_horiz']] as $val => [$label, $icon])
              <label class="flex items-center gap-2 border border-outline-variant rounded-xl px-4 py-3 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed font-body text-body-sm">
                <input type="radio" name="preferred_intent" value="{{ $val }}" @checked(old('preferred_intent', 'both') === $val) class="w-4 h-4 text-primary">
                <span class="material-symbols-outlined text-[18px] text-primary">{{ $icon }}</span>{{ $label }}
              </label>
            @endforeach
          </div>
        </fieldset>

        <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
          <input type="checkbox" name="accept_charter" value="1" required class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
          <span>{{ __t('আমি') }} <a href="{{ route('legal.show', 'charter') }}" class="text-primary underline">{{ __t('কমিউনিটি সনদ') }}</a> {{ __t('পড়েছি এবং মেনে চলতে সম্মত।') }}</span>
        </label>

        <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('শুরু করুন') }}</button>
      </form>
    </div>
  </div>
@endsection
