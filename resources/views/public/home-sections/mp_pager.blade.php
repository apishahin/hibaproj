{{-- মার্কেটপ্লেস — "আরও উপহার" পেজার (আসল সংখ্যা, সাজানো সংখ্যা নয়) --}}
@php $total = $civicTotal ?? ($feed->count() ?? 0); @endphp
<section class="w-full pb-8">
  <div class="shell flex flex-col items-center gap-1.5">
    <a href="{{ route('listings.explore') }}"
       class="inline-flex items-center gap-2 rounded-full bg-surface-container-lowest text-primary px-5 py-2.5 font-label text-label-lg font-semibold shadow-sm border border-outline-variant/60 hover:bg-surface-container-high">
      {{ __t('আরও উপহার দেখুন') }}
      <span class="material-symbols-outlined text-[18px]">expand_more</span>
    </a>
    <p class="font-body text-bilingual-hint text-on-surface-variant">
      {{ __t('এখন দেখানো হচ্ছে') }} {{ \App\Support\Locale::number($feed->count() ?? 0) }}{{ __t('টি · মোট') }} {{ \App\Support\Locale::number($total) }}{{ __t('টি বিনামূল্যের উপহার') }}
    </p>
  </div>
</section>
