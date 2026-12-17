<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * v25.8 — পপআপ থেকে লগইন।
 *
 * কেন আলাদা কন্ট্রোলার: অতিথি যখন “অনুরোধ”/“দোয়া” চাপে, তখন তাকে লগইন পাতায়
 * পাঠানোর বদলে সাইটেই ছোট শীট/পপআপ খোলে। সেই পপআপের ফর্ম এখানে জমা হয় এবং
 * JSON ফেরত দেয় — তাই পেজ রিলোড হয় না, আর ক্লিক করা কাজটাও সাথে সাথে হয়ে যায়।
 */
class QuickLoginController extends Controller
{
    /** JSON আকারে লগইন (পপআপের জন্য) */
    public function store(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (\App\Support\DemoAccounts::isBlockedIdentifier($data['identifier'])) {
            return response()->json([
                'ok' => false,
                'message' => __t('এই ডেমো অ্যাকাউন্টটি লাইভ সাইটে ব্যবহার করা যায় না।'),
            ], 403);
        }

        $key = 'quick-login:' . Str::lower($data['identifier']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'ok' => false,
                'message' => __t('অনেকবার ভুল চেষ্টা হয়েছে। ') . RateLimiter::availableIn($key) . __t(' সেকেন্ড পর আবার চেষ্টা করুন।'),
            ], 429);
        }

        $field = filter_var($data['identifier'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (! Auth::attempt([$field => $data['identifier'], 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, 900);

            return response()->json([
                'ok' => false,
                'message' => __t('পাসওয়ার্ডটি সঠিক নয়। অনুগ্রহ করে আবার চেষ্টা করুন।'),
            ], 422);
        }

        if ($request->user()->status === 'suspended') {
            Auth::logout();

            return response()->json([
                'ok' => false,
                'message' => __t('এই অ্যাকাউন্টটি স্থগিত করা হয়েছে। সহায়তা ডেস্কে যোগাযোগ করুন।'),
            ], 403);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        // লগইনের পরে কী হবে — অ্যাডমিনের বাছাই (v25.6) অথবা যে পাতায় ছিল
        $next = $request->user()->onboarding_completed
            ? \App\Support\LoginRedirect::destination($request->user())
            : route('onboarding.show');

        return response()->json([
            'ok' => true,
            'user' => ['name' => $request->user()->name],
            'redirect' => $next,
            'onboarded' => (bool) $request->user()->onboarding_completed,
            // লগইনে সেশন বদলায় — পাতার ফর্মগুলোর টোকেন হালনাগাদের জন্য
            'csrf' => csrf_token(),
            'message' => __t('স্বাগতম! আপনি লগইন করেছেন।'),
        ]);
    }
}
