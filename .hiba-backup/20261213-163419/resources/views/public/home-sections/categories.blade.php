{{--
  v25.2 — ক্যাটাগরি সেকশন।
  · টগল/কলাপ্স বাদ (ব্যবহারকারীর নির্দেশ) — ক্যাটাগরিগুলো সবসময় সরাসরি দেখা যায়
  · অ্যাডমিন ঠিক করেন: কতটি (home.categories_count) ও কোন সাজে (home.categories_style)
  · defult কোন ক্যাটাগরি বাছাই হবে সেটিও অ্যাডমিন থেকেই (home.categories_default)
--}}
@php
  // v25.2 — চালু লেআউটের নিজের মান আগে, না থাকলে সাধারণ মান
  $catCount = (int) \App\Support\HomeLayouts::setting('home.categories_count', 12);
  $catStyle = (string) \App\Support\HomeLayouts::setting('home.categories_style', 'grid');
  $catList = $categories->take($catCount > 0 ? $catCount : $categories->count());
  $catActive = (string) request()->query('category', (string) \App\Support\HomeLayouts::setting('home.categories_default', ''));
  $railSvg = 'M3 6h18M3 12h18M3 18h18';
  $wrapClass = $catStyle === 'chips'
      ? 'flex flex-wrap gap-2'
      : ($catStyle === 'list' ? 'flex flex-col gap-2' : 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3');
@endphp
<section class="shell space-y-3" id="home-categories">
  <div class="flex items-center justify-between gap-2">
    <h2 class="font-headline text-title-md sm:text-title-lg text-on-surface font-bold">{{ __t('কী খুঁজছেন?') }}</h2>
    <a href="{{ route('listings.explore') }}" class="font-label text-label-sm text-primary inline-flex items-center gap-1">
      {{ __t('সব দেখুন') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>

  {{-- ছোট সারি: মোট ক্যাটাগরি — শুধু তথ্য, আর কোনো টগল নেই --}}
  <div class="rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2.5 flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px] text-primary">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="{{ $railSvg }}"/></svg>
    </span>
    <span class="font-label text-label-md text-on-surface">
      {{ \App\Support\Locale::number($catList->count()) }}{{ __t('টি ক্যাটাগরি') }}
    </span>
    @if ($catActive !== '')
      <a href="{{ route('home') }}" class="ml-auto font-label text-label-sm text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">close</span>{{ __t('ফিল্টার মুছুন') }}
      </a>
    @endif
  </div>

  {{-- ক্যাটাগরিগুলো — সবসময় খোলা --}}
  <div class="{{ $wrapClass }}">
    @foreach ($catList as $category)
      <a href="{{ route('listings.explore', ['category' => $category->slug]) }}"
         data-home-category="{{ $category->slug }}"
         @if ($catActive === $category->slug) aria-current="true" @endif
         class="bg-surface-container-lowest border rounded-xl p-4 text-center space-y-2 transition-colors
                {{ $catActive === $category->slug ? 'border-primary ring-1 ring-primary' : 'border-outline-variant hover:border-primary' }}">
        <span class="material-symbols-outlined text-primary">{{ $category->icon ?? 'category' }}</span>
        <p class="font-label text-label-md text-on-surface">{{ place($category) }}</p>
      </a>
    @endforeach
  </div>
</section>
