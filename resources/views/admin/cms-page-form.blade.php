@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
  <form id="blocks-form" method="POST" enctype="multipart/form-data"
        action="{{ $page->exists ? route('admin.cms.pages.update', $page) : route('admin.cms.pages.store') }}"
        class="space-y-5 bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
    @csrf

    <h2 class="font-headline text-title-md text-on-surface pb-3 border-b border-outline-variant">
      {{ $page->exists ? 'পেজ সম্পাদনা' : 'নতুন পেজ' }}
    </h2>

    <x-form.field name="title_bn" label="{{ __t('শিরোনাম (বাংলা)') }}" :value="$page->title_bn" required />
    <x-form.field name="title_en" label="{{ __t('শিরোনাম (English)') }}" :value="$page->title_en" />
    <x-form.field name="slug" label="{{ __t('ঠিকানা (slug)') }}" :value="$page->slug" hint="{{ __t('খালি রাখলে শিরোনাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে — /p/your-slug') }}" />
    <x-form.field name="menu_label" label="{{ __t('মেনুতে যে নামে দেখাবে') }}" :value="$page->menu_label" hint="{{ __t('খালি রাখলে শিরোনাম ব্যবহার হবে') }}" />
    <x-form.field name="excerpt" label="{{ __t('সংক্ষিপ্ত পরিচিতি') }}" :value="$page->excerpt" />
    <x-form.field name="body_bn" label="{{ __t('মূল লেখা (বাংলা)') }}" type="textarea" :value="$page->body_bn" rows="10" hint="{{ __t('সাধারণ টেক্সট — অনুচ্ছেদ আলাদা করতে ফাঁকা লাইন দিন') }}" />
    <x-form.field name="body_en" label="{{ __t('মূল লেখা (English)') }}" type="textarea" :value="$page->body_en" rows="5" />

    <div class="grid sm:grid-cols-2 gap-4">
      <x-form.field name="meta_title" label="{{ __t('SEO টাইটেল') }}" :value="$page->meta_title" />
      <x-form.field name="meta_description" label="{{ __t('SEO বর্ণনা') }}" :value="$page->meta_description" />
    </div>
    <x-form.field name="sort_order" label="{{ __t('ক্রম (ছোট সংখ্যা আগে)') }}" type="number" :value="$page->sort_order ?? 0" />

    <x-form.field name="external_url" label="{{ __t('বাইরের লিংক (ঐচ্ছিক)') }}" :value="$page->external_url"
                  hint="{{ __t('দিলে মেনুতে ক্লিক করলে সরাসরি এই লিংকে যাবে — পেজের বদলে') }}" />

    <div class="grid sm:grid-cols-2 gap-4">
      <div class="space-y-2">
        <label for="thumbnail" class="block font-label text-label-md text-on-surface">{{ __t('থাম্বনেইল ছবি') }}</label>
        @if ($page->thumbUrl())
          <img src="{{ $page->thumbUrl() }}" alt="{{ __t('বর্তমান থাম্বনেইল') }}" class="w-32 h-20 object-cover rounded-lg border border-outline-variant">
          <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="remove_thumbnail" value="1" class="w-4 h-4 rounded border-outline text-primary"> {{ __t('ছবিটি মুছুন') }}
          </label>
        @endif
        <input id="thumbnail" name="thumbnail" type="file" accept="image/*"
               class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('হোমপেজের পেজ-কার্ডে দেখাবে (সর্বোচ্চ ৩ MB)।') }}</p>
      </div>
      <div class="space-y-2">
        <label for="hero" class="block font-label text-label-md text-on-surface">{{ __t('হিরো ছবি (পেজের উপরে)') }}</label>
        @if ($page->heroUrl())
          <img src="{{ $page->heroUrl() }}" alt="{{ __t('বর্তমান হিরো') }}" class="w-32 h-20 object-cover rounded-lg border border-outline-variant">
          <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="remove_hero" value="1" class="w-4 h-4 rounded border-outline text-primary"> {{ __t('ছবিটি মুছুন') }}
          </label>
        @endif
        <input id="hero" name="hero" type="file" accept="image/*"
               class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('চওড়া ছবি ভালো দেখায় (১৬:৯)।') }}</p>
      </div>
    </div>

    <x-form.field name="layout" label="{{ __t('লেআউট') }}" type="select" :value="$page->layout ?? 'page'">
      <option value="page" @selected(($page->layout ?? 'page') === 'page')>{{ __t('সাধারণ (পড়ার জন্য সংকীর্ণ)') }}</option>
      <option value="wide" @selected(($page->layout ?? '') === 'wide')>{{ __t('চওড়া') }}</option>
      <option value="landing" @selected(($page->layout ?? '') === 'landing')>{{ __t('ল্যান্ডিং (কেন্দ্রীয় শিরোনাম)') }}</option>
    </x-form.field>

    <div class="flex flex-wrap gap-5 pt-1">
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="is_published" value="1" @checked($page->is_published) class="w-4 h-4 rounded border-outline text-primary"> {{ __t('প্রকাশিত') }}
      </label>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="show_in_menu" value="1" @checked($page->show_in_menu) class="w-4 h-4 rounded border-outline text-primary"> {{ __t('হেডার মেনুতে দেখাও') }}
      </label>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="show_in_footer" value="1" @checked($page->show_in_footer) class="w-4 h-4 rounded border-outline text-primary"> {{ __t('ফুটারে দেখাও') }}
      </label>
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
      <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ') }}
      </button>
      <a href="{{ route('admin.cms.pages.index') }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">{{ __t('ফিরে যান') }}</a>
    </div>
    {{-- পেজ-থিম: এই পেজের রঙ ও প্রস্থ --}}
    <div class="pt-4 border-t border-outline-variant space-y-3">
      <h3 class="font-label text-label-lg text-on-surface">{{ __t('এই পেজের চেহারা') }}</h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="space-y-1">
          <label for="theme_accent" class="block font-label text-label-md text-on-surface">{{ __t('অ্যাকসেন্ট রঙ') }}</label>
          <div class="flex gap-2">
            <input type="color" value="{{ $page->theme['accent'] ?? '#005846' }}" oninput="document.getElementById('theme_accent').value=this.value" class="h-10 w-12 rounded border border-outline-variant">
            <input id="theme_accent" name="theme_accent" value="{{ $page->theme['accent'] ?? '' }}" placeholder="{{ __t('খালি = সাইটের রঙ') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
          </div>
        </div>
        <div class="space-y-1">
          <label for="theme_width" class="block font-label text-label-md text-on-surface">{{ __t('প্রস্থ') }}</label>
          <select id="theme_width" name="theme_width" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            @foreach (['narrow' => __t('সংকীর্ণ'), 'normal' => __t('সাধারণ'), 'wide' => __t('প্রশস্ত')] as $v => $l)
              <option value="{{ $v }}" @selected(($page->theme['width'] ?? 'normal') === $v)>{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div class="space-y-1">
          <label for="theme_hero_align" class="block font-label text-label-md text-on-surface">{{ __t('হিরোর লেখা') }}</label>
          <select id="theme_hero_align" name="theme_hero_align" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <option value="left" @selected(($page->theme['hero_align'] ?? 'left') === 'left')>{{ __t('বাম দিকে') }}</option>
            <option value="center" @selected(($page->theme['hero_align'] ?? '') === 'center')>{{ __t('মাঝখানে') }}</option>
          </select>
        </div>
      </div>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="theme_hide_hero" value="1" @checked($page->theme['hide_hero'] ?? false) class="w-4 h-4 rounded border-outline text-primary">
        {{ __t('হিরো ছবি/ব্যানার লুকিয়ে রাখো') }}
      </label>
    </div>

    @include('admin.cms-blocks-editor')

  </form>
  </div>
@endsection
