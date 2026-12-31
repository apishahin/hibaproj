<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/** Records anonymous aggregate visit data without storing IP addresses or page URLs. */
class RecordSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $path = '/'.ltrim($request->path(), '/');
        $excluded = $request->is('admin', 'admin/*', 'up', 'manifest.webmanifest', 'sw.js', 'storage/*', 'build/*', 'assets/*');
        $isHtml = str_contains((string) $response->headers->get('Content-Type'), 'text/html');

        if ($request->isMethod('GET') && ! $excluded && $isHtml && $response->getStatusCode() < 400) {
            $visitorId = $request->cookie('fbd_visitor_id');
            $newCookie = ! is_string($visitorId) || ! Str::isUuid($visitorId);
            if ($newCookie) {
                $visitorId = (string) Str::uuid();
            }

            DB::table('site_visits')->insert([
                'visited_on' => now()->toDateString(),
                'visitor_hash' => hash_hmac('sha256', $visitorId, (string) config('app.key')),
                'created_at' => now(),
            ]);

            if ($newCookie) {
                $response->headers->setCookie(cookie('fbd_visitor_id', $visitorId, 60 * 24 * 365, '/', null, $request->isSecure(), true, false, 'lax'));
            }
        }

        return $response;
    }
}
