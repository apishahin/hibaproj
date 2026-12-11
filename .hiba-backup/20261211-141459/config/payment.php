<?php

use App\Support\Settings;

/*
|--------------------------------------------------------------------------
| পেমেন্ট গেটওয়ে সেটিংস (হীবা)
|--------------------------------------------------------------------------
| অগ্রাধিকার: অ্যাডমিন প্যানেলের সেটিং (platform_settings) → .env → ডিফল্ট।
| ডিফল্টে সব বন্ধ (live=false) — ডেমোতে কোনো বাস্তব টাকা কাটবে না।
| অ্যাডমিন প্যানেল → সেটিংস → পেমেন্ট / পেমেন্ট API থেকে সব সেট করা যায়।
*/

$setting = static function (string $key, mixed $fallback = null): mixed {
    try {
        $value = Settings::get($key);

        return ($value === null || $value === '') ? $fallback : $value;
    } catch (\Throwable) {
        return $fallback;
    }
};

return [

    'live' => (bool) $setting('payment.live', env('PAYMENT_LIVE', false)),

    /*
    | পরীক্ষার (sandbox) ডেমো গেটওয়ে — ক্রেডেনশিয়াল লাগে না।
    */
    'sandbox' => (bool) env('PAYMENT_SANDBOX', true),

    'demo_notice' => (bool) $setting('payment.demo_notice', true),
    'manual_bkash_number' => (string) $setting('payment.manual_bkash_number', '01700000000'),
    'min_amount' => (int) $setting('payment.min_amount', 50),
    'max_amount' => (int) $setting('payment.max_amount', 100000),

    'bkash' => [
        'enabled'    => (bool) $setting('payment.bkash_enabled', false),
        'mode'       => (string) $setting('payment.bkash_mode', 'sandbox'),
        'base_url'   => (string) $setting('payment.bkash_base_url', env('BKASH_BASE_URL', 'https://tokenized.sandbox.bka.sh/v1.2.0-beta')),
        'app_key'    => (string) $setting('payment.bkash_app_key', env('BKASH_APP_KEY')),
        'app_secret' => (string) $setting('payment.bkash_app_secret', env('BKASH_APP_SECRET')),
        'username'   => (string) $setting('payment.bkash_username', env('BKASH_USERNAME')),
        'password'   => (string) $setting('payment.bkash_password', env('BKASH_PASSWORD')),
        'callback'   => (string) ($setting('payment.bkash_callback_url') ?: env('BKASH_CALLBACK_URL', '/payment/bkash/callback')),
    ],

    'sslcommerz' => [
        'enabled'    => (bool) $setting('payment.sslcz_enabled', false),
        'mode'       => (string) $setting('payment.sslcz_mode', 'sandbox'),
        'sandbox'    => (string) $setting('payment.sslcz_mode', 'sandbox') === 'sandbox',
        'store_id'   => (string) $setting('payment.sslcz_store_id', env('SSLCZ_STORE_ID')),
        'store_pass' => (string) $setting('payment.sslcz_store_password', env('SSLCZ_STORE_PASSWORD')),
        'gateway'    => (string) env('SSLCZ_GATEWAY', 'https://sandbox.sslcommerz.com'),
        'callback'   => (string) env('SSLCZ_CALLBACK_URL', '/payment/sslcommerz/callback'),
    ],

    // ওয়েবহুকের পে-লোড সাইন/হ্যাশ যাচাই
    'verify_webhook_signature' => (bool) env('PAYMENT_VERIFY_SIGNATURE', false),
];
