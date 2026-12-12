<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    /**
     * একক সেটিং পড়ার শর্টকাট (টেস্ট ও সার্ভিসেও কাজ করে)।
     *
     * @param  mixed  $default
     */
    function setting(string $key, $default = null)
    {
        return Settings::get($key, $default);
    }
}

if (! function_exists('settings')) {
    /** @param mixed $default */
    function settings(string $key, $default = null)
    {
        return Settings::get($key, $default);
    }
}

if (! function_exists('setting_bool')) {
    function setting_bool(string $key, bool $default = false): bool
    {
        return Settings::bool($key, $default);
    }
}

if (! function_exists('__t')) {
    /**
     * UI অনুবাদ — বাংলা বাক্যাংশকে key ধরে। বাংলা ভাষায় key-ই ফেরত আসে,
     * ইংরেজিতে lang/en/ui.php থেকে অনুবাদ, না থাকলে বাংলাই (en_fallback)।
     */
    function __t(string $bengali, array $replace = []): string
    {
        $locale = app()->getLocale();
        if ($locale === 'bn') {
            return $bengali;
        }

        $line = trans('ui.' . $bengali, $replace);
        if ($line === 'ui.' . $bengali) {
            return setting_bool('lang.en_fallback', true) ? $bengali : $bengali;
        }

        return $line;
    }
}

if (! function_exists('locale_switch_url')) {
    /** ভাষা বদলানোর লিংক — বর্তমান পেজেই ফিরে আসে */
    function locale_switch_url(string $locale): string
    {
        return url()->current() . '?' . http_build_query(array_merge(request()->except('locale'), ['locale' => $locale]));
    }
}

if (! function_exists('bd_date')) {
    /** ভাষা অনুযায়ী তারিখ, বাংলায় বাংলা সংখ্যা */
    function bd_date($date, ?string $format = null): string
    {
        if (! $date) {
            return '';
        }
        $carbon = $date instanceof \Illuminate\Support\Carbon ? $date : \Illuminate\Support\Carbon::parse($date);

        return \App\Support\Locale::number($carbon->format($format ?? \App\Support\Locale::dateFormat()), app()->getLocale());
    }
}
