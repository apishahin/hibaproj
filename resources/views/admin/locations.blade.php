@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach (['divisions' => __t('বিভাগ'), 'districts' => __t('জেলা'), 'upazilas' => __t('উপজেলা'), 'unions' => __t('ইউনিয়ন')] as $key => $label)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
          <p class="font-body text-body-sm text-on-surface-variant">{{ $label }}</p>
          <p class="font-display text-headline-md text-on-surface tabular-nums">{{ number_format($counts[$key]) }}</p>
        </div>
      @endforeach
    </div>

    <form method="POST" action="{{ route('admin.locations.settings') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      @csrf
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('ফিল্ড দৃশ্যমানতা ও বাধ্যতামূলক নিয়ম') }}</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-left font-body text-body-sm">
          <thead class="text-on-surface-variant">
            <tr><th class="py-2">{{ __t('স্তর') }}</th><th class="py-2">{{ __t('দেখানো হবে') }}</th><th class="py-2">{{ __t('বাধ্যতামূলক') }}</th></tr>
          </thead>
          <tbody>
            @foreach (['division' => __t('বিভাগ'), 'district' => __t('জেলা'), 'upazila' => __t('উপজেলা'), 'union' => __t('ইউনিয়ন')] as $level => $label)
              @php $setting = $settings[$level] ?? null; @endphp
              <tr class="border-t border-outline-variant/60">
                <td class="py-2 font-label text-on-surface">{{ $label }}</td>
                <td class="py-2"><input type="checkbox" name="visible_{{ $level }}" value="1" @checked($setting?->is_visible) class="w-4 h-4 rounded border-outline text-primary"></td>
                <td class="py-2"><input type="checkbox" name="mandatory_{{ $level }}" value="1" @checked($setting?->is_mandatory) class="w-4 h-4 rounded border-outline text-primary"></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">save</span> {{ __t('সংরক্ষণ') }}
      </button>
    </form>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-2">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('বিভাগসমূহ') }}</h2>
        <a href="{{ route('admin.locations.manage') }}" class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-xl px-4 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">edit_location_alt</span> {{ __t('লোকেশন যোগ/সম্পাদনা') }}
        </a>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-2">
        @foreach ($divisions as $division)
          <div class="bg-surface-container rounded-lg p-3">
            <p class="font-label text-label-lg text-on-surface">{{ place($division) }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $division->districts_count }} {{ __t('জেলা') }}</p>
          </div>
        @endforeach
      </div>
    </section>
  </div>
@endsection
