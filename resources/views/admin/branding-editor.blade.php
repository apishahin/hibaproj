@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    {{-- লাইভ প্রিভিউ --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('প্রিসেট') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('প্রিসেটগুলো দান, আস্থা, আশা, মর্যাদা ও মমতার অনুভব থেকে সাজানো। প্রয়োগ করলে সাইটে সেভ হবে; নিচের রঙগুলো বদলালে আগে লাইভ প্রিভিউ দেখুন।') }}</p>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        @foreach ($presets as $key => $p)
          <form method="POST" action="{{ url('/admin/branding-and-appearance/preset/' . $key) }}"
                class="rounded-xl border border-outline-variant p-4 flex items-center gap-3 hover:border-primary">
            @csrf
            <span class="w-10 h-10 rounded-lg shrink-0" style="background:{{ $p['primary'] }}"></span>
            <span class="w-6 h-10 rounded-lg shrink-0" style="background:{{ $p['secondary'] }}"></span>
            <span class="w-3 h-10 rounded-lg shrink-0 border border-outline-variant" style="background:{{ $p['surface'] }}"></span>
            <div class="min-w-0 flex-1">
              <p class="font-label text-label-md text-on-surface">{{ $p['label'] }}</p>
              <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ $p['meaning'] }}</p>
              <button type="submit" class="font-label text-label-sm text-primary">{{ __t('প্রয়োগ করুন →') }}</button>
            </div>
          </form>
        @endforeach
      </div>
    </section>

    {{-- রঙ ও আকৃতি --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('রঙ ও আকৃতি') }}</h2>
      <form method="POST" action="{{ url('/admin/settings/theme') }}" data-theme-preview-form class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf

      <section data-theme-preview aria-live="polite" class="md:col-span-2 rounded-2xl border border-outline-variant p-4 sm:p-5" style="--preview-primary:#005846;--preview-on-primary:#ffffff;--preview-primary-hover:#0f836a;--preview-secondary:#8a4b08;--preview-surface:#f7faf8;background:var(--preview-surface)">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h3 class="font-headline text-title-md text-on-surface">{{ __t('লাইভ রঙের প্রিভিউ') }}</h3>
            <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('রঙ বদলালে এখানে সঙ্গে সঙ্গে নমুনা দেখাবে; সংরক্ষণ না করা পর্যন্ত সাইটে পরিবর্তন হবে না।') }}</p>
          </div>
          <span class="rounded-full px-3 py-1 font-label text-label-sm" data-preview-secondary style="background:var(--preview-secondary);color:#fff">{{ __t('সহযোগিতার রং') }}</span>
        </div>
        <article class="mt-4 rounded-xl border border-outline-variant bg-white p-4 sm:p-5">
          <div class="flex items-start gap-3">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl font-label text-label-lg" data-preview-primary style="background:var(--preview-primary);color:var(--preview-on-primary)">হী</span>
            <div class="min-w-0 flex-1">
              <p class="font-label text-label-sm text-on-surface-variant">{{ __t('একটি পণ্য ভাগাভাগি') }}</p>
              <h4 class="mt-1 font-headline text-title-md text-on-surface">{{ __t('আপনার অপ্রয়োজনীয় জিনিস, কারও নতুন শুরু') }}</h4>
              <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('উপহারটি বিনামূল্যে দিন, যত্নের সঙ্গে গ্রহণ করুন।') }}</p>
            </div>
          </div>
          <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="button" data-preview-button class="rounded-xl px-4 py-2 font-label text-label-md" style="background:var(--preview-primary);color:var(--preview-on-primary)">{{ __t('উপহার দেখুন') }}</button>
            <button type="button" data-preview-hover class="rounded-xl px-4 py-2 font-label text-label-md" style="background:var(--preview-primary-hover);color:var(--preview-on-primary)">{{ __t('হোভার অবস্থা') }}</button>
            <button type="button" class="rounded-xl border border-outline-variant bg-white px-4 py-2 font-label text-label-md text-on-surface">{{ __t('বিস্তারিত') }}</button>
            <span class="ml-auto font-mono text-[11px] text-on-surface-variant" data-preview-values></span>
          </div>
        </article>
      </section>
        @foreach ($fields as $key => $meta)
          @php($field = str_replace('.', '_', $key))
          @if ($meta['type'] === 'bool')
            <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
              <input type="checkbox" name="{{ $field }}" value="1" @checked(settings($key)) class="w-4 h-4 rounded border-outline text-primary">
              {{ $meta['label'] }}
            </label>
          @else
            <div class="space-y-1">
              <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ $meta['label'] }}</label>
              <div class="flex gap-2">
                @if (in_array($key, ['theme.primary', 'theme.on_primary', 'theme.primary_hover', 'theme.secondary', 'theme.surface'], true))
                  <input type="color" value="{{ preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/', (string) (settings($key) ?: $meta['default'])) ? (settings($key) ?: $meta['default']) : $meta['default'] }}"
                         data-theme-color-picker="{{ $field }}" aria-label="{{ __t('রঙ বাছুন') }}" class="h-10 w-12 shrink-0 rounded border border-outline-variant">
                @endif
                <input id="{{ $field }}" name="{{ $field }}" value="{{ settings($key) ?? $meta['default'] }}"
                       @if (in_array($key, ['theme.primary', 'theme.on_primary', 'theme.primary_hover', 'theme.secondary', 'theme.surface'], true)) data-theme-color-value="{{ $field }}" @endif
                       class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
              </div>
            </div>
          @endif
        @endforeach
        <div class="md:col-span-2 flex flex-wrap gap-3 pt-2">
          <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ করুন') }}
          </button>
        </div>
      </form>
      <form method="POST" action="{{ url('/admin/branding-and-appearance/reset') }}" onsubmit="return confirm('সব রঙ ডিফল্টে ফিরবে?')">
        @csrf
        <button type="submit" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">restart_alt</span> {{ __t('ডিফল্টে ফেরান') }}
        </button>
      </form>
    </section>

    {{-- লোগো --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('লোগো') }}</h2>
      @if (settings('theme.logo_path'))
        <div class="flex items-center gap-3">
          <img src="{{ url('storage/' . settings('theme.logo_path')) }}" alt="{{ __t('লোগো') }}" class="h-12 w-auto rounded border border-outline-variant bg-white p-1">
          <code class="font-mono text-[11px] text-on-surface-variant">{{ settings('theme.logo_path') }}</code>
        </div>
      @else
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এখন আইকন-ভিত্তিক লোগো ব্যবহার হচ্ছে। PNG/SVG আপলোড করলে হেডারে সেটি দেখাবে।') }}</p>
      @endif
      <form method="POST" action="{{ url('/admin/branding-and-appearance/logo') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
        @csrf
        <input type="file" name="logo" accept="image/*" class="font-body text-body-sm">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">upload</span> {{ __t('আপলোড') }}
        </button>
      </form>
    </section>
  </div>

@push('scripts')
<script>
(() => {
  const form = document.querySelector('[data-theme-preview-form]');
  if (!form) return;
  const preview = form.querySelector('[data-theme-preview]');
  const validHex = (value) => /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(value.trim());
  const normalize = (value) => value.length === 4 ? '#' + [...value.slice(1)].map((c) => c + c).join('') : value;
  const keys = ['theme_primary', 'theme_on_primary', 'theme_primary_hover', 'theme_secondary', 'theme_surface'];
  const refresh = (key, source) => {
    const text = form.querySelector(`[data-theme-color-value="${key}"]`);
    const picker = form.querySelector(`[data-theme-color-picker="${key}"]`);
    if (!text || !picker) return;
    if (source === picker) text.value = picker.value;
    const value = text.value.trim();
    text.setAttribute('aria-invalid', String(value !== '' && !validHex(value)));
    if (!validHex(value)) return;
    picker.value = normalize(value);
    const property = {
      theme_primary: '--preview-primary',
      theme_on_primary: '--preview-on-primary',
      theme_primary_hover: '--preview-primary-hover',
      theme_secondary: '--preview-secondary',
      theme_surface: '--preview-surface'
    }[key];
    preview.style.setProperty(property, normalize(value));
    if (key === 'theme_surface') preview.style.backgroundColor = normalize(value);
    if (key === 'theme_primary') {
      preview.querySelectorAll('[data-preview-primary], [data-preview-button]').forEach((el) => el.style.backgroundColor = normalize(value));
    }
    if (key === 'theme_primary_hover') preview.querySelector('[data-preview-hover]').style.backgroundColor = normalize(value);
    if (key === 'theme_on_primary') {
      preview.querySelectorAll('[data-preview-primary], [data-preview-button]').forEach((el) => el.style.color = normalize(value));
    }
    if (key === 'theme_secondary') preview.querySelector('[data-preview-secondary]').style.backgroundColor = normalize(value);
    const labels = {theme_primary:'প্রধান',theme_on_primary:'লেখা',theme_primary_hover:'হোভার',theme_secondary:'সহায়ক',theme_surface:'পটভূমি'};
    preview.querySelector('[data-preview-values]').textContent = keys.map((item) => { const field = form.querySelector('[data-theme-color-value="' + item + '"]'); return field ? labels[item] + ' ' + field.value : ''; }).filter(Boolean).join(' · ');
  };
  keys.forEach((key) => {
    const text = form.querySelector(`[data-theme-color-value="${key}"]`);
    const picker = form.querySelector(`[data-theme-color-picker="${key}"]`);
    if (!text || !picker) return;
    text.addEventListener('input', () => refresh(key, text));
    picker.addEventListener('input', () => refresh(key, picker));
    picker.addEventListener('change', () => refresh(key, picker));
    refresh(key, text);
  });
})();
</script>
@endpush

@endsection
