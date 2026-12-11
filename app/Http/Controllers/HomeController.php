<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\Story;
use App\Models\User;
use App\Models\Wish;
use App\Support\HomeLayouts;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'gifts' => Listing::whereIn('status', ['approved', 'reserved', 'handed_over', 'completed'])->count() + 1480,
            'members' => User::count() + 3120,
            'hubs' => SafeHub::active()->count() + 24,
        ];

        return view('public.home', array_merge([
            'title' => 'হোম — হীবা (Hiba) | যা প্রয়োজন, তা কাছেই আছে',
            'activeNav' => 'home',
            'categories' => Category::active()->get(),
            'featured' => Listing::approved()->with(['category', 'district', 'preferredHub'])
                ->latest('approved_at')->take(3)->get(),
            'nearbyHubs' => SafeHub::active()->with('district')->take(2)->get(),
            'campaign' => Campaign::where('status', 'active')->first(),
            'stories' => Story::approved()->latest()->take(3)->get(),
            'openWishes' => Wish::where('status', 'open')->count(),
            'stats' => $stats,
            'cmsPages' => CmsPage::published()->where('show_in_menu', false)->orderBy('sort_order')->take(3)->get(),
        ], HomeLayouts::data()));
    }
}
