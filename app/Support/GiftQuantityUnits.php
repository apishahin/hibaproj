<?php

namespace App\Support;

/** Configurable labels for gift quantity units. Listing rows keep a label snapshot. */
class GiftQuantityUnits
{
    public const DEFAULTS = ['টি', 'জোড়া', 'সেট', 'বাক্স', 'কেজি', 'গ্রাম', 'লিটার', 'মিটার'];

    public static function all(): array
    {
        $saved = Settings::get('listings.quantity_units', []);
        if (! is_array($saved)) {
            return self::DEFAULTS;
        }

        $units = array_values(array_unique(array_filter(array_map(
            static fn ($unit) => is_scalar($unit) ? trim((string) $unit) : '',
            $saved,
        ), static fn ($unit) => $unit !== '')));

        return $units ?: self::DEFAULTS;
    }
}
