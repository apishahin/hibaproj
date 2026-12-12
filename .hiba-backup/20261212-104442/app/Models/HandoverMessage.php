<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HandoverMessage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['read_at' => 'datetime'];

    public function handover(): BelongsTo
    {
        return $this->belongsTo(Handover::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
