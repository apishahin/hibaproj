@extends('layouts.member')

@section('content')
  @php
    $user = auth()->user();
    $steps = [
      ['key' => 'photo', 'icon' => 'add_a_photo', 'label' => __t(__t('ছবি'))],
      ['key' => 'info', 'icon' => 'badge', 'label' => __t(__t('তথ্য'))],
      ['key' => 'area', 'icon' => 'pin_drop', 'label' => __t(__t('এলাকা'))],
      ['key' => 'privacy', 'icon' => 'lock', 'label' => __t(__t('গোপনীয়তা'))],
    ];
    $current = $step ?? 0;
  @endphp

  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5" x-data="{ step: {{ $current }} }" x-init="$watch('step', v => history.replaceState({}, '', '{{ route('settings.profile') }}?step=' + v))">

    {{-- উপরে: কে, কতটা পূর্ণ --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-wrap items-center gap-4">
      <x-avatar :user="$user" size="16" ring />
      <div class="min-w-0 flex-1">
        <h1 class="font-headline text-title-md text-on-surface font-bold truncate">{{ content_t($user->name) }}</h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ $user->trustLabel() }} {{ __t('· কার্মা') }} {{ \App\Support\Locale::number($user->karma_points) }}
        </p>
        <div class="flex items-center gap-2 pt-1.5">
          <div class="h-1.5 w-32 rounded-full bg-surface-container-high overflow-hidden" role="progressbar"
               aria-valuenow="{{ $completion['pct'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __t('প্রোফাইল সম্পূর্ণতা') }}">
            <div class="h-full bg-primary rounded-full transition-all" style="width: {{ $completion['pct'] }}%"></div>
          </div>
          <span class="whitespace-nowrap font-label text-[11px] sm:text-label-sm text-on-surface-variant">{{ \App\Support\Locale::number($completion['pct']) }}{{ __t('% সম্পূর্ণ') }}</span>
        </div>
      </div>
      <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px]">dashboard</span> {{ __t('ড্যাশবোর্ড') }}
      </a>
    </section>

    {{-- ৪ ধাপের সূচক — এক ক্লিকেই যেকোনো ধাপে --}}
    <nav aria-label="{{ __t('প্রোফাইলের ধাপ') }}" class="rounded-xl border border-outline-variant bg-surface-container-lowest p-2">
      <ol class="grid grid-cols-4 gap-1">
        @foreach ($steps as $i => $s)
          <li>
            <button type="button" @click="step = {{ $i }}"
                    :aria-current="step === {{ $i }} ? 'step' : null"
                    class="w-full flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 rounded-lg px-2 py-2 font-label text-label-sm transition-colors"
                    :class="step === {{ $i }} ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container'">
              <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[11px] font-bold"
                    :class="step === {{ $i }} ? 'bg-on-primary/20' : 'bg-surface-container-high'">{{ \App\Support\Locale::number($i + 1) }}</span>
              <span class="text-[10px] leading-tight sm:text-label-sm">{{ $s['label'] }}</span>
            </button>
          </li>
        @endforeach
      </ol>
    </nav>

    {{-- ───────── ধাপ ১: ছবি ───────── --}}
    <section x-show="step === 0" x-cloak id="step-0" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">add_a_photo</span> {{ __t('প্রোফাইল ছবি') }}
      </h2>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ __t('ছবি দিলে অন্য সদস্যরা আপনাকে সহজে চিনতে পারেন — হস্তান্তরের সময় আস্থা বাড়ে। ছবি না দিলে সাধারণ ব্যক্তি-আইকন দেখাবে, নামের আদ্যক্ষর নয়।') }}
      </p>

      <div class="flex flex-wrap items-center gap-4">
        <x-avatar :user="$user" size="20" />
        <div class="space-y-2">
          <form method="POST" action="{{ route('settings.profile.photo') }}" enctype="multipart/form-data"
                class="flex flex-wrap items-center gap-2" data-photo-form>
            @csrf
            <input type="file" name="photo" accept="image/*" required id="avatar-input" class="hidden"
                   data-photo-input>
            <label for="avatar-input"
                   class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">upload</span>
              <span data-photo-label>{{ $user->avatar_path ? 'ছবি বদলান' : 'ছবি যোগ করুন' }}</span>
            </label>
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সেভ করুন') }}
            </button>
          </form>
          @if ($user->avatar_path)
            <form method="POST" action="{{ route('settings.profile.photo.destroy') }}">
              @csrf @method('DELETE')
              <button class="font-label text-label-md text-error hover:underline inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">delete</span> {{ __t('ছবি সরিয়ে ফেলুন') }}
              </button>
            </form>
          @endif
          <p class="font-body text-[12px] text-on-surface-variant">{{ __t('JPG/PNG/WebP · ৫ MB পর্যন্ত · ছবি নিজে থেকেই ছোট হয়ে সেভ হবে।') }}</p>
        </div>
      </div>

      {{-- ছবি বাছাইয়ের সাথে সাথে প্রিভিউ — সেভ করার আগেই দেখে নিন --}}
      <div id="avatar-preview" class="hidden items-center gap-3 rounded-xl bg-surface-container-low px-4 py-3">
        <img id="avatar-preview-img" src="" alt="{{ __t('নির্বাচিত ছবি') }}" class="w-16 h-16 rounded-full object-cover border border-outline-variant">
        <span class="font-body text-body-sm text-on-surface-variant">{{ __t('ছবিটি ঠিক থাকলে “সেভ করুন” চাপুন।') }}</span>
      </div>

      <div class="flex justify-end pt-1">
        <button type="button" @click="step = 1" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          {{ __t('পরের ধাপ') }} <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </button>
      </div>
    </section>

    {{-- ───────── ধাপ ২: তথ্য ───────── --}}
    <section x-show="step === 1" x-cloak id="step-1" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">badge</span> {{ __t('মূল তথ্য') }}
      </h2>

      <form method="POST" action="{{ route('settings.profile.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <input type="hidden" name="step" value="1">

        <x-form.field name="name" label="{{ __t('পূর্ণ নাম') }}" required :value="$user->name" />
        <div class="grid sm:grid-cols-2 gap-4">
          <x-form.field name="phone" label="{{ __t('মোবাইল নম্বর') }}" required :value="$user->phone" hint="{{ __t('পাবলিক প্রোফাইলে দেখানো হবে না') }}" />
          <x-form.field name="email" label="{{ __t('ইমেইল') }}" type="email" :value="$user->email" />
        </div>

        <div class="space-y-1">
          <label for="bio" class="block font-label text-label-md text-on-surface">{{ __t('সংক্ষিপ্ত পরিচিতি (ঐচ্ছিক)') }}</label>
          <textarea id="bio" name="bio" rows="2" maxlength="280" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md"
                    placeholder="{{ __t('যেমন: ধানমন্ডির বাসিন্দা, বই ও খেলনার জিনিস উপহার দিতে ভালোবাসি।') }}">{{ old('bio', $user->bio ?? '') }}</textarea>
          <p class="font-body text-[12px] text-on-surface-variant">{{ __t('এটি আপনার সর্বজনীন দাতা-প্রোফাইলে দেখা যাবে — ফোন/ঠিকানা লিখবেন না।') }}</p>
        </div>

        @php($privateOnboardingFields = $onboardingFields ?? [])
        @if (count($privateOnboardingFields) || count($orphanOnboardingAnswers ?? []) || array_key_exists('_community_charter_accepted', $user->onboarding_data ?? []))
          <section class="rounded-xl border border-outline-variant bg-surface-container-low p-4 space-y-4">
            <div>
              <h3 class="font-label text-label-md text-on-surface inline-flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-primary">lock</span>{{ __t('ব্যক্তিগত onboarding তথ্য') }}</h3>
              <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এই উত্তরগুলো শুধু আপনি ও অনুমতিপ্রাপ্ত অ্যাডমিন দেখতে পারবেন; public profile-এ দেখানো হয় না।') }}</p>
            </div>
            @foreach ($privateOnboardingFields as $field)
              @php($answerKey = 'custom_fields.'.$field['key'])
              @php($answerValue = old($answerKey, data_get($user->onboarding_data, $field['key'], '')))
              <div class="space-y-1.5">
                @if ($field['type'] === 'checkbox')
                  <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
                    <input type="hidden" name="custom_fields[{{ $field['key'] }}]" value="0">
                    <input type="checkbox" name="custom_fields[{{ $field['key'] }}]" value="1" @checked((bool) $answerValue) class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
                    <span>{{ $field['label'] }}</span>
                  </label>
                @else
                  <label for="profile_custom_{{ $field['key'] }}" class="block font-label text-label-sm text-on-surface">{{ $field['label'] }} @unless($field['enabled'])<span class="font-body text-[11px] text-on-surface-variant">({{ __t('onboarding-এ লুকানো') }})</span>@endunless</label>
                  @if ($field['type'] === 'textarea')
                    <textarea id="profile_custom_{{ $field['key'] }}" name="custom_fields[{{ $field['key'] }}]" rows="3" maxlength="3000" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">{{ $answerValue }}</textarea>
                  @elseif ($field['type'] === 'select')
                    <select id="profile_custom_{{ $field['key'] }}" name="custom_fields[{{ $field['key'] }}]" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
                      <option value="">{{ __t('— ফাঁকা —') }}</option>
                      @foreach ($field['options'] as $option)<option value="{{ $option }}" @selected((string) $answerValue === $option)>{{ $option }}</option>@endforeach
                    </select>
                  @else
                    <input id="profile_custom_{{ $field['key'] }}" type="{{ in_array($field['type'], ['number', 'date'], true) ? $field['type'] : 'text' }}" name="custom_fields[{{ $field['key'] }}]" value="{{ $answerValue }}" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
                  @endif
                @endif
                @error($answerKey)<p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>@enderror
              </div>
            @endforeach
            @foreach (($orphanOnboardingAnswers ?? []) as $key => $value)
              <div class="space-y-1.5">
                <label for="private_legacy_{{ $loop->index }}" class="block font-label text-label-sm text-on-surface">{{ __t('সংরক্ষিত/সরানো ফিল্ড') }} <code class="font-mono text-[11px]">{{ $key }}</code></label>
                <textarea id="private_legacy_{{ $loop->index }}" name="legacy_answers[{{ $key }}]" rows="2" maxlength="3000" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">{{ old('legacy_answers.'.$key, is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE)) }}</textarea>
              </div>
            @endforeach
            @if (array_key_exists('_community_charter_accepted', $user->onboarding_data ?? []))
              <p class="font-body text-body-sm text-on-surface-variant">{{ __t('কমিউনিটি সনদে সম্মতি:') }} <strong>{{ data_get($user->onboarding_data, '_community_charter_accepted') ? __t('হ্যাঁ') : __t('না') }}</strong></p>
            @endif
          </section>
        @endif

        {{-- এবার এলাকার ধাপে যেতে হবে — নিচের ধাপ ৩ --}}
        <div class="flex flex-wrap justify-between gap-2 pt-1">
          <button type="button" @click="step = 0" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> {{ __t('পেছনে') }}
          </button>
          <div class="flex gap-2">
            <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ') }}
            </button>
            <button type="button" @click="step = 2" class="inline-flex items-center gap-1.5 rounded-xl border border-primary text-primary px-4 py-2.5 font-label text-label-md">
              {{ __t('পরের ধাপ') }} <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
          </div>
        </div>
      </form>
    </section>

    {{-- ───────── ধাপ ৩: এলাকা ───────── --}}
    <section x-show="step === 2" x-cloak id="step-2" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">pin_drop</span> {{ __t('আপনার এলাকা') }}
      </h2>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ __t('এলাকা দিলে কাছের উপহার আগে দেখতে পাবেন। ঠিকানা কখনো প্রকাশ্যে দেখানো হয় না — শুধু জেলা/উপজেলা।') }}
      </p>

      <form method="POST" action="{{ route('settings.profile.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <input type="hidden" name="step" value="2">
        <input type="hidden" name="name" value="{{ content_t($user->name) }}">
        <input type="hidden" name="phone" value="{{ $user->phone }}">
        <input type="hidden" name="email" value="{{ $user->email }}">

        <x-location-cascade :value="$user" />

        <div class="flex flex-wrap justify-between gap-2 pt-1">
          <button type="button" @click="step = 1" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> {{ __t('পেছনে') }}
          </button>
          <div class="flex gap-2">
            <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ') }}
            </button>
            <button type="button" @click="step = 3" class="inline-flex items-center gap-1.5 rounded-xl border border-primary text-primary px-4 py-2.5 font-label text-label-md">
              {{ __t('পরের ধাপ') }} <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
          </div>
        </div>
      </form>
    </section>

    {{-- ───────── ধাপ ৪: গোপনীয়তা ও নিরাপত্তা ───────── --}}
    <section x-show="step === 3" x-cloak id="step-3" class="space-y-4">
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">lock</span> {{ __t('গোপনীয়তা') }}
        </h2>
        <form method="POST" action="{{ route('settings.profile.update') }}" class="space-y-3">
          @csrf @method('PUT')
          <input type="hidden" name="step" value="3">
          <input type="hidden" name="name" value="{{ content_t($user->name) }}">
          <input type="hidden" name="phone" value="{{ $user->phone }}">
          <input type="hidden" name="email" value="{{ $user->email }}">
          <input type="hidden" name="division_id" value="{{ $user->division_id }}">
          <input type="hidden" name="district_id" value="{{ $user->district_id }}">
          <input type="hidden" name="bio" value="{{ $user->bio ?? '' }}">
          <input type="hidden" name="privacy_step" value="1">

          <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="show_phone" value="1" @checked($user->show_phone) class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
            <span>{{ __t('হস্তান্তরের সময় প্রমাণিত দাতা/গ্রহীতাকে ফোন নম্বর দেখানোর অনুমতি দিন') }}</span>
          </label>

          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ করুন') }}
          </button>
        </form>
      </div>

      {{-- পাসওয়ার্ড --}}
      @php($needsPassword = $user->needsPassword())
      @if ($needsPassword)
        <form method="POST" action="{{ route('settings.password.set') }}" class="bg-secondary-container/30 border border-secondary/30 rounded-xl p-6 space-y-3">
          @csrf @method('PUT')
          <h3 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary">lock_open</span> {{ __t('পাসওয়ার্ড সেট করুন') }}
          </h3>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('আপনি OTP/Google দিয়ে ঢুকেছেন — চাইলে পাসওয়ার্ডও সেট করে রাখুন।') }}</p>
          <div class="grid sm:grid-cols-2 gap-4">
            <x-form.field name="password" label="{{ __t('নতুন পাসওয়ার্ড') }}" type="password" required hint="{{ __t('কমপক্ষে ৮ অক্ষর') }}" />
            <x-form.field name="password_confirmation" label="{{ __t('নিশ্চিত করুন') }}" type="password" required />
          </div>
          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('পাসওয়ার্ড সেভ করুন') }}
          </button>
        </form>
      @else
        <form method="POST" action="{{ route('settings.password.update') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          @csrf @method('PUT')
          <h3 class="font-headline text-title-sm text-on-surface">{{ __t('পাসওয়ার্ড পরিবর্তন') }}</h3>
          <x-form.field name="current_password" label="{{ __t('বর্তমান পাসওয়ার্ড') }}" type="password" required />
          <div class="grid sm:grid-cols-2 gap-4">
            <x-form.field name="password" label="{{ __t('নতুন পাসওয়ার্ড') }}" type="password" required hint="{{ __t('কমপক্ষে ৮ অক্ষর') }}" />
            <x-form.field name="password_confirmation" label="{{ __t('নিশ্চিত করুন') }}" type="password" required />
          </div>
          <button class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">key</span> {{ __t('পাসওয়ার্ড হালনাগাদ') }}
          </button>
        </form>
      @endif

      {{-- বিপদ অঞ্চল --}}
      <section class="rounded-xl border border-error/40 bg-error-container/20 p-6 space-y-4" x-data="{ open: false }">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div>
            <h3 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
              <span class="material-symbols-outlined text-error">delete_forever</span> {{ __t('অ্যাকাউন্ট মুছে ফেলা') }}
            </h3>
            <p class="font-body text-body-sm text-on-surface-variant mt-1">
              {{ __t('মুছে ফেললে নাম, মোবাইল, ইমেইল ও প্রকাশিত উপহার সরে যাবে — আর ঢোকা যাবে না। ফেরানো যায় না।') }}
            </p>
          </div>
          <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'"
                  class="inline-flex items-center gap-1.5 rounded-xl border border-error/50 text-error px-4 py-2 font-label text-label-md hover:bg-error/10">
            <span class="material-symbols-outlined text-[18px]" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
            <span x-text="open ? __t('বন্ধ করুন') : __t('মুছে ফেলতে চাই')">{{ __t('মুছে ফেলতে চাই') }}</span>
          </button>
        </div>

        <form x-show="open" x-cloak method="POST" action="{{ route('settings.account.destroy') }}" class="space-y-4 pt-2 border-t border-error/30"
              onsubmit="return confirm(__t('আপনি কি নিশ্চিত? অ্যাকাউন্ট মুছে ফেললে আর ফেরানো যাবে না।'))">
          @csrf @method('DELETE')
          @if ($needsPassword)
            <x-form.field name="phone_confirm" label="{{ __t('নিশ্চিত করুন — আপনার মোবাইল নম্বর লিখুন') }}" required :value="''" :hint="$user->phone" />
          @else
            <x-form.field name="password" label="{{ __t('নিশ্চিত করুন — আপনার পাসওয়ার্ড দিন') }}" type="password" required />
          @endif
          <label class="flex items-start gap-2.5 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="confirm" value="1" required class="mt-0.5 w-4 h-4 rounded border-outline text-error">
            <span>{{ __t('আমি বুঝেছি — অ্যাকাউন্ট ও উপহারের তালিকা মুছে যাবে, এটি ফেরানো যাবে না।') }}</span>
          </label>
          <button class="inline-flex items-center gap-2 bg-error text-on-error rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">delete_forever</span> {{ __t('স্থায়ীভাবে মুছে ফেলুন') }}
          </button>
        </form>
      </section>
    </section>
  </div>

  @push('scripts')
  <script>
    // ছবি বাছাইয়ের সাথে সাথে প্রিভিউ
    (() => {
      const input = document.querySelector('[data-photo-input]');
      const box = document.getElementById('avatar-preview');
      const img = document.getElementById('avatar-preview-img');
      input?.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) { box?.classList.add('hidden'); return; }
        if (file.size > 5 * 1024 * 1024) {
          window.hibaToast?.(__t('ছবিটি ৫ MB-এর কম হতে হবে।'), true);
          input.value = '';
          return;
        }
        img.src = URL.createObjectURL(file);
        box?.classList.remove('hidden');
        box?.classList.add('flex');
        const label = document.querySelector('[data-photo-label]');
        if (label) label.textContent = __t('অন্য ছবি বাছুন');
      });
    })();
  </script>
  @endpush
@endsection
