<?php

namespace App\Http\Middleware;

use App\Support\DemoAccounts;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Sign out seeded demo identities on production requests, including old sessions. */
class RejectProductionDemoAccounts
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && DemoAccounts::isBlockedUser($user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => __t('এই ডেমো অ্যাকাউন্টটি লাইভ সাইটে ব্যবহার করা যায় না।')], 403);
            }

            return redirect()->route('login')->with('error', __t('এই ডেমো অ্যাকাউন্টটি লাইভ সাইটে ব্যবহার করা যায় না।'));
        }

        return $next($request);
    }
}
