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
            'title' => __t('OTP দিয়ে প্রবেশ — হীবা'),
            'demoMode' => \App\Support\DemoOtp::enabled(),
        ]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:120'],
        ]);

        $identifier = trim($data['phone']);
        if (\App\Support\DemoAccounts::isBlockedIdentifier($identifier)) {
            throw ValidationException::withMessages(['phone' => __t('এই ডেমো অ্যাকাউন্টটি লাইভ সাইটে ব্যবহার করা যায় না।')]);
        }
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;

        if (! $isEmail && ! preg_match('/^(\+?88)?01[3-9]\d{8}$/', $identifier)) {
            throw ValidationException::withMessages(['phone' => __t('সঠিক মোবাইল নম্বর (01712345678) অথবা ইমেইল দিন।')]);
        }

        // v17 — একাউন্ট আগে থেকে না থাকলেও সমস্যা নেই: OTP যাচাই হলেই অ্যাকাউন্ট তৈরি/লগইন হবে
        $user = $isEmail
            ? User::where('email', $identifier)->first()
            : User::where('phone', $this->normalize($identifier))->first();

        if ($user && $user->status === 'suspended') {
            throw ValidationException::withMessages(['phone' => __t('এই অ্যাকাউন্টটি স্থগিত করা হয়েছে।')]);
        }

        // চ্যানেল: অ্যাডমিন সেটিং (otp.channel = sms / email / both) — ইমেইল দিলে ইমেইলই
        $channel = $isEmail ? 'email' : (string) setting('otp.channel', 'sms');
        $key = $isEmail ? $identifier : $this->normalize($identifier);

        $result = $this->otp->issue($key, 'login', $channel === 'both' ? 'sms' : $channel);

        if (! ($result['ok'] ?? false)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'phone' => $key,
                    'message' => $result['message'],
                ], 422);
            }

            throw ValidationException::withMessages(['phone' => $result['message']]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => (bool) ($result['ok'] ?? false),
                'phone' => $key,
                'message' => $result['message'],
                'demo_code' => \App\Support\DemoOtp::enabled() ? $result['code'] : null,
            ]);
        }

        return redirect()->route('otp.verify.form', ['phone' => $key])
            ->with('status', $result['message'])
            ->with('otp_demo_code', $result['code']);
    }

    public function verifyForm(Request $request)
    {
        return view('auth.otp-verify', [
            'title' => __t('OTP যাচাই — হীবা'),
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
        if (\App\Support\DemoAccounts::isBlockedIdentifier($identifier)) {
            throw ValidationException::withMessages(['code' => __t('এই ডেমো অ্যাকাউন্টটি লাইভ সাইটে ব্যবহার করা যায় না।')]);
        }
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $key = $isEmail ? $identifier : $this->normalize($identifier);

        if (! $this->otp->verify($key, $data['code'])) {
            throw ValidationException::withMessages(['code' => __t('কোডটি সঠিক নয় অথবা মেয়াদ শেষ হয়েছে।')]);
        }

        // v17 — লগইন করা সদস্য নম্বর যাচাই করলে সেটি তার প্রোফাইলে বসে যায়
        if ($request->user() && $request->session()->has('google_needs_otp')) {
            $request->user()->forceFill(['phone' => $isEmail ? $request->user()->phone : $key])->save();
            $request->session()->forget('google_needs_otp');

            return redirect()->route('dashboard')->with('status', __t('মোবাইল নম্বর যাচাই হয়ে অ্যাকাউন্টে যুক্ত হয়েছে।'));
        }

        $user = $isEmail
            ? User::where('email', $key)->first()
            : User::where('phone', $key)->first();

        // v17 — প্রথমবার এলে নিজে থেকেই অ্যাকাউন্ট, পরে চাইলে পাসওয়ার্ড বসাতে পারবে
        $isNew = false;
        if (! $user) {
            if (! setting_bool('auth.allow_register', true)) {
                throw ValidationException::withMessages(['code' => __t('নতুন অ্যাকাউন্ট খোলা বন্ধ আছে — অ্যাডমিনের সাথে যোগাযোগ করুন।')]);
            }
            $user = User::create([
                'name' => '', // নতুন OTP অ্যাকাউন্টে placeholder-কে আসল নাম হিসেবে দেখাব না; onboarding-এ নাম চাইবে।
                'email' => $isEmail ? $key : null,
                'phone' => $isEmail ? null : $key,
                'password' => bcrypt(\Illuminate\Support\Str::random(40)),
                'email_verified_at' => $isEmail ? now() : null,
                'status' => 'active',
                'onboarding_completed' => false,
            ]);
            $user->forceFill(['password_set' => false])->save();
            $user->assignRole('member');
            $isNew = true;
        }

        if ($user->status === 'suspended') {
            throw ValidationException::withMessages(['code' => __t('এই অ্যাকাউন্টটি স্থগিত করা হয়েছে।')]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        if ($isNew) {
            $request->session()->put('device_review.new_account', true);
            $request->session()->put('onboarding.name_prompt', true);
        }

        $message = $isNew
            ? __t('স্বাগতম! OTP যাচাই হয়েছে — এটি এখনই আপনার অ্যাকাউন্ট। চাইলে পরে ড্যাশবোর্ড থেকে পাসওয়ার্ড সেট করে নিতে পারবেন।')
            : __t('OTP যাচাই সফল — স্বাগতম!');
        $destination = \App\Support\LoginRedirect::afterLogin($user, session('url.intended'));

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'user' => ['name' => $user->name],
                'redirect' => $destination,
                'onboarded' => (bool) $user->onboarding_completed,
                'csrf' => csrf_token(),
                'message' => $message,
            ]);
        }

        return redirect($destination)->with('status', $message);
    }

    /** v17 — লগইন করা অবস্থায় ফোন যাচাই (Google লগইনের পরে বাধ্যতামূলক OTP হলে) */
    public function verifyPhoneForm(Request $request)
    {
        abort_unless($request->user() && $request->session()->has('google_needs_otp'), 404);

        return view('auth.otp-login', [
            'title' => __t('মোবাইল যাচাই — হীবা'),
            'demoMode' => \App\Support\DemoOtp::enabled(),
            'linking' => true,
        ]);
    }

    public function sendVerifyPhone(Request $request)
    {
        abort_unless($request->user(), 403);

        $data = $request->validate(['phone' => ['required', 'string', 'max:20']]);
        $phone = $this->normalize($data['phone']);
        if (! preg_match('/^01[3-9]\d{8}$/', $phone)) {
            throw ValidationException::withMessages(['phone' => __t('সঠিক মোবাইল নম্বর দিন (01712345678)।')]);
        }

        $taken = User::where('phone', $phone)->whereKeyNot($request->user()->id)->exists();
        if ($taken) {
            throw ValidationException::withMessages(['phone' => __t('এই নম্বরে আগেই আরেকটি অ্যাকাউন্ট আছে।')]);
        }

        $result = $this->otp->issue($phone, 'login', (string) setting('otp.channel', 'sms'));

        return redirect()->route('otp.verify.form', ['phone' => $phone])
            ->with('status', $result['message'])
            ->with('otp_demo_code', $result['code']);
    }

    /** যাচাই সফল হলে লগইন করা ইউজারের প্রোফাইলে নম্বরটি বসে যায় */
    public function attachVerifiedPhone(Request $request): void
    {
        $pending = (int) $request->session()->get('google_needs_otp');
        if ($pending && $request->user()?->id === $pending) {
            $request->session()->forget('google_needs_otp');
        }
    }

    private function normalize(string $phone): string
    {
        $phone = preg_replace('/\D+/', '', $phone);

        return str_starts_with($phone, '88') ? substr($phone, 2) : $phone;
    }
}
