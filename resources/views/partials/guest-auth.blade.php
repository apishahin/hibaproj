{{--
  v25.8 — অতিথির লগইন/রেজিস্ট্রেশন শীট।
  অতিথি “অনুরোধ”/“দোয়া”/“বুকমার্ক”-এ চাপ দিলে লগইন পাতায় পাঠানোর বদলে এটা খোলে —
  পপআপেই লগইন করা যায়, তারপর ক্লিক করা কাজটা নিজে থেকেই চলে যায়।
  সব ডিভাইসে: dvh উচ্চতা, safe-area, iOS-এ কীবোর্ডের জন্য scroll-into-view।
--}}
@guest
@php
  $qlPassword = setting_bool('auth.password', true) && ! setting_bool('auth.otp_only') && ! setting_bool('auth.google_only');
  $qlOtp = setting_bool('auth.otp', true) && ! setting_bool('auth.google_only');
  $qlGoogle = setting_bool('auth.google') && filled(setting('auth.google_client_id'));
  $qlRegister = $qlPassword && setting_bool('auth.allow_register', true);
@endphp
<div id="guestAuthSheet" class="fixed inset-0 z-[70] hidden" data-guest-sheet
     aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="guestAuthTitle">
  {{-- পর্দার আবরণ --}}
  <div class="absolute inset-0 bg-inverse-surface/55 backdrop-blur-sm" data-guest-close></div>

  {{-- শীট — মোবাইলে নিচ থেকে, বড় স্ক্রিনে মাঝখানে --}}
  <div class="absolute inset-x-0 bottom-[calc(4rem_+_env(safe-area-inset-bottom))] sm:top-0 sm:bottom-16 sm:flex sm:items-center sm:justify-center lg:inset-0">
    <div data-guest-panel tabindex="-1"
         class="relative w-full sm:max-w-md bg-surface-container-lowest rounded-t-3xl sm:rounded-2xl shadow-2xl
                max-h-[88dvh] sm:max-h-[90dvh] overflow-y-auto overscroll-contain
                px-5 pt-3 pb-[max(1.25rem,env(safe-area-inset-bottom))] sm:p-6 space-y-4">

      <div class="sm:hidden w-10 h-1 rounded-full bg-outline-variant mx-auto mb-1" aria-hidden="true"></div>

      <button type="button" data-guest-close aria-label="{{ __t('বন্ধ করুন') }}"
              class="absolute top-3 right-3 w-9 h-9 inline-flex items-center justify-center rounded-full bg-surface-container-high text-on-surface-variant hover:text-on-surface">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>

      <div class="space-y-1 pr-10">
        <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary font-semibold">
          <span class="material-symbols-outlined text-[16px]">volunteer_activism</span> {{ __t('হীবা') }}
        </span>
        <h2 id="guestAuthTitle" class="font-headline text-headline-sm text-on-surface font-bold">{{ __t('চালিয়ে যেতে লগইন করুন') }}</h2>
        <p data-guest-reason class="font-body text-body-sm text-on-surface-variant">{{ __t('লগইন করলেই কাজটা সাথে সাথে হয়ে যাবে — পাতায় ফিরে আসতে হবে না।') }}</p>
      </div>

      {{-- পাসওয়ার্ড লগইন ও নিবন্ধন দুটোই চালু থাকলেই ট্যাব দেখাই --}}
      @if ($qlRegister)
        <div data-guest-auth-tabs class="grid grid-cols-2 gap-1.5 bg-surface-container p-1 rounded-xl" role="tablist">
          <button type="button" data-guest-tab="login" role="tab" aria-selected="true"
                  class="rounded-lg py-2 font-label text-label-lg bg-surface-container-lowest text-on-surface shadow-sm">{{ __t('লগইন') }}</button>
          <button type="button" data-guest-tab="register" role="tab" aria-selected="false"
                  class="rounded-lg py-2 font-label text-label-lg text-on-surface-variant hover:text-on-surface">{{ __t('নিবন্ধন') }}</button>
        </div>
      @endif

      <form data-guest-form method="POST" action="{{ route('login.quick') }}" class="space-y-3">
        @csrf
        @if ($qlPassword)
          <div class="space-y-1.5">
            <label for="guestIdentifier" class="block font-label text-label-md text-on-surface">{{ __t('মোবাইল নম্বর বা ইমেইল') }}</label>
            <input id="guestIdentifier" name="identifier" type="text" inputmode="email" autocomplete="username"
                   placeholder="017XXXXXXXX {{ __t('বা') }} name@example.com"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
          </div>
          <div class="space-y-1.5">
            <label for="guestPassword" class="block font-label text-label-md text-on-surface">{{ __t('পাসওয়ার্ড') }}</label>
            <div class="relative">
              <input id="guestPassword" name="password" type="password" autocomplete="current-password"
                     placeholder="{{ __t('আপনার পাসওয়ার্ড লিখুন') }}"
                     class="w-full rounded-xl border border-outline-variant bg-surface pl-4 pr-11 py-2.5 font-body text-body-md text-on-surface">
              <button type="button" data-guest-pw aria-label="{{ __t('পাসওয়ার্ড দেখুন বা লুকান') }}"
                      class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
          </div>
          <div class="flex items-center justify-between gap-2">
            <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
              <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-outline text-primary"> {{ __t('মনে রাখুন') }}
            </label>
            <a href="{{ route('password.request') }}" class="font-label text-label-md text-primary hover:underline">{{ __t('পাসওয়ার্ড ভুলে গেছেন?') }}</a>
          </div>
          <button type="submit" data-guest-submit
                  class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg shadow-sm disabled:opacity-60">
            {{ __t('লগইন করুন') }}
          </button>
        @endif

        <p data-guest-error class="hidden rounded-xl bg-error-container/40 border border-error/40 px-3 py-2 font-body text-body-sm text-on-surface" role="alert"></p>
      </form>
      {{-- নিবন্ধন ফর্ম — একই শীটে, পাতা বদলায় না --}}
      @if ($qlRegister)
        <form data-guest-register-form method="POST" action="{{ route('register.store') }}" class="space-y-3 hidden">
          @csrf
          <div class="space-y-1.5">
            <label for="guestName" class="block font-label text-label-md text-on-surface">{{ __t('আপনার নাম') }}</label>
            <input id="guestName" name="name" type="text" autocomplete="name" placeholder="{{ __t('পুরো নাম') }}"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
          </div>
          <div class="space-y-1.5">
            <label for="guestPhone" class="block font-label text-label-md text-on-surface">{{ __t('মোবাইল নম্বর') }}</label>
            <input id="guestPhone" name="phone" type="tel" inputmode="numeric" autocomplete="tel" placeholder="01XXXXXXXXX"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
          </div>
          <div class="space-y-1.5">
            <label for="guestRegPassword" class="block font-label text-label-md text-on-surface">{{ __t('পাসওয়ার্ড') }}</label>
            <input id="guestRegPassword" name="password" type="password" autocomplete="new-password" placeholder="{{ __t('কমপক্ষে ৮ অক্ষর') }}"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
          </div>
          <div class="space-y-1.5">
            <label for="guestRegPassword2" class="block font-label text-label-md text-on-surface">{{ __t('পাসওয়ার্ড আবার লিখুন') }}</label>
            <input id="guestRegPassword2" name="password_confirmation" type="password" autocomplete="new-password"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
          </div>
          @if (setting_bool('otp.require_on_register'))
            <div class="space-y-1.5">
              <label for="guestOtp" class="block font-label text-label-md text-on-surface">{{ __t('মোবাইলে আসা কোড') }}</label>
              <div class="flex gap-2">
                <input id="guestOtp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" placeholder="৬ সংখ্যার কোড"
                       class="grow w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
                <button type="button" data-guest-sendotp data-url="{{ route('register.otp') }}"
                        class="shrink-0 rounded-xl border border-primary/40 text-primary px-3 py-2 font-label text-label-md hover:bg-primary/5">{{ __t('কোড পাঠান') }}</button>
              </div>
            </div>
          @endif
          <label class="flex items-start gap-2 font-body text-body-sm text-on-surface-variant">
            <input type="checkbox" name="agree" value="1" class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
            <span>{{ __t('শর্তাবলী ও গোপনীয়তা নীতিতে সম্মত আছি') }}</span>
          </label>
          <p data-guest-reg-error class="hidden rounded-xl bg-error-container/40 border border-error/40 px-3 py-2 font-body text-body-sm text-on-surface" role="alert"></p>
          <button type="submit"
                  class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg shadow-sm disabled:opacity-60">
            {{ __t('অ্যাকাউন্ট খুলুন') }}
          </button>
        </form>
      @endif


      @if ($qlGoogle)
        <a href="{{ route('auth.google') }}" data-guest-alt
           class="w-full inline-flex items-center justify-center gap-2 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface rounded-xl py-2.5 font-label text-label-lg">
          <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.5 12.3c0-.9-.1-1.5-.2-2.2H12v4.2h6.5c-.1 1.1-.8 2.7-2.4 3.8l3.5 2.7c2.2-2 3.9-5 3.9-8.5"/>
            <path fill="#34A853" d="M12 24c3.1 0 5.7-1 7.6-2.8l-3.6-2.8c-1 .7-2.3 1.2-4 1.2-3 0-5.6-2-6.5-4.8l-3.7 2.9C3.6 21.3 7.5 24 12 24"/>
            <path fill="#FBBC05" d="M5.5 14.8c-.2-.7-.4-1.5-.4-2.3s.1-1.6.4-2.3L1.8 7.3C.8 9 .3 10.5.3 12.5s.5 3.5 1.5 5.2l3.7-2.9"/>
            <path fill="#EA4335" d="M12 4.8c2.1 0 3.6.9 4.4 1.7l3.2-3.1C17.7 1.6 15.1.5 12 .5 7.5.5 3.6 3.2 1.6 7.3l3.9 2.9C6.4 6.8 9 4.8 12 4.8"/>
          </svg>
          <span>{{ __t('Google দিয়ে লগইন') }}</span>
        </a>
      @endif

      @if ($qlGoogle && $qlOtp)
        <div class="relative flex items-center py-1" data-guest-alt>
          <div class="flex-grow border-t border-outline-variant"></div>
          <span class="shrink mx-3 font-label text-label-sm text-on-surface-variant">{{ __t('অথবা') }}</span>
          <div class="flex-grow border-t border-outline-variant"></div>
        </div>
      @endif

      @if ($qlOtp)
        <div data-otp-flow class="space-y-2.5">
          <form data-guest-otp-form data-otp-send-form method="POST" action="{{ route('otp.send') }}" class="space-y-2.5">
            @csrf
            <div class="space-y-1.5">
              <label for="guestOtpPhone" class="block font-label text-label-md text-on-surface">{{ __t('মোবাইল নম্বর দিয়ে OTP লগইন') }}</label>
              <input id="guestOtpPhone" name="phone" type="tel" inputmode="tel" autocomplete="tel"
                     placeholder="01712345678" required
                     class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
            </div>
            <p data-otp-send-error class="hidden font-body text-body-sm text-error" role="alert"></p>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-secondary-container/40 hover:bg-secondary-container/70 border border-secondary/30 text-on-surface rounded-xl py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined text-secondary">sms</span>
              <span>{{ __t('OTP কোড পাঠান') }}</span>
            </button>
          </form>

          <form data-otp-verify-form method="POST" action="{{ route('otp.verify') }}" class="hidden space-y-2.5">
            @csrf
            <input type="hidden" name="phone">
            <div data-otp-message class="hidden rounded-xl bg-primary-container/50 border border-primary/20 px-3 py-2 font-body text-body-sm text-on-surface" role="status"></div>
            <div class="space-y-1.5">
              <label for="guestOtpCode" class="block font-label text-label-md text-on-surface">{{ __t('মোবাইলে আসা OTP কোড') }}</label>
              <input id="guestOtpCode" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="8" required
                     class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface">
            </div>
            <p data-otp-verify-error class="hidden font-body text-body-sm text-error" role="alert"></p>
            <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-2.5 font-label text-label-lg">{{ __t('কোড যাচাই করে লগইন') }}</button>
            <button type="button" data-otp-change-phone class="w-full font-label text-label-sm text-primary hover:underline">{{ __t('নম্বর পরিবর্তন বা আবার কোড পাঠান') }}</button>
          </form>
        </div>
      @endif


    </div>
  </div>
</div>
@endguest
