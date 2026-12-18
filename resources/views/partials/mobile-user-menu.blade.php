{{-- মোবাইল bottom-nav-এর user icon থেকে খোলা পূর্ণ account menu --}}
@auth
  @php
    $mobileMenuItems = collect(settings('usermenu.items') ?? [])
        ->filter(function ($item) {
            $routeName = $item['route'] ?? '';
            if (! setting_bool('features.api', true) && (str_starts_with($routeName, 'api.tokens.') || str_contains($routeName, 'api-token') || str_contains($routeName, 'api.tokens'))) return false;
            if (! ($item['visible'] ?? true) || ! \Illuminate\Support\Facades\Route::has($routeName)) return false;
            // নিচে fixed links ও role-check করা Admin dashboard একবারই যোগ হবে।
            if (in_array($routeName, ['dashboard', 'messages.index', 'notifications.index', 'admin.dashboard'], true)) return false;
            if (str_starts_with($routeName, 'admin.') && ! auth()->user()->hasAnyRole(['super-admin', 'moderator'])) return false;
            $role = $item['role'] ?? '';
            if ($role === '') return true;
            if ($role === 'admin') return auth()->user()->hasAnyRole(['super-admin', 'moderator']);
            return auth()->user()->hasRole($role);
        })
        ->values();
    $mobileIsAdmin = auth()->user()->hasAnyRole(['super-admin', 'moderator']);
    $mobileIsMediator = auth()->user()->hasRole('mediator');
    $mobileNotificationCount = (int) (\App\Http\Controllers\MessageController::counts(auth()->user())['notifications'] ?? 0);
  @endphp
  <div id="hiba-mobile-user-menu" class="hidden fixed inset-0 z-[65]" data-mobile-user-menu aria-hidden="true">
    <div class="absolute inset-0 bg-inverse-surface/45 backdrop-blur-sm" data-mobile-user-menu-close></div>
    <div class="absolute inset-x-0 bottom-[calc(4rem_+_env(safe-area-inset-bottom))] px-3 sm:bottom-16 sm:flex sm:justify-center lg:inset-0 lg:items-center">
      <section class="mx-auto w-full max-w-md max-h-[78dvh] overflow-y-auto rounded-2xl bg-surface-container-lowest border border-outline-variant shadow-2xl p-4" role="dialog" aria-modal="true" aria-label="{{ __t('আমার অ্যাকাউন্ট মেনু') }}">
        <div class="flex items-start justify-between gap-3 pb-3 border-b border-outline-variant">
          <div class="min-w-0">
            <p class="font-label text-label-lg text-on-surface truncate">{{ auth()->user()->name }}</p>
            <p class="font-body text-body-sm text-on-surface-variant truncate">{{ auth()->user()->email }}</p>
          </div>
          <button type="button" data-mobile-user-menu-close class="w-9 h-9 shrink-0 rounded-full bg-surface-container text-on-surface-variant" aria-label="{{ __t('বন্ধ করুন') }}">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>
        <nav class="py-2 space-y-0.5" aria-label="{{ __t('অ্যাকাউন্ট মেনু') }}">
          <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-on-surface-variant">dashboard</span>{{ __t('ড্যাশবোর্ড') }}
          </a>
          <a href="{{ route('messages.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-on-surface-variant">forum</span>{{ __t('বার্তা') }}
          </a>
          <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-on-surface-variant">notifications</span>
            <span class="flex-1">{{ __t('নোটিফিকেশন') }}</span>
            <span data-bell-count class="{{ $mobileNotificationCount > 0 ? '' : 'hidden' }} min-w-[20px] h-5 px-1 rounded-full bg-tertiary text-on-tertiary font-label text-[11px] leading-5 text-center">{{ $mobileNotificationCount > 99 ? '৯৯+' : \App\Support\Locale::number($mobileNotificationCount) }}</span>
          </a>
          @foreach ($mobileMenuItems as $item)
            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-on-surface hover:bg-surface-container">
              <span class="material-symbols-outlined text-on-surface-variant">{{ $item['icon'] ?? 'chevron_right' }}</span>{{ __t($item['label']) }}
            </a>
          @endforeach
          @if ($mobileIsAdmin)
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-primary hover:bg-surface-container">
              <span class="material-symbols-outlined">admin_panel_settings</span>{{ __t('প্রশাসনিক প্যানেল') }}
            </a>
          @endif
          @if ($mobileIsMediator)
            <a href="{{ route('mediator.desk') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-on-surface hover:bg-surface-container">
              <span class="material-symbols-outlined">handshake</span>{{ __t('মধ্যস্থতাকারী ডেস্ক') }}
            </a>
          @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="border-t border-outline-variant pt-2">
          @csrf
          <button type="submit" class="w-full flex items-center gap-3 rounded-lg px-3 py-2.5 text-error hover:bg-surface-container text-left">
            <span class="material-symbols-outlined">logout</span>{{ __t('লগআউট') }}
          </button>
        </form>
      </section>
    </div>
  </div>
@endauth
