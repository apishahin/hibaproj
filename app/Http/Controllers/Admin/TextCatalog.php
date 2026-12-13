<?php

namespace App\Http\Controllers\Admin;

use App\Support\TextOverrides;

/**
 * সাইটে `__t('...')` দিয়ে লেখা সব বাক্যের তালিকা।
 *
 * ফাইল একবার স্ক্যান করে ক্যাশে রাখা হয় (১ ঘণ্টা) — তাই ২,২৬৭+ বাক্যের সাইটেও
 * এডিটর পাতা দ্রুত খোলে। কোড বদলালে `php artisan view:clear` বা এক ঘণ্টা পর
 * নিজে থেকেই তালিকা নতুন হবে।
 */
class TextCatalog
{
    private const CACHE_KEY = 'site-texts:catalog:v1';

    /** @return array<string, array{key:string, file:string, hits:int}> */
    public static function all(): array
    {
        $cached = cache()->get(self::CACHE_KEY);
        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        $root = base_path();
        // শুধু সাইটে-দেখা-যায় এমন জায়গা (ভিউ, নোটিফিকেশন, মেইল) — কনসোল/লগের
        // টেকনিক্যাল মেসেজ তালিকায় আসে না, তাই তালিকা পরিষ্কার থাকে
        $files = array_merge(
            self::rglob($root . '/resources/views', '.blade.php'),
            self::rglob($root . '/app/Notifications', '.php'),
            self::rglob($root . '/app/Mail', '.php'),
        );

        $out = [];
        foreach (array_unique($files) as $file) {
            $src = @file_get_contents($file);
            if ($src === false || ! str_contains($src, '__t(')) {
                continue;
            }
            if (! preg_match_all("/__t\(\s*'((?:[^'\\\\]|\\\\.)*)'/u", $src, $m)) {
                continue;
            }
            $rel = str_replace($root . '/', '', $file);
            foreach ($m[1] as $raw) {
                $key = trim(stripcslashes($raw));
                // শুধু বাংলা লেখা — ইংরেজি/টেকনিক্যাল স্ট্রিং বাদ, আর কমান্ড/লগের টুকরোও নয়
                if ($key === ''
                    || preg_match('/[\x{0980}-\x{09FF}]/u', $key) !== 1
                    || strpbrk($key, "[]{}\n\r\t") !== false
                    || mb_strlen($key) < 2
                    || preg_match('/^[\x{0980}-\x{09FF}0-9“\"\'‘]/u', $key) !== 1) {
                    continue;
                }
                if (! isset($out[$key])) {
                    $out[$key] = ['key' => $key, 'file' => $rel, 'hits' => 0];
                }
                $out[$key]['hits']++;
            }
        }

        ksort($out);
        cache()->forget(self::CACHE_KEY);   // db/file ক্যাশেও যেন আগের তালিকা না থাকে
        cache()->put(self::CACHE_KEY, $out, now()->addHour());

        return $out;
    }

    public static function count(): int
    {
        return count(self::all());
    }

    public static function exists(string $key): bool
    {
        return isset(self::all()[$key]);
    }

    public static function forgetCache(): void
    {
        cache()->forget(self::CACHE_KEY);
    }

    /** সার্চ — লেখা, ফাইলের নাম বা ওভাররাইড করা লেখা দিয়ে */
    /** সব থিমের সাইট-লেখা একসাথে লিখলে ডেটা বড় হয় — তাই ব্যাচে ফাইল-ক্যাশ */
    public static function search(string $q): array
    {
        $all = array_values(self::all());
        if ($q === '') {
            return $all;
        }

        $needle = mb_strtolower($q);
        $overrides = TextOverrides::all();

        return array_values(array_filter($all, function ($row) use ($needle, $overrides) {
            $hay = mb_strtolower($row['key'] . ' ' . $row['file'] . ' ' . ($overrides[$row['key']] ?? ''));

            return str_contains($hay, $needle);
        }));
    }

    private static function rglob(string $dir, string $suffix): array
    {
        $found = [];
        $it = @new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if ($file->isFile() && str_ends_with($file->getFilename(), $suffix)) {
                $found[] = $file->getPathname();
            }
        }

        return $found;
    }
}
