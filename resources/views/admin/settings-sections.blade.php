@extends('layouts.admin')

@section('content')
  @php
    // ব্লেডে use স্টেটমেন্ট চলে না (কম্পাইল হয়ে ফাংশনের ভেতরে যায়), তাই পুরো নাম ব্যবহার
        $active = \App\Support\HomeLayouts::current();
    $cur = $layout;                       // এখন সম্পাদনা করা হচ্ছে
    $catCount = (int) \App\Support\HomeLayouts::settingFor($cur, 'home.categories_count', 12);
    $listingCount = (int) \App\Support\HomeLayouts::settingFor($cur, 'home.listings_count', 12);
    $wishesCount = (int) setting('home.wishes_count', 3);
    $defaultHubCount = in_array($cur, ['impact', 'civic'], true) ? 3 : 2;
    $hubsCount = (int) \App\Support\HomeLayouts::settingFor($cur, 'home.hubs_count', $defaultHubCount);
    $storiesCount = (int) \App\Support\HomeLayouts::settingFor($cur, 'home.stories_count', 3);
    $wishesLocation = (string) setting('home.wishes_location', 'home');
    $catStyle = (string) \App\Support\HomeLayouts::settingFor($cur, 'home.categories_style', 'grid');
    $catDefault = (string) \App\Support\HomeLayouts::settingFor($cur, 'home.categories_default', '');
    $heroTitle = (string) \App\Support\HomeLayouts::settingFor($cur, 'home.hero_title', '');
    $heroNote = (string) \App\Support\HomeLayouts::settingFor($cur, 'home.recommended_note', '');
    $heroImage = (string) \App\Support\HomeLayouts::settingFor($cur, 'home.hero_image', '');
    $bgColor = (string) \App\Support\HomeLayouts::settingFor($cur, 'home.bg_color', '');
    $themePreset = (string) \App\Support\HomeLayouts::settingFor($cur, 'home.theme_preset', '');
    $catOptions = \App\Models\Category::orderBy('name_bn')->limit(40)->get();
  @endphp

  <div class="space-y-6">
    {{-- গ্রুপ ট্যাব --}}
    <div class="flex flex-wrap gap-2">
      @foreach ($groups as $key => $g)
        <a href="{{ url('/admin/settings/' . $key) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  {{ $key === $group ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container' }}">
          <span class="material-symbols-outlined text-[18px]">{{ $g['icon'] }}</span> {{ __t($g['label']) }}
        </a>
      @endforeach
    </div>

    {{-- কোন লেআউটের সেটিংস редакти হচ্ছে — স্পষ্টভাবে বোঝানো (আগে বোঝা যেত না, তাই “সেভ হচ্ছে না” মনে হতো) --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3"
             data-component-id="home-layout-picker">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">dashboard_customize</span>
          {{ __t('হোম সেকশন ও সেটিংস') }}
        </h2>
        <a href="{{ route('home') }}" target="_blank" class="font-label text-label-md text-primary inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">open_in_new</span> {{ __t('হোমপেজ দেখুন') }}
        </a>
      </div>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ __t('প্রতিটি থিমের (লেআউটের) সেটিংস আলাদা — কোন থিম সম্পাদনা করছেন সেটি নিচে বেছে নিন। যে থিমে “চালু” লেখা, সেটিই এখন সাইটে দেখাচ্ছে।') }}
      </p>

      <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
        @foreach (\App\Support\HomeLayouts::LAYOUTS as $key => $info)
          <a href="{{ url('/admin/settings/home?layout=' . $key) }}"
             class="rounded-xl border p-3 space-y-1 transition-colors
                    {{ $key === $cur ? 'border-primary bg-primary-fixed/40 ring-1 ring-primary' : 'border-outline-variant hover:bg-surface-container' }}">
            <span class="flex items-center gap-1.5 font-label text-label-md text-on-surface">
              <span class="material-symbols-outlined text-[18px] text-primary">{{ $info['icon'] }}</span>
              {{ __t($info['label']) }}
            </span>
            <span class="flex flex-wrap gap-1">
              @if ($key === $active)
                <span class="rounded-full bg-primary text-on-primary px-2 py-0.5 font-label text-[10px]">{{ __t('চালু') }}</span>
              @endif
              @if ($key === $cur)
                <span class="rounded-full bg-surface-container text-on-surface px-2 py-0.5 font-label text-[10px]">{{ __t('সম্পাদনা করছেন') }}</span>
              @endif
            </span>
          </a>
        @endforeach
      </div>

      <div class="flex flex-wrap items-center gap-2 rounded-xl bg-surface-container-low px-4 py-3">
        <span class="font-body text-body-sm text-on-surface-variant">{{ __t('সাইটে এখন দেখাচ্ছে') }}:</span>
        <span class="font-label text-label-md text-on-surface">{{ __t(\App\Support\HomeLayouts::LAYOUTS[$active]['label']) }}</span>
        @if ($cur !== $active)
          <form method="POST" action="{{ route('admin.homepage.activate') }}" class="ml-auto">
            @csrf
            <input type="hidden" name="layout" value="{{ $cur }}">
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[16px]">toggle_on</span>
              {{ __t('এই থিমটি চালু করুন') }}
            </button>
          </form>
        @endif
      </div>
    </section>

    {{-- মূল ফর্ম: সম্পাদিত লেআউটের সেকশন + ক্যাটাগরি + দেখার রূপ --}}
    <form method="POST" action="{{ route('admin.settings.update', $group) }}" enctype="multipart/form-data"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-6"
          data-component-id="home-sections-form">
      @csrf
      @if ($errors->any())
        <div class="rounded-xl border border-error bg-error-container/40 px-4 py-3 font-body text-body-sm text-on-surface">
          {{ $errors->first() }}
        </div>
      @endif
      <input type="hidden" name="layout" value="{{ $cur }}">

      <div class="space-y-1">
        <h3 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">view_agenda</span>
          {{ __t('সেকশনের ক্রম ও দৃশ্যমানতা') }}
          <span class="rounded-full bg-surface-container px-2 py-0.5 font-label text-[11px] text-on-surface-variant">{{ __t(\App\Support\HomeLayouts::LAYOUTS[$cur]['label']) }}</span>
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('টিক তুলে দিলে সেই সেকশন এই থিমে দেখাবে না। ক্রম সংখ্যা ছোট হলে আগে দেখাবে (০–৯৯)। শুধু এই থিমের সেটিং বদলাবে, অন্য থিম অক্ষত থাকবে।') }}</p>
      </div>

      <div class="space-y-2">
        @foreach ($sections as $section)
          <div class="flex flex-wrap items-center gap-3 rounded-xl bg-surface-container-low px-4 py-2.5">
            <label class="flex items-center gap-2 font-body text-body-md text-on-surface flex-1 min-w-[180px]">
              <input type="checkbox" name="sections[{{ $section['key'] }}][visible]" value="1"
                     @checked($section['visible'] ?? true) class="w-4 h-4 rounded border-outline text-primary">
              {{ __t($section['label']) }}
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

      {{-- ক্যাটাগরি সেকশন --}}
      <div class="pt-4 border-t border-outline-variant space-y-3">
        <h3 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">grid_view</span> {{ __t('ক্যাটাগরি সেকশন') }}
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ __t('ক্যাটাগরিগুলো এখন সবসময় খোলা থাকে (টগল নেই)। আপনি ঠিক করবেন কতটি দেখাবে, কী সাজে দেখাবে আর ডিফল্টে কোনটি বাছাই থাকবে।') }}
        </p>
        <div class="grid gap-3 sm:grid-cols-3">
          <label class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-3 font-label text-label-md text-on-surface">
            {{ __t('কতটি') }}
            <input type="number" min="4" max="30" name="settings[home.categories_count]"
                   value="{{ $catCount }}"
                   class="w-20 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md text-on-surface">
          </label>
          <label class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-3 font-label text-label-md text-on-surface">
            {{ __t('সাজ') }}
            <select name="settings[home.categories_style]" class="flex-1 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md text-on-surface">
              @foreach (['grid' => __t('গ্রিড (কার্ড)'), 'chips' => __t('চিপ (ছোট বাটন)'), 'list' => __t('তালিকা')] as $val => $lbl)
                <option value="{{ $val }}" @selected($catStyle === $val)>{{ $lbl }}</option>
              @endforeach
            </select>
          </label>
          <label class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-3 font-label text-label-md text-on-surface">
            {{ __t('ডিফল্ট বাছাই') }}
            <select name="settings[home.categories_default]" class="flex-1 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md text-on-surface">
              <option value="">{{ __t('কোনোটি নয়') }}</option>
              @foreach ($catOptions as $cat)
                <option value="{{ $cat->slug }}" @selected($catDefault === $cat->slug)>{{ place($cat) }}</option>
              @endforeach
            </select>
          </label>
        </div>
      </div>

      {{-- হোমে উপহার, উইশলিস্ট, সেফ হাব ও কৃতজ্ঞতার দেয়ালের পরিমাণ/অবস্থান --}}
      <div class="pt-4 border-t border-outline-variant space-y-3">
        <h3 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">inventory_2</span> {{ __t('হোমে দেখানোর সংখ্যা ও অবস্থান') }}
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('উপহারে অনুমোদিত লিস্টিং, উইশলিস্টে প্রকাশিত খোলা/মিলে যাওয়া চাওয়া, সেফ হাবে সক্রিয় কেন্দ্র এবং কৃতজ্ঞতার দেয়ালে অনুমোদিত গল্প দেখা যায়। সেফ হাব ও গল্পের সংখ্যা নির্বাচিত হোম লেআউট অনুযায়ী আলাদা করে রাখা হয়।') }}</p>
        <div class="grid gap-3 sm:grid-cols-3">
          <label class="space-y-1 rounded-xl bg-surface-container-low px-4 py-3">
            <span class="block font-label text-label-md text-on-surface">{{ __t('হোমে কতটি উপহার দেখাবেন?') }}</span>
            <input type="number" min="1" max="30" name="settings[home.listings_count]" value="{{ $listingCount }}"
                   class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface">
          </label>
          <label class="space-y-1 rounded-xl bg-surface-container-low px-4 py-3">
            <span class="block font-label text-label-md text-on-surface">{{ __t('উইশলিস্ট কোথায় দেখাবেন?') }}</span>
            <select name="settings[home.wishes_location]" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface">
              @foreach (['off' => __t('কোথাও নয়'), 'home' => __t('শুধু হোমপেজে'), 'listings' => __t('শুধু উপহার লিস্টিং পেজে'), 'both' => __t('দুই জায়গাতেই')] as $value => $label)
                <option value="{{ $value }}" @selected($wishesLocation === $value)>{{ $label }}</option>
              @endforeach
            </select>
          </label>
          <label class="space-y-1 rounded-xl bg-surface-container-low px-4 py-3">
            <span class="block font-label text-label-md text-on-surface">{{ __t('কতটি চাওয়া দেখাবেন?') }}</span>
            <input type="number" min="1" max="12" name="settings[home.wishes_count]" value="{{ $wishesCount }}"
                   class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface">
          </label>
          <label class="space-y-1 rounded-xl bg-surface-container-low px-4 py-3">
            <span class="block font-label text-label-md text-on-surface">{{ __t('হোমে কতটি সেফ হাব দেখাবেন?') }}</span>
            <input type="number" min="1" max="12" name="settings[home.hubs_count]" value="{{ $hubsCount }}"
                   class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface">
          </label>
          <label class="space-y-1 rounded-xl bg-surface-container-low px-4 py-3">
            <span class="block font-label text-label-md text-on-surface">{{ __t('কৃতজ্ঞতার দেয়ালে কতটি গল্প দেখাবেন?') }}</span>
            <input type="number" min="1" max="12" name="settings[home.stories_count]" value="{{ $storiesCount }}"
                   class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface">
          </label>
        </div>
      </div>

      {{-- v25.4 — হোমপেজের উপহার-কার্ডে কী কী দেখাবে (সব দেখানো/লুকানো এখান থেকে) --}}
      <div class="pt-4 border-t border-outline-variant space-y-3">
        <h3 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">view_quilt</span> {{ __t('হোমপেজের উপহার-কার্ড') }}
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ __t('কার্ডে কোন কোন অংশ দেখাবে তা টিক দিয়ে ঠিক করুন। টিক তুলে দিলে হোমপেজের কার্ডে ওটা আর দেখাবে না (অন্য পাতায় আগের মতোই থাকবে)।') }}
        </p>
        <div class="grid gap-2 sm:grid-cols-2">
          @foreach (\App\Support\HomeLayouts::CARD_PARTS as $part => $label)
            <label class="flex items-center gap-2 bg-surface-container-low rounded-xl px-4 py-2.5 font-body text-body-md text-on-surface">
              <input type="hidden" name="settings[home.{{ $part }}]" value="0">
              <input type="checkbox" name="settings[home.{{ $part }}]" value="1"
                     @checked(! empty($cardFlags[$part])) class="w-4 h-4 rounded border-outline text-primary">
              {{ __t($label) }}
            </label>
          @endforeach
        </div>
      </div>

      {{-- এই থিমের চেহারা --}}
      <div class="pt-4 border-t border-outline-variant space-y-3">
        <h3 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">palette</span> {{ __t('এই থিমের চেহারা') }}
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('রং ও ছবি শুধু এই থিমেই লাগবে — অন্য থিমের রং/ছবি বদলাবে না। খালি রাখলে সাধারণ (থিম সেটিংসের) মান ব্যবহার হবে।') }}</p>
        <div class="grid gap-3 sm:grid-cols-2">
          <label class="space-y-1">
            <span class="block font-label text-label-md text-on-surface">{{ __t('রঙের প্রিসেট') }}</span>
            <select name="settings[home.theme_preset]" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface">
              <option value="">{{ __t('ডিফল্ট (ব্র্যান্ডিং সেটিংস)') }}</option>
              @foreach (\App\Support\Theme::PRESETS as $pkey => $preset)
                <option value="{{ $pkey }}" @selected($themePreset === $pkey)>{{ __t($preset['label'] ?? $pkey) }}</option>
              @endforeach
            </select>
          </label>
          <label class="space-y-1">
            <span class="block font-label text-label-md text-on-surface">{{ __t('পটভূমির রঙ (হেক্স, খালি = প্রিসেট/থিমের)') }}</span>
            <input name="settings[home.bg_color]" value="{{ $bgColor }}" placeholder="#f7faf8"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface">
          </label>
          <label class="space-y-1">
            <span class="block font-label text-label-md text-on-surface">{{ __t('হিরোর শিরোনাম (এই থিম)') }}</span>
            <input name="settings[home.hero_title]" value="{{ $heroTitle }}"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface">
          </label>
          <label class="space-y-1">
            <span class="block font-label text-label-md text-on-surface">{{ __t('গ্রিডের ছোট নোট') }}</span>
            <input name="settings[home.recommended_note]" value="{{ $heroNote }}"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface">
          </label>
          {{-- হিরোর ছবি: (ক) কম্পিউটার থেকে আপলোড, (খ) এক্সটার্নাল লিংক, (গ) void করে মুছে ফেলা --}}
          <div class="space-y-2 sm:col-span-2 rounded-xl border border-outline-variant bg-surface-container-low px-4 py-3">
            <span class="block font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px] text-primary">image</span>
              {{ __t('হিরোর পটভূমির ছবি') }}
            </span>
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ __t('দুটো উপায়েই দেওয়া যায় — কম্পিউটার/ফোন থেকে আপলোড করুন, অথবা যেকোনো ছবির সরাসরি লিংক (https://…) বসান। দুটোই দিলে আপলোডটাই আগে চলবে।') }}
            </p>
            <div class="grid gap-3 sm:grid-cols-2">
              <label class="space-y-1">
                <span class="block font-body text-[12px] text-on-surface-variant">{{ __t('আপলোড (JPG/PNG/WebP, সর্বোচ্চ ৮MB)') }}</span>
                <input type="file" name="settings_home_hero_image_file" accept="image/*"
                       class="w-full rounded-lg border border-outline-variant bg-surface px-2 py-2 font-body text-body-sm">
              </label>
              <label class="space-y-1">
                <span class="block font-body text-[12px] text-on-surface-variant">{{ __t('অথবা এক্সটার্নাল লিংক') }}</span>
                <input name="settings[home.hero_image]" value="{{ $heroImage }}" placeholder="https://images.example.com/hero.jpg"
                       class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm"
                       oninput="var p=document.getElementById('hero-preview'); if(p && this.value){ p.src=this.value; p.classList.remove('hidden'); }">
              </label>
            </div>
            <div class="flex flex-wrap items-center gap-3">
              <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="settings_home_hero_image_clear" value="1" class="w-4 h-4 rounded border-outline text-primary">
                {{ __t('ছবিটা মুছে ফেলুন') }}
              </label>
              <span class="font-body text-[12px] text-on-surface-variant">
                {{ __t('বর্তমান') }}:
                @if ($heroImage === '')
                  {{ __t('কোনো ছবি নেই') }}
                @else
                  <a href="{{ preg_match('#^https?://#', $heroImage) ? $heroImage : url('storage/' . ltrim($heroImage, '/')) }}"
                     target="_blank" class="text-primary underline truncate inline-block max-w-[22rem] align-bottom">{{ $heroImage }}</a>
                @endif
              </span>
            </div>
            <img id="hero-preview" alt="" src="{{ $heroImage === '' ? '' : (preg_match('#^https?://#', $heroImage) ? $heroImage : url('storage/' . ltrim($heroImage, '/'))) }}"
                 class="{{ $heroImage === '' ? 'hidden' : '' }} w-full max-w-md h-40 object-cover rounded-lg border border-outline-variant">
            <label class="flex items-center gap-2 font-label text-label-md text-on-surface">
              {{ __t('ওভারলে (লেখা পড়ার জন্য সাদা পর্দা)') }}
              <input type="number" step="0.05" min="0" max="0.95" name="settings[home.hero_overlay_alpha]"
                     value="{{ (float) \App\Support\HomeLayouts::settingFor($cur, 'home.hero_overlay_alpha', 0.55) }}"
                     class="w-24 rounded-lg border border-outline-variant bg-surface px-2 py-1.5 font-body text-body-md">
              <span class="font-body text-[12px] text-on-surface-variant">0–0.95</span>
            </label>
          </div>
        </div>
      </div>

      <div class="flex flex-wrap gap-3 items-center pt-2 border-t border-outline-variant">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span>
          {{ __t('এই থিমের সেটিংস সংরক্ষণ করুন') }}
        </button>
        <span class="font-body text-body-sm text-on-surface-variant">{{ __t('সংরক্ষণের পর সাইটে সাথে সাথে কার্যকর হবে।') }}</span>
      </div>
    </form>
  </div>
@endsection
