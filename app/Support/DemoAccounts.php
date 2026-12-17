<?php

namespace App\Support;

use App\Models\User;

/** Prevent known local/demo identities from authenticating on a production site. */
final class DemoAccounts
{
    private const DEMO_PHONES = [
        '01700000001',
        '01700000002',
        '01700000003',
        '01700000004',
    ];

    public static function isBlockedIdentifier(string $identifier): bool
    {
        if (config('app.env') !== 'production') {
            return false;
        }

        $identifier = mb_strtolower(trim($identifier));
        if (str_ends_with($identifier, '@hiba.test')) {
            return true;
        }

        $digits = preg_replace('/\D+/', '', $identifier) ?? '';
        if (str_starts_with($digits, '88')) {
            $digits = substr($digits, 2);
        }

        return in_array($digits, self::DEMO_PHONES, true);
    }

    public static function isBlockedUser(User $user): bool
    {
        return self::isBlockedIdentifier((string) ($user->email ?: $user->phone));
    }
}
