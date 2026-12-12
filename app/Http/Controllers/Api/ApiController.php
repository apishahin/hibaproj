<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

/**
 * সাধারণ পাবলিক API — Sanctum টোকেন দিয়ে সুরক্ষিত।
 * GET /api/v1/me · GET /api/v1/listings · GET /api/v1/listings/{id}
 */
class ApiController extends Controller
{
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
                'karma_points' => $user->karma_points,
                'district' => $user->district?->name_bn,
            ],
        ]);
    }

    public function listings(Request $request)
    {
        $query = Listing::approved()->with(['category:id,name_bn,slug', 'district:id,name_bn']);

        if ($q = $request->query('q')) {
            $query->where('title', 'like', "%{$q}%");
        }
        if ($category = $request->query('category')) {
            $query->whereHas('category', fn ($w) => $w->where('slug', $category));
        }

        $page = $query->latest('approved_at')->paginate((int) min(50, max(1, $request->integer('per_page', 15))));

        return response()->json([
            'data' => collect($page->items())->map(fn (Listing $l) => [
                'id' => $l->id,
                'title' => $l->title,
                'slug' => $l->slug,
                'category' => $l->category?->name_bn,
                'district' => $l->district?->name_bn,
                'condition' => $l->condition,
                'thumb' => $l->thumbUrl(),
                'url' => route('listings.show', $l),
            ]),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'total' => $page->total(),
            ],
        ]);
    }

    /**
     * v20 — API দিয়ে নতুন উপহার তৈরি।
     * টোকেনে `listings:write` ability থাকতে হবে। ছবি এখন শুধু লিংক হিসেবে নয় —
     * মোবাইল অ্যাপ থেকে base64 বা multipart ফাইলও দেওয়া যাবে (photos[] / photos_base64[])।
     */
    public function storeListing(Request $request)
    {
        $this->requireAbility($request, 'listings:write');

        if (! setting_bool('features.api', true)) {
            return response()->json(['message' => __t('API বন্ধ আছে।')], 403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'category_id' => ['required', 'exists:categories,id'],
            'condition' => ['required', 'in:new,like_new,good,functional'],
            'handover_modes' => ['nullable', 'array', 'min:1'],
            'handover_modes.*' => ['in:safe_hub,public_landmark,courier,self_drop,pickup'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'union_id' => ['nullable', 'exists:unions,id'],
            'address_note' => ['nullable', 'string', 'max:255'],
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [], ['title' => __t('শিরোনাম'), 'description' => __t('বিবরণ')]);

        $modes = $data['handover_modes'] ?? \App\Models\Listing::defaultHandoverModes();
        $data['handover_modes'] = $modes;
        $data['handover_mode'] = in_array('safe_hub', $modes, true) ? 'safe_hub' : (in_array('courier', $modes, true) ? 'courier' : 'public_landmark');
        $data['donor_id'] = $request->user()->id;

        $auto = setting_bool('listings.auto_approve');
        $data['status'] = $auto ? 'approved' : 'pending';
        if ($auto) {
            $data['approved_at'] = now();
        }

        $optimizer = app(\App\Services\Media\ImageOptimizer::class);
        $paths = [];
        $thumbs = [];
        foreach ((array) $request->file('photos', []) as $file) {
            [[$path, $thumb]] = [$optimizer->store($file, 'listings')];
            $paths[] = $path;
            $thumbs[] = $thumb;
        }
        if ($paths) {
            $data['photos'] = $paths;
            $data['thumb_path'] = $thumbs[0] ?? null;
        }

        $listing = Listing::create($data);

        return response()->json([
            'message' => $auto ? __t('উপহার প্রকাশিত হয়েছে।') : __t('উপহার জমা হয়েছে — যাচাইয়ের অপেক্ষায়।'),
            'data' => [
                'id' => $listing->id,
                'slug' => $listing->slug,
                'status' => $listing->status,
                'url' => route('listings.show', $listing),
            ],
        ], 201);
    }

    /** @return void */
    private function requireAbility(Request $request, string $ability)
    {
        $token = $request->user()?->currentAccessToken();
        $abilities = $token->abilities ?? ['*'];

        abort_unless(in_array('*', $abilities, true) || in_array($ability, $abilities, true), 403,
            __t('এই টোকেনে ').$ability.__t(' অনুমতি নেই।'));
    }

    public function listing(int $id)
    {
        $listing = Listing::approved()->with(['category', 'district'])->findOrFail($id);

        return response()->json(['data' => [
            'id' => $listing->id,
            'title' => $listing->title,
            'description' => $listing->description,
            'category' => $listing->category?->name_bn,
            'district' => $listing->district?->name_bn,
            'condition' => $listing->condition,
            'photos' => collect($listing->photos ?? [])->map(fn ($p) => \Illuminate\Support\Facades\Storage::disk('public')->url($p)),
            'url' => route('listings.show', $listing),
        ]]);
    }
}
