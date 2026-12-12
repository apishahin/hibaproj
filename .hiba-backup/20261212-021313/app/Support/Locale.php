<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * ভাষা ব্যবস্থাপনা — সবকিছু অ্যাডমিন সেটিংস থেকে নিয়ন্ত্রিত।
 * সেটিংস: lang.default, lang.available, lang.switcher_public, lang.switcher_admin,
 *          lang.auto_from_browser, lang.force, lang.en_fallback
 */
class Locale
{
    public const SUPPORTED = [
        'bn' => ['label' => 'বাংলা', 'short' => 'বাং', 'native' => 'বাংলা', 'dir' => 'ltr'],
        'en' => ['label' => 'English', 'short' => 'EN', 'native' => 'English', 'dir' => 'ltr'],
    ];

    /** অ্যাডমিন কোন কোন ভাষা চালু রেখেছেন */
    public static function available(): array
    {
        $codes = array_filter(array_map('trim', explode(',', (string) setting('lang.available', 'bn,en'))));

        return array_values(array_intersect(array_keys(self::SUPPORTED), $codes)) ?: ['bn'];
    }

    public static function default(): string
    {
        $d = (string) setting('lang.default', 'bn');

        return in_array($d, self::available(), true) ? $d : (self::available()[0] ?? 'bn');
    }

    public static function forced(): bool
    {
        return setting_bool('lang.force', false);
    }

    /** রিকোয়েস্টের জন্য চূড়ান্ত ভাষা */
    public static function resolve(Request $request): string
    {
        if (self::forced()) {
            return self::default();
        }

        $available = self::available();

        // ১. رابطہ?locale=  → সেশনে সংরক্ষণ
        if ($to = $request->query('locale')) {
            if (in_array($to, $available, true)) {
                $request->session()->put('locale', $to);

                return $to;
            }
        }

        // ২. সেশন / ইউজারের পছন্দ
        $session = $request->session()->get('locale') ?? $request->user()?->locale;
        if ($session && in_array($session, $available, true)) {
            return $session;
        }

        // ৩. ব্রাউজারের Accept-Language
        if (setting_bool('lang.auto_from_browser', true)) {
            foreach ($request->getLanguages() as $lang) {
                $code = substr($lang, 0, 2);
                if (in_array($code, $available, true)) {
                    return $code;
                }
            }
        }

        return self::default();
    }

    public static function switcherVisible(string $context = 'public'): bool
    {
        if (count(self::available()) < 2 || self::forced()) {
            return false;
        }

        return setting_bool($context === 'admin' ? 'lang.switcher_admin' : 'lang.switcher_public', true);
    }

    /** তারিখ দেখানোর ফরম্যাট — ভাষা অনুযায়ী */
    public static function dateFormat(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return (string) setting('lang.date_format_' . $locale, $locale === 'en' ? 'd M Y' : 'd F Y');
    }

    /** বাংলা সংখ্যা (bn) বা ইংরেজি সংখ্যা */
    public static function number(int|float|string $value, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $text = (string) $value;
        if ($locale !== 'bn') {
            return $text;
        }

        return strtr($text, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
    }
}
