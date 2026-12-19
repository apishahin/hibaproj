<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceDuplicateReview extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'detected_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function existingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'existing_user_id');
    }

    public function duplicateUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'duplicate_user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
