@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      @foreach ($groups as $key => $g)
        <a href="{{ url('/admin/settings/' . $key) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  {{ $key === $group ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container' }}">
          <span class="material-symbols-outlined text-[18px]">{{ $g['icon'] }}</span> {{ __t($g['label']) }}
        </a>
      @endforeach
    </div>

    <form method="POST" action="{{ url('/admin/settings/' . $group) }}" class="space-y-6">
      @csrf

      {{-- হেডার নেভিগেশন --}}
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2 pb-3 border-b border-outline-variant w-full">
          <span class="material-symbols-outlined text-primary">menu</span> {{ __t('হেডার নেভিগেশন') }}
        </h2>
        <div class="space-y-2">
          @foreach ($navLinks as $i => $link)
            <div class="grid sm:grid-cols-[1fr_1fr_auto] gap-2 items-center bg-surface-container-low rounded-xl p-3">
              <input name="navlinks[{{ $i }}][label]" value="{{ $link['label'] }}" placeholder="{{ __t('নাম') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <input name="navlinks[{{ $i }}][route]" value="{{ $link['route'] }}" placeholder="{{ __t('route নাম') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
              <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="navlinks[{{ $i }}][visible]" value="1" @checked($link['visible'] ?? true) class="w-4 h-4 rounded border-outline text-primary"> {{ __t('দেখাও') }}
              </label>
            </div>
          @endforeach
          <div class="grid sm:grid-cols-[1fr_1fr_auto] gap-2 items-center bg-surface-container/60 border border-dashed border-outline-variant rounded-xl p-3">
            <input name="navlinks[{{ count($navLinks) }}][label]" placeholder="{{ __t('নতুন লিংকের নাম') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <input name="navlinks[{{ count($navLinks) }}][route]" placeholder="{{ __t('route নাম (যেমন pages.how)') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
            <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
              <input type="checkbox" name="navlinks[{{ count($navLinks) }}][visible]" value="1" class="w-4 h-4 rounded border-outline text-primary"> {{ __t('দেখাও') }}
            </label>
          </div>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ __t('অ্যাডমিন-তৈরি পেজগুলো হেডারে স্বয়ংক্রিয়ভাবে যুক্ত হয় — পেজ ফর্মে "হেডার মেনুতে দেখাও" টিক দিলেই হবে (') }}{{ $pageRoutes->count() }} {{ __t('টি পেজ মেনুতে আছে)।') }}
        </p>
      </section>

      {{-- ইউজার আইকন মেনু --}}
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2 pb-3 border-b border-outline-variant w-full">
          <span class="material-symbols-outlined text-primary">account_circle</span> {{ __t('ইউজার আইকনের মেনু') }}
        </h2>
        <div class="space-y-2">
          @foreach ($menuItems as $i => $item)
            <div class="grid sm:grid-cols-[1fr_1fr_1fr_auto] gap-2 items-center bg-surface-container-low rounded-xl p-3">
              <input name="usermenu[{{ $i }}][label]" value="{{ $item['label'] }}" placeholder="{{ __t('নাম') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <input name="usermenu[{{ $i }}][route]" value="{{ $item['route'] }}" placeholder="route" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
              <select name="usermenu[{{ $i }}][role]" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
                <option value="">{{ __t('সবাই') }}</option>
                @foreach ($roles as $role)
                  <option value="{{ $role }}" @selected(($item['role'] ?? '') === $role)>{{ $role }}</option>
                @endforeach
              </select>
              <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="usermenu[{{ $i }}][visible]" value="1" @checked($item['visible'] ?? true) class="w-4 h-4 rounded border-outline text-primary"> {{ __t('দেখাও') }}
              </label>
              <input type="hidden" name="usermenu[{{ $i }}][icon]" value="{{ $item['icon'] ?? 'chevron_right' }}">
            </div>
          @endforeach
          <div class="grid sm:grid-cols-[1fr_1fr_1fr_auto] gap-2 items-center bg-surface-container/60 border border-dashed border-outline-variant rounded-xl p-3">
            <input name="usermenu[{{ count($menuItems) }}][label]" placeholder="{{ __t('নতুন আইটেম') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <input name="usermenu[{{ count($menuItems) }}][route]" placeholder="route" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-mono text-[12px]">
            <select name="usermenu[{{ count($menuItems) }}][role]" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
              <option value="">{{ __t('সবাই') }}</option>
              @foreach ($roles as $role)
                <option value="{{ $role }}">{{ $role }}</option>
              @endforeach
            </select>
            <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
              <input type="checkbox" name="usermenu[{{ count($menuItems) }}][visible]" value="1" class="w-4 h-4 rounded border-outline text-primary"> {{ __t('দেখাও') }}
            </label>
            <input type="hidden" name="usermenu[{{ count($menuItems) }}][icon]" value="chevron_right">
          </div>
        </div>
        <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
          <input type="checkbox" name="show_language" value="1" @checked($showLanguage) class="w-4 h-4 rounded border-outline text-primary">
          {{ __t('ভাষা পরিবর্তনের অপশন মেনুতে দেখাও') }}
        </label>
      </section>

      <div class="flex flex-wrap gap-3">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ') }}
        </button>
      </div>

      <details class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
        <summary class="font-label text-label-lg text-on-surface cursor-pointer">{{ __t('উপলব্ধ route নামগুলো দেখুন') }}</summary>
        <div class="flex flex-wrap gap-1.5 pt-3 font-mono text-[11px] text-on-surface-variant">
          @foreach ($routes as $route)
            <span class="bg-surface-container rounded px-1.5 py-0.5">{{ $route }}</span>
          @endforeach
        </div>
      </details>
    </form>
  </div>
@endsection
