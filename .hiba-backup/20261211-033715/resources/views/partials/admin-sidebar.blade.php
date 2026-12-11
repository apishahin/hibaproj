@php
  $items = [
    ['admin.dashboard', 'dashboard', 'ওভারভিউ'],
    ['admin.analytics', 'monitoring', 'অ্যানালিটিক্স'],
    ['admin.moderation', 'fact_check', 'মডারেশন কিউ'],
    ['admin.users', 'group', 'সদস্য ও ভূমিকা'],
    ['admin.volunteers', 'volunteer_activism', 'স্বেচ্ছাসেবক'],
    ['admin.volunteer-applications', 'assignment_ind', 'আবেদনসমূহ'],
    ['admin.donations', 'payments', 'অনুদান'],
    ['admin.partners', 'handshake', 'সহযোগী সংস্থা'],
    ['admin.cms', 'article', 'কনটেন্ট (CMS)'],
    ['admin.categories', 'category', 'ক্যাটাগরি ও ফুটার'],
    ['admin.locations', 'pin_drop', 'লোকেশন হায়ারার্কি'],
    ['admin.audit-logs', 'history', 'অডিট লগ'],
    ['admin.settings.system', 'health_and_safety', 'সিস্টেম হেলথ'],
  ];
@endphp
<aside class="hidden lg:flex flex-col gap-1 self-start sticky top-20">
  @foreach ($items as [$r, $icon, $label])
    <a href="{{ route($r) }}" class="flex items-center gap-2 px-3 py-2 rounded-lg font-label text-label-lg {{ ($active ?? '') === $r ? 'bg-primary-fixed text-on-primary-fixed' : 'text-on-surface-variant hover:bg-surface-container' }}">
      <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>{{ $label }}
    </a>
  @endforeach
</aside>
