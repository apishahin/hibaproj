<?php

namespace App\Http\Controllers;

use App\Models\CommunityProfile;
use Illuminate\Http\Request;

class CommunityDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $visibility = (string) setting('community.directory_visibility', 'public');
        abort_if($visibility === 'hidden', 404);
        if ($visibility === 'members' && ! $request->user()) {
            return redirect()->guest(route('login'));
        }

        $query = CommunityProfile::query()->where('is_published', true)->where('publication_consent', true);
        if ($category = trim((string) $request->query('category', ''))) {
            $query->where('category', $category);
        }
        if ($area = trim((string) $request->query('area', ''))) {
            $query->where('area', 'like', '%' . addcslashes($area, '%_\\') . '%');
        }

        $profiles = $query->orderBy('sort_order')->orderBy('name')->paginate(18)->withQueryString();
        $categories = CommunityProfile::where('is_published', true)->where('publication_consent', true)->whereNotNull('category')
            ->distinct()->orderBy('category')->pluck('category');
        $areas = CommunityProfile::where('is_published', true)->where('publication_consent', true)->whereNotNull('area')
            ->distinct()->orderBy('area')->pluck('area');

        return view('public.community-directory', [
            'title' => __t('আমাদের মানুষ — হীবা'),
            'activeNav' => 'community.directory',
            'profiles' => $profiles,
            'categories' => $categories,
            'areas' => $areas,
            'selectedCategory' => $category,
            'selectedArea' => $area,
        ]);
    }
}
