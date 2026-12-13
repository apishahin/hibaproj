{{--
  ক্যাটাগরি রেল (v25) — ডিফল্টে খোলা (অ্যাডমিন চাইলে বন্ধ করতে পারেন: home.categories_expanded)।
  ব্যবহারকারী নিজে বন্ধ করলে সেটি সেশনে মনে থাকে, পাতায় ফিরলেও আর নিজে থেকে খোলে না।
--}}
@include('public.home-sections._categories_state')
<div class="shell" x-data="hibaCategories()" x-init="init()">
<section class="space-y-3">
  <button type="button" @click="open = !open; save()" :aria-expanded="open ? 'true' : 'false'"
          class="w-full flex items-center justify-between gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2.5 hover:bg-surface-container transition-colors">
    <span class="inline-flex items-center gap-2 font-label text-label-lg text-on-surface">
      <span class="material-symbols-outlined text-[18px] text-primary">category</span>
      {{ __t('ক্যাটাগরি দিয়ে খুঁজুন') }}
      <span class="font-body text-[12px] text-on-surface-variant">{{ \App\Support\Locale::number(($categories ?? collect())->count()) }}{{ __t('টি') }}</span>
    </span>
    <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary">
      <span x-text="open ? '{{ __t(__t('গোপন করুন')) }}' : '{{ __t(__t('দেখান')) }}'">{{ __t('দেখান') }}</span>
      <span class="material-symbols-outlined text-[18px] transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
    </span>
  </button>

  <div x-show="open" x-collapse x-cloak class="space-y-3">
  <div class="flex items-center justify-between">
    <p class="font-label text-label-md text-on-surface-variant">{{ __t('যেকোনো একটি বেছে নিন') }}</p>
    <a href="{{ route('listings.explore') }}" class="font-label text-label-sm text-primary inline-flex items-center gap-1">
      {{ __t('সব') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>
  <div class="flex gap-3 overflow-x-auto pb-2 -mx-1 px-1">
    @foreach ($categories ?? [] as $category)
      <a href="{{ route('listings.explore', ['category' => $category->slug]) }}"
         class="shrink-0 w-32 rounded-xl border border-outline-variant bg-surface-container-lowest p-3 text-center hover:border-primary hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-primary text-[28px]">{{ $category->icon ?: 'category' }}</span>
        <p class="mt-1 font-label text-label-md text-on-surface leading-tight">{{ app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn }}</p>
      </a>
    @endforeach
  </div>
  </div>
</section>
</div>
