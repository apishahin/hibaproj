<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use App\Models\Upazila;
use App\Services\Geo\GeoLocator;
use App\Support\GeoData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** অবস্থান সনাক্তকরণ ও ক্যাসকেড ড্রপডাউন — সব পাবলিক */
class LocationController extends Controller
{
    public function __construct(private GeoLocator $geo) {}

    /** সেশনে সংরক্ষিত বর্তমান অবস্থান */
    public function current(Request $request): JsonResponse
    {
        $loc = $this->geo->current($request);

        return response()->json([
            'location' => $loc,
            'autodetect' => $this->geo->enabled(),
        ]);
    }

    /** ব্রাউজার GPS থেকে lat/lng এলে নিকটতম উপজেলা ফেরত দেয় */
    public function detect(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $loc = $this->geo->nearest((float) $data['lat'], (float) $data['lng'], 'gps');

        if (! $loc) {
            return response()->json(['location' => null, 'message' => __t('কাছাকাছি কোনো এলাকা পাওয়া যায়নি।')], 422);
        }

        if ($request->boolean('remember', true)) {
            $this->geo->remember($request, $loc);
        }

        return response()->json(['location' => $loc]);
    }

    /** ইউজার নিজে বেছে নিলে */
    public function set(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'division_id' => ['nullable', 'exists:divisions,id'],
        ]);

        $upazilaId = $data['upazila_id'] ?? null;
        if (! $upazilaId && ! empty($data['district_id'])) {
            $upazilaId = Upazila::where('district_id', $data['district_id'])->where('is_active', true)->orderBy('id')->value('id');
        }
        if (! $upazilaId && ! empty($data['division_id'])) {
            $upazilaId = Upazila::whereHas('district', fn ($q) => $q->where('division_id', $data['division_id']))
                ->where('is_active', true)->orderBy('id')->value('id');
        }

        if (! $upazilaId) {
            return $request->expectsJson()
                ? response()->json(['message' => __t('এলাকা পাওয়া যায়নি।')], 422)
                : back()->with('error', __t('এলাকা পাওয়া যায়নি।'));
        }

        $loc = $this->geo->describe((int) $upazilaId, 'manual');
        $this->geo->remember($request, $loc);

        return $request->expectsJson()
            ? response()->json(['location' => $loc])
            : redirect()->back()->with('status', __t('অবস্থান নির্ধারিত হয়েছে: ') . ($loc['upazila'] ?? ''));
    }

    /* ---------- ক্যাসকেড ড্রপডাউনের জন্য JSON ---------- */

    public function divisions(): JsonResponse
    {
        // v25.3 — ক্যাশড তালিকা (প্রতি রিকোয়েস্টে ডেটাবেস পড়া হয় না)
        return response()->json(GeoData::divisions())->header('Cache-Control', 'public, max-age=3600');
    }

    /** v25.3 — পুরো ক্যাসকেড এক কলে: বিভাগ, জেলা, উপজেলা (gzip ~২০KB) */
    public function tree(): JsonResponse
    {
        return response()->json(GeoData::bundle())
            ->header('Cache-Control', 'public, max-age=21600');
    }

    public function districts(string $division): JsonResponse
    {
        $id = (int) (Division::where('id', $division)->orWhere('slug', $division)->value('id') ?? 0);
        abort_unless($id, 404);

        return response()->json(GeoData::districts($id))->header('Cache-Control', 'public, max-age=3600');
    }

    public function upazilas(string $district): JsonResponse
    {
        $id = (int) (District::where('id', $district)->orWhere('slug', $district)->value('id') ?? 0);
        abort_unless($id, 404);

        return response()->json(GeoData::upazilas($id))->header('Cache-Control', 'public, max-age=3600');
    }

    public function unions(string $upazila): JsonResponse
    {
        $id = (int) (Upazila::where('id', $upazila)->orWhere('slug', $upazila)->value('id') ?? 0);
        abort_unless($id, 404);

        return response()->json(array_values(array_filter(GeoData::unions(), fn ($u) => $u['upazila_id'] === $id)))
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /** v25.3 — সব ইউনিয়ন একসাথে (প্রথমবার একবার, তারপর ব্রাউজারেই ক্যাশ) */
    public function allUnions(): JsonResponse
    {
        return response()->json(GeoData::unions())->header('Cache-Control', 'public, max-age=21600');
    }

    /** নাম দিয়ে খোঁজা — টাইপ-অ্যাহেডের জন্য */
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $rows = Upazila::with('district.division')
            ->where(fn ($w) => $w->where('name_bn', 'like', "%{$q}%")->orWhere('name_en', 'like', "%{$q}%"))
            ->where('is_active', true)->limit(15)->get()
            ->map(fn ($u) => [
                'upazila_id' => $u->id,
                'label' => app()->getLocale() === 'en'
                    ? (($u->name_en ?? $u->name_bn) . ' — ' . ($u->district?->name_en ?? $u->district?->name_bn ?? '') . ', ' . ($u->district?->division?->name_en ?? $u->district?->division?->name_bn ?? ''))
                    : ($u->name_bn . ' — ' . ($u->district?->name_bn ?? '') . ', ' . ($u->district?->division?->name_bn ?? '')),
                'district_id' => $u->district_id,
                'division_id' => $u->district?->division_id,
            ]);

        return response()->json($rows);
    }
}
