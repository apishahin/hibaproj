<?php

namespace App\Support;

/**
 * পেমেন্ট সেটিংস সবসময় অ্যাডমিন প্যানেলের বর্তমান মান থেকে পড়ে —
 * সেটিং বদলালেই (ক্যাশ/রিস্টার্ট ছাড়াই) পরের রিকোয়েস্টে কার্যকর হয়।
 */
class PaymentConfig
{
    public static function live(): bool
    {
        return (bool) Settings::get('payment.live');
    }

    public static function demoNotice(): bool
    {
        return (bool) Settings::get('payment.demo_notice');
    }

    public static function manualBkashNumber(): string
    {
        return (string) (Settings::get('payment.manual_bkash_number') ?: '01700000000');
    }

    public static function minAmount(): int
    {
        return (int) (Settings::get('payment.min_amount') ?: 50);
    }

    public static function maxAmount(): int
    {
        return (int) (Settings::get('payment.max_amount') ?: 100000);
    }

    public static function bkashEnabled(): bool
    {
        return (bool) Settings::get('payment.bkash_enabled')
            && filled(Settings::get('payment.bkash_app_key'))
            && filled(Settings::get('payment.bkash_app_secret'));
    }

    /** @return array<string,string> */
    public static function bkash(): array
    {
        return [
            'base_url' => (string) (Settings::get('payment.bkash_base_url') ?: config('payment.bkash.base_url')),
            'app_key' => (string) Settings::get('payment.bkash_app_key'),
            'app_secret' => (string) Settings::get('payment.bkash_app_secret'),
            'username' => (string) Settings::get('payment.bkash_username'),
            'password' => (string) Settings::get('payment.bkash_password'),
            'callback' => (string) (Settings::get('payment.bkash_callback_url') ?: config('payment.bkash.callback')),
            'mode' => (string) (Settings::get('payment.bkash_mode') ?: 'sandbox'),
        ];
    }

    public static function sslcommerzEnabled(): bool
    {
        return (bool) Settings::get('payment.sslcz_enabled')
            && filled(Settings::get('payment.sslcz_store_id'));
    }
}
