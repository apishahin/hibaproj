@extends('layouts.admin')

@section('content')
<div class="space-y-6">

  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ __t('ছবি ও স্টোরেজ') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ __t('কোয়ালিটি ঠিক রেখে ছবির সাইজ ছোট রাখা হয় — সাইট দ্রুত চলে, স্টোরেজ বাঁচে।') }}
      </p>
    </div>
    <form method="POST" action="{{ route('admin.maintenance.recompress') }}">
      @csrf
      <input type="hidden" name="limit_kb" value="{{ $limitKb }}">
      <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">compress</span> {{ __t('পুরোনো বড় ছবি ছোট করুন') }}
      </button>
    </form>
  </div>

  {{-- সারসংক্ষেপ --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach ([
      [__t('মোট জায়গা'), \App\Http\Controllers\Admin\MaintenanceController::humanSize($total), 'storage'],
      [__t('ছবির সংখ্যা'), \App\Support\Locale::number(array_sum(array_column($groups, 'count'))), 'photo_library'],
      [__t('বড় ছবি (>').$limitKb.__t('KB)'), \App\Support\Locale::number($bigCount), 'warning'],
      [__t('ব্যাকআপ ফাইল'), \App\Support\Locale::number($backupCount), 'archive'],
    ] as [$label, $value, $icon])
      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-lowest p-3">
        <p class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[15px] text-primary">{{ $icon }}</span>{{ $label }}
        </p>
        <p class="font-label text-label-lg text-on-surface mt-0.5 truncate">{{ $value }}</p>
      </div>
    @endforeach
  </div>

  {{-- ফোল্ডারভিত্তিক হিসাব --}}
  <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
    <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-primary text-[20px]">folder</span> {{ __t('কোনো ফোল্ডারে কত') }}
    </h2>

    @if (empty($groups))
      <p class="font-body text-body-sm text-on-surface-variant rounded-lg border border-dashed border-outline-variant p-4">
        {{ __t('এখনো কোনো আপলোড করা ছবি নেই।') }}
      </p>
    @else
      @php $maxSize = max(array_column($groups, 'size')) ?: 1; @endphp
      <ul class="space-y-2.5">
        @foreach ($groups as $g)
          <li class="space-y-1">
            <div class="flex items-center justify-between gap-2 font-body text-body-sm">
              <span class="font-label text-label-md text-on-surface">{{ $g['name'] }}</span>
              <span class="text-on-surface-variant">
                {{ \App\Support\Locale::number($g['count']) }}টি ·
                {{ \App\Http\Controllers\Admin\MaintenanceController::humanSize($g['size']) }}
                @if ($g['big'] > 0)
                  · <span class="text-secondary">{{ \App\Support\Locale::number($g['big']) }}{{ __t('টি বড়') }}</span>
                @endif
              </span>
            </div>
            <div class="h-2 rounded-full bg-surface-container overflow-hidden">
              <div class="h-full rounded-full bg-primary" style="width: {{ max(4, round($g['size'] / $maxSize * 100)) }}%"></div>
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </section>

  {{-- বর্তমান সেটিংস --}}
  <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
    <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
      <span class="material-symbols-outlined text-primary text-[20px]">tune</span> {{ __t('এখন যে নিয়মে ছবি সেভ হচ্ছে') }}
    </h2>
    <div class="grid sm:grid-cols-3 gap-3 font-body text-body-sm">
      <div class="rounded-lg bg-surface-container-low px-3 py-2">
        <p class="text-on-surface-variant text-[12px]">{{ __t('বড় পাশ সর্বোচ্চ') }}</p>
        <p class="font-label text-label-lg text-on-surface">{{ $maxSide }} px</p>
      </div>
      <div class="rounded-lg bg-surface-container-low px-3 py-2">
        <p class="text-on-surface-variant text-[12px]">{{ __t('JPEG/WebP কোয়ালিটি') }}</p>
        <p class="font-label text-label-lg text-on-surface">{{ $quality }}</p>
      </div>
      <div class="rounded-lg bg-surface-container-low px-3 py-2">
        <p class="text-on-surface-variant text-[12px]">{{ __t('ছোট করা হবে যেসব') }}</p>
        <p class="font-label text-label-lg text-on-surface">{{ $limitKb }} {{ __t('KB-এর বেশি') }}</p>
      </div>
    </div>
    <p class="font-body text-[12px] text-on-surface-variant">
      <span class="material-symbols-outlined text-[14px] align-middle">info</span>
      {{ __t('মান বদলাতে') }} <a href="{{ url('/admin/settings/media') }}" class="text-primary hover:underline">{{ __t('সেটিংস → ছবি ও স্টোরেজ') }}</a>{{ __t('। পুরোনো ছবিগুলো একবার “ছোট করুন” চাপলেই সব জায়গায় প্রযোজ্য হবে — ডাটাবেসের লিংক অটুট থাকবে।') }}
    </p>
  </section>
</div>
@endsection
