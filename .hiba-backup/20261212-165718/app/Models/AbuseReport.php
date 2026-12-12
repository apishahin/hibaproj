<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AbuseReport extends Model
{
    use HasFactory;

    public const REASONS = [
        'misinformation' => 'ভুল তথ্য',
        'disrespect' => 'অসম্মানজনক আচরণ',
        'safety_risk' => 'নিরাপত্তা ঝুঁকি',
        'fraud' => 'প্রতারণা',
        'other' => 'অন্যান্য',
    ];

    public const STATUSES = [
        'open' => 'নতুন',
        'investigating' => 'তদন্তাধীন',
        'resolved' => 'নিষ্পত্তি',
        'dismissed' => 'খারিজ',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'evidence_paths' => 'array',
        'is_anonymous' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function reasonLabel(): string
    {
        return __t(self::REASONS[$this->reason] ?? $this->reason);
    }

    public function statusLabel(): string
    {
        return __t(self::STATUSES[$this->status] ?? $this->status);
    }
}
