{{-- প্রভাবের সংখ্যা — বিজ্ঞাপন নয়, সত্যিকারের কাউন্ট --}}
@php
  $s = $stats ?? ['gifts' => 0, 'members' => 0, 'hubs' => 0, 'handovers' => 0];
  $tiles = [
      ['handovers', 'handshake', __t(__t('সম্পন্ন হস্তান্তর'))],
      ['gifts', 'card_giftcard', __t(__t('উপহার তালিকায়'))],
      ['members', 'group', __t(__t('সদস্য'))],
      ['hubs', 'hub', __t(__t('সক্রিয় সেফ হাব'))],
  ];
@endphp
<div class="shell">
<section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-6">
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
    @foreach ($tiles as [$key, $icon, $label])
      <div class="flex items-center gap-3">
        <span class="w-11 h-11 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
          <span class="material-symbols-outlined">{{ $icon }}</span>
        </span>
        <div>
          <p class="font-display text-display-sm text-on-surface leading-none">
            {{-- সত্যিকারের গণনা — সাজানো "+" নেই --}}
            {{ \App\Support\Locale::number((int) ($s[$key] ?? 0)) }}
          </p>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t($label) }}</p>
        </div>
      </div>
    @endforeach
  </div>
</section>
</div>
