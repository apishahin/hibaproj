<?php

namespace App\Support;

/**
 * v25.5 — সাইটের লেখা বদলানোর সহজ পথ।
 *
 * কেন এটা দরকার: সাইটের প্রতিটি বাক্য কোডে `__t()` দিয়ে লেখা।
 * সুপার-অ্যাডমিনের পছন্দ না হলে ওই বাক্যটাই তিনি নিজের মতো লিখে দিতে পারবেন —
 * কোড ছোঁয়া লাগবে না, ইনস্টলারও লাগবে না।
 *
 * কীভাবে কাজ করে (খুব সস্তা):
 *   ১. সব ওভাররাইড একটিমাত্র সেটিং রো-তে JSON হিসেবে থাকে (`lang.overrides`)।
 *   ২. এক রিকোয়েস্টে একবারই ডেটাবেস থেকে পড়া হয় (static cache), তাই পেজ ধীর হয় না।
 *   ৩. __t() আগে ওভাররাইড দেখে, না থাকলে আগের মতোই অভিধান/বাংলা লেখা।
 *
 * নিরাপত্তা: শুধু রুট বাক্য বদলানো যায় (নতুন কী বানানো যায় না), বাংলা লেখা
 * না-থাকলে কিছুই করে না — তাই ভুল করেও সাইটের কাঠামো ভাঙবে না।
 */
class TextOverrides
{
    public const KEY = 'lang.overrides';

    /** এক রিকোয়েস্টে একবার লোড হওয়া ওভাররাইড */
    private static ?array $cache = null;

    /** টেস্টে সাময়িক ওভাররাইড */
    private static ?array $fake = null;

    public static function all(): array
    {
        if (self::$fake !== null) {
            return self::$fake;
        }
        if (self::$cache !== null) {
            return self::$cache;
        }

        $raw = (string) Settings::get(self::KEY, '');
        $out = [];
        if ($raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                foreach ($decoded as $k => $v) {
                    if (is_string($k) && is_string($v) && trim($v) !== '') {
                        $out[$k] = $v;
                    }
                }
            }
        }

        return self::$cache = $out;
    }

    /** একটি বাক্যের ওভাররাইড (না থাকলে null) */
    public static function get(string $text): ?string
    {
        $all = self::all();

        return $all[$text] ?? null;
    }

    /** একগুচ্ছ বাক্য একসাথে সেভ — খালি মানে ওভাররাইড মুছে যাওয়া (আগের লেখা ফিরে আসে) */
    public static function putMany(array $pairs): int
    {
        $all = self::all();
        $changed = 0;

        foreach ($pairs as $key => $value) {
            $key = is_string($key) ? trim($key) : '';
            $value = is_string($value) ? trim($value) : '';

            if ($key === '') {
                continue;
            }
            if ($value === '' || $value === $key) {
                if (array_key_exists($key, $all)) {
                    unset($all[$key]);
                    $changed++;
                }

                continue;
            }
            if (($all[$key] ?? null) !== $value) {
                $all[$key] = $value;
                $changed++;
            }
        }

        self::save($all);

        return $changed;
    }

    /** একটিমাত্র বাক্য রিসেট */
    public static function forget(string $key): void
    {
        $all = self::all();
        if (array_key_exists($key, $all)) {
            unset($all[$key]);
            self::save($all);
        }
    }

    /** সব ওভাররাইড মুছে ফেলা (আসল লেখা ফিরে আসে) */
    public static function purge(): void
    {
        self::save([]);
    }

    public static function count(): int
    {
        return count(self::all());
    }

    /** টেস্টের জন্য */
    public static function fake(?array $map): void
    {
        self::$fake = $map;
        self::$cache = null;
    }

    public static function resetFake(): void
    {
        self::$fake = null;
        self::$cache = null;
    }

    private static function save(array $all): void
    {
        ksort($all);
        Settings::put(self::KEY, $all === [] ? '' : json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'language');
        self::$cache = $all;
    }
}
