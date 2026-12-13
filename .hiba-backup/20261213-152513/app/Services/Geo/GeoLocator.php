<?php

namespace App\Services\Geo;

use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use App\Models\Upazila;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * অবস্থান শনাক্তকরণ — তিন ধাপে, কোনো লাইব্রেরি বা API key ছাড়াই:
 *   ১. আগে থেকে সংরক্ষিত (ইউজার/সেশন/কুকি)
 *   ২. IP থেকে (স্থানীয় ডেটাবেস অবরুদ্ধ হলে বাইরের সার্ভিস, ২৪ ঘণ্টা ক্যাশ)
 *   ৩. ব্রাউজার GPS (ফ্রন্টএন্ড থেকে lat/lng এলে নিকটতম উপজেলা)
 *
 * অ্যাডমিন সেটিংস: geo.autodetect, geo.provider, geo.default_division
 */
class GeoLocator
{
    /** নিকটতম উপজেলা খুঁজতে ব্যবহৃত সর্বোচ্চ দূরত্ব (কিমি) — এর বেশি হলে রাজধানী ধরা হয় */
    private const MAX_KM = 60;

    public function enabled(): bool
    {
        return setting_bool('geo.autodetect', true);
    }

    /** IP থেকে বিভাগ/জেলা/উপজেলা — বাইরের সার্ভিস ব্যর্থ হলে null */
    public function byIp(?string $ip = null): ?array
    {
        if (! $this->enabled() || ! $ip || $this->isPrivate($ip)) {
            return null;
        }

        $cacheKey = 'geo.ip.' . md5($ip);

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($ip) {
            $provider = (string) setting('geo.provider', 'ipapi');

            try {
                if ($provider === 'ipwhois') {
                    $res = Http::timeout(4)->get("https://ipwho.is/{$ip}")->json();
                    if (! ($res['success'] ?? false)) {
                        return null;
                    }
                    $lat = $res['latitude'] ?? null;
                    $lng = $res['longitude'] ?? null;
                } else { // ipapi.co — key লাগে না
                    $res = Http::timeout(4)->get("https://ipapi.co/{$ip}/json/")->json();
                    if (! empty($res['error'])) {
                        return null;
                    }
                    $lat = $res['latitude'] ?? null;
                    $lng = $res['longitude'] ?? null;
                }

                return ($lat && $lng) ? $this->nearest((float) $lat, (float) $lng, 'ip') : null;
            } catch (\Throwable $e) {
                return null;
            }
        });
    }

    /** lat/lng → নিকটতম উপজেলা (হ্যাভারসিন, মেমোরিতে ক্যাশ) */
    public function nearest(float $lat, float $lng, string $source = 'gps'): ?array
    {
        $upazilas = Cache::rememberForever('geo.upazila.points', fn () => Upazila::query()
            ->whereNotNull('lat')->whereNotNull('lng')->where('is_active', true)
            ->get(['id', 'district_id', 'name_bn', 'name_en', 'lat', 'lng'])
            ->map(fn ($u) => [(float) $u->lat, (float) $u->lng, $u->id, $u->district_id])
            ->all());

        $best = null;
        $bestKm = PHP_FLOAT_MAX;
        foreach ($upazilas as [$uLat, $uLng, $id, $districtId]) {
            $km = $this->haversine($lat, $lng, $uLat, $uLng);
            if ($km < $bestKm) {
                $bestKm = $km;
                $best = [$id, $districtId];
            }
        }

        if (! $best || $bestKm > self::MAX_KM) {
            return null;
        }

        return $this->describe($best[0], $source, $bestKm, $lat, $lng);
    }

    /** উপজেলা id থেকে পূর্ণ ঠিকানা-অবজেক্ট (lat/lng দিলে সাথে রাখি — দূরত্ব হিসাবে লাগে) */
    public function describe(int $upazilaId, string $source, ?float $km = null, ?float $lat = null, ?float $lng = null): ?array
    {
        $upazila = Upazila::with('district.division')->find($upazilaId);
        if (! $upazila) {
            return null;
        }
        $district = $upazila->district;

        // v17 — উপজেলার ভেতরের ইউনিয়ন/পৌরসভাও ঠিক করে দিই, যাতে অটো-ডিটেক্টে
        // "ইউনিয়ন / এলাকা" ড্রপডাউনও নিজে থেকে ভরে যায় (আগে খালি থাকত)
        $unions = Union::where('upazila_id', $upazila->id)->where('is_active', true)->get(['id', 'name_bn', 'type', 'lat', 'lng']);
        $nearestUnion = null;
        $defaultUnion = $unions->first();
        if ($lat !== null && $lng !== null) {
            $bestKm = PHP_FLOAT_MAX;
            foreach ($unions as $un) {
                if ($un->lat === null || $un->lng === null) {
                    continue;
                }
                $km = $this->haversine($lat, $lng, (float) $un->lat, (float) $un->lng);
                if ($km < $bestKm) {
                    $bestKm = $km;
                    $nearestUnion = $un;
                }
            }
        }

        // v24 — ইংরেজি ভাষার জন্য name_en-ও সঙ্গে রাখি
        $en = app()->getLocale() === 'en';

        return [
            'upazila_id' => $upazila->id,
            'upazila' => $en && filled($upazila->name_en ?? null) ? $upazila->name_en : $upazila->name_bn,
            'upazila_en' => $upazila->name_en ?? $upazila->name_bn,
            'district_id' => $district?->id,
            'district' => $en && filled($district?->name_en) ? $district->name_en : $district?->name_bn,
            'district_en' => $district?->name_en ?? $district?->name_bn,
            'division_id' => $district?->division?->id,
            'division' => $en && filled($district?->division?->name_en) ? $district->division->name_en : $district?->division?->name_bn,
            'division_en' => $district?->division?->name_en ?? $district?->division?->name_bn,
            'union_id' => $nearestUnion?->id ?? $defaultUnion?->id,
            'union' => $nearestUnion?->name_bn ?? $defaultUnion?->name_bn,
            'union_en' => $nearestUnion?->name_en ?? $defaultUnion?->name_en ?? ($nearestUnion?->name_bn ?? $defaultUnion?->name_bn),
            'union_type' => $nearestUnion?->type ?? $defaultUnion?->type,
            'source' => $source,
            'distance_km' => $km === null ? null : round($km, 1),
            'lat' => $lat,
            'lng' => $lng,
        ];
    }

    /** সেশনে সংরক্ষিত অবস্থান, না থাকলে ডিফল্ট */
    public function current(Request $request): ?array
    {
        if ($loc = $request->session()->get('geo')) {
            return $loc;
        }

        $defaultId = setting('geo.default_upazila') ? (int) setting('geo.default_upazila') : null;
        if (! $defaultId) {
            // ডিফল্ট: ঢাকা জেলার শহর-অঞ্চল (ধানমন্ডি/মিরপুর...), না পেলে জেলার প্রথম উপজেলা
            $dhaka = District::where('name_en', 'Dhaka')->first()
                ?? District::where('name_en', 'like', 'Dhaka%')->first();
            if ($dhaka) {
                $defaultId = Upazila::where('district_id', $dhaka->id)
                    ->orderByRaw("CASE WHEN name_bn IN ('ধানমন্ডি','মিরপুর','উত্তরা','গুলশান') THEN 0 ELSE 1 END")
                    ->orderBy('name_bn')->value('id');
            }
        }
        if (! $defaultId) {
            $defaultId = Upazila::where('is_active', true)->orderBy('id')->value('id');
        }

        $loc = $defaultId ? $this->describe((int) $defaultId, 'default') : null;
        if ($loc) {
            $request->session()->put('geo', $loc);
        }

        return $loc;
    }

    public function remember(Request $request, array $loc): array
    {
        $request->session()->put('geo', $loc);
        cookie()->queue('hiba_geo', json_encode(['u' => $loc['upazila_id'] ?? null]), 60 * 24 * 30);

        // v16 — দূরত্ব হিসাবের জন্য lat/lng সেশনে রাখি (GPS থেকে এলে)
        if (isset($loc['lat'], $loc['lng'])) {
            $request->session()->put('geo_latlng', ['lat' => (float) $loc['lat'], 'lng' => (float) $loc['lng']]);
        }

        if ($user = $request->user()) {
            $user->forceFill([
                'detected_division_id' => $loc['division_id'] ?? null,
                'detected_district_id' => $loc['district_id'] ?? null,
                'detected_upazila_id' => $loc['upazila_id'] ?? null,
                'detected_source' => $loc['source'] ?? 'manual',
                'detected_at' => now(),
            ]);
            if (isset($loc['lat'], $loc['lng'])) {
                $user->forceFill(['lat' => $loc['lat'], 'lng' => $loc['lng']]);
            }
            $user->save();
        }

        return $loc;
    }

    /** আইপি লোকাল/প্রাইভেট হলে বাইরের সার্ভিসে যাওয়া অর্থহীন */
    private function isPrivate(string $ip): bool
    {
        return ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(min(1, sqrt($a)));
    }
}
