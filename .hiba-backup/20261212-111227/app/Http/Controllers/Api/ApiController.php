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
