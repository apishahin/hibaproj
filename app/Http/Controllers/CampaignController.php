<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;

class CampaignController extends Controller
{
    public function index()
    {
        return view('public.campaigns', [
            'title' => __t('ক্যাম্পেইনসমূহ — হীবা'),
            'activeNav' => 'campaigns.index',
            'campaigns' => Campaign::whereIn('status', ['active', 'completed'])->latest()->paginate(9),
            'totalRaised' => Campaign::sum('raised_amount'),
            'totalDonors' => Donation::where('status', 'completed')->count(),
        ]);
    }

    public function show(Campaign $campaign)
    {
        return view('public.campaign-detail', [
            'title' => $campaign->title.__t(' — হীবা'),
            'campaign' => $campaign,
            'ledger' => $campaign->donations()->where('status', 'completed')
                ->where('published_to_public_ledger', true)->latest()->take(10)->get(),
        ]);
    }
}
