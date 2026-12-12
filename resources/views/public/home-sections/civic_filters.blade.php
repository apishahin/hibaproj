{{--
  sticky অনুসন্ধান ও ফিল্টার বার — hibav2-র "Sticky discovery filter bar"।
  ক্যাটাগরি পিল + এলাকা + অবস্থা + হস্তান্তর — সবই আসল GET কুয়েরি, শুধু ক্লাস টগল নয়।
--}}
@php
  $f = $civicFilters ?? ['category' => 'all', 'condition' => 'all', 'handover' => 'all', 'location_id' => 0, 'search' => ''];
  $counts = $civicCounts ?? [];
  $actions = [
    'all' => __t(__t('সব')),
    'new' => __t(__t('একদম নতুন')),
    'like_new' => __t(__t('প্রায় নতুন')),
    'good' => __t(__t('ভালো অবস্থা')),
    'functional' => __t(__t('চলাচলযোগ্য')),
  ];
  $modes = ['all' => __t(__t('যেকোনো উপায়')), 'safe_hub' => __t(__t('সেফ হাব')), 'public_landmark' => __t(__t('পাবলিক ল্যান্ডমার্ক')), 'courier' => __t(__t('কুরিয়ার'))];
@endphp

<section id="discovery-feed" class="w-full bg-surface/95 backdrop-blur sticky top-16 lg:top-20 z-30 pt-3 pb-2 border-b border-outline-variant/40">
  <div class="shell flex flex-col gap-2">

    {{-- ক্যাটাগরি পিল --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-1 -mx-4 px-4 sm:mx-0 sm:px-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
      <a href="{{ route('listings.explore') }}"
         class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-label text-label-md shadow-sm transition-colors {{ $f['category'] === 'all' ? 'bg-primary-container text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-medium' }}">
        {{ __t('সব') }} <span class="text-[11px] tabular-nums px-1.5 py-0.5 rounded-full {{ $f['category'] === 'all' ? 'bg-surface-container-lowest/25' : 'bg-surface-container-high' }}">{{ \App\Support\Locale::number($counts['all'] ?? 0) }}</span>
      </a>
      @foreach (($civicCategories ?? collect()) as $cat)
        @php $on = $f['category'] === $cat->slug; @endphp
        <a href="{{ route('listings.explore', ['category' => $cat->slug]) }}"
           class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-label text-label-md shadow-sm transition-colors {{ $on ? 'bg-primary-container text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-medium' }}">
          {{ app()->getLocale() === 'en' && $cat->name_en ? $cat->name_en : $cat->name_bn }}
          <span class="text-[11px] tabular-nums px-1.5 py-0.5 rounded-full {{ $on ? 'bg-surface-container-lowest/25' : 'bg-surface-container-high' }}">{{ \App\Support\Locale::number($cat->live_count ?? 0) }}</span>
        </a>
      @endforeach
    </div>

    {{-- দ্বিতীয় সারি: এলাকা, অবস্থা, উপায়, সাজানো --}}
    <form method="GET" action="{{ route('listings.explore') }}" class="flex flex-wrap items-center gap-2">
      @if (! empty($f['search']))
        <input type="hidden" name="q" value="{{ $f['search'] }}">
      @endif
      @if (($f['category'] ?? 'all') !== 'all')
        <input type="hidden" name="category" value="{{ $f['category'] }}">
      @endif

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[18px] text-primary absolute left-2.5 pointer-events-none">pin_drop</span>
        <select name="district" onchange="this.form.submit()" aria-label="{{ __t('এলাকা') }}"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[11rem]">
          <option value="">{{ __t('সব এলাকা') }}</option>
          @foreach (($civicDivisions ?? collect()) as $d)
            <option value="{{ $d->id }}" @selected((string) $f['location_id'] === (string) $d->id)>{{ place($d) }}</option>
          @endforeach
        </select>
      </label>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[18px] text-primary absolute left-2.5 pointer-events-none">tune</span>
        <select name="condition" onchange="this.form.submit()" aria-label="{{ __t('অবস্থা') }}"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[11rem]">
          @foreach ($actions as $key => $label)
            <option value="{{ $key }}" @selected(($f['condition'] ?? 'all') === $key)>{{ $key === 'all' ? __t('যেকোনো অবস্থা') : $label }}</option>
          @endforeach
        </select>
      </label>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[18px] text-primary absolute left-2.5 pointer-events-none">handshake</span>
        <select name="handover" onchange="this.form.submit()" aria-label="{{ __t('হস্তান্তরের উপায়') }}"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[11rem]">
          @foreach ($modes as $key => $label)
            <option value="{{ $key }}" @selected(($f['handover'] ?? 'all') === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </label>

      <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface px-3 py-2 font-label text-label-sm">
        <span class="material-symbols-outlined text-[18px]">filter_alt</span> {{ __t('ফিল্টার') }}
      </button>
      <a href="{{ route('listings.explore') }}" class="font-label text-label-sm text-on-surface-variant hover:text-primary px-2 py-2">{{ __t('রিসেট') }}</a>
    </form>
  </div>
</section>
