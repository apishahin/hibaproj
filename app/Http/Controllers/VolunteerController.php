<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function create()
    {
        return view('public.volunteer-apply', [
            'title' => __t('স্বেচ্ছাসেবী / মধ্যস্থতাকারী আবেদন — হীবা'),
            'activeNav' => 'volunteer.create',
            'divisions' => Division::orderBy('name_bn')->get(),
            'districts' => District::orderBy('name_bn')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'email' => ['nullable', 'email'],
            'role_type' => ['required', 'in:volunteer,mediator'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'availability_days' => ['required', 'array', 'min:1'],
            'availability_days.*' => ['in:sat,sun,mon,tue,wed,thu,fri'],
            'motivation' => ['required', 'string', 'min:30', 'max:2000'],
            'agree' => ['accepted'],
        ]);

        VolunteerApplication::create($data + [
            'user_id' => $request->user()?->id,
            'status' => 'pending',
        ]);

        return redirect()->route('home')
            ->with('status', __t('আপনার আবেদন জমা হয়েছে। আমাদের দল ৩ কার্যদিবসের মধ্যে যোগাযোগ করবে।'));
    }
}
