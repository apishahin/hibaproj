<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function __construct(private readonly OtpService $otp) {}

    public function show()
    {
        abort_unless(setting_bool('auth.allow_register', true), 404);

        // অ্যাডমিন সেটিংস: রেজিস্ট্রেশন বন্ধ থাকলে ফর্ম দেখাই না
        abort_unless(setting_bool('features.registration', true), 404);

        return view('auth.register', [
            'title' => __t('নিবন্ধন — হীবা'),
            'otpRequired' => setting_bool('otp.require_on_register'),
        ]);
    }

    /** নিবন্ধনের আগে ফোন যাচাইয়ের জন্য OTP পাঠানো */
    public function sendOtp(Request $request)
    {
        abort_unless(setting_bool('otp.require_on_register'), 404);

        $data = $request->validate([
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', 'unique:users,phone'],
        ], [
            'phone.regex' => __t('বাংলাদেশি ১১ সংখ্যার মোবাইল নম্বর দিন (যেমন: 01712345678)।'),
            'phone.unique' => __t('এই মোবাইল নম্বরটি ইতোমধ্যে নিবন্ধিত আছে। অনুগ্রহ করে লগইন করুন।'),
        ]);

        $result = $this->otp->issue($data['phone'], 'register', (string) setting('otp.channel', 'sms'));

        if (! ($result['ok'] ?? false)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $result['message'],
                ], 422);
            }

            throw ValidationException::withMessages(['phone' => $result['message']]);
        }

        // v25.8 — পপআপ থেকে কোড চাইলে JSON
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => (bool) ($result['ok'] ?? false),
                'message' => $result['message'],
                'demo_code' => $result['code'] ?? null,
            ]);
        }

        return back()
            ->withInput()
            ->with('status', $result['message'])
            ->with('otp_demo_code', $result['code']);
    }

    public function store(Request $request)
    {
        abort_unless(setting_bool('features.registration', true), 404);

        $rules = [
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'agree' => ['accepted'],
        ];

        if (setting_bool('otp.require_on_register')) {
            $rules['otp'] = ['required', 'string', 'max:8'];
        }

        $data = $request->validate($rules, [
            'phone.regex' => __t('বাংলাদেশি ১১ সংখ্যার মোবাইল নম্বর দিন (যেমন: 01712345678)।'),
            'phone.unique' => __t('এই মোবাইল নম্বরটি ইতোমধ্যে নিবন্ধিত আছে। অনুগ্রহ করে লগইন করুন।'),
            'agree.accepted' => __t('শর্তাবলী ও গোপনীয়তা নীতিতে সম্মতি দিতে হবে।'),
        ]);

        // OTP বাধ্যতামূলক হলে কোড যাচাই না হলে নিবন্ধন হবে না
        if (setting_bool('otp.require_on_register')
            && ! $this->otp->verify($data['phone'], (string) $data['otp'], 'register')) {
            throw ValidationException::withMessages([
                'otp' => __t('কোডটি সঠিক নয় অথবা মেয়াদ শেষ হয়েছে। নতুন কোড চেয়ে আবার চেষ্টা করুন।'),
            ]);
        }

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => ($data['email'] ?? null) ?: null,
            'password' => Hash::make($data['password']),
            'locale' => 'bn',
            'status' => 'active',
            'is_verified' => setting_bool('otp.require_on_register'),
        ]);
        $user->assignRole('member');

        Auth::login($user);
        $request->session()->put('device_review.new_account', true);
        $request->session()->regenerate();

        // v25.8 — পপআপ/শীট থেকে নিবন্ধন হলে JSON ফেরত (পাতা বদলাবে না)
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'user' => ['name' => $user->name],
                'redirect' => route('onboarding.show'),
                'onboarded' => false,
                'csrf' => csrf_token(),
                'message' => __t('স্বাগতম! আপনার অ্যাকাউন্ট তৈরি হয়েছে।'),
            ]);
        }

        return redirect()->route('onboarding.show');
    }
}
