<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * v23 — অনুদান ফেরতের একটি সারি। একই অনুদানে একাধিক আংশিক রিফান্ডও হতে পারে।
 * status: pending (অনুমোদনের অপেক্ষায়) → completed | failed
 */
class DonationRefund extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'payload' => 'array',
    ];

    public const METHODS = [
        'gateway' => 'গেটওয়ে API দিয়ে',
        'manual' => 'ম্যানুয়াল (বিকাশ/ব্যাংকে সরাসরি পাঠানো)',
    ];

    public const STATUSES = [
        'pending' => 'অনুমোদনের অপেক্ষায়',
        'completed' => 'সম্পন্ন',
        'failed' => 'ব্যর্থ',
    ];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function statusLabel(): string
    {
        return __t(self::STATUSES[$this->status] ?? $this->status);
    }
}
