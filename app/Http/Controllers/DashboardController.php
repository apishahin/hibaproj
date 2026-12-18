<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\Wish;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $myListings = Listing::where('donor_id', $user->id)->with('category')->latest()->take(5)->get();
        $activeHandovers = Handover::with(['listing', 'wish', 'hub', 'recipient', 'donor'])
            ->where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->latest()->take(4)->get();

        return view('member.dashboard', [
            'title' => __t('ড্যাশবোর্ড — হীবা'),
            'heading' => __t('আমার ড্যাশবোর্ড'),
            'subheading' => __t('হীবা সদস্য কর্মক্ষেত্র'),
            'activeNav' => 'dashboard',
            'stats' => [
                'listings' => Listing::where('donor_id', $user->id)->count(),
                'handedOver' => Listing::where('donor_id', $user->id)->where('status', 'handed_over')->count(),
                'handovers' => $activeHandovers->count(),
                'karma' => $user->karma_points,
            ],
            'myListings' => $myListings,
            'activeHandovers' => $activeHandovers,
            'myWishes' => Wish::where('requester_id', $user->id)->latest()->take(3)->get(),
        ]);
    }
}
