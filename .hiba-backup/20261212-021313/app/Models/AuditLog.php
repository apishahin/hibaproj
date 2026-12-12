<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /** হ্যাশ-চেইন: প্রতিটি লগ আগের লগের হ্যাশ ধারণ করে */
    public static function record(string $action, ?int $actorId = null, ?string $targetType = null, ?int $targetId = null, array $meta = []): self
    {
        $prev = static::latest('id')->value('hash');
        $payload = json_encode([$action, $actorId, $targetType, $targetId, $meta, now()->toIso8601String()]);

        return static::create([
            'actor_id' => $actorId,
            'actor_role' => $actorId ? optional(User::find($actorId))->getRoleNames()->first() : null,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'ip_address' => request()->ip(),
            'metadata' => $meta,
            'prev_hash' => $prev,
            'hash' => Hash::make($payload),
            'created_at' => now(),
        ]);
    }
}
