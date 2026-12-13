<div id="mobile-drawer" class="hidden fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="{{ __t('মোবাইল নেভিগেশন') }}">
  <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-inverse-surface/50"></div>
  <aside class="relative w-72 max-w-full min-h-screen bg-surface-container-lowest border-r border-outline-variant p-6 flex flex-col gap-6 shadow-xl">
    <div class="flex items-center justify-between">
      <span class="font-headline text-title-md text-on-surface">{{ __t('হীবা মেনু') }}</span>
      <button type="button" id="mobile-menu-close" aria-label="{{ __t('মেনু বন্ধ করুন') }}" class="w-10 h-10 rounded-lg inline-flex items-center justify-center text-on-surface hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
        <span class="material-symbols-outlined">{{ __t('close') }}</span>
      </button>
    </div>
    <nav class="flex flex-col gap-2">
      @foreach ([
        ['home', __t('হোম')],
        ['listings.explore', __t('উপহার খুঁজুন')],
        ['wishes.index', __t('উইশলিস্ট')],
        ['hubs.index', __t('সেফ হাব')],
        ['campaigns.index', __t('ক্যাম্পেইন')],
        ['stories.index', __t('কৃতজ্ঞতা ও গল্প')],
      ] as [$r, $label])
        @if (Route::has($r))
          <a href="{{ route($r) }}" class="px-3 py-2.5 rounded-lg font-label text-label-lg {{ $active === $r ? 'bg-primary-fixed text-on-primary-fixed' : 'text-on-surface-variant hover:bg-surface-container' }}">{{ __t($label) }}</a>
        @endif
      @endforeach
      @guest
        <a href="{{ route('login') }}" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg">{{ __t('লগইন') }}</a>
      @else
        {{-- v25.2 — হেডারের প্রোফাইল/বার্তা/ভাষা আইকন মোবাইলে সরানো হয়েছে,
             তাই সেই সব পথ এখানে (ড্রয়ারে) স্পষ্টভাবে রাখা হলো --}}
        <a href="{{ route('dashboard') }}" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg">{{ __t('ড্যাশবোর্ড') }}</a>
        <a href="{{ route('settings.profile') }}" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg">{{ __t('আমার প্রোফাইল') }}</a>
        <a href="{{ route('messages.index') }}" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg">{{ __t('বার্তা') }}</a>
        @if (\App\Support\Locale::switcherVisible('public'))
          <div class="px-3 pt-1">
            <p class="font-body text-[12px] text-on-surface-variant pb-1">{{ __t('ভাষা') }}</p>
            <div class="flex items-center gap-2">
              @foreach (\App\Support\Locale::available() as $code)
                <a href="{{ locale_switch_url($code) }}" data-locale-switch data-locale-code="{{ $code }}"
                   class="rounded-xl border px-3 py-1.5 font-label text-label-md {{ app()->getLocale() === $code ? 'border-primary text-primary' : 'border-outline-variant text-on-surface-variant' }}">
                  {{ \App\Support\Locale::SUPPORTED[$code]['native'] ?? $code }}
                </a>
              @endforeach
            </div>
          </div>
        @endif
        @if (auth()->user()->hasAnyRole(['super-admin', 'moderator']))
          <a href="{{ url('/admin') }}" class="px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container font-label text-label-lg">{{ __t('অ্যাডমিন প্যানেল') }}</a>
        @endif
      @endguest
    </nav>
  </aside>
</div>
