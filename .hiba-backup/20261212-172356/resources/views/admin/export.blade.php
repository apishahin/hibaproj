@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div>
      <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ __t('এক্সেল / CSV রপ্তানি') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ __t('হিসাব রাখতে বা অফিসে পাঠাতে তালিকা নামিয়ে নিন। ফাইলটি Excel-এ সোজা খোলে — বাংলা লেখা ঠিক দেখাবে।') }}
      </p>
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
      @foreach ($datasets as $key => $label)
        <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
          <div class="flex items-start justify-between gap-2">
            <div>
              <h2 class="font-headline text-title-md text-on-surface font-bold">{{ $label }}</h2>
              <p class="font-body text-body-sm text-on-surface-variant mt-0.5">
                {{ \App\Support\Locale::number($counts[$key] ?? 0) }}{{ __t('টি রেকর্ড') }}
              </p>
            </div>
            <span class="material-symbols-outlined text-primary text-[26px]">table_view</span>
          </div>

          <a href="{{ route('admin.export.download', $key) }}"
             class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">download</span> {{ __t('CSV নামান') }}
          </a>
        </section>
      @endforeach
    </div>

    <section class="rounded-xl border border-outline-variant bg-surface-container-low p-4 font-body text-body-sm text-on-surface-variant space-y-1">
      <p class="font-label text-on-surface inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[18px] text-primary">info</span> {{ __t('যা মনে রাখবেন') }}
      </p>
      <p>{{ __t('· ফাইলে UTF-8 BOM দেওয়া আছে, তাই Excel-এ বাংলা ভাঙবে না। Google Sheets-এও সরাসরি খুলবে।') }}</p>
      <p>{{ __t('· প্রতিটি রপ্তানি অডিট লগে যায় — কে, কখন, কত সারি নামিয়েছেন।') }}</p>
      <p>{{ __t('· নাম্বার ও ইমেইল কলামে Excel সূত্র হিসেবে পড়ার ঝুঁকি এড়ানো হয়েছে।') }}</p>
    </section>
  </div>
@endsection
