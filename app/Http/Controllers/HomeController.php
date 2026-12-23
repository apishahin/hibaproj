<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Listing;
use App\Models\Handover;
use App\Models\SafeHub;
use App\Models\User;
use App\Models\Wish;
use App\Support\HomeLayouts;
use App\Support\ImpactMetrics;

class HomeController extends Controller
{
    public function index()
    {
        $listingCount = max(1, min(30, (int) HomeLayouts::setting('home.listings_count', 12)));

        // সংখ্যাগুলো আসল ডেটাবেসের — প্রচারমূলক "+১৪৮০" বাদ (v15)
        $stats = [
            'handovers' => Handover::where('status', 'completed')->count(),
            'members' => User::active()->count(),
            'hubs' => SafeHub::active()->count(),
            'handovers' => \App\Models\Handover::where('status', 'completed')->count(),
        ];

        return view('public.home', array_merge([
            'title' => __t('হোম — হীবা (Hiba) | যা প্রয়োজন, তা কাছেই আছে'),
            'activeNav' => 'home',
            'categories' => Category::active()->get(),
            'featured' => Listing::approved()->with(['category', 'district', 'preferredHub'])
                ->latest('approved_at')->take($listingCount)->get(),
            'campaign' => Campaign::where('status', 'active')->first(),
            'openWishes' => Wish::where('status', 'open')->count(),
            'stats' => $stats,
            'impactMetrics' => ImpactMetrics::rows(),
            'cmsPages' => CmsPage::published()->where('show_in_menu', false)->orderBy('sort_order')->take(3)->get(),
        ], HomeLayouts::data()));
    }
}
