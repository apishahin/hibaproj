{{--
  মার্কেটপ্লেসের sticky ডিসকভারি বার — hibav2-র "Sticky discovery filter bar"।
  ক্যাটাগরি পিল + এলাকা + অবস্থা + হস্তান্তর + সাজানো, সবই আসল GET কুয়েরি।
  মোবাইলে পিলগুলো অনুভূমিক স্ক্রল করে, বাকি কন্ট্রোল দুটি সারিতে ভাঁজ হয়।
--}}
@php
  $f = [
    'category' => request('category', ''),
    'district' => request('district', ''),
    'condition' => request('condition', ''),
    'handover' => request('handover', ''),
    'sort' => request('sort', 'recent'),
    'q' => request('q', ''),
  ];
  $counts = $civicCounts ?? [];
  $keep = array_filter(request()->except(['category', 'district', 'condition', 'handover', 'sort', 'page']));
  $pill = 'shrink-0 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md shadow-sm transition-colors';
  $on = 'bg-primary-container text-on-primary font-semibold';
  $off = 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-medium';
@endphp

<section id="discovery-feed" class="w-full bg-surface/95 backdrop-blur sticky top-16 lg:top-20 z-30 border-b border-outline-variant/40" x-data="{ more: false }">
  <div class="shell py-2.5 space-y-2">

    {{-- ক্যাটাগরি পিল --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-0.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
      <a href="{{ route('listings.explore', $keep) }}" class="{{ $pill }} {{ empty($f['category']) ? $on : $off }}">
        {{ __t('সব') }} <span class="text-[11px] tabular-nums px-1.5 py-0.5 rounded-full {{ empty($f['category']) ? 'bg-surface-container-lowest/25' : 'bg-surface-container-high' }}">{{ \App\Support\Locale::number($counts['all'] ?? 0) }}</span>
      </a>
      @foreach (($civicCategories ?? collect()) as $cat)
        @php $isOn = $f['category'] === $cat->slug; @endphp
        <a href="{{ route('listings.explore', array_merge($keep, ['category' => $cat->slug])) }}" class="{{ $pill }} {{ $isOn ? $on : $off }}">
          {{ app()->getLocale() === 'en' && $cat->name_en ? $cat->name_en : $cat->name_bn }}
          <span class="text-[11px] tabular-nums px-1.5 py-0.5 rounded-full {{ $isOn ? 'bg-surface-container-lowest/25' : 'bg-surface-container-high' }}">{{ \App\Support\Locale::number($cat->live_count ?? 0) }}</span>
        </a>
      @endforeach
    </div>

    {{-- দ্বিতীয় সারি: এলাকা / অবস্থা / উপায় / সাজানো --}}
    <form method="GET" action="{{ route('listings.explore') }}" class="flex flex-wrap items-center gap-2">
      @if ($f['q'])<input type="hidden" name="q" value="{{ $f['q'] }}">@endif
      @if ($f['category'])<input type="hidden" name="category" value="{{ $f['category'] }}">@endif

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[17px] text-primary absolute left-2.5 pointer-events-none">pin_drop</span>
        <select name="district" onchange="this.form.submit()" aria-label="{{ __t('এলাকা') }}"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[10rem]">
          <option value="">{{ __t('সব এলাকা') }}</option>
          @foreach (($civicDivisions ?? collect()) as $d)
            <option value="{{ $d->id }}" @selected((string) $f['district'] === (string) $d->id)>{{ place($d) }}</option>
          @endforeach
        </select>
      </label>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[17px] text-primary absolute left-2.5 pointer-events-none">handshake</span>
        <select name="handover" onchange="this.form.submit()" aria-label="{{ __t('হস্তান্তরের উপায়') }}"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[10rem]">
          <option value="">{{ __t('যেকোনো উপায়') }}</option>
          @foreach (\App\Support\GiftListingForm::enabledHandoverOptions() as $k => $option)
            <option value="{{ $k }}" @selected($f['handover'] === $k)>{{ $option['label'] }}</option>
          @endforeach
        </select>
      </label>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[17px] text-primary absolute left-2.5 pointer-events-none">verified</span>
        <select name="condition" onchange="this.form.submit()" aria-label="{{ __t('অবস্থা') }}"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[10rem]">
          <option value="">{{ __t('যেকোনো অবস্থা') }}</option>
          @foreach (\App\Support\GiftListingForm::conditionOptions() as $k => $option) @if($option['enabled'])
            <option value="{{ $k }}" @selected($f['condition'] === $k)>{{ $option['label'] }}</option>
          @endif @endforeach
        </select>
      </label>

      <label class="relative inline-flex items-center">
        <span class="material-symbols-outlined text-[17px] text-primary absolute left-2.5 pointer-events-none">sort</span>
        <select name="sort" onchange="this.form.submit()" aria-label="{{ __t('সাজানো') }}"
                class="appearance-none bg-surface-container-lowest text-on-surface font-label text-label-sm pl-8 pr-7 py-2 rounded-lg shadow-sm border border-outline-variant/60 cursor-pointer max-w-[10rem]">
          <option value="recent" @selected($f['sort'] === 'recent')>{{ __t('সাম্প্রতিক') }}</option>
          <option value="popular" @selected($f['sort'] === 'popular')>{{ __t('জনপ্রিয়') }}</option>
        </select>
      </label>

      <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface px-3 py-2 font-label text-label-sm">
        <span class="material-symbols-outlined text-[17px]">filter_alt</span> {{ __t('প্রয়োগ') }}
      </button>
      <a href="{{ route('listings.explore') }}" class="font-label text-label-sm text-on-surface-variant hover:text-primary px-1.5 py-2">{{ __t('রিসেট') }}</a>
    </form>
  </div>
</section>
