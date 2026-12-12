<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('member.profile', [
            'title' => 'প্রোফাইল সেটিংস — হীবা',
            'heading' => 'প্রোফাইল ও অ্যাকাউন্ট',
            'subheading' => 'আপনার তথ্য ও গোপনীয়তা',
            'divisions' => Division::orderBy('name_bn')->get(),
            'districts' => District::orderBy('name_bn')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'show_phone' => ['nullable', 'boolean'],
        ]);

        $user->update($data + ['show_phone' => $request->boolean('show_phone')]);

        return back()->with('status', 'প্রোফাইল হালনাগাদ হয়েছে।');
    }

    /**
     * v17 — OTP/Google দিয়ে ঢোকা সদস্যের কাছে পাসওয়ার্ড থাকে না; সে প্রথমবার
     * "বর্তমান পাসওয়ার্ড" ছাড়াই নিজের পাসওয়ার্ড বসাতে পারে।
     */
    public function setPassword(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->forceFill(['password' => Hash::make($data['password']), 'password_set' => true])->save();

        return back()->with('status', 'পাসওয়ার্ড সেভ হয়েছে — এখন ইমেইল/মোবাইল ও পাসওয়ার্ড দিয়ে লগইন করতে পারবেন।');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।']);
        }

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('status', 'পাসওয়ার্ড পরিবর্তন হয়েছে।');
    }
}
