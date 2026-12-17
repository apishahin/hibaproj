<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        $googleAvailable = setting_bool('auth.google') && filled(setting('auth.google_client_id'));
        if ($googleAvailable && ! setting_bool('auth.otp_only') && (setting_bool('auth.google_only') || (! setting_bool('auth.password', true) && ! setting_bool('auth.otp', true)))) {
            return redirect()->route('auth.google');
        }

        // OTP হলে ফোন ফিল্ড সরাসরি login পাতায় আসে; Google ও OTP একসাথে চালু থাকলে
        // একই পাতায় Google আগে এবং OTP ফর্ম পরে দেখানো হয়।
        return view('auth.login', ['title' => __t('প্রবেশ করুন — হীবা')]);
    }

    public function store(Request $request)
    {
        abort_unless(setting_bool('auth.password', true) && ! setting_bool('auth.otp_only'), 403, __t('পাসওয়ার্ড লগইন বন্ধ আছে — মোবাইল OTP বা Google ব্যবহার করুন।'));

        $credentials = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (\App\Support\DemoAccounts::isBlockedIdentifier($credentials['identifier'])) {
            throw ValidationException::withMessages([
                'identifier' => __t('এই ডেমো অ্যাকাউন্টটি লাইভ সাইটে ব্যবহার করা যায় না।'),
            ]);
        }

        $key = 'login:'.Str::lower($credentials['identifier']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'identifier' => __t('অনেকবার ভুল চেষ্টা হয়েছে। ').RateLimiter::availableIn($key).__t(' সেকেন্ড পর আবার চেষ্টা করুন।'),
            ]);
        }

        $field = filter_var($credentials['identifier'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $remember = $request->boolean('remember');

        if (! Auth::attempt([$field => $credentials['identifier'], 'password' => $credentials['password']], $remember)) {
            RateLimiter::hit($key, 900);

            throw ValidationException::withMessages([
                'password' => __t('পাসওয়ার্ডটি সঠিক নয়। অনুগ্রহ করে আবার চেষ্টা করুন।'),
            ]);
        }

        if ($request->user()->status === 'suspended') {
            Auth::logout();
            throw ValidationException::withMessages(['identifier' => __t('এই অ্যাকাউন্টটি স্থগিত করা হয়েছে। সহায়তা ডেস্কে যোগাযোগ করুন।')]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        // v25.6 — লগইনের পরে কোথায় যাবে সেটা অ্যাডমিন ঠিক করেন
        return redirect()->intended(
            \App\Support\LoginRedirect::afterLogin($request->user(), session('url.intended'))
        );
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
