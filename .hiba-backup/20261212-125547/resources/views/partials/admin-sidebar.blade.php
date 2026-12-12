@php
  $groups = [
    'প্রধান' => [
      ['admin.dashboard', 'dashboard', 'ওভারভিউ'],
      ['admin.analytics', 'monitoring', 'অ্যানালিটিক্স'],
    ],
    'উপহার' => [
      ['admin.review.queue', 'fact_check', 'মডারেশন কিউ'],
      ['admin.moderation', 'inventory_2', 'পুরোনো মডারেশন'],
      ['admin.categories', 'category', 'ক্যাটাগরি'],
    ],
    'মানুষ' => [
      ['admin.users', 'group', 'সদস্য'],
      ['admin.roles', 'badge', 'ভূমিকা ও অনুমতি'],
      ['admin.volunteers', 'volunteer_activism', 'স্বেচ্ছাসেবক'],
      ['admin.volunteer-applications', 'assignment_ind', 'আবেদনসমূহ'],
    ],
    'তহবিল' => [
      ['admin.donations', 'payments', 'অনুদান'],
      ['admin.export.index', 'table_view', 'এক্সেল রপ্তানি'],
      ['admin.partners', 'handshake', 'সহযোগী সংস্থা'],
    ],
    'কনটেন্ট' => [
      ['admin.cms.pages.index', 'article', 'পেজ তৈরি'],
      ['admin.cms', 'web', 'কনটেন্ট ড্যাশবোর্ড'],
    ],
    'সেটিংস' => [
      ['admin.homepage', 'space_dashboard', 'হোমপেজ'],
      ['admin.branding.editor', 'palette', 'থিম ও ব্র্যান্ডিং'],
      ['admin.settings.group', 'tune', 'সাইট সেটিংস'],
      ['admin.api-access', 'api', 'API অ্যাক্সেস'],
      ['admin.locations', 'pin_drop', 'লোকেশন'],
      ['admin.hubs', 'location_on', 'সেফ হাব'],
      ['admin.audit-logs', 'history', 'অডিট লগ'],
      ['admin.settings.system', 'health_and_safety', 'সিস্টেম হেলথ'],
      ['admin.maintenance', 'backup', 'ব্যাকআপ ও ক্যাশে'],
      ['admin.maintenance.storage', 'photo_library', 'ছবি ও স্টোরেজ'],
    ],
  ];
  $active = $active ?? '';
  $isActive = fn (string $route) => $active === $route
      || ($route === 'admin.settings.group' && str_starts_with($active, 'admin.settings'))
      || ($route === 'admin.review.queue' && str_starts_with($active, 'admin.review'))
      || ($route === 'admin.maintenance' && (str_starts_with($active, 'admin.maintenance') || str_starts_with($active, 'admin.storage')))
      || ($route === 'admin.hubs' && str_starts_with($active, 'admin.hubs'));
@endphp
<aside class="hidden lg:flex flex-col gap-4 self-start sticky top-20 max-h-[calc(100vh-6rem)] overflow-y-auto pr-1">
  @foreach ($groups as $groupLabel => $items)
    <div class="space-y-1">
      <p class="px-3 font-label text-label-sm text-on-surface-variant uppercase tracking-wide">{{ $groupLabel }}</p>
      @foreach ($items as [$r, $icon, $label])
        @if (Route::has($r))
          <a href="{{ route($r) }}" @if ($isActive($r)) aria-current="page" @endif
             class="flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-lg {{ $isActive($r) ? 'bg-primary-fixed text-on-primary-fixed' : 'text-on-surface-variant hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>{{ $label }}
          </a>
        @endif
      @endforeach
    </div>
  @endforeach
</aside>
