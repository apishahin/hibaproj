{{-- ইন-অ্যাপ নোটিফিকেশন — সাম্প্রতিক খবর সার্ভার থেকেই রেন্ডার হয়; বেল চাপলে সঙ্গে সঙ্গে দেখা যায় --}}
@auth
  @php
    $notificationCount = (int) (\App\Http\Controllers\MessageController::counts(auth()->user())['notifications'] ?? 0);
    $notificationLabel = $notificationCount > 0
      ? \App\Support\Locale::number($notificationCount).__t('টি অপঠিত নোটিফিকেশন')
      : __t('নোটিফিকেশন');
    $headerNotifications = auth()->user()->notifications()->latest()->limit(6)->get();
    $notificationSafeUrl = function ($url) {
      if (! is_string($url) || trim($url) === '') return null;
      if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) return $url;
      $parts = parse_url($url);
      if (! is_array($parts) || ! isset($parts['host']) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) return null;
      return strtolower($parts['host']) === strtolower(request()->getHost()) ? $url : null;
    };
  @endphp
  <div class="relative inline-flex" data-notification-root data-initial-count="{{ $headerNotifications->count() }}" data-unread-count="{{ $notificationCount }}"
       data-feed-url="{{ route('notifications.feed') }}"
       data-read-url-template="{{ route('notifications.read', ['notification' => '__ID__']) }}"
       data-read-all-url="{{ route('notifications.read-all') }}"
       data-loading-text="{{ __t('নোটিফিকেশন লোড হচ্ছে…') }}"
       data-empty-text="{{ __t('এখনো কোনো নোটিফিকেশন নেই') }}"
       data-error-text="{{ __t('নোটিফিকেশন আনা যায়নি। আবার চেষ্টা করুন।') }}"
       data-action-error-text="{{ __t('নোটিফিকেশন পঠিত করা যায়নি। আবার চেষ্টা করুন।') }}">
    <button type="button" aria-label="{{ $notificationLabel }}" title="{{ $notificationLabel }}"
            aria-expanded="false" data-notification-toggle data-bell-count-wrap
            data-has-count="{{ $notificationCount > 0 ? '1' : '0' }}"
            class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
      <span class="material-symbols-outlined text-[22px]">notifications</span>
      <span data-bell-count class="{{ $notificationCount > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-tertiary text-on-tertiary font-label text-[11px] leading-[18px] text-center">{{ $notificationCount > 99 ? '৯৯+' : \App\Support\Locale::number($notificationCount) }}</span>
    </button>

    <section data-notification-panel hidden role="region" aria-label="{{ __t('নোটিফিকেশন তালিকা') }}"
             class="absolute right-0 top-[calc(100%+0.5rem)] z-[80] w-[min(22rem,calc(100vw-1.5rem))] max-sm:fixed max-sm:left-3 max-sm:right-3 max-sm:top-16 max-sm:w-auto max-sm:max-w-none overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest shadow-2xl">
      <div class="flex items-center justify-between gap-3 border-b border-outline-variant px-4 py-3">
        <div class="min-w-0"><h2 class="font-headline text-title-sm text-on-surface">{{ __t('নোটিফিকেশন') }}</h2><p class="font-body text-[11px] text-on-surface-variant">{{ __t('যেটি খুলতে চান সেটিতে চাপ দিন') }}</p></div>
        <button type="button" data-notification-close aria-label="{{ __t('বন্ধ করুন') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container"><span class="material-symbols-outlined">close</span></button>
      </div>
      <div class="flex justify-end border-b border-outline-variant px-3 py-2">
        <button type="button" data-notification-read-all @if($notificationCount === 0) hidden @endif
                class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 font-label text-label-sm text-primary hover:bg-primary-fixed/40">
          <span class="material-symbols-outlined text-[17px]">done_all</span> {{ __t('সব পঠিত করুন') }}
        </button>
      </div>
      <div data-notification-items class="max-h-[min(65vh,30rem)] overflow-y-auto p-2">
        @forelse($headerNotifications as $notification)
          @php
            $notificationUrl = $notificationSafeUrl($notification->data['url'] ?? null);
            $notificationUnread = $notification->read_at === null;
            $notificationItemClass = 'flex items-start gap-2 rounded-xl px-3 py-3 '.($notificationUnread ? 'border-l-4 border-primary bg-primary-fixed/20' : 'hover:bg-surface-container');
            $notificationContentClass = 'flex min-w-0 flex-1 gap-3 text-left '.($notificationUrl ? 'cursor-pointer' : '');
          @endphp
          <div data-notification-row data-notification-id="{{ $notification->id }}" data-notification-read="{{ $notificationUnread ? '0' : '1' }}" class="{{ $notificationItemClass }}">
            @if($notificationUrl)<a href="{{ $notificationUrl }}" data-notification-open data-notification-id="{{ $notification->id }}" class="{{ $notificationContentClass }}">@else<div class="{{ $notificationContentClass }}">@endif
              <span class="material-symbols-outlined mt-0.5 shrink-0 text-primary">{{ $notification->data['icon'] ?? 'notifications' }}</span>
              <span class="min-w-0 flex-1"><span class="block font-label text-label-md text-on-surface">{{ $notification->data['title'] ?? __t('নোটিফিকেশন') }}</span>@if(!empty($notification->data['body']))<span class="mt-0.5 line-clamp-2 block font-body text-body-sm text-on-surface-variant">{{ $notification->data['body'] }}</span>@endif<span class="mt-1 block font-body text-[11px] text-on-surface-variant">{{ $notification->created_at?->locale(app()->getLocale())->diffForHumans() }}</span></span>
              @if($notificationUnread)<span data-notification-unread-dot class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-primary" aria-label="{{ __t('অপঠিত') }}"></span>@endif
            @if($notificationUrl)</a>@else</div>@endif
            @if($notificationUnread)
              <button type="button" data-notification-mark-read data-notification-id="{{ $notification->id }}"
                      aria-label="{{ __t('নোটিফিকেশন না খুলে পঠিত হিসেবে চিহ্নিত করুন') }}" title="{{ __t('পঠিত হিসেবে চিহ্নিত করুন') }}"
                      class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container hover:text-primary">
                <span class="material-symbols-outlined text-[18px]">done</span>
              </button>
            @endif
          </div>
        @empty
          <p class="px-3 py-6 text-center font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো নোটিফিকেশন নেই') }}</p>
        @endforelse
      </div>
      <div class="border-t border-outline-variant p-2"><button type="button" data-notification-more hidden class="w-full rounded-xl px-3 py-2 font-label text-label-md text-primary hover:bg-primary-fixed/40">{{ __t('আরও নোটিফিকেশন দেখুন') }}</button></div>
    </section>
  </div>
@endauth
