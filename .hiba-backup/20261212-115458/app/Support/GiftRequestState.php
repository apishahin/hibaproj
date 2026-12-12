<?php

namespace App\Support;

use App\Models\Listing;
use App\Models\User;

/**
 * কার্ডে "অনুরোধ পাঠানো হয়েছে" অবস্থা দেখানোর জন্য — প্রতি রিকোয়েস্টে একবারই কুয়েরি হয়।
 */
class GiftRequestState
{
    /** @var array<string,string|null> "userId:listingId" => handover status */
    private static array $memo = [];

    public static function pending(Listing $listing, ?User $user): bool
    {
        if (! $user) {
            return false;
        }

        $key = $user->id . ':' . $listing->id;
        if (! array_key_exists($key, self::$memo)) {
            self::$memo[$key] = $listing->handovers()
                ->where('recipient_id', $user->id)
                ->whereNotIn('status', ['cancelled', 'no_show'])
                ->value('status');
        }

        return in_array(self::$memo[$key], ['pending_acceptance', 'scheduled', 'at_hub', 'completed'], true);
    }

    public static function flush(): void
    {
        self::$memo = [];
    }
}
