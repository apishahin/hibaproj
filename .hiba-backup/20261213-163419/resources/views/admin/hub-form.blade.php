@extends('layouts.admin')

@section('content')
  @php
    $isEdit = $hub->exists;
    $days = ['sat' => __t(__t('শনিবার')), 'sun' => __t(__t('রবিবার')), 'mon' => __t(__t('সোমবার')), 'tue' => __t(__t('মঙ্গলবার')), 'wed' => __t(__t('বুধবার')), 'thu' => __t(__t('বৃহস্পতিবার')), 'fri' => __t(__t('শুক্রবার'))];
    $openDays = old('open_days', $hub->open_days ?: array_keys($days));
    $picked = old('amenities', $hub->amenities ?: []);
  @endphp

  <form method="POST" action="{{ route('admin.hubs.store', $isEdit ? $hub : null) }}" enctype="multipart/form-data" class="space-y-5 max-w-4xl">
    @csrf

    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ $isEdit ? 'হাব সম্পাদনা' : 'নতুন সেফ হাব' }}</h1>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সদস্যরা এই তথ্য দেখে হস্তান্তরের জায়গা বেছে নেবেন।') }}</p>
      </div>
      <a href="{{ route('admin.hubs') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md hover:bg-surface-container">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> {{ __t('তালিকায় ফিরুন') }}
      </a>
    </div>

    @if ($errors->any())
      <div class="rounded-xl border border-error/40 bg-error-container/30 p-4 font-body text-body-sm text-on-surface">
        <ul class="list-disc pl-5 space-y-0.5">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">info</span> {{ __t('মূল তথ্য') }}
      </h2>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="name_bn" label="{{ __t('হাবের নাম (বাংলা)') }}" required :value="$hub->name_bn" />
        <x-form.field name="name_en" label="{{ __t('নাম (English, ঐচ্ছিক)') }}" :value="$hub->name_en" />
      </div>

      <x-form.field name="address_bn" label="{{ __t('ঠিকানা') }}" :value="$hub->address_bn" />
      <x-form.field name="address_landmark_bn" label="{{ __t('কাছাকাছি চেনা জায়গা (ল্যান্ডমার্ক)') }}" :value="$hub->address_landmark_bn" />

      <div class="space-y-1">
        <label for="summary_bn" class="block font-label text-label-md text-on-surface">{{ __t('সংক্ষিপ্ত পরিচিতি') }}</label>
        <textarea id="summary_bn" name="summary_bn" rows="3" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md"
                  placeholder="{{ __t('যেমন: কমিউনিটি সেন্টারের সামনে, নিরাপত্তা প্রহরী আছে, প্রতিদিন সন্ধ্যা ৬টা পর্যন্ত খোলা।') }}">{{ old('summary_bn', $hub->summary_bn) }}</textarea>
        <p class="font-body text-[12px] text-on-surface-variant">{{ __t('এটি পাবলিক প্রোফাইলে দেখানো হবে।') }}</p>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="phone" label="{{ __t('ফোন (ঐচ্ছিক)') }}" :value="$hub->phone" />
        <x-form.field name="contact_note" label="{{ __t('যোগাযোগের নোট (যেমন: দুপুরে কল করবেন না)') }}" :value="$hub->contact_note" />
      </div>
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">location_on</span> {{ __t('অবস্থান') }}
      </h2>

      <div class="grid sm:grid-cols-2 gap-4">
        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface">{{ __t('জেলা') }}</span>
          <select name="district_id" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <option value="">{{ __t('বেছে নিন') }}</option>
            @foreach ($districts as $d)
              <option value="{{ $d->id }}" @selected((int) old('district_id', $hub->district_id) === $d->id)>{{ place($d) }}</option>
            @endforeach
          </select>
        </label>
        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface">{{ __t('উপজেলা') }}</span>
          <select name="upazila_id" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <option value="">{{ __t('বেছে নিন') }}</option>
            @foreach ($upazilas as $u)
              <option value="{{ $u->id }}" @selected((int) old('upazila_id', $hub->upazila_id) === $u->id)>{{ place($u) }}</option>
            @endforeach
          </select>
          <span class="block font-body text-[12px] text-on-surface-variant">{{ __t('জেলা বদলে সেভ করলে উপজেলার তালিকা হালনাগাদ হবে।') }}</span>
        </label>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="latitude" label="{{ __t('অক্ষাংশ (latitude)') }}" :value="$hub->latitude" hint="{{ __t('ম্যাপে পিন বসাতে — যেমন 23.8103') }}" />
        <x-form.field name="longitude" label="{{ __t('দ্রাঘিমাংশ (longitude)') }}" :value="$hub->longitude" hint="{{ __t('যেমন 90.4125') }}" />
      </div>
      @if ($hub->latitude && $hub->longitude)
        <a href="{{ $hub->mapUrl() }}" target="_blank" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
          <span class="material-symbols-outlined text-[18px]">map</span> {{ __t('ম্যাপে দেখুন') }}
        </a>
      @endif
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">schedule</span> {{ __t('খোলার সময় ও ধারণক্ষমতা') }}
      </h2>

      <div class="grid sm:grid-cols-3 gap-4">
        <x-form.field name="operating_hours" label="{{ __t('লেখা হিসেবে সময়') }}" :value="$hub->operating_hours" hint="{{ __t('যেমন: প্রতিদিন সকাল ৯টা – সন্ধ্যা ৬টা') }}" />
        <x-form.field name="opens_at" label="{{ __t('খোলে') }}" type="time" :value="$hub->opens_at" />
        <x-form.field name="closes_at" label="{{ __t('বন্ধ হয়') }}" type="time" :value="$hub->closes_at" />
      </div>

      <div class="space-y-1.5">
        <p class="font-label text-label-md text-on-surface">{{ __t('কোন কোন দিন খোলা') }}</p>
        <div class="flex flex-wrap gap-2">
          @foreach ($days as $key => $label)
            <label class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant px-3 py-1.5 font-body text-body-sm">
              <input type="checkbox" name="open_days[]" value="{{ $key }}" @checked(in_array($key, (array) $openDays, true)) class="w-4 h-4 rounded border-outline text-primary">
              {{ $label }}
            </label>
          @endforeach
        </div>
      </div>

      <div class="grid sm:grid-cols-3 gap-4">
        <x-form.field name="max_daily_capacity" label="{{ __t('দৈনিক ধারণক্ষমতা (হস্তান্তর)') }}" type="number" :value="$hub->max_daily_capacity ?? 10" />
        <x-form.field name="authorized_tables" label="{{ __t('টেবিল সংখ্যা') }}" type="number" :value="$hub->authorized_tables ?? 4" />
        <label class="block space-y-1">
          <span class="block font-label text-label-md text-on-surface">{{ __t('দায়িত্বরত মধ্যস্থতাকারী') }}</span>
          <select name="assigned_mediator_id" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <option value="">{{ __t('নির্ধারিত নয়') }}</option>
            @foreach ($mediators as $m)
              <option value="{{ $m->id }}" @selected((int) old('assigned_mediator_id', $hub->assigned_mediator_id) === $m->id)>{{ content_t($m->name) }}</option>
            @endforeach
          </select>
        </label>
      </div>
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">photo_camera</span> {{ __t('ছবি ও সুবিধা') }}
      </h2>

      <div class="grid sm:grid-cols-2 gap-4 items-start">
        <div class="space-y-2">
          @if ($hub->coverUrl())
            <img src="{{ $hub->coverUrl() }}" alt="" class="h-32 rounded-lg border border-outline-variant object-cover">
          @endif
          <label class="block space-y-1">
            <span class="block font-label text-label-md text-on-surface">{{ __t('হাবের ছবি') }}</span>
            <input type="file" name="cover" accept="image/*" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            <span class="block font-body text-[12px] text-on-surface-variant">{{ __t('ছবি নিজে থেকে ছোট হয়ে সেভ হবে (সর্বোচ্চ ১৬০০px)।') }}</span>
          </label>
        </div>

        <div class="space-y-1.5">
          <p class="font-label text-label-md text-on-surface">{{ __t('যা যা আছে') }}</p>
          <div class="grid grid-cols-1 gap-1.5">
            @foreach ($amenities as $key => $label)
              <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="amenities[]" value="{{ $key }}" @checked(in_array($key, (array) $picked, true)) class="w-4 h-4 rounded border-outline text-primary">
                {{ $label }}
              </label>
            @endforeach
          </div>
        </div>
      </div>

      <div class="flex flex-wrap gap-4 font-body text-body-sm">
        @foreach (['has_canopy' => __t('ছাউনি আছে'), 'is_step_free' => __t('সিঁড়ি ছাড়া প্রবেশ'), 'has_wheelchair_access' => __t('হুইলচেয়ার প্রবেশ'), 'has_cctv_coverage' => __t('সিসিটিভি আছে')] as $key => $label)
          <label class="inline-flex items-center gap-1.5">
            <input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $hub->{$key})) class="w-4 h-4 rounded border-outline text-primary">
            {{ $label }}
          </label>
        @endforeach
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="daylight_rating_pct" label="{{ __t('দিনের আলো (%)') }}" type="number" :value="$hub->daylight_rating_pct ?? 70" />
        <x-form.field name="safety_audit_score" label="{{ __t('নিরাপত্তা অডিট স্কোর (৫-এর মধ্যে)') }}" :value="$hub->safety_audit_score ?? 0" />
      </div>

      <label class="inline-flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $hub->is_active ?? true)) class="w-4 h-4 rounded border-outline text-primary">
        {{ __t('হাবটি চালু আছে (সদস্যরা তালিকায় দেখবেন)') }}
      </label>
    </section>

    <div class="flex flex-wrap gap-2">
      <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-6 py-3 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ করুন') }}
      </button>
      <a href="{{ route('admin.hubs') }}" class="inline-flex items-center gap-2 rounded-xl border border-outline-variant px-5 py-3 font-label text-label-md hover:bg-surface-container">{{ __t('বাতিল') }}</a>
    </div>
  </form>
@endsection
