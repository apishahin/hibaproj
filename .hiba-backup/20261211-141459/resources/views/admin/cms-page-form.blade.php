@extends('layouts.admin')

@section('content')
  <form method="POST" enctype="multipart/form-data"
        action="{{ $page->exists ? route('admin.cms.pages.update', $page) : route('admin.cms.pages.store') }}"
        class="space-y-5 bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
    @csrf

    <h2 class="font-headline text-title-md text-on-surface pb-3 border-b border-outline-variant">
      {{ $page->exists ? 'পেজ সম্পাদনা' : 'নতুন পেজ' }}
    </h2>

    <x-form.field name="title_bn" label="শিরোনাম (বাংলা)" :value="$page->title_bn" required />
    <x-form.field name="title_en" label="শিরোনাম (English)" :value="$page->title_en" />
    <x-form.field name="slug" label="ঠিকানা (slug)" :value="$page->slug" hint="খালি রাখলে শিরোনাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে — /p/your-slug" />
    <x-form.field name="menu_label" label="মেনুতে যে নামে দেখাবে" :value="$page->menu_label" hint="খালি রাখলে শিরোনাম ব্যবহার হবে" />
    <x-form.field name="excerpt" label="সংক্ষিপ্ত পরিচিতি" :value="$page->excerpt" />
    <x-form.field name="body_bn" label="মূল লেখা (বাংলা)" type="textarea" :value="$page->body_bn" rows="10" hint="সাধারণ টেক্সট — অনুচ্ছেদ আলাদা করতে ফাঁকা লাইন দিন" />
    <x-form.field name="body_en" label="মূল লেখা (English)" type="textarea" :value="$page->body_en" rows="5" />

    <div class="grid sm:grid-cols-2 gap-4">
      <x-form.field name="meta_title" label="SEO টাইটেল" :value="$page->meta_title" />
      <x-form.field name="meta_description" label="SEO বর্ণনা" :value="$page->meta_description" />
    </div>
    <x-form.field name="sort_order" label="ক্রম (ছোট সংখ্যা আগে)" type="number" :value="$page->sort_order ?? 0" />

    <x-form.field name="external_url" label="বাইরের লিংক (ঐচ্ছিক)" :value="$page->external_url"
                  hint="দিলে মেনুতে ক্লিক করলে সরাসরি এই লিংকে যাবে — পেজের বদলে" />

    <div class="grid sm:grid-cols-2 gap-4">
      <div class="space-y-2">
        <label for="thumbnail" class="block font-label text-label-md text-on-surface">থাম্বনেইল ছবি</label>
        @if ($page->thumbUrl())
          <img src="{{ $page->thumbUrl() }}" alt="বর্তমান থাম্বনেইল" class="w-32 h-20 object-cover rounded-lg border border-outline-variant">
          <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="remove_thumbnail" value="1" class="w-4 h-4 rounded border-outline text-primary"> ছবিটি মুছুন
          </label>
        @endif
        <input id="thumbnail" name="thumbnail" type="file" accept="image/*"
               class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <p class="font-body text-body-sm text-on-surface-variant">হোমপেজের পেজ-কার্ডে দেখাবে (সর্বোচ্চ ৩ MB)।</p>
      </div>
      <div class="space-y-2">
        <label for="hero" class="block font-label text-label-md text-on-surface">হিরো ছবি (পেজের উপরে)</label>
        @if ($page->heroUrl())
          <img src="{{ $page->heroUrl() }}" alt="বর্তমান হিরো" class="w-32 h-20 object-cover rounded-lg border border-outline-variant">
          <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="remove_hero" value="1" class="w-4 h-4 rounded border-outline text-primary"> ছবিটি মুছুন
          </label>
        @endif
        <input id="hero" name="hero" type="file" accept="image/*"
               class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <p class="font-body text-body-sm text-on-surface-variant">চওড়া ছবি ভালো দেখায় (১৬:৯)।</p>
      </div>
    </div>

    <x-form.field name="layout" label="লেআউট" type="select" :value="$page->layout ?? 'page'">
      <option value="page" @selected(($page->layout ?? 'page') === 'page')>সাধারণ (পড়ার জন্য সংকীর্ণ)</option>
      <option value="wide" @selected(($page->layout ?? '') === 'wide')>চওড়া</option>
      <option value="landing" @selected(($page->layout ?? '') === 'landing')>ল্যান্ডিং (কেন্দ্রীয় শিরোনাম)</option>
    </x-form.field>

    <div class="flex flex-wrap gap-5 pt-1">
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="is_published" value="1" @checked($page->is_published) class="w-4 h-4 rounded border-outline text-primary"> প্রকাশিত
      </label>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="show_in_menu" value="1" @checked($page->show_in_menu) class="w-4 h-4 rounded border-outline text-primary"> হেডার মেনুতে দেখাও
      </label>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="show_in_footer" value="1" @checked($page->show_in_footer) class="w-4 h-4 rounded border-outline text-primary"> ফুটারে দেখাও
      </label>
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
      <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">save</span> সংরক্ষণ
      </button>
      <a href="{{ route('admin.cms.pages.index') }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">ফিরে যান</a>
    </div>
  </form>
@endsection
