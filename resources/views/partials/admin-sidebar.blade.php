@php
  $groups = [
    __t('প্রধান') => [
      ['admin.dashboard', 'dashboard', __t('ওভারভিউ')],
      ['admin.analytics', 'monitoring', __t('অ্যানালিটিক্স')],
    ],
    __t('উপহার') => [],
    __t('মডারেশন ও নিরাপত্তা') => [],
    __t('মানুষ') => [
      ['admin.users', 'group', __t('সদস্য')],
      ['admin.roles', 'badge', __t('ভূমিকা ও অনুমতি')],
      ['admin.volunteers', 'volunteer_activism', __t('স্বেচ্ছাসেবক')],
      ['admin.volunteer-applications', 'assignment_ind', __t('আবেদনসমূহ')],
      ['admin.community-profiles', 'diversity_3', __t('শুভাকাঙ্ক্ষী ডিরেক্টরি')],
    ],
    __t('তহবিল') => [
      ['admin.donations', 'payments', __t('অনুদান')],
      ['admin.export.index', 'table_view', __t('এক্সেল রপ্তানি')],
      ['admin.partners', 'handshake', __t('সহযোগী সংস্থা')],
    ],
    __t('কনটেন্ট') => [
      ['admin.cms.pages.index', 'article', __t('পেজ তৈরি')],
      ['admin.cms', 'web', __t('কনটেন্ট ড্যাশবোর্ড')],
    ],
    __t('সেটিংস') => [
      ['admin.homepage', 'space_dashboard', __t('হোমপেজ')],
      ['admin.branding.editor', 'palette', __t('থিম ও ব্র্যান্ডিং')],
      ['admin.site-texts', 'edit_note', __t('সাইটের লেখা')],
      ['admin.settings.index', 'tune', __t('সাইট সেটিংস')],
      ['admin.api-access', 'api', __t('API অ্যাক্সেস')],
      ['admin.locations', 'pin_drop', __t('লোকেশন')],
      ['admin.hubs', 'location_on', __t('সেফ হাব')],
      ['admin.audit-logs', 'history', __t('অডিট লগ')],
      ['admin.settings.system', 'health_and_safety', __t('সিস্টেম হেলথ')],
      ['admin.maintenance', 'backup', __t('ব্যাকআপ ও ক্যাশে')],
      ['admin.maintenance.storage', 'photo_library', __t('ছবি ও স্টোরেজ')],
    ],
  ];
  if (auth()->user()?->can('listings.approve')) {
      $groups[__t('উপহার')][] = ['admin.review.queue', 'fact_check', __t('উপহার তালিকা')];
      $groups[__t('উপহার')][] = ['admin.categories', 'category', __t('ক্যাটাগরি')];
  }
  if (auth()->user()?->can('reports.handle') || auth()->user()?->can('listings.approve')) {
      $groups[__t('মডারেশন ও নিরাপত্তা')][] = ['admin.moderation', 'report', __t('রিপোর্ট ও নিরাপত্তা')];
  }
  if (auth()->user()?->can('stories.moderate')) {
      $groups[__t('মডারেশন ও নিরাপত্তা')][] = ['admin.stories.review', 'auto_stories', __t('কৃতজ্ঞতার গল্প')];
  }
  if (auth()->user()?->can('wishes.moderate')) {
      $groups[__t('মডারেশন ও নিরাপত্তা')][] = ['admin.wishes.review', 'volunteer_activism', __t('উইশলিস্ট মডারেশন')];
  }
  if (auth()->user()?->can('users.manage')) {
      $groups[__t('মডারেশন ও নিরাপত্তা')][] = ['admin.device-reviews.index', 'devices', __t('ডিভাইস review')];
  }
  if (empty($groups[__t('উপহার')])) unset($groups[__t('উপহার')]);
  if (empty($groups[__t('মডারেশন ও নিরাপত্তা')])) unset($groups[__t('মডারেশন ও নিরাপত্তা')]);
  $active = $active ?? '';
  $mobileNav = $mobileNav ?? false;
  $isActive = fn (string $route) => $active === $route
      || (in_array($route, ['admin.settings.index', 'admin.settings.group'], true) && str_starts_with($active, 'admin.settings'))
      || ($route === 'admin.review.queue' && str_starts_with($active, 'admin.review'))
      || ($route === 'admin.wishes.review' && str_starts_with($active, 'admin.wishes'))
      || ($route === 'admin.stories.review' && str_starts_with($active, 'admin.stories'))
      || ($route === 'admin.device-reviews.index' && str_starts_with($active, 'admin.device-reviews'))
      || ($route === 'admin.maintenance' && (str_starts_with($active, 'admin.maintenance') || str_starts_with($active, 'admin.storage')))
      || ($route === 'admin.hubs' && str_starts_with($active, 'admin.hubs'))
      || ($route === 'admin.community-profiles' && str_starts_with($active, 'admin.community-profiles'));
@endphp
@if ($mobileNav)
  <div id="admin-mobile-nav" class="hidden fixed inset-0 z-[80] lg:hidden" role="dialog" aria-modal="true" aria-labelledby="admin-mobile-nav-title" aria-hidden="true">
    <button type="button" data-admin-nav-close class="absolute inset-0 bg-inverse-surface/50 backdrop-blur-sm" aria-label="{{ __t('মেনু বন্ধ করুন') }}"></button>
    <aside class="relative z-10 flex h-full w-[min(20rem,88vw)] flex-col gap-4 overflow-y-auto bg-surface-container-lowest p-4 shadow-2xl" aria-label="{{ __t('অ্যাডমিন নেভিগেশন') }}">
      <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">
        <div>
          <p id="admin-mobile-nav-title" class="font-headline text-title-md text-on-surface">{{ __t('অ্যাডমিন মেনু') }}</p>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সব প্রশাসনিক অপশন') }}</p>
        </div>
        <button type="button" data-admin-nav-close aria-label="{{ __t('মেনু বন্ধ করুন') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>
@else
  <aside class="hidden lg:flex flex-col gap-4 self-start sticky top-20 max-h-[calc(100vh-6rem)] overflow-y-auto pr-1" aria-label="{{ __t('অ্যাডমিন নেভিগেশন') }}">
@endif
  @foreach ($groups as $groupLabel => $items)
    <div class="space-y-1">
      <p class="px-3 font-label text-label-sm text-on-surface-variant uppercase tracking-wide">{{ __t($groupLabel) }}</p>
      @foreach ($items as [$r, $icon, $label])
        @if (Route::has($r))
          <a href="{{ route($r) }}" @if ($isActive($r)) aria-current="page" @endif
             class="flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-lg {{ $isActive($r) ? 'bg-primary-fixed text-on-primary-fixed' : 'text-on-surface-variant hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>{{ __t($label) }}
          </a>
        @endif
      @endforeach
    </div>
  @endforeach
  @if ($mobileNav)
    <div class="mt-auto border-t border-outline-variant pt-3 space-y-1">
      @if (\App\Support\Locale::switcherVisible('admin'))
        <div class="px-2 pb-2">
          <p class="font-body text-[12px] text-on-surface-variant mb-1">{{ __t('ভাষা') }}</p>
          <div class="flex flex-wrap gap-2">
            @foreach (\App\Support\Locale::available() as $code)
              <a href="{{ locale_switch_url($code) }}" data-locale-switch data-locale-code="{{ $code }}" class="rounded-lg border px-3 py-1.5 font-label text-label-sm {{ app()->getLocale() === $code ? 'border-primary text-primary' : 'border-outline-variant text-on-surface-variant' }}">{{ \App\Support\Locale::SUPPORTED[$code]['native'] ?? $code }}</a>
            @endforeach
          </div>
        </div>
      @endif
      <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-lg px-3 py-2.5 font-label text-label-md text-on-surface-variant hover:bg-surface-container">
        <span class="material-symbols-outlined">public</span>{{ __t('সাইটে ফিরুন') }}
      </a>
    </div>
  @endif
</aside>
@if ($mobileNav)
  </div>
@endif
