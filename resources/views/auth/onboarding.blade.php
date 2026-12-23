@extends('layouts.public')

@section('content')
  <div class="py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 space-y-6">
      <div class="text-center space-y-2">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-primary text-on-primary flex items-center justify-center">
          <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
        </div>
        <h1 class="font-headline text-headline-md text-on-surface">
          {{ __t('স্বাগতম') }}@if(!$needsName && filled(auth()->user()->name)) {{ auth()->user()->name }}@endif!
        </h1>
        <p class="font-body text-body-md text-on-surface-variant">{{ __t('শুরু করার আগে কয়েকটি তথ্য দিয়ে নিন — মাত্র ১ মিনিট।') }}</p>
      </div>

      <div class="bg-primary-fixed border border-primary/20 rounded-xl p-5 space-y-2">
        <h2 class="font-headline text-title-md text-on-primary-fixed inline-flex items-center gap-2">
          <span class="material-symbols-outlined">verified_user</span> {{ __t('মর্যাদার অঙ্গীকার') }}
        </h2>
        <p class="font-body text-body-sm text-on-primary-fixed">{{ __t('হীবায় প্রত্যেকে সম্মানের সাথে কথা বলবেন। সহায়তা গ্রহীতা কখনো অপমানিত হবেন না, কারো পরিচয় অনুমতি ছাড়া শেয়ার হবে না।') }}</p>
      </div>

      @if ($errors->any())
        <div class="rounded-xl border border-error/30 bg-error/5 p-4 font-body text-body-sm text-error" role="alert">
          <ul class="list-disc pl-5 space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ route('onboarding.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
        @csrf

        @if ($baseFields['name']['enabled'])
          <div class="space-y-1.5">
            <label for="name" class="block font-label text-label-md text-on-surface">
              {{ __t($baseFields['name']['label']) }} @if($baseFields['name']['required'])<span class="text-error">*</span>@else<span class="text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>@endif
            </label>
            <input id="name" name="name" type="text" autocomplete="name" @if($baseFields['name']['required']) required minlength="2" @endif maxlength="80"
                   value="{{ old('name', $needsName ? '' : auth()->user()->name) }}"
                   placeholder="{{ __t('আপনার পূর্ণ নাম লিখুন') }}"
                   class="w-full rounded-xl border @error('name') border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20">
            @error('name')<p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>@enderror
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এ নামটি আপনার প্রোফাইলে দেখাবে।') }}</p>
          </div>
        @endif

        @if ($baseFields['location']['enabled'])
          <div class="space-y-1">
            <p class="font-label text-label-md text-on-surface">{{ __t($baseFields['location']['label']) }} @if($baseFields['location']['required'])<span class="text-error">*</span>@else<span class="text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>@endif</p>
            <x-location-cascade :value="auth()->user()" :required="$baseFields['location']['required']" />
            @foreach (['division_id', 'district_id', 'upazila_id', 'union_id'] as $locationKey)
              @error($locationKey)<p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>@enderror
            @endforeach
          </div>
        @endif

        @if ($baseFields['preferred_intent']['enabled'])
          <fieldset class="space-y-2">
            <legend class="font-label text-label-md text-on-surface">{{ __t($baseFields['preferred_intent']['label']) }} @if($baseFields['preferred_intent']['required'])<span class="text-error">*</span>@else<span class="text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>@endif</legend>
            <div class="grid sm:grid-cols-3 gap-2">
              @foreach (['give' => [__t('উপহার দিতে'), 'volunteer_activism'], 'receive' => [__t('সহায়তা নিতে'), 'volunteer_activism'], 'both' => [__t('দুটোই'), 'swap_horiz']] as $val => [$label, $icon])
                <label class="flex items-center gap-2 border border-outline-variant rounded-xl px-4 py-3 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed font-body text-body-sm">
                  <input type="radio" name="preferred_intent" value="{{ $val }}" @checked(old('preferred_intent', 'both') === $val) @if($baseFields['preferred_intent']['required']) required @endif class="w-4 h-4 text-primary">
                  <span class="material-symbols-outlined text-[18px] text-primary">{{ $icon }}</span>{{ $label }}
                </label>
              @endforeach
            </div>
            @error('preferred_intent')<p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>@enderror
          </fieldset>
        @endif

        @foreach ($customFields as $field)
          @continue(!$field['enabled'])
          @php($errorKey = 'custom_fields.'.$field['key'])
          <div class="space-y-1.5">
            @if ($field['type'] === 'checkbox')
              <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
                <input type="hidden" name="custom_fields[{{ $field['key'] }}]" value="0">
                <input type="checkbox" name="custom_fields[{{ $field['key'] }}]" value="1" @checked(old($errorKey, false)) @if($field['required']) required @endif class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
                <span>{{ $field['label'] }} @if($field['required'])<span class="text-error">*</span>@else<span class="text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>@endif</span>
              </label>
            @else
              <label for="custom_{{ $field['key'] }}" class="block font-label text-label-md text-on-surface">
                {{ $field['label'] }} @if($field['required'])<span class="text-error">*</span>@else<span class="text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>@endif
              </label>
              @if ($field['type'] === 'textarea')
                <textarea id="custom_{{ $field['key'] }}" name="custom_fields[{{ $field['key'] }}]" rows="4" maxlength="3000" @if($field['required']) required @endif class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">{{ old($errorKey, data_get(auth()->user()->onboarding_data, $field['key'], '')) }}</textarea>
              @elseif ($field['type'] === 'select')
                <select id="custom_{{ $field['key'] }}" name="custom_fields[{{ $field['key'] }}]" @if($field['required']) required @endif class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
                  <option value="">{{ __t('বেছে নিন') }}</option>
                  @foreach ($field['options'] as $option)
                    <option value="{{ $option }}" @selected((string) old($errorKey, data_get(auth()->user()->onboarding_data, $field['key'], '')) === $option)>{{ $option }}</option>
                  @endforeach
                </select>
              @else
                <input id="custom_{{ $field['key'] }}" name="custom_fields[{{ $field['key'] }}]" type="{{ $field['type'] }}" value="{{ old($errorKey, data_get(auth()->user()->onboarding_data, $field['key'], '')) }}" @if($field['required']) required @endif @if($field['type'] === 'text') maxlength="255" @endif class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
              @endif
            @endif
            @error($errorKey)<p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>@enderror
          </div>
        @endforeach

        @if ($baseFields['accept_charter']['enabled'])
          <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="accept_charter" value="1" @checked(old('accept_charter')) @if($baseFields['accept_charter']['required']) required @endif class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
            <span>{{ __t('আমি') }} <a href="{{ route('legal.show', 'charter') }}" class="text-primary underline">{{ __t('কমিউনিটি সনদ') }}</a> {{ __t('পড়েছি এবং মেনে চলতে সম্মত।') }} @if($baseFields['accept_charter']['required'])<span class="text-error">*</span>@else<span class="text-on-surface-variant">({{ __t('ঐচ্ছিক') }})</span>@endif</span>
          </label>
          @error('accept_charter')<p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>@enderror
        @endif

        <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('শুরু করুন') }}</button>
      </form>
    </div>
  </div>
@endsection
