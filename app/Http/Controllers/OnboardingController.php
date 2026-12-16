<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        if ($request->user()->onboarding_completed) {
            // v25.6 — অনবোর্ডিং আগেই শেষ হলে অ্যাডমিনের বাছাই করা পাতায়
            return redirect()->to(\App\Support\LoginRedirect::destination());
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
            'district_id' => ['required', Rule::exists('districts', 'id')->where('division_id', $request->input('division_id'))],
            'upazila_id' => ['nullable', Rule::exists('upazilas', 'id')->where('district_id', $request->input('district_id'))],
            'union_id' => ['nullable', Rule::exists('unions', 'id')->where('upazila_id', $request->input('upazila_id'))],
            'preferred_intent' => ['required', 'in:give,receive,both'],
            'accept_charter' => ['accepted'],
        ], [
            'accept_charter.accepted' => __t('কমিউনিটি সনদে সম্মতি দেওয়া আবশ্যক।'),
        ]);

        $request->user()->update([
            'division_id' => $data['division_id'],
            'district_id' => $data['district_id'],
            'upazila_id' => $data['upazila_id'] ?? null,
            'union_id' => $data['union_id'] ?? null,
            'preferred_intent' => $data['preferred_intent'],
            'onboarding_completed' => true,
            'onboarding_completed_at' => now(),
        ]);

        // v25.6 — অনবোর্ডিং শেষে অ্যাডমিন ঠিক করেন কোথায় যাবে (ডিফল্ট: ড্যাশবোর্ড)
        return redirect()->to(\App\Support\LoginRedirect::destination())
            ->with('status', __t('স্বাগতম! আপনার অ্যাকাউন্ট প্রস্তুত।'));
    }
}
