<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * ফোন দিয়ে OTP লগইন — চ্যানেল, দৈর্ঘ্য, মেয়াদ সব অ্যাডমিন সেটিংস থেকে।
 */
class OtpLoginController extends Controller
{
    public function __construct(private readonly OtpService $otp) {}

    public function show()
    {
        return view('auth.otp-login', [
            'title' => 'OTP দিয়ে প্রবেশ — হীবা',
            'demoMode' => setting_bool('otp.demo_mode', true),
        ]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:120'],
        ]);

        $identifier = trim($data['phone']);
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;

        if (! $isEmail && ! preg_match('/^(\+?88)?01[3-9]\d{8}$/', $identifier)) {
            throw ValidationException::withMessages(['phone' => 'সঠিক মোবাইল নম্বর (01712345678) অথবা ইমেইল দিন।']);
        }

        $user = $isEmail
            ? User::where('email', $identifier)->first()
            : User::where('phone', $this->normalize($identifier))->first();

        if (! $user) {
            throw ValidationException::withMessages(['phone' => 'এই '.($isEmail ? 'ইমেইলে' : 'নম্বরে').' কোনো অ্যাকাউন্ট নেই। আগে নিবন্ধন করুন।']);
        }

        if ($user->status === 'suspended') {
            throw ValidationException::withMessages(['phone' => 'এই অ্যাকাউন্টটি স্থগিত করা হয়েছে।']);
        }

        // চ্যানেল: অ্যাডমিন সেটিং (otp.channel = sms / email / both) — ইমেইল দিলে ইমেইলই
        $channel = $isEmail ? 'email' : (string) setting('otp.channel', 'sms');
        $key = $isEmail ? $identifier : $this->normalize($identifier);

        $result = $this->otp->issue($key, 'login', $channel === 'both' ? 'sms' : $channel);

        return redirect()->route('otp.verify.form', ['phone' => $key])
            ->with('status', $result['message'])
            ->with('otp_demo_code', $result['code']);
    }

    public function verifyForm(Request $request)
    {
        return view('auth.otp-verify', [
            'title' => 'OTP যাচাই — হীবা',
            'phone' => (string) $request->query('phone', ''),
        ]);
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'code' => ['required', 'string', 'max:8'],
        ]);

        $identifier = trim($data['phone']);
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $key = $isEmail ? $identifier : $this->normalize($identifier);

        if (! $this->otp->verify($key, $data['code'])) {
            throw ValidationException::withMessages(['code' => 'কোডটি সঠিক নয় অথবা মেয়াদ শেষ হয়েছে।']);
        }

        $user = $isEmail
            ? User::where('email', $key)->firstOrFail()
            : User::where('phone', $key)->firstOrFail();
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended($user->onboarding_completed ? route('dashboard') : route('onboarding.show'))
            ->with('status', 'OTP যাচাই সফল — স্বাগতম!');
    }

    private function normalize(string $phone): string
    {
        $phone = preg_replace('/\D+/', '', $phone);

        return str_starts_with($phone, '88') ? substr($phone, 2) : $phone;
    }
}
