<?php

namespace App\Support;

/** Demo OTP is a development convenience and must never be enabled in production. */
final class DemoOtp
{
    public static function enabled(): bool
    {
        return config('app.env') !== 'production' && setting_bool('otp.demo_mode', true);
    }
}
