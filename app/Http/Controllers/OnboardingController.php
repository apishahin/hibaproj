<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        if ($request->user()->onboarding_completed) {
            return redirect()->route('dashboard');
        }

        return view('auth.onboarding', [
            'title' => __t('স্বাগতম — হীবা'),
            'divisions' => Division::orderBy('name_bn')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'division_id' => ['required', 'exists:divisions,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'preferred_intent' => ['required', 'in:give,receive,both'],
            'accept_charter' => ['accepted'],
        ], [
            'accept_charter.accepted' => __t('কমিউনিটি সনদে সম্মতি দেওয়া আবশ্যক।'),
        ]);

        $request->user()->update([
            'division_id' => $data['division_id'],
            'district_id' => $data['district_id'],
            'upazila_id' => $data['upazila_id'] ?? null,
            'preferred_intent' => $data['preferred_intent'],
            'onboarding_completed' => true,
            'onboarding_completed_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('status', __t('স্বাগতম! আপনার অ্যাকাউন্ট প্রস্তুত।'));
    }
}
