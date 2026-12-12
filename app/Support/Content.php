<?php

namespace App\Support;

/**
 * v24 — ব্যবহারকারীর তৈরি কনটেন্ট (উপহার, উইশ, গল্প, ক্যাম্পেইন) দেখানোর সময় ভাষা অনুযায়ী অনুবাদ।
 *
 * bn ভাষায় থাকলে মূল বাংলা লেখাই দেখাবে (আগের মতোই), en ভাষায় থাকলে প্রথমে ডেমো-অনুবাদ
 * ম্যাপ (resources/data/demo_translations.php) খোঁজা হবে, না পেলে সাধারণ বাক্য-অনুবাদ,
 * সবশেষে মূল লেখা। ফলে ডেমো সাইট ইংরেজিতে পুরোপুরি ইংরেজি দেখায়, আর বাস্তব ব্যবহারকারীর
 * নিজের লেখা কখনো ভাঙে না।
 */
class Content
{
    private static ?array $map = null;

    private static ?array $phrases = null;

    public static function map(): array
    {
        if (self::$map === null) {
            $path = resource_path('data/demo_translations.php');
            self::$map = is_file($path) ? (array) require $path : [];
        }

        return self::$map;
    }

    /** পুরো লেখার অনুবাদ (bn হলে হুবহু) */
    public static function text(?string $value, string $fallback = ''): string
    {
        $value = (string) ($value ?? '');

        if ($value === '') {
            return $fallback;
        }

        if (app()->getLocale() !== 'en') {
            return $value;
        }

        $map = self::map();
        $key = trim(preg_replace('/\s+/u', ' ', $value) ?? $value);

        if (isset($map[$key])) {
            return $map[$key];
        }

        return self::sentences($value);
    }

    /** লেখা থেকে একটি লাইন/ঘর (title, name ইত্যাদি) — একই নিয়ম */
    public static function line(?string $value, string $fallback = ''): string
    {
        return self::text($value, $fallback);
    }

    /**
     * অজানা লেখাকে বাক্য ধরে ধরে অনুবাদ করার চেষ্টা; ব্যর্থ বাক্য বাংলাই থাকবে।
     */
    public static function sentences(string $value): string
    {
        $phrases = self::phrases();
        if ($phrases === []) {
            return $value;
        }

        // বড় অংশ আগে মেলাতে হবে, নাহলে ছোট অংশ আগে ধরা পড়ে
        $keys = array_keys($phrases);
        usort($keys, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        $out = $value;
        foreach ($keys as $bn) {
            if ($bn === '' || ! str_contains($out, $bn)) {
                continue;
            }
            $out = str_replace($bn, $phrases[$bn], $out);
        }

        return $out;
    }

    private static function phrases(): array
    {
        if (self::$phrases === null) {
            $path = resource_path('data/demo_phrases.php');
            self::$phrases = is_file($path) ? (array) require $path : [];
        }

        return self::$phrases;
    }
}
