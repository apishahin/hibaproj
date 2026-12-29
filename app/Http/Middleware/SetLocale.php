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

        $timezone = (string) setting('lang.timezone', 'Asia/Dhaka');
        $validTimezones = \DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC);
        if (! in_array($timezone, $validTimezones, true)) {
            $timezone = 'Asia/Dhaka';
        }
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);

        $response = $next($request);

        // ভিজিটরের ভাষা মনে রাখা (পাবলিক পেজে)
        if (! $request->user() && $request->isMethod('GET') && $request->session()->get('locale') !== $locale) {
            $request->session()->put('locale', $locale);
        }

        return $response;
    }
}
