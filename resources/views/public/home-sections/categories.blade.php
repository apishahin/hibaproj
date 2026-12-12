{{-- ক্যাটাগরি গ্রিড (v17) — ডিফল্টে বন্ধ, এক ক্লিকে খোলে --}}
<section class="shell space-y-3" x-data="{ open: false }">
  <div class="flex items-center justify-between gap-2">
    <h2 class="font-headline text-title-md sm:text-title-lg text-on-surface font-bold">{{ __t('কী খুঁজছেন?') }}</h2>
    <a href="{{ route('listings.explore') }}" class="font-label text-label-sm text-primary inline-flex items-center gap-1">
      {{ __t('সব দেখুন') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>
  <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'"
          class="w-full flex items-center justify-between gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2.5 hover:bg-surface-container">
    <span class="font-label text-label-md text-on-surface inline-flex items-center gap-2">
      <span class="material-symbols-outlined text-[18px] text-primary">grid_view</span> {{ $categories->count() }}{{ __t('টি ক্যাটাগরি') }}
    </span>
    <span class="material-symbols-outlined text-[18px] text-primary transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
  </button>
  <div x-show="open" x-collapse x-cloak class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3">
    @foreach ($categories as $category)
      <a href="{{ route('listings.explore', ['category' => $category->slug]) }}"
         class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 text-center space-y-2 hover:border-primary transition-colors">
        <span class="material-symbols-outlined text-primary">{{ $category->icon ?? 'category' }}</span>
        <p class="font-label text-label-md text-on-surface">{{ place($category) }}</p>
      </a>
    @endforeach
  </div>
</section>
