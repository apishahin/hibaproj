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
        // v25.5 — সুপার-অ্যাডমিনের লেখা ওভাররাইড সবার আগে (ভাষা যেটাই হোক)।
        // `::` দিয়ে জোড়া বাক্য — যেমন কপি লেখা “নাম::ব্যাখ্যা” — আলাদা করে বদলানো যায়।
        if (str_contains($bengali, '::')) {
            [$head, $tail] = explode('::', $bengali, 2);

            return __t($head) . '::' . __t($tail);
        }

        $own = \App\Support\TextOverrides::get($bengali);
        if ($own !== null) {
            return $replace === [] ? $own : strtr($own, $replace);
        }

        $locale = app()->getLocale();
        if ($locale === 'bn') {
            return $replace === [] ? $bengali : strtr($bengali, $replace);
        }

        $line = trans('ui.' . $bengali, $replace);
        if ($line === 'ui.' . $bengali) {
            return $replace === [] ? $bengali : strtr($bengali, $replace);
        }

        return $line;
    }
}

if (! function_exists('place')) {
    /**
     * জেলা/বিভাগ/উপজেলার নাম ভাষা অনুযায়ী — বাংলায় name_bn, ইংরেজিতে name_en।
     */
    function place($model, string $fallback = ''): string
    {
        if (! $model) {
            return $fallback;
        }

        $bn = $model->name_bn ?? $model->name ?? null;
        $en = $model->name_en ?? null;

        if (app()->getLocale() === 'en') {
            if (filled($en) && $en !== $bn) {
                return $en;
            }

            // ডেমো ডেটায় name_en-ও বাংলা — তখন অনুবাদ ম্যাপ/শব্দকোষ দেখি
            return content_t($bn, (string) ($en ?? $fallback));
        }

        return $bn ?? $en ?? $fallback;
    }
}

if (! function_exists('content_t')) {
    /** ব্যবহারকারীর লেখা (উপহার/উইশ/গল্প/ক্যাম্পেইন) — bn-এ হুবহু, en-এ অনুবাদ */
    function content_t(?string $value, string $fallback = ''): string
    {
        return \App\Support\Content::text($value, $fallback);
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
