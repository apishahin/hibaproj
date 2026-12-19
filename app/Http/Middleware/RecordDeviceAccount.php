<?php

namespace App\Http\Middleware;

use App\Services\DeviceAccountReviewService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RecordDeviceAccount
{
    private const COOKIE = 'hiba_device_id';

    public function __construct(private readonly DeviceAccountReviewService $reviews) {}

    public function handle(Request $request, Closure $next): Response
    {
        $monitoringEnabled = setting_bool('device_review.enabled', false);
        $token = $monitoringEnabled ? $request->cookie(self::COOKIE) : null;
        $newToken = $monitoringEnabled && (! is_string($token) || ! preg_match('/^[A-Za-z0-9]{64}$/', $token));

        if ($monitoringEnabled) {
            if ($newToken) {
                $token = Str::random(64);
            }
            $request->attributes->set('device_review.token', $token);
        }

        $response = $next($request);

        // Auth::login() may happen inside the controller; inspect the resolved user afterwards.
        if ($request->user()) {
            // Consume any one-time new-account marker even if monitoring is currently disabled.
            $this->reviews->record($request->user(), $request);
        }

        if ($newToken) {
            $response->headers->setCookie(cookie()->make(
                self::COOKIE,
                $token,
                60 * 24 * 365 * 2,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax'
            ));
        }

        return $response;
    }
}
