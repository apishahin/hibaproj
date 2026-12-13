@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    {{-- লাইভ প্রিভিউ --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('প্রিসেট') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এক ক্লিকে পুরো সাইটের রঙ বদলায় — পরে আলাদা আলাদা রঙও ঠিক করতে পারবেন।') }}</p>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        @foreach ($presets as $key => $p)
          <form method="POST" action="{{ url('/admin/branding-and-appearance/preset/' . $key) }}"
                class="rounded-xl border border-outline-variant p-4 flex items-center gap-3 hover:border-primary">
            @csrf
            <span class="w-10 h-10 rounded-lg shrink-0" style="background:{{ $p['primary'] }}"></span>
            <span class="w-6 h-10 rounded-lg shrink-0" style="background:{{ $p['secondary'] }}"></span>
            <div class="flex-1">
              <p class="font-label text-label-md text-on-surface">{{ $p['label'] }}</p>
              <button type="submit" class="font-label text-label-sm text-primary">{{ __t('প্রয়োগ করুন →') }}</button>
            </div>
          </form>
        @endforeach
      </div>
    </section>

    {{-- রঙ ও আকৃতি --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('রঙ ও আকৃতি') }}</h2>
      <form method="POST" action="{{ url('/admin/settings/theme') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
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
                @if (str_contains($key, 'primary') || str_contains($key, 'secondary') || str_contains($key, 'surface'))
                  <input type="color" value="{{ settings($key) ?: $meta['default'] }}" oninput="this.nextElementSibling.value=this.value"
                         class="h-10 w-12 rounded border border-outline-variant">
                @endif
                <input id="{{ $field }}" name="{{ $field }}" value="{{ settings($key) ?? $meta['default'] }}"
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
@endsection
