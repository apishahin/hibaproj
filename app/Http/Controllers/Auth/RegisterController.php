<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register', ['title' => 'নিবন্ধন — হীবা']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'agree' => ['accepted'],
        ], [
            'phone.regex' => 'বাংলাদেশি ১১ সংখ্যার মোবাইল নম্বর দিন (যেমন: 01712345678)।',
            'phone.unique' => 'এই মোবাইল নম্বরটি ইতোমধ্যে নিবন্ধিত আছে। অনুগ্রহ করে লগইন করুন।',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => ($data['email'] ?? null) ?: null,
            'password' => Hash::make($data['password']),
            'locale' => 'bn',
            'status' => 'active',
        ]);
        $user->assignRole('member');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('onboarding.show');
    }
}
