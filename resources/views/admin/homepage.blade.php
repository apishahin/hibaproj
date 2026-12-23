@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    {{-- v25.2 — সংরক্ষণ আসলে কোথায় হচ্ছে তা স্পষ্ট করা (আগে বিভ্রান্তি ছিল) --}}
    @php($activeLayout = \App\Support\HomeLayouts::current())
    <div class="rounded-xl border border-primary bg-primary-fixed/40 px-5 py-4 space-y-2">
      <p class="font-label text-label-lg text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">info</span>
        {{ __t('সেকশনের ক্রম, লেখা ও রং এখন “হোম সেকশন” পাতায় থিম ধরে সংরক্ষণ হয়।') }}
      </p>
      <p class="font-body text-body-sm text-on-surface-variant">
        {{ __t('এই পাতায় শুধু থিম চালু করা যায় ও লেখা সম্পাদনা করা যায়। প্রতিটি থিমের সেকশন-ক্রম, ক্যাটাগরি ও চেহারা আলাদাভাবে ঠিক করতে যান:') }}
      </p>
      <div class="flex flex-wrap gap-2">
        @foreach ($layouts as $k => $info)
          <a href="{{ url('/admin/settings/home?layout=' . $k) }}"
             class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 font-label text-label-md {{ $k === $activeLayout ? 'border-primary bg-primary text-on-primary' : 'border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[16px]">{{ $info['icon'] }}</span>
            {{ __t($info['label']) }}{{ $k === $activeLayout ? ' — ' . __t('চালু') : '' }}
          </a>
        @endforeach
      </div>
    </div>

    <section id="impact-metrics" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <div>
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('হোমপেজের সম্মিলিত প্রভাব কার্ড') }}</h2>
        <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('টিক চিহ্ন দিয়ে লাইভ ডেটাবেস সংখ্যা দেখান বা লুকান। নিজস্ব সংখ্যা ম্যানুয়ালি যোগ করা যায়; ক্রম কম হলে আগে দেখাবে।') }}</p>
      </div>
      <form method="POST" action="{{ route('admin.homepage.metrics') }}" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          @foreach ($impactMetricDefinitions as $key => $definition)
            @php($metric = $impactMetricsConfig['builtins'][$key] ?? [])
            <div class="flex items-center gap-3 rounded-xl border border-outline-variant p-3">
              <input type="checkbox" name="metrics[builtins][{{ $key }}][enabled]" value="1" @checked($metric['enabled'] ?? false) class="h-4 w-4 accent-primary">
              <span class="material-symbols-outlined text-primary">{{ $definition['icon'] }}</span>
              <span class="flex-1 font-label text-label-md">{{ __t($definition['label']) }}</span>
              <label class="inline-flex items-center gap-1 text-body-sm">{{ __t('ক্রম') }}
                <input type="number" min="0" max="99" name="metrics[builtins][{{ $key }}][order]" value="{{ $metric['order'] ?? $loop->index }}" class="w-16 rounded-lg border border-outline-variant px-2 py-1">
              </label>
            </div>
          @endforeach
        </div>
        <div class="border-t border-outline-variant pt-4 space-y-3">
          <h3 class="font-label text-label-lg">{{ __t('নিজস্ব সংখ্যা') }}</h3>
          @php($customMetricRows = array_values($impactMetricsConfig['custom'] ?? []))
          @for ($i = 0; $i < 8; $i++)
            @php($metric = $customMetricRows[$i] ?? [])
            <div class="grid grid-cols-1 sm:grid-cols-[1fr_150px_110px_auto] items-center gap-2">
              <input name="custom[{{ $i }}][label]" maxlength="80" value="{{ old('custom.'.$i.'.label', $metric['label'] ?? '') }}" placeholder="{{ __t('লেবেল, যেমন: ঢাকা অঞ্চলের স্বেচ্ছাসেবক') }}" class="rounded-lg border border-outline-variant px-3 py-2">
              <input type="number" name="custom[{{ $i }}][value]" min="0" max="999999999" value="{{ old('custom.'.$i.'.value', $metric['value'] ?? '') }}" placeholder="{{ __t('সংখ্যা') }}" class="rounded-lg border border-outline-variant px-3 py-2">
              <input type="number" name="custom[{{ $i }}][order]" min="0" max="99" value="{{ old('custom.'.$i.'.order', $metric['order'] ?? ($i + 8)) }}" aria-label="{{ __t('ক্রম') }}" class="rounded-lg border border-outline-variant px-3 py-2">
              <label class="inline-flex items-center gap-1 text-body-sm"><input type="checkbox" name="custom[{{ $i }}][enabled]" value="1" @checked(old('custom.'.$i.'.enabled', $metric['enabled'] ?? false)) class="accent-primary">{{ __t('দেখান') }}</label>
            </div>
          @endfor
        </div>
        <button class="inline-flex items-center gap-2 rounded-xl bg-primary text-on-primary px-5 py-2.5 font-label"><span class="material-symbols-outlined text-[18px]">save</span>{{ __t('পরিসংখ্যান সংরক্ষণ') }}</button>
      </form>
    </section>

    {{-- কোন লেআউট এখন চালু --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('হোমপেজ লেআউট') }}</h2>
        <a href="{{ route('home') }}" target="_blank" class="font-label text-label-md text-primary inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">open_in_new</span> {{ __t('সাইটে দেখুন') }}
        </a>
      </div>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('তিনটি ভিন্ন ডিজাইন — এক ক্লিকে যেটি চালু করবেন, সাইটের হোমপেজ সেটিই হবে। প্রতিটির সেকশন আলাদাভাবে সাজানো যায়।') }}</p>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @foreach ($layouts as $key => $info)
          <div class="rounded-xl border p-4 space-y-2 {{ $key === $active ? 'border-primary bg-primary-fixed/40' : 'border-outline-variant' }}">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-primary">{{ $info['icon'] }}</span>
              <span class="font-label text-label-lg text-on-surface">{{ $info['label'] }}</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $info['blurb'] }}</p>
            @if (! empty($info['source']))
              <a href="{{ $info['source'] }}" target="_blank" rel="noopener"
                 class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline">
                <span class="material-symbols-outlined text-[14px]">code</span> {{ __t('সোর্স: github.com/apishahin/hibav2') }}
              </a>
            @endif
            @if ($key === $active)
              <span class="inline-flex items-center gap-1 rounded-full bg-primary text-on-primary px-3 py-1 font-label text-label-sm">
                <span class="material-symbols-outlined text-[14px]">check_circle</span> {{ __t('এখন চালু') }}
              </span>
            @else
              <form method="POST" action="{{ url('/admin/homepage/activate') }}">
                @csrf
                <input type="hidden" name="layout" value="{{ $key }}">
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface px-4 py-2 font-label text-label-md">
                  <span class="material-symbols-outlined text-[16px]">toggle_on</span> {{ __t('এই লেআউট চালু করুন') }}
                </button>
              </form>
            @endif
          </div>
        @endforeach
      </div>
    </section>

    {{-- hibav2 (civic) হিরোর লেখা — অ্যাডমিন নিয়ন্ত্রিত --}}
    @if (isset($layouts['civic']))
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">diversity_3</span> {{ __t('হীবা v2 হিরোর লেখা') }}
          </h2>
          <span class="font-body text-body-sm text-on-surface-variant">{{ __t('খালি রাখলে ডিফল্ট লেখা দেখাবে') }}</span>
        </div>
        <form method="POST" action="{{ url('/admin/homepage/texts') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          @csrf
          @foreach ($civicFields as $key => $meta)
            <label class="space-y-1 {{ ($meta['wide'] ?? false) ? 'sm:col-span-2' : '' }}">
              <span class="block font-label text-label-md text-on-surface">{{ $meta['label'] }}</span>
              @if (($meta['rows'] ?? 1) > 1)
                <textarea name="texts[{{ $key }}]" rows="{{ $meta['rows'] }}" class="w-full rounded-lg border border-outline-variant px-3 py-2 font-body text-body-sm">{{ old('texts.' . $key, setting($key)) }}</textarea>
              @else
                <input name="texts[{{ $key }}]" value="{{ old('texts.' . $key, setting($key)) }}" class="w-full rounded-lg border border-outline-variant px-3 py-2 font-body text-body-sm">
              @endif
            </label>
          @endforeach
          <div class="sm:col-span-2 flex justify-end">
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[16px]">save</span> {{ __t('লেখা সংরক্ষণ করুন') }}
            </button>
          </div>
        </form>
      </section>
    @endif

    {{-- প্রতিটি লেআউটের সেকশন --}}
    @foreach ($layouts as $key => $info)
      <section id="layout-{{ $key }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h3 class="font-headline text-title-sm text-on-surface flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">{{ $info['icon'] }}</span>
            {{ $info['label'] }} — {{ __t('সেকশন') }}
            @if ($key === $active)<span class="text-primary font-label text-label-sm">{{ __t('(চালু)') }}</span>@endif
          </h3>
          <a href="{{ url('/admin/settings/home?layout=' . $key) }}"
             class="font-label text-label-sm text-primary inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">tune</span>
            {{ __t('ক্যাটাগরি ও চেহারা') }}
          </a>
        </div>
        <form method="POST" action="{{ url('/admin/homepage/sections/' . $key) }}" class="space-y-2">
          @csrf
          @foreach ($info['sections'] as $i => $section)
            <div class="flex flex-wrap items-center gap-3 rounded-lg border border-outline-variant px-3 py-2">
              <input type="checkbox" name="sections[{{ $section['key'] }}][visible]" value="1" @checked($section['visible'])
                     class="w-4 h-4 rounded border-outline text-primary">
              <span class="font-label text-label-md text-on-surface flex-1">{{ $section['label'] }}</span>
              <label class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
                {{ __t('ক্রম') }}
                <input type="number" name="sections[{{ $section['key'] }}][order]" value="{{ $section['order'] }}" min="0" max="99"
                       class="w-16 rounded border border-outline-variant px-2 py-1 font-body text-body-sm">
              </label>
            </div>
          @endforeach
          <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ করুন') }}
          </button>
        </form>
      </section>
    @endforeach

    {{-- হিরো ও CTA-র লেখা --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('হোমপেজের লেখা') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('খালি রাখলে ডিফল্ট লেখা দেখাবে — সব লেআউটেই কার্যকর।') }}</p>
      <form method="POST" action="{{ url('/admin/homepage/texts') }}" class="space-y-3">
        @csrf
        @foreach ($heroFields as $fieldKey => $label)
          @php($field = str_replace('.', '_', $fieldKey))
          <div class="space-y-1">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ $label }}</label>
            <input id="{{ $field }}" name="{{ $field }}" value="{{ settings($fieldKey) }}"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $fieldKey }}</code>
          </div>
        @endforeach
        <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ করুন') }}
        </button>
      </form>
    </section>
  </div>
@endsection
