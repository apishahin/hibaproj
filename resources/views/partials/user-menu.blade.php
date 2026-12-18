{{-- সাইটের ইউজার আইকন — ক্লিক করলে অ্যাডমিন-নিয়ন্ত্রিত মেনু --}}
@auth
  @php
    $menu = collect(settings('usermenu.items') ?? [])
        ->filter(function ($i) {
            $routeName = $i['route'] ?? '';
            if (! setting_bool('features.api', true) && (str_starts_with($routeName, 'api.tokens.') || str_contains($routeName, 'api-token') || str_contains($routeName, 'api.tokens'))) {
                return false;
            }
            if (! ($i['visible'] ?? true) || ! \Illuminate\Support\Facades\Route::has($routeName)) {
                return false;
            }
            // Message ও Admin dashboard link নিচে fixed/role-check করা হয়, তাই তালিকায় আবার দেখাই না।
            if (in_array($routeName, ['messages.index', 'admin.dashboard'], true)) {
                return false;
            }
            if (str_starts_with($routeName, 'admin.') && ! auth()->user()->hasAnyRole(['super-admin', 'moderator'])) {
                return false;
            }

            $role = $i['role'] ?? '';
            if ($role === '') {
                return true;
            }
            if ($role === 'admin') {
                return auth()->user()->hasAnyRole(['super-admin', 'moderator']);
            }

            return auth()->user()->hasRole($role);
        })
        ->values();
    $isAdmin = auth()->user()->hasAnyRole(['super-admin', 'moderator']);
    $isMediator = auth()->user()->hasRole('mediator');
  @endphp

  <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
    <button type="button" @click="open = !open" aria-haspopup="true" :aria-expanded="open"
            class="inline-flex items-center justify-center rounded-xl focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none"
            aria-label="{{ __t('আমার অ্যাকাউন্ট') }}">
      {{-- v22 — নামের আদ্যক্ষর নয়: নিজের ছবি, না থাকলে সাধারণ ইউজার আইকন --}}
      <x-avatar :user="auth()->user()" size="10" id="hiba-user-avatar" />
    </button>

    <div x-show="open" x-cloak @click.outside="open = false" x-transition
         class="absolute right-0 mt-2 w-64 rounded-xl bg-surface-container-lowest border border-outline-variant shadow-lg overflow-hidden z-50">
      <div class="px-4 py-3 border-b border-outline-variant">
        <p class="font-label text-label-lg text-on-surface truncate">{{ auth()->user()->name }}</p>
        <p class="font-body text-body-sm text-on-surface-variant truncate">{{ auth()->user()->email }}</p>
        <div class="flex flex-wrap gap-1 pt-1.5">
          @foreach (auth()->user()->getRoleNames() as $role)
            <span class="rounded-full bg-primary-fixed text-on-primary-fixed px-2 py-0.5 font-label text-label-sm">{{ $role }}</span>
          @endforeach
        </div>
      </div>

      <nav class="py-1.5">
        {{-- v22 — বার্তা সবসময় সবার আগে --}}
        <a href="{{ route('messages.index') }}"
           class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-on-surface hover:bg-surface-container">
          <span class="material-symbols-outlined text-[20px] text-on-surface-variant">forum</span> {{ __t('বার্তা') }}
        </a>
        @foreach ($menu as $item)
          <a href="{{ route($item['route']) }}"
             class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[20px] text-on-surface-variant">{{ $item['icon'] ?? 'chevron_right' }}</span>
            {{ __t($item['label']) }}
          </a>
        @endforeach
      </nav>

      <div class="border-t border-outline-variant py-1.5">
        @if ($isAdmin)
          <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-primary hover:bg-surface-container">
            <span class="material-symbols-outlined text-[20px]">{{ __t('admin_panel_settings') }}</span>{{ __t('প্রশাসনিক প্যানেল') }}</a>
        @endif
        @if ($isMediator)
          <a href="{{ route('mediator.desk') }}" class="flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[20px]">{{ __t('handshake') }}</span>{{ __t('মধ্যস্থতাকারী ডেস্ক') }}</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="w-full flex items-center gap-2.5 px-4 py-2 font-body text-body-md text-error hover:bg-surface-container text-left">
            <span class="material-symbols-outlined text-[20px]">{{ __t('logout') }}</span>{{ __t('লগআউট') }}</button>
        </form>
      </div>
    </div>
  </div>
@else
  <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-lg">
    <span class="material-symbols-outlined">{{ __t('login') }}</span><span>{{ __t('প্রবেশ করুন') }}</span>
  </a>
@endauth
