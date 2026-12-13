<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\SafeHub;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * v20 — ম্যাপে উপহার ও সেফ হাব।
 *
 * বাইরের ম্যাপ সার্ভিস ব্যবহার করা হয় না: OpenStreetMap-এর টাইল শুধু ছবি হিসেবে আসে
 * (কোনো API key বা ট্র্যাকিং নেই)। টাইল লোড না হলেও পিনগুলো গ্রিডে দেখা যায়।
 * অবস্থান কেউ নিজে না দিলে ব্রাউজারের লোকেশন চাওয়া হয় না — আগের নিয়মই বহাল।
 */
class MapController extends Controller
{
    public function index(Request $request)
    {
        $userLat = $request->filled('lat') ? (float) $request->query('lat') : session('geo_latlng.lat');
        $userLng = $request->filled('lng') ? (float) $request->query('lng') : session('geo_latlng.lng');

        $points = $this->listingPoints($request);

        return view('public.map', [
            'title' => __t('ম্যাপে উপহার — হীবা'),
            'activeNav' => 'map',
            'points' => $points,
            'hubs' => $this->hubPoints(),
            'userLat' => $userLat ?: null,
            'userLng' => $userLng ?: null,
            'filters' => $request->only(['q', 'category', 'district']),
        ]);
    }

    /** ম্যাপের জন্য হালকা JSON (প্যান/জুম করলে নতুন করে আনা যাবে) */
    public function data(Request $request)
    {
        return response()->json([
            'listings' => $this->listingPoints($request),
            'hubs' => $this->hubPoints(),
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    private function listingPoints(Request $request): array
    {
        $cacheKey = 'map:listings:'.md5(json_encode($request->only(['q', 'category', 'district'])));

        return Cache::remember($cacheKey, now()->addSeconds(60), function () use ($request) {
            $query = Listing::approved()
                ->whereNotNull('lat')->whereNotNull('lng')
                ->with(['category:id,name_bn', 'district:id,name_bn'])
                ->latest('approved_at')
                ->limit(400);

            if ($q = trim((string) $request->query('q', ''))) {
                $query->where('title', 'like', "%{$q}%");
            }
            if ($category = $request->query('category')) {
                $query->whereHas('category', fn ($w) => $w->where('slug', $category));
            }
            if ($district = $request->query('district')) {
                $query->where('district_id', (int) $district);
            }

            return $query->get()->map(fn (Listing $l) => [
                'id' => $l->id,
                'title' => $l->title,
                'lat' => (float) $l->lat,
                'lng' => (float) $l->lng,
                'category' => $l->category?->name_bn,
                'district' => $l->district?->name_bn,
                'thumb' => $l->thumbUrl(),
                'url' => route('listings.show', $l),
            ])->all();
        });
    }

    /** @return array<int, array<string, mixed>> */
    private function hubPoints(): array
    {
        return SafeHub::whereNotNull('latitude')->whereNotNull('longitude')
            ->get(['id', 'name_bn', 'latitude', 'longitude', 'address_bn'])
            ->map(fn (SafeHub $h) => [
                'id' => $h->id,
                'name' => $h->name_bn,
                'lat' => (float) $h->latitude,
                'lng' => (float) $h->longitude,
                'address' => $h->address_bn,
            ])->all();
    }
}
