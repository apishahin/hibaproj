<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['payload' => 'array'];

    /**
     * একই ইভেন্ট দুইবার এলে (গেটওয়ে রিট্রাই) দ্বিতীয়বার প্রসেস হবে না।
     * পে-লোডের SHA-256 হ্যাশ ইউনিক কলামে রাখা হয়।
     */
    public static function record(string $gateway, array $payload, ?string $eventId = null): self
    {
        return static::firstOrCreate(
            ['payload_hash' => hash('sha256', json_encode($payload))],
            ['gateway' => $gateway, 'event_id' => $eventId, 'payload' => $payload]
        );
    }
}
