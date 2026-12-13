<?php

namespace App\Http\Controllers;

use App\Models\AbuseReport;
use App\Models\SafetyReport;
use Illuminate\Http\Request;

class SafetyController extends Controller
{
    public function index()
    {
        return view('public.safety', [
            'title' => __t('নিরাপত্তা কেন্দ্র — হীবা'),
            'activeNav' => 'safety.index',
        ]);
    }

    public function reportForm()
    {
        return view('public.safety-report', [
            'title' => __t('নিরাপত্তা ঘটনা রিপোর্ট — হীবা'),
            'heading' => __t('ঘটনা রিপোর্ট করুন'),
            'subheading' => __t('আপনার নিরাপত্তা সবার আগে'),
        ]);
    }

    public function reportStore(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', 'in:harassment,fraud,unsafe_location,other'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'reference_code' => ['nullable', 'string', 'max:24'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        if ($request->user()) {
            SafetyReport::create([
                'reporter_id' => $request->user()->id,
                'description' => $data['description'],
                'reference_code' => $data['reference_code'] ?? null,
                'status' => 'open',
            ]);
        } else {
            AbuseReport::create([
                'reporter_id' => null,
                'reportable_type' => \App\Models\Listing::class,
                'reportable_id' => 0,
                'reason' => $data['category'] === 'fraud' ? 'fraud' : ($data['category'] === 'harassment' ? 'disrespect' : 'safety_risk'),
                'description' => $data['description'],
                'status' => 'open',
                'is_anonymous' => true,
            ]);
        }

        return redirect()->route('safety.index')
            ->with('status', __t('রিপোর্টটি গৃহীত হয়েছে। আমাদের নিরাপত্তা দল ২৪ ঘণ্টার মধ্যে যোগাযোগ করবে। রেফারেন্স: ').strtoupper(\Illuminate\Support\Str::random(6)));
    }
}
