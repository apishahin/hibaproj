<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListingReview extends Model
{
    public const ACTIONS = [
        'approved' => 'অনুমোদিত',
        'rejected' => 'প্রত্যাখ্যাত',
        'changes_requested' => 'সংশোধন চাওয়া হয়েছে',
        'featured' => 'নির্বাচিত করা হয়েছে',
        'unfeatured' => 'নির্বাচিত তালিকা থেকে সরানো',
        'edited' => 'অ্যাডমিন সম্পাদনা করেছেন',
        'withdrawn' => 'প্রত্যাহৃত',
    ];

    protected $guarded = ['id'];

    protected $casts = ['changes' => 'array'];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function actionLabel(): string
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }
}
