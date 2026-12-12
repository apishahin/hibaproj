<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\SafeHub;

class SafeHubController extends Controller
{
    public function index()
    {
        return view('public.safe-hubs', [
            'title' => 'সেফ হাব ডিরেক্টরি — হীবা',
            'activeNav' => 'hubs.index',
            'hubs' => SafeHub::active()->with(['district', 'mediator'])->get(),
            'districts' => District::orderBy('name_bn')->get(),
        ]);
    }

    public function show(SafeHub $hub)
    {
        return view('public.hub-show', [
            'title' => $hub->name_bn.' — হীবা',
            'hub' => $hub->load(['district', 'mediator']),
        ]);
    }
}
