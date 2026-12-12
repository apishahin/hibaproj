{{-- অনুসন্ধান ও ফিল্টার — হোম থেকেই এক্সপ্লোারে নিয়ে যায় --}}
<form method="GET" action="{{ route('listings.explore') }}" class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4">
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="sm:col-span-2 space-y-1">
      <label for="home-q" class="block font-label text-label-md text-on-surface">{{ __t('খুঁজুন') }}</label>
      <div class="flex gap-2">
        <input id="home-q" name="q" value="{{ request('q') }}" placeholder="{{ __t('যেমন: চেয়ার, বই, সাইকেল') }}"
               class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-primary text-on-primary px-4 py-2.5 font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">search</span>
        </button>
      </div>
    </div>
    <div class="space-y-1">
      <label for="home-district" class="block font-label text-label-md text-on-surface">{{ __t('জেলা') }}</label>
      <select id="home-district" name="district" class="w-full rounded-lg border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md">
        <option value="">{{ __t('সব জেলা') }}</option>
        @foreach (\App\Models\District::where('is_active', true)->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')->limit(64)->get() as $d)
          <option value="{{ $d->id }}" @selected((string) request('district') === (string) $d->id)>
            {{ app()->getLocale() === 'en' && $d->name_en ? $d->name_en : $d->name_bn }}
          </option>
        @endforeach
      </select>
    </div>
  </div>
  <p class="mt-2 font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
    <span class="material-symbols-outlined text-[16px]">my_location</span>
    {{ session('geo.district') ? session('geo.district') . ' থেকে শুরু হচ্ছে' : 'আপনার অবস্থান অনুযায়ী সাজানো হবে' }}
  </p>
</form>
