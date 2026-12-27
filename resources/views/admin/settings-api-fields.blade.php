@php
  $fieldName = static fn (string $key) => str_replace('.', '_', $key);
  $bkashCredentialsSaved = filled($values['payment.bkash_app_key'])
      && filled($values['payment.bkash_app_secret'])
      && filled($values['payment.bkash_username'])
      && filled($values['payment.bkash_password']);
  $sslCredentialsSaved = filled($values['payment.sslcz_store_id'])
      && filled($values['payment.sslcz_store_password']);
  $uddoktaCredentialsSaved = filled($values['payment.uddoktapay_api_key']);
@endphp

<div class="space-y-5">
  <div class="rounded-2xl border {{ $paymentLive ? 'border-amber-300 bg-amber-50' : 'border-sky-200 bg-sky-50' }} p-4 sm:p-5" role="status">
    <div class="flex items-start gap-3">
      <span class="material-symbols-outlined {{ $paymentLive ? 'text-amber-700' : 'text-sky-700' }}" aria-hidden="true">
        {{ $paymentLive ? 'warning' : 'info' }}
      </span>
      <div class="space-y-1">
        <h3 class="font-label text-label-lg text-on-surface">
          {{ $paymentLive ? __t('লাইভ পেমেন্ট চালু') : __t('লাইভ পেমেন্ট বন্ধ — ডেমো মোড') }}
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ $paymentLive
              ? __t('এই পেজে gateway চালু করলেও লাইভ সুইচ আলাদা। লাইভ সুইচ চালু থাকলে provider-এর mode ও credential অনুযায়ী বাস্তব বা sandbox অনুরোধ যাবে। সেভের আগে দুটোই মিলিয়ে নিন।')
              : __t('লাইভ সুইচ বন্ধ থাকায় checkout demo হবে; এই পেজের gateway credential দিয়ে provider-এ পেমেন্ট অনুরোধ যাবে না। লাইভ সুইচটি “পেমেন্ট” সেটিংসে।') }}
        </p>
        <a href="{{ route('admin.settings.group', 'payment') }}" class="inline-flex min-h-10 items-center gap-1 font-label text-label-md text-primary hover:underline">
          {{ __t('সাধারণ পেমেন্ট সেটিংস ও লাইভ সুইচ') }} <span aria-hidden="true">→</span>
        </a>
      </div>
    </div>
  </div>

  <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-4 font-body text-body-sm text-on-surface-variant">
    <p class="inline-flex items-center gap-2 font-label text-label-md text-on-surface">
      <span class="material-symbols-outlined text-primary" aria-hidden="true">lock</span>
      {{ __t('গোপন তথ্য নিরাপদে রাখুন') }}
    </p>
    <p class="mt-1">
      {{ __t('Credential এই অ্যাপের database settings-এ সংরক্ষিত হয়; .env ফাইলে কপি হয় না। Password/API key ইনপুট খালি রাখলে আগের saved value থাকবে। কোনো key বা secret এখানে সাধারণ text হিসেবে দেখানো হয় না।') }}
    </p>
  </div>

  <div class="grid gap-4 xl:grid-cols-3">
    {{-- bKash --}}
    <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-4" aria-labelledby="bkash-heading">
      <header class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary" aria-hidden="true">account_balance_wallet</span>
          <div>
            <h3 id="bkash-heading" class="font-headline text-title-sm text-on-surface">bKash</h3>
            <p class="font-body text-xs text-on-surface-variant">{{ __t('Tokenized Checkout') }}</p>
          </div>
        </div>
        <span class="rounded-full px-2.5 py-1 text-xs font-label {{ $apiGatewayReady['bkash'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
          {{ $apiGatewayReady['bkash'] ? __t('চালু ও প্রস্তুত') : ($values['payment.bkash_enabled'] ? __t('তথ্য যাচাই দরকার') : __t('বন্ধ')) }}
        </span>
      </header>

      <label class="flex min-h-11 items-center justify-between gap-3 rounded-xl border border-outline-variant px-3 py-2 font-label text-label-md text-on-surface">
        <span>{{ __t('bKash checkout চালু') }}</span>
        <input type="checkbox" name="payment_bkash_enabled" value="1" @checked($values['payment.bkash_enabled']) class="h-5 w-5 accent-primary">
      </label>

      <div class="space-y-1">
        <label for="payment_bkash_mode" class="block font-label text-label-sm text-on-surface">{{ __t('পরিবেশ') }}</label>
        <select id="payment_bkash_mode" name="payment_bkash_mode" class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
          <option value="sandbox" @selected($values['payment.bkash_mode'] === 'sandbox')>{{ __t('পরীক্ষামূলক (Sandbox)') }}</option>
          <option value="live" @selected($values['payment.bkash_mode'] === 'live')>{{ __t('আসল লেনদেন (Live)') }}</option>
        </select>
      </div>

      <div class="space-y-1">
        <label for="payment_bkash_base_url" class="block font-label text-label-sm text-on-surface">{{ __t('API Base URL') }}</label>
        <input id="payment_bkash_base_url" name="payment_bkash_base_url" type="url" value="{{ $values['payment.bkash_base_url'] }}" required
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs text-on-surface-variant">{{ __t('Sandbox ও Live credential-এর URL আলাদা হতে পারে; provider-এর দেওয়া URL ব্যবহার করুন।') }}</p>
      </div>

      <div class="space-y-1">
        <label for="payment_bkash_username" class="block font-label text-label-sm text-on-surface">{{ __t('Username') }}</label>
        <input id="payment_bkash_username" name="payment_bkash_username" type="text" value="{{ $values['payment.bkash_username'] }}" autocomplete="off"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
      </div>
      @foreach ([
        'payment.bkash_password' => ['payment_bkash_password', __t('Password'), $values['payment.bkash_password']],
        'payment.bkash_app_key' => ['payment_bkash_app_key', __t('App Key'), $values['payment.bkash_app_key']],
        'payment.bkash_app_secret' => ['payment_bkash_app_secret', __t('App Secret'), $values['payment.bkash_app_secret']],
      ] as $key => [$name, $label, $saved])
        <div class="space-y-1">
          <label for="{{ $name }}" class="block font-label text-label-sm text-on-surface">{{ $label }} <span class="text-on-surface-variant">· {{ __t('গোপন') }}</span></label>
          <input id="{{ $name }}" name="{{ $name }}" type="password" value="" autocomplete="new-password"
                 placeholder="{{ filled($saved) ? __t('সংরক্ষিত আছে — বদলাতে নতুন মান লিখুন') : __t('এখানে credential লিখুন') }}"
                 class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
          <p class="text-xs {{ filled($saved) ? 'text-primary' : 'text-on-surface-variant' }}">
            {{ filled($saved) ? __t('আগের মান সংরক্ষিত আছে') : __t('এখনো কোনো মান সংরক্ষিত নেই') }}
          </p>
        </div>
      @endforeach

      <div class="space-y-1">
        <label for="payment_bkash_callback_url" class="block font-label text-label-sm text-on-surface">{{ __t('Callback URL (ঐচ্ছিক)') }}</label>
        <input id="payment_bkash_callback_url" name="payment_bkash_callback_url" type="text" value="{{ $values['payment.bkash_callback_url'] }}" placeholder="{{ url('/payment/bkash/callback') }}"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs text-on-surface-variant">{{ __t('খালি রাখলে সাইট নিজে URL তৈরি করবে। Provider dashboard-এ একই HTTPS URL অনুমোদিত থাকতে হবে।') }}</p>
      </div>
    </section>

    {{-- SSLCommerz --}}
    <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-4" aria-labelledby="ssl-heading">
      <header class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary" aria-hidden="true">credit_card</span>
          <div>
            <h3 id="ssl-heading" class="font-headline text-title-sm text-on-surface">SSLCommerz</h3>
            <p class="font-body text-xs text-on-surface-variant">{{ __t('Hosted Checkout') }}</p>
          </div>
        </div>
        <span class="rounded-full px-2.5 py-1 text-xs font-label {{ $apiGatewayReady['sslcommerz'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
          {{ $apiGatewayReady['sslcommerz'] ? __t('চালু ও প্রস্তুত') : ($values['payment.sslcz_enabled'] ? __t('তথ্য যাচাই দরকার') : __t('বন্ধ')) }}
        </span>
      </header>

      <label class="flex min-h-11 items-center justify-between gap-3 rounded-xl border border-outline-variant px-3 py-2 font-label text-label-md text-on-surface">
        <span>{{ __t('SSLCommerz checkout চালু') }}</span>
        <input type="checkbox" name="payment_sslcz_enabled" value="1" @checked($values['payment.sslcz_enabled']) class="h-5 w-5 accent-primary">
      </label>

      <div class="space-y-1">
        <label for="payment_sslcz_mode" class="block font-label text-label-sm text-on-surface">{{ __t('পরিবেশ') }}</label>
        <select id="payment_sslcz_mode" name="payment_sslcz_mode" class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
          <option value="sandbox" @selected($values['payment.sslcz_mode'] === 'sandbox')>{{ __t('পরীক্ষামূলক (Sandbox)') }}</option>
          <option value="live" @selected($values['payment.sslcz_mode'] === 'live')>{{ __t('আসল লেনদেন (Live)') }}</option>
        </select>
      </div>

      <div class="space-y-1">
        <label for="payment_sslcz_store_id" class="block font-label text-label-sm text-on-surface">{{ __t('Store ID') }}</label>
        <input id="payment_sslcz_store_id" name="payment_sslcz_store_id" type="text" value="{{ $values['payment.sslcz_store_id'] }}" autocomplete="off"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
      </div>

      <div class="space-y-1">
        <label for="payment_sslcz_store_password" class="block font-label text-label-sm text-on-surface">{{ __t('Store Password') }} <span class="text-on-surface-variant">· {{ __t('গোপন') }}</span></label>
        <input id="payment_sslcz_store_password" name="payment_sslcz_store_password" type="password" value="" autocomplete="new-password"
               placeholder="{{ filled($values['payment.sslcz_store_password']) ? __t('সংরক্ষিত আছে — বদলাতে নতুন মান লিখুন') : __t('Store Password লিখুন') }}"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs {{ filled($values['payment.sslcz_store_password']) ? 'text-primary' : 'text-on-surface-variant' }}">
          {{ filled($values['payment.sslcz_store_password']) ? __t('আগের মান সংরক্ষিত আছে') : __t('এখনো কোনো মান সংরক্ষিত নেই') }}
        </p>
      </div>

      <div class="space-y-1">
        <label for="payment_sslcz_callback_url" class="block font-label text-label-sm text-on-surface">{{ __t('IPN / Callback URL (ঐচ্ছিক)') }}</label>
        <input id="payment_sslcz_callback_url" name="payment_sslcz_callback_url" type="text" value="{{ $values['payment.sslcz_callback_url'] }}" placeholder="{{ url('/payment/sslcommerz/callback') }}"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs text-on-surface-variant">{{ __t('খালি রাখলে সাইট নিজে URL তৈরি করবে। Hosting-এ HTTPS ও public callback access দরকার।') }}</p>
      </div>
    </section>

    {{-- UddoktaPay --}}
    <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-4" aria-labelledby="uddokta-heading">
      <header class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary" aria-hidden="true">payments</span>
          <div>
            <h3 id="uddokta-heading" class="font-headline text-title-sm text-on-surface">UddoktaPay</h3>
            <p class="font-body text-xs text-on-surface-variant">{{ __t('এক checkout-এ একাধিক payment method') }}</p>
          </div>
        </div>
        <span class="rounded-full px-2.5 py-1 text-xs font-label {{ $apiGatewayReady['uddoktapay'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
          {{ $apiGatewayReady['uddoktapay'] ? __t('চালু ও প্রস্তুত') : ($values['payment.uddoktapay_enabled'] ? __t('তথ্য যাচাই দরকার') : __t('বন্ধ')) }}
        </span>
      </header>

      <label class="flex min-h-11 items-center justify-between gap-3 rounded-xl border border-outline-variant px-3 py-2 font-label text-label-md text-on-surface">
        <span>{{ __t('UddoktaPay checkout চালু') }}</span>
        <input type="checkbox" name="payment_uddoktapay_enabled" value="1" @checked($values['payment.uddoktapay_enabled']) class="h-5 w-5 accent-primary">
      </label>

      <div class="space-y-1">
        <label for="payment_uddoktapay_mode" class="block font-label text-label-sm text-on-surface">{{ __t('পরিবেশ') }}</label>
        <select id="payment_uddoktapay_mode" name="payment_uddoktapay_mode" class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
          <option value="sandbox" @selected($values['payment.uddoktapay_mode'] === 'sandbox')>{{ __t('পরীক্ষামূলক (Sandbox)') }}</option>
          <option value="live" @selected($values['payment.uddoktapay_mode'] === 'live')>{{ __t('আসল লেনদেন (Live)') }}</option>
        </select>
      </div>

      <div class="space-y-1">
        <label for="payment_uddoktapay_base_url" class="block font-label text-label-sm text-on-surface">{{ __t('Provider Base URL') }}</label>
        <input id="payment_uddoktapay_base_url" name="payment_uddoktapay_base_url" type="url" value="{{ $values['payment.uddoktapay_base_url'] }}" required
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs text-on-surface-variant">{{ __t('API key যে environment-এর, সেই environment-এর provider URL দিন।') }}</p>
      </div>

      <div class="space-y-1">
        <label for="payment_uddoktapay_api_key" class="block font-label text-label-sm text-on-surface">{{ __t('API Key') }} <span class="text-on-surface-variant">· {{ __t('গোপন') }}</span></label>
        <input id="payment_uddoktapay_api_key" name="payment_uddoktapay_api_key" type="password" value="" autocomplete="new-password"
               placeholder="{{ $uddoktaCredentialsSaved ? __t('সংরক্ষিত আছে — বদলাতে নতুন key লিখুন') : __t('API Key লিখুন') }}"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs {{ $uddoktaCredentialsSaved ? 'text-primary' : 'text-on-surface-variant' }}">
          {{ $uddoktaCredentialsSaved ? __t('আগের key সংরক্ষিত আছে') : __t('এখনো কোনো key সংরক্ষিত নেই') }}
        </p>
      </div>
    </section>
  </div>

  <details class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 font-headline text-title-sm text-on-surface">
      <span class="material-symbols-outlined text-primary" aria-hidden="true">currency_exchange</span>
      {{ __t('রিফান্ড সেটিংস') }}
      <span class="ml-auto material-symbols-outlined text-on-surface-variant" aria-hidden="true">expand_more</span>
    </summary>
    <div class="mt-4 grid gap-4 border-t border-outline-variant pt-4 sm:grid-cols-2">
      @foreach ([
        'payment.refund_enabled' => __t('সদস্যদের রিফান্ডের আবেদন চালু'),
        'payment.refund_requires_approval' => __t('রিফান্ডে অ্যাডমিন অনুমোদন বাধ্যতামূলক'),
      ] as $key => $label)
        <label class="flex min-h-11 items-center gap-3 rounded-xl border border-outline-variant px-3 py-2 font-body text-body-sm text-on-surface">
          <input type="checkbox" name="{{ $fieldName($key) }}" value="1" @checked($values[$key]) class="h-5 w-5 accent-primary">
          {{ $label }}
        </label>
      @endforeach
      <div class="space-y-1">
        <label for="payment_refund_window_days" class="block font-label text-label-sm text-on-surface">{{ __t('রিফান্ডের সময়সীমা (দিন)') }}</label>
        <input id="payment_refund_window_days" name="payment_refund_window_days" type="number" min="0" max="3650" value="{{ $values['payment.refund_window_days'] }}"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs text-on-surface-variant">{{ __t('০ দিলে সময়সীমা থাকবে না।') }}</p>
      </div>
      <div class="space-y-1">
        <label for="payment_refund_gateway" class="block font-label text-label-sm text-on-surface">{{ __t('স্বয়ংক্রিয় রিফান্ডের পদ্ধতি') }}</label>
        <input id="payment_refund_gateway" name="payment_refund_gateway" type="text" value="{{ $values['payment.refund_gateway'] }}" placeholder="auto"
               class="min-h-11 w-full rounded-xl border border-outline-variant bg-surface px-3 text-body-sm">
        <p class="text-xs text-on-surface-variant">{{ __t('সাধারণত auto রাখুন—মূল পেমেন্টের gateway ব্যবহার হবে।') }}</p>
      </div>
    </div>
  </details>
</div>
