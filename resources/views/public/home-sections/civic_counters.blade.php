{{--
  লাইভ কাউন্টার স্ট্রিপ — hibav2-র "LIVE COUNTER STRIP"।
  প্রতিটি সংখ্যা সত্যিকারের ডেটাবেস থেকে গোনা; কোনো সাজানো প্রচারমূলক সংখ্যা নেই।
--}}
@php
  $m = $civicMetrics ?? [];
  $tiles = [
    ['label' => __t(__t('বিনামূল্যের উপহার')), 'value' => $m['gifts'] ?? 0, 'icon' => 'redeem', 'note' => __t(__t('এখনই অনুরোধ করা যায়'))],
    ['label' => __t(__t('সম্পন্ন হস্তান্তর')), 'value' => $m['handovers'] ?? 0, 'icon' => 'handshake', 'note' => __t(__t('PIN যাচাই হয়ে সম্পন্ন'))],
    ['label' => __t(__t('সক্রিয় সেফ হাব')), 'value' => $m['hubs'] ?? 0, 'icon' => 'location_on', 'note' => __t(__t('সরকার-অনুমোদিত জায়গা'))],
    ['label' => __t(__t('নিবন্ধিত প্রতিবেশী')), 'value' => $m['members'] ?? 0, 'icon' => 'groups', 'note' => __t(__t('মর্যাদার সাথে যুক্ত'))],
  ];
@endphp

<section class="w-full bg-surface-container-lowest py-4 border-y border-outline-variant/40">
  <div class="shell">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
      @foreach ($tiles as $tile)
        <div class="min-w-0 flex flex-col items-start">
          <span class="font-label text-label-sm uppercase font-bold tracking-wider text-on-surface-variant truncate max-w-full">{{ $tile['label'] }}</span>
          <span class="font-display text-[clamp(1.5rem,5vw,2.5rem)] leading-tight text-on-surface font-extrabold tracking-tight tabular-nums">
            {{ \App\Support\Locale::number($tile['value']) }}
          </span>
          <span class="flex items-center gap-1 font-body text-bilingual-hint text-primary">
            <span class="material-symbols-outlined text-[13px]">bolt</span> {{ __t('লাইভ ·') }} {{ $tile['note'] }}
          </span>
        </div>
      @endforeach
    </div>
  </div>
</section>
