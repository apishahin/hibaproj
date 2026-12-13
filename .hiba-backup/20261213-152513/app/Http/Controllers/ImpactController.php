<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;

class ImpactController extends Controller
{
    public function index()
    {
        return view('public.impact', [
            'title' => __t('প্রভাব ও স্বচ্ছতা — হীবা'),
            'activeNav' => 'impact.index',
            'metrics' => [
                'handovers' => Handover::where('status', 'completed')->count(),
                'gifts' => Listing::where('status', 'handed_over')->count(),
                'members' => User::active()->count(),
                'hubs' => SafeHub::active()->count(),
                'raised' => Donation::where('status', 'completed')->sum('amount'),
            ],
            'ledger' => Donation::where('status', 'completed')->where('published_to_public_ledger', true)
                ->latest()->take(12)->get(),
            'campaigns' => Campaign::take(3)->get(),
        ]);
    }
}
