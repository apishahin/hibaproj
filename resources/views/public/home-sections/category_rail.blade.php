{{--
  ক্যাটাগরি রেল (v25.2) — আগের কলাপ্স-টগল বাদ।
  ব্যবহারকারীর নির্দেশ: “ক্যাটাগরি টগল করার অপশন রাখার দরকার নেই” — তাই রেলটা সবসময় খোলা,
  পাশাপাশি স্ক্রল করে সব ক্যাটাগরি দেখা যায়। অ্যাডমিন কেবল লেবেল/সাজ নিয়ন্ত্রণ করেন।
--}}
<div class="shell">
<section class="space-y-3">
  <div class="flex items-center justify-between gap-2">
    <p class="inline-flex items-center gap-2 font-label text-label-lg text-on-surface">
      <span class="material-symbols-outlined text-[18px] text-primary">category</span>
      {{ __t('ক্যাটাগরি দিয়ে খুঁজুন') }}
      <span class="font-body text-[12px] text-on-surface-variant">{{ \App\Support\Locale::number(($categories ?? collect())->count()) }}{{ __t('টি') }}</span>
    </p>
    <a href="{{ route('listings.explore') }}" class="font-label text-label-sm text-primary inline-flex items-center gap-1">
      {{ __t('সব') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
    </a>
  </div>
  <div class="flex gap-3 overflow-x-auto pb-2 -mx-1 px-1" data-category-rail>
    @foreach ($categories ?? [] as $category)
      <a href="{{ route('listings.explore', ['category' => $category->slug]) }}"
         data-home-category="{{ $category->slug }}"
         class="shrink-0 w-32 rounded-xl border border-outline-variant bg-surface-container-lowest p-3 text-center hover:border-primary hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-primary text-[28px]">{{ $category->icon ?: 'category' }}</span>
        <p class="mt-1 font-label text-label-md text-on-surface leading-tight">{{ app()->getLocale() === 'en' && $category->name_en ? $category->name_en : $category->name_bn }}</p>
      </a>
    @endforeach
  </div>
</section>
</div>
