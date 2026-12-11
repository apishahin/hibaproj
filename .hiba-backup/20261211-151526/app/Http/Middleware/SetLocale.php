<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // অ্যাডমিন সেটিংস + সেশন + ব্রাউজার — সব এক জায়গায় মিলিয়ে ঠিক হয়
        $locale = \App\Support\Locale::resolve($request);
        app()->setLocale($locale);

        if ($tz = setting('lang.timezone')) {
            try { config(['app.timezone' => $tz]); date_default_timezone_set($tz); } catch (\Throwable $e) { /* অচল টাইমজোন উপেক্ষা */ }
        }

        $response = $next($request);

        // ভিজিটরের ভাষা মনে রাখা (পাবলিক পেজে)
        if (! $request->user() && $request->isMethod('GET') && $request->session()->get('locale') !== $locale) {
            $request->session()->put('locale', $locale);
        }

        return $response;
    }
}
