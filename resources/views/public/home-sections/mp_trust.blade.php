{{-- মার্কেটপ্লেস — বিশ্বাস-সারি: কেন এখান থেকে নেবেন (কোনো টাকা নেই, PIN যাচাই, সেফ হাব) --}}
<section class="w-full bg-surface-container-lowest border-y border-outline-variant/40">
  <div class="shell py-3">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
      @foreach ([
        ['money_off', 'শতভাগ বিনামূল্যে', 'কোনো ফি বা টাকা নেই'],
        ['verified_user', '৬-সংখ্যার PIN', 'হস্তান্তরে যাচাই হয়'],
        ['location_on', 'সেফ হাব', 'সরকার-অনুমোদিত জায়গা'],
        ['forum', 'ব্যক্তিগত বার্তা', 'নম্বর প্রকাশ্যে যায় না'],
      ] as [$icon, $title, $sub])
        <div class="flex items-center gap-2 min-w-0">
          <span class="w-9 h-9 rounded-xl bg-primary-fixed/50 text-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>
          </span>
          <div class="min-w-0">
            <p class="font-label text-label-md text-on-surface truncate">{{ $title }}</p>
            <p class="font-body text-[11px] text-on-surface-variant truncate">{{ $sub }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
