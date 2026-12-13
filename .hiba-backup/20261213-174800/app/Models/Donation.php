<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
        'published_to_public_ledger' => 'boolean',
        'payload' => 'array',
        'verified_at' => 'datetime',
        'refunded_at' => 'datetime',
        'refund_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    /* ---------- v23: রিফান্ড ---------- */

    public function refunds(): HasMany
    {
        return $this->hasMany(DonationRefund::class);
    }

    /** এখনো কত টাকা ফেরত দেওয়া যাবে */
    public function refundableAmount(): float
    {
        $already = (float) $this->refunds()->where('status', 'completed')->sum('amount');

        return max(0, round((float) $this->amount - $already, 2));
    }

    public function isRefundable(): bool
    {
        return $this->status === 'completed' && $this->refundableAmount() > 0;
    }

    /** ফেরত দেওয়ার সময়সীমা (দিন) — অ্যাডমিন সেটিংসে ০ হলে সীমা নেই */
    public function withinRefundWindow(): bool
    {
        $days = (int) (\App\Support\Settings::get('payment.refund_window_days') ?? 30);
        if ($days <= 0) {
            return true;
        }

        return $this->created_at === null || $this->created_at->gt(now()->subDays($days));
    }

    /** গেটওয়ের নাম বাংলায় */
    public function gatewayLabel(): string
    {
        return match ($this->gateway) {
            'bkash' => __t('বিকাশ'),
            'sslcommerz' => 'SSLCommerz',
            'uddoktapay' => 'UddoktaPay',
            'manual' => __t('ম্যানুয়াল (বিকাশ)'),
            default => ucfirst((string) $this->gateway),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => __t('অপেক্ষমাণ'),
            'completed' => __t('যাচাইকৃত'),
            'failed' => __t('ব্যর্থ'),
            'refunded' => __t('ফেরত দেওয়া হয়েছে'),
            default => (string) $this->status,
        };
    }

    public function maskedTransaction(): string
    {
        return 'TX-****'.substr($this->transaction_id, -4);
    }
}
