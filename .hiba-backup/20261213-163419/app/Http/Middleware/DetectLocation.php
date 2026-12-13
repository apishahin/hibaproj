<?php

namespace App\Http\Middleware;

use App\Services\Geo\GeoLocator;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * প্রতিটি ওয়েব রিকোয়েস্টে "আমি কোথায় আছি" ঠিক করে দেয়:
 *   সেশন/কুকি → IP → ডিফল্ট। এতে করে এক্সপ্লোর ফিল্টার, হোমপেজ ও
 *   নিকটবর্তী হাব — সব জায়গায় নিজে থেকে এলাকা ধরা থাকে।
 */
class DetectLocation
{
    public function __construct(private GeoLocator $geo) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->geo->enabled() && ! $request->session()->has('geo')) {
            if ($ipLoc = $this->geo->byIp($request->ip())) {
                $this->geo->remember($request, $ipLoc);
            } else {
                $this->geo->current($request); // ডিফল্ট বসিয়ে সেশনে রাখে
            }
        }

        return $next($request);
    }
}
