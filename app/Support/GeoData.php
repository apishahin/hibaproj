<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * v25.3 — লেআউট/সম্পর্কিত নামের সহজ ক্যাশ (ফাইল-ক্যাশে সেকেন্ডে রেসপন্স)।
 *
 * সমস্যা: প্রতিটি রিকোয়েস্টে বিভাগ/জেলা/উপজেলা/ইউনিয়নের সম্পূর্ণ তালিকা
 * ডেটাবেস থেকে পড়া হচ্ছিল (৪,৫০০+ ইউনিয়ন), আর প্রতিটিতে ছিল
 * `district.division` Eager-load। রেন্ডার ধীর হতো এবং ক্যাসকেড ড্রপডাউনে
 * কয়েকশো মিলিসেকেন্ড দেরি হতো।
 *
 * সমাধান: একবারই ডেটাবেস পড়ে প্লেইন অ্যারে হিসেবে ক্যাশ করা হয় (৭ দিন)।
 * লোকেশন-ডেটা প্রায় বদলায় না; অ্যাডমিন কিছু বদলালে `forget()` ডাকা হয়।
 */
class GeoData
{
    private const TTL_DAYS = 7;

    /** ছোট নামের তালিকা (id + আঞ্চলিক নাম) — ভিউ ও JSON দুটোতেই কাজে লাগে */
    public static function divisions(): array
    {
        return Cache::remember('geo.opt.divisions', now()->addDays(self::TTL_DAYS), function () {
            return \App\Models\Division::where('is_active', true)->orderBy('name_bn')
                ->get(['id', 'name_bn', 'name_en', 'slug'])->map(fn ($d) => self::row($d))->all();
        });
    }

    public static function districts(?int $divisionId = null): array
    {
        $all = Cache::remember('geo.opt.districts', now()->addDays(self::TTL_DAYS), function () {
            return \App\Models\District::where('is_active', true)->orderBy('name_bn')
                ->get(['id', 'division_id', 'name_bn', 'name_en', 'slug'])
                ->map(fn ($d) => self::row($d) + ['division_id' => (int) $d->division_id])->all();
        });

        return $divisionId ? array_values(array_filter($all, fn ($d) => $d['division_id'] === $divisionId)) : $all;
    }

    public static function upazilas(?int $districtId = null): array
    {
        $all = Cache::remember('geo.opt.upazilas.v2', now()->addDays(self::TTL_DAYS), function () {
            return \App\Models\Upazila::where('is_active', true)
                ->orderByRaw("CASE WHEN name_bn LIKE '%সিটি কর্পোরেশন%' OR name_en LIKE '%City Corporation%' THEN 0 ELSE 1 END")
                ->orderBy('name_bn')
                ->get(['id', 'district_id', 'name_bn', 'name_en', 'slug', 'lat', 'lng'])
                ->map(fn ($u) => self::row($u) + ['district_id' => (int) $u->district_id])->all();
        });

        return $districtId ? array_values(array_filter($all, fn ($u) => $u['district_id'] === $districtId)) : $all;
    }

    /** localStorage-এ পুরো ট্রি দেওয়ার জন্য (নির্বাচনের সাথে সাথেই পরের ধাপ) */
    public static function unions(): array
    {
        return Cache::remember('geo.opt.unions.v3', now()->addDays(self::TTL_DAYS), function () {
            $seen = [];

            return \App\Models\Union::where('is_active', true)
                ->orderByRaw("CASE WHEN type = 'pourashava' THEN 0 ELSE 1 END")
                ->orderBy('name_bn')->orderBy('id')
                ->get(['id', 'upazila_id', 'name_bn', 'name_en', 'type', 'lat', 'lng'])
                ->map(fn ($u) => self::row($u) + ['upazila_id' => (int) $u->upazila_id, 'type' => $u->type])
                ->filter(function (array $row) use (&$seen) {
                    // Same parent, type, and displayed name should produce a single option.
                    $parent = $row['upazila_id'].'|'.$row['type'].'|';
                    $keys = array_filter([
                        $parent.mb_strtolower(trim(preg_replace('/\s+/u', ' ', $row['name_bn']))),
                        $parent.mb_strtolower(trim(preg_replace('/\s+/u', ' ', $row['name_en']))),
                    ]);
                    if (array_intersect($keys, array_keys($seen))) {
                        return false;
                    }
                    foreach ($keys as $key) $seen[$key] = true;

                    return true;
                })
                ->values()->all();
        });
    }

    /**
     * ক্লায়েন্টে একবারেই নামানোর প্যাকেজ: বিভাগ (৮), জেলা (৬৪), উপজেলা (৪৯৫)।
     * gzip-এ ~২০KB — তাই বিভাগ→জেলা→উপজেলা তিন ধাপই **নেটওয়ার্ক ছাড়া, সাথে সাথে**।
     * ইউনিয়ন (৪,৫৪০) অনেক বড়, তাই সেটি দরকারমতো আলাদা রুট থেকে আসে (ক্যাশড, ~৫ms)।
     */
    public static function bundle(): array
    {
        return [
            'divisions' => self::divisions(),
            'districts' => self::districts(),
            'upazilas' => self::upazilas(),
        ];
    }

    /** অ্যাডমিন লোকেশন বদলালে ক্যাশ পরিষ্কার করতে */
    public static function forget(): void
    {
        foreach (['divisions', 'districts', 'upazilas', 'unions'] as $k) {
            Cache::forget('geo.opt.' . $k);
        }
        Cache::forget('geo.opt.upazilas.v2');
        Cache::forget('geo.opt.unions.v2');
        Cache::forget('geo.opt.unions.v3');
        Cache::forget('geo.upazila.points');
    }

    private static function row($m): array
    {
        return [
            'id' => (int) $m->id,
            'name_bn' => (string) $m->name_bn,
            'name_en' => (string) ($m->name_en ?? $m->name_bn),
        ];
    }
}
