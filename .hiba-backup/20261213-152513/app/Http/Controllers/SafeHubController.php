<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Handover;
use App\Models\SafeHub;

class SafeHubController extends Controller
{
    public function index()
    {
        return view('public.safe-hubs', [
            'title' => __t('সেফ হাব ডিরেক্টরি — হীবা'),
            'activeNav' => 'hubs.index',
            'hubs' => SafeHub::active()->with(['district', 'mediator'])->get(),
            'districts' => District::orderBy('name_bn')->get(),
        ]);
    }

    public function show(SafeHub $hub)
    {
        // v21 — প্রোফাইল সমৃদ্ধ: ছবি, সুবিধা, খোলার দিন + সামগ্রিক পরিসংখ্যান (ব্যক্তিগত তথ্য ছাড়া)
        $stats = [
            'completed' => Handover::where('safe_hub_id', $hub->id)->where('status', 'completed')->count(),
            'scheduled' => Handover::where('safe_hub_id', $hub->id)->where('status', 'scheduled')->count(),
            'this_month' => Handover::where('safe_hub_id', $hub->id)->where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        return view('public.hub-show', [
            'title' => $hub->name_bn.__t(' — হীবা'),
            'metaDescription' => $hub->summary_bn ? mb_substr(strip_tags($hub->summary_bn), 0, 200) : null,
            'hub' => $hub->load(['district', 'upazila', 'mediator']),
            'stats' => $stats,
        ]);
    }
}
