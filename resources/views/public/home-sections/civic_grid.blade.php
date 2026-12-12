{{--
  উপহারের গ্রিড — hibav2-র "Available Free Gifts in Dhaka" সেকশন।
  ১ / ২ / ৪ কলাম (মোবাইল / ট্যাব / ডেস্কটপ) — কার্ড কম্পোনেন্টটা আমাদের নিজের,
  তাই দাতার ছবি-নাম-মোট দান আর অনুরোধ/দোয়া বাটন আগের মতোই থাকে।
--}}
@php
  $items = $civicListings ?? $feed ?? collect();
  $total = $civicTotal ?? $items->count();
@endphp

<section class="w-full bg-surface py-5 sm:py-7">
  <div class="shell space-y-4">

    <div class="flex flex-wrap items-end justify-between gap-2">
      <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5 min-w-0">
        <h2 class="font-headline text-title-md sm:text-headline-sm text-on-surface font-bold tracking-tight">{{ __t('ঢাকায় এখন পাওয়া যাচ্ছে') }}</h2>
        <span class="font-body text-bilingual-hint text-on-surface-variant hidden sm:inline">{{ __t('• ঢাকা ও আশেপাশের এলাকার সচল উপহার') }}</span>
      </div>
      <span class="font-label text-label-sm text-primary font-semibold tabular-nums">
        {{ \App\Support\Locale::number($items->count()) }} / {{ \App\Support\Locale::number($total) }}{{ __t('টি দেখানো হচ্ছে') }}
      </span>
    </div>

    @if ($items->isEmpty())
      <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-8 flex flex-col items-center text-center gap-2">
        <span class="material-symbols-outlined text-[40px] text-outline">search_off</span>
        <h3 class="font-title text-title-md text-on-surface font-bold">{{ __t('এই ফিল্টারে এখন কোনো উপহার নেই') }}</h3>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('ফিল্টার বদলে দেখুন, অথবা সব উপহারে ফিরে যান।') }}</p>
        <a href="{{ route('listings.explore') }}" class="mt-1 inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">refresh</span> {{ __t('সব উপহার দেখুন') }}
        </a>
      </div>
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($items as $listing)
          <x-gift-card :listing="$listing" />
        @endforeach
      </div>
    @endif

    <div class="flex justify-center pt-2">
      <a href="{{ route('listings.explore') }}"
         class="inline-flex items-center gap-2 rounded-full bg-surface-container-lowest text-primary px-5 py-2.5 font-label text-label-lg font-semibold shadow-sm hover:bg-surface-container-high">
        {{ __t('আরও উপহার দেখুন') }}
        <span class="material-symbols-outlined text-[18px]">expand_more</span>
      </a>
    </div>
  </div>
</section>
