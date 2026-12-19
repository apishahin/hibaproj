<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * v16 — Google দিয়ে লগইন (অ্যাডমিন-নিয়ন্ত্রিত)।
 * কোনো বাইরের প্যাকেজ ছাড়াই OAuth 2.0 কোড-ফ্লো:
 *   /auth/google → Google সম্মতি পাতা → /auth/google/callback → টোকেন → প্রোফাইল → লগইন/রেজিস্ট্রেশন
 *   (v17) প্রথমবার এলে Google অ্যাকাউন্টই হয়ে যায় তার হীবা অ্যাকাউন্ট — আলাদা রেজিস্ট্রেশন লাগে না।
 * Client ID/Secret অ্যাডমিন সেটিংস (auth.google_client_id / auth.google_client_secret) থেকে আসে।
 */
class GoogleController extends Controller
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const USERINFO_URL = 'https://www.googleapis.com/oauth2/v3/userinfo';

    public function redirect(Request $request): RedirectResponse
    {
        abort_unless(setting_bool('auth.google') && $this->clientId() !== '', 404);

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $this->clientId(),
            'redirect_uri' => $this->callbackUrl(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away(self::AUTH_URL . '?' . $query);
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(setting_bool('auth.google') && $this->clientId() !== '', 404);

        $state = (string) $request->query('state');
        $expected = (string) $request->session()->pull('google_oauth_state');

        if ($state === '' || ! hash_equals($expected, $state)) {
            return redirect()->route('login')->with('error', __t('Google লগইনের অনুরোধ মিলছে না — আবার চেষ্টা করুন।'));
        }

        if ($request->query('error')) {
            return redirect()->route('login')->with('error', __t('Google লগইন বাতিল হয়েছে।'));
        }

        $code = (string) $request->query('code');
        if ($code === '') {
            return redirect()->route('login')->with('error', __t('Google থেকে অনুমোদন কোড পাওয়া যায়নি।'));
        }

        try {
            $token = Http::asForm()->post(self::TOKEN_URL, [
                'code' => $code,
                'client_id' => $this->clientId(),
                'client_secret' => $this->clientSecret(),
                'redirect_uri' => $this->callbackUrl(),
                'grant_type' => 'authorization_code',
            ])->json('access_token');

            if (! $token) {
                return redirect()->route('login')->with('error', __t('Google টোকেন পাওয়া যায়নি — Client ID/Secret যাচাই করুন।'));
            }

            $profile = Http::withToken($token)->get(self::USERINFO_URL)->json();
        } catch (\Throwable $e) {
            Log::warning('google login failed: ' . $e->getMessage());

            return redirect()->route('login')->with('error', __t('Google-এর সাথে যোগাযোগ করা যায়নি — পরে চেষ্টা করুন।'));
        }

        $email = (string) ($profile['email'] ?? '');
        if ($email === '' || empty($profile['email_verified'])) {
            return redirect()->route('login')->with('error', __t('Google অ্যাকাউন্টের যাচাইকৃত ইমেইল পাওয়া যায়নি।'));
        }

        if (\App\Support\DemoAccounts::isBlockedIdentifier($email)) {
            return redirect()->route('login')->with('error', __t('এই ডেমো অ্যাকাউন্টটি লাইভ সাইটে ব্যবহার করা যায় না।'));
        }

        $user = User::where('email', $email)->first();
        $isNew = ! $user;

        if (! $user) {
            if (! setting_bool('auth.allow_register', true)) {
                return redirect()->route('login')->with('error', __t('নতুন রেজিস্ট্রেশন বন্ধ আছে — অ্যাডমিনের সাথে যোগাযোগ করুন।'));
            }

            $user = User::create([
                'name' => $profile['name'] ?? Str::before($email, '@'),
                'email' => $email,
                'password' => bcrypt(Str::random(40)),
                'email_verified_at' => now(),
                'avatar_path' => null,
                'status' => 'active',
                'onboarding_completed' => false,
            ]);
            $user->forceFill(['password_set' => false])->save();
            $user->assignRole('member');
        }

        if ($user->status === 'suspended') {
            return redirect()->route('login')->with('error', __t('এই অ্যাকাউন্টটি স্থগিত করা হয়েছে।'));
        }

        Auth::login($user, true);
        if ($isNew) {
            $request->session()->put('device_review.new_account', true);
        }
        $request->session()->regenerate();

        // v17 — অ্যাডমিন চাইলে Google লগইনের পরেও মোবাইল OTP যাচাই বাধ্যতামূলক
        if (setting_bool('auth.google_require_otp') && setting_bool('auth.otp', true) && blank($user->phone)) {
            $request->session()->put('google_needs_otp', $user->id);

            return redirect()->route('otp.verify.phone')
                ->with('status', __t('Google দিয়ে প্রবেশ হয়েছে — নিরাপত্তার জন্য একবার মোবাইল নম্বর যাচাই করে নিন।'));
        }

        return redirect(\App\Support\LoginRedirect::afterLogin($user, session('url.intended')))
            ->with('status', __t('Google দিয়ে সফলভাবে প্রবেশ করেছেন — স্বাগতম!'));
    }

    private function clientId(): string
    {
        return trim((string) setting('auth.google_client_id', ''));
    }

    private function clientSecret(): string
    {
        return (string) setting('auth.google_client_secret', '');
    }

    private function callbackUrl(): string
    {
        return route('auth.google.callback');
    }
}
