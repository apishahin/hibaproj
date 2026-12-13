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

    <form method="POST" action="{{ url('/admin/settings/' . $group) }}"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <div class="pb-3 border-b border-outline-variant">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">dashboard_customize</span> {{ __t('হোমপেজের সেকশন') }}
        </h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('টিক তুলে দিলে সেই সেকশন হোমপেজে দেখাবে না। ক্রম সংখ্যা ছোট হলে আগে দেখাবে।') }}</p>
      </div>

      <div class="space-y-3">
        @foreach ($sections as $section)
          <div class="flex flex-wrap items-center gap-4 bg-surface-container-low rounded-xl px-4 py-3">
            <label class="flex items-center gap-2 font-body text-body-md text-on-surface flex-1 min-w-[200px]">
              <input type="checkbox" name="sections[{{ $section['key'] }}][visible]" value="1"
                     @checked($section['visible'] ?? true) class="w-4 h-4 rounded border-outline text-primary">
              {{ $section['label'] }}
            </label>
            <code class="font-mono text-[11px] text-on-surface-variant">{{ $section['key'] }}</code>
            <label class="flex items-center gap-2 font-label text-label-md text-on-surface-variant">
              {{ __t('ক্রম') }}
              <input type="number" name="sections[{{ $section['key'] }}][order]" value="{{ $section['order'] ?? 0 }}" min="0" max="99"
                     class="w-20 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md text-on-surface">
            </label>
          </div>
        @endforeach
      </div>


      {{-- v25 — ক্যাটাগরি সেকশন: ডিফল্টে খোলা থাকবে কি না, কতটি, কোন স্টাইলে --}}
      <div class="pt-4 border-t border-outline-variant space-y-3">
        <h3 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">grid_view</span> {{ __t('ক্যাটাগরি সেকশন') }}
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('হোমপেজে ক্যাটাগরিগুলো ডিফল্টে খোলা থাকবে কি না, কতটি দেখাবে আর কী সাজে দেখাবে — এখান থেকে ঠিক করুন। ব্যবহারকারী নিজে বন্ধ করলে সেটি তাঁর ব্রাউজারে মনে থাকবে।') }}</p>
        <div class="grid gap-3 sm:grid-cols-3">
          <label class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-3 font-body text-body-md text-on-surface">
            <input type="hidden" name="settings[home.categories_expanded]" value="0">
            <input type="checkbox" name="settings[home.categories_expanded]" value="1"
                   @checked(\App\Support\Settings::get('home.categories_expanded', true)) class="w-4 h-4 rounded border-outline text-primary">
            {{ __t('ডিফল্টে খোলা') }}
          </label>
          <label class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-3 font-label text-label-md text-on-surface">
            {{ __t('কতটি') }}
            <input type="number" min="4" max="30" name="settings[home.categories_count]"
                   value="{{ (int) \App\Support\Settings::get('home.categories_count', 12) }}"
                   class="w-20 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md text-on-surface">
          </label>
          <label class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-3 font-label text-label-md text-on-surface">
            {{ __t('সাজ') }}
            <select name="settings[home.categories_style]" class="flex-1 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md text-on-surface">
              @foreach (['grid' => __t('গ্রিড (কার্ড)'), 'chips' => __t('চিপ (ছোট বাটন)'), 'list' => __t('তালিকা')] as $val => $lbl)
                <option value="{{ $val }}" @selected(\App\Support\Settings::get('home.categories_style', 'grid') === $val)>{{ $lbl }}</option>
              @endforeach
            </select>
          </label>
        </div>
      </div>
      <div class="flex flex-wrap gap-3 items-center">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ') }}
        </button>
        <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">open_in_new</span> {{ __t('হোমপেজ দেখুন') }}
        </a>
      </div>
    </form>
  </div>
@endsection
