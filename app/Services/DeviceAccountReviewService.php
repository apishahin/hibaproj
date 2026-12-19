<?php

namespace App\Services;

use App\Models\DeviceAccountLink;
use App\Models\DeviceDuplicateReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Privacy-preserving web/PWA duplicate-account signal.
 * A first-party browser token is hashed before storage; IP addresses are never used.
 * This is a review signal, not proof of physical-device identity.
 */
class DeviceAccountReviewService
{
    public function record(User $user, Request $request): void
    {
        $isNewAccount = $request->hasSession()
            ? (bool) $request->session()->pull('device_review.new_account', false)
            : false;

        if (! setting_bool('device_review.enabled', false)) {
            return;
        }

        $scope = (string) setting('device_review.scope', 'new_accounts');
        if ($scope === 'new_accounts') {
            if (! $isNewAccount) {
                return;
            }
        } elseif ($scope !== 'all_logins') {
            return;
        }

        $token = $request->attributes->get('device_review.token');
        if (! is_string($token) || strlen($token) < 40) {
            return;
        }

        $deviceHash = hash('sha256', $token);
        $userId = (int) $user->getKey();
        $now = now();

        DB::transaction(function () use ($deviceHash, $userId, $now): void {
            $links = DeviceAccountLink::query()
                ->where('device_hash', $deviceHash)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $current = $links->firstWhere('user_id', $userId);
            if ($current) {
                $current->forceFill(['last_seen_at' => $now])->save();
                return;
            }

            $firstOther = $links->first();
            DeviceAccountLink::query()->create([
                'device_hash' => $deviceHash,
                'user_id' => $userId,
                'source' => 'web_cookie',
                'first_seen_at' => $now,
                'last_seen_at' => $now,
            ]);

            if ($firstOther) {
                DeviceDuplicateReview::query()->firstOrCreate(
                    ['device_hash' => $deviceHash, 'duplicate_user_id' => $userId],
                    [
                        'existing_user_id' => $firstOther->user_id,
                        'source' => 'web_cookie',
                        'status' => 'pending',
                        'detected_at' => $now,
                    ]
                );
            }
        });
    }
}
