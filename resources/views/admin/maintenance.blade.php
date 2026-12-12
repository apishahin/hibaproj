@extends('layouts.admin')

@section('content')
<div class="space-y-6">

  {{-- শিরোনাম --}}
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ __t('ব্যাকআপ, রিস্টোর ও ক্যাশে') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('ডাটাবেস ও আপলোড করা ছবির সম্পূর্ণ ব্যাকআপ — এক ক্লিকে ডাউনলোড, আপলোড করে রিস্টোর।') }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.maintenance.storage') }}"
       class="inline-flex items-center gap-2 rounded-xl border border-outline-variant px-4 py-2.5 font-label text-label-md text-on-surface hover:bg-surface-container">
      <span class="material-symbols-outlined text-[18px] text-primary">photo_library</span> {{ __t('ছবি ও স্টোরেজ') }}
    </a>
    <form method="POST" action="{{ route('admin.maintenance.backup') }}">
      @csrf
      <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('নতুন ব্যাকআপ তৈরি করুন') }}
      </button>
    </form>
    </div>
  </div>

  {{-- সিস্টেম কার্ড --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach ([
      [__t('ডাটাবেস'), strtoupper($dbDriver), 'storage'],
      [__t('ক্যাশে'), strtoupper($cacheDriver), 'bolt'],
      [__t('সেশন'), strtoupper($sessionDriver), 'cookie'],
      [__t('সংরক্ষণ ডিস্ক'), strtoupper($storageDisk), 'cloud'],
      ['PHP', $phpVersion, 'code'],
      ['Laravel', $laravelVersion, 'deployed_code'],
      [__t('কিউ'), strtoupper($queueDriver), 'pending_actions'],
      [__t('রাখা হবে'), $keep . __t('টি ব্যাকআপ'), 'inventory'],
    ] as [$label, $value, $icon])
      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-lowest p-3">
        <p class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[15px] text-primary">{{ $icon }}</span>{{ $label }}
        </p>
        <p class="font-label text-label-lg text-on-surface mt-0.5 truncate">{{ $value }}</p>
      </div>
    @endforeach
  </div>

  <div class="grid lg:grid-cols-2 gap-5">

    {{-- ব্যাকআপ তালিকা --}}
    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">folder_zip</span> {{ __t('সংরক্ষিত ব্যাকআপ') }}
      </h2>

      @if ($backups->isEmpty())
        <p class="font-body text-body-sm text-on-surface-variant rounded-lg border border-dashed border-outline-variant p-4">
          {{ __t('এখনো কোনো ব্যাকআপ নেই — উপরের বাটনে চাপ দিলে প্রথম ব্যাকআপ তৈরি হবে (storage/app/backups)।') }}
        </p>
      @else
        <ul class="divide-y divide-outline-variant/60">
          @foreach ($backups as $b)
            <li class="flex items-center gap-2 py-2.5">
              <span class="material-symbols-outlined text-on-surface-variant text-[20px]">archive</span>
              <div class="min-w-0 flex-1">
                <p class="font-label text-label-md text-on-surface truncate">{{ $b['name'] }}</p>
                <p class="font-body text-[12px] text-on-surface-variant">
                  {{ \App\Http\Controllers\Admin\MaintenanceController::humanSize($b['size']) }} ·
                  {{ \Carbon\Carbon::createFromTimestamp($b['at'])->locale(app()->getLocale())->diffForHumans() }}
                </p>
              </div>
              <a href="{{ route('admin.maintenance.download', $b['name']) }}"
                 class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-2.5 py-1.5 font-label text-label-sm hover:bg-surface-container">
                <span class="material-symbols-outlined text-[16px]">download</span> {{ __t('ডাউনলোড') }}
              </a>
              <form method="POST" action="{{ route('admin.maintenance.destroy', $b['name']) }}"
                    onsubmit="return confirm(__t('এই ব্যাকআপটি মুছে ফেলবেন?'))">
                @csrf @method('DELETE')
                <button class="rounded-lg border border-outline-variant px-2 py-1.5 text-error hover:bg-error-container/40" title="{{ __t('মুছুন') }}">
                  <span class="material-symbols-outlined text-[16px]">delete</span>
                </button>
              </form>
            </li>
          @endforeach
        </ul>
      @endif
    </section>

    {{-- রিস্টোর --}}
    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-secondary text-[20px]">restore</span> {{ __t('ব্যাকআপ থেকে রিস্টোর') }}
      </h2>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ __t('রিস্টোর করলে বর্তমান ডাটাবেস ও ছবি প্রতিস্থাপিত হবে। রিস্টোরের আগে একটি স্বয়ংক্রিয় “pre-restore” ব্যাকআপ তৈরি হয়।') }}
      </p>

      <form method="POST" action="{{ route('admin.maintenance.restore') }}" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <div class="space-y-1">
          <label class="block font-label text-label-md text-on-surface">{{ __t('তালিকা থেকে বেছে নিন') }}</label>
          <select name="name" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <option value="">{{ __t('বেছে নিন') }}</option>
            @foreach ($backups as $b)
              <option value="{{ $b['name'] }}">{{ $b['name'] }}</option>
            @endforeach
          </select>
        </div>

        <div class="space-y-1">
          <label class="block font-label text-label-md text-on-surface">{{ __t('অথবা .zip ব্যাকআপ আপলোড করুন') }}</label>
          <input type="file" name="backup" accept=".zip"
                 class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        </div>

        <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
          <input type="checkbox" name="confirm" value="1" class="mt-1 w-4 h-4 rounded text-secondary">
          {{ __t('আমি বুঝেছি — বর্তমান তথ্য প্রতিস্থাপিত হবে') }}
        </label>

        @error('confirm')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
        @error('backup')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror

        <button type="submit" class="inline-flex items-center gap-2 bg-secondary hover:bg-secondary/90 text-on-secondary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">settings_backup_restore</span> {{ __t('রিস্টোর শুরু করুন') }}
        </button>
      </form>
    </section>
  </div>

  {{-- v19 — ইমেইল ও SMS যাচাই --}}
  <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
    <div>
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">forward_to_inbox</span> {{ __t('ইমেইল ও SMS যাচাই করুন') }}
      </h2>
      <p class="font-body text-body-sm text-on-surface-variant mt-1">
        {{ __t('সার্ভারে বসানোর পর একবার টেস্ট পাঠিয়ে নিশ্চিত হয়ে নিন। SMTP তথ্য') }} <a href="{{ route('admin.settings.group', 'mail') }}" class="text-primary hover:underline">{{ __t('সেটিংস → ইমেইল / SMTP') }}</a>{{ __t('SMS তথ্য') }} <a href="{{ route('admin.settings.group', 'otp') }}" class="text-primary hover:underline">{{ __t('সেটিংস → OTP ও SMS') }}</a>।
      </p>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <form method="POST" action="{{ route('admin.maintenance.test-mail') }}" class="rounded-xl border border-outline-variant/70 p-4 space-y-2">
        @csrf
        <label class="font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[18px] text-primary">mail</span> {{ __t('টেস্ট মেইল') }}
        </label>
        <input type="email" name="to" value="{{ auth()->user()->email }}" placeholder="{{ __t('কোন ঠিকানায় পাঠাবেন') }}"
               class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">send</span> {{ __t('মেইল পাঠান') }}
        </button>
      </form>

      <form method="POST" action="{{ route('admin.maintenance.test-sms') }}" class="rounded-xl border border-outline-variant/70 p-4 space-y-2">
        @csrf
        <label class="font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[18px] text-primary">sms</span> {{ __t('টেস্ট SMS') }}
        </label>
        <input type="text" name="phone" value="{{ auth()->user()->phone }}" placeholder="01XXXXXXXXX"
               class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">send</span> {{ __t('SMS পাঠান') }}
        </button>
        <p class="font-body text-[12px] text-on-surface-variant">{{ __t('ডেমো মোড চালু থাকলে বা API key না থাকলে SMS যাবে না — তখন জানিয়ে দেবে।') }}</p>
      </form>
    </div>
  </section>

  {{-- ক্যাশে --}}
  <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
    <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-primary text-[20px]">cleaning_services</span> {{ __t('লারাভেল ক্যাশে পরিষ্কার') }}
    </h2>
    <p class="font-body text-body-sm text-on-surface-variant">
      {{ __t('সেটিংস বা থিম বদলানোর পর পুরোনো ক্যাশে দেখালে এখান থেকে এক ক্লিকে পরিষ্কার করুন।') }}
    </p>
    <div class="flex flex-wrap gap-2">
      @foreach ([
        ['all', __t('সব পরিষ্কার'), 'delete_sweep'],
        ['cache', __t('অ্যাপ্লিকেশন ক্যাশে'), 'memory'],
        ['config', __t('কনফিগ'), 'settings'],
        ['route', __t('রুট'), 'alt_route'],
        ['view', __t('ভিউ'), 'visibility'],
      ] as [$what, $label, $icon])
        <form method="POST" action="{{ route('admin.maintenance.cache') }}">
          @csrf
          <input type="hidden" name="what" value="{{ $what }}">
          <button class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2 font-label text-label-md hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span> {{ $label }}
          </button>
        </form>
      @endforeach
    </div>
    <p class="font-body text-[12px] text-on-surface-variant">
      <span class="material-symbols-outlined text-[14px] align-middle">info</span>
      {{ __t('ডিফল্ট রাখা হবে শেষ') }} {{ $keep }}{{ __t('টি ব্যাকআপ — পরিবর্তন করতে “ব্যাকআপ সংখ্যা” সেটিংসে যান।') }}
    </p>
  </section>
</div>
@endsection
