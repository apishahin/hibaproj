<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wish extends Model
{
    use HasFactory;

    public const URGENCIES = [
        'normal' => 'স্বাভাবিক',
        'urgent' => 'জরুরি',
        'medical' => 'চিকিৎসা সংক্রান্ত',
    ];

    public const STATUSES = [
        'pending' => 'পর্যালোচনার অপেক্ষায়',
        'open' => 'খোলা',
        'matched' => 'মিলে গেছে',
        'fulfilled' => 'পূরণ হয়েছে',
        'closed' => 'বন্ধ',
        'rejected' => 'প্রত্যাখ্যাত',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'photos' => 'array',
    ];

    /** v18 — চাওয়ার ছবি (নিরাপত্তার জন্য শুধুOwner/মডারেটর দেখেন) */
    public function photoUrl(int $index = 0): ?string
    {
        $path = $this->thumb_path ?: ($this->photos[$index] ?? null);

        return $path ? url('storage/' . $path) : null;
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function handovers(): HasMany
    {
        return $this->hasMany(Handover::class);
    }

    public function urgencyLabel(): string
    {
        return __t(self::URGENCIES[$this->urgency] ?? $this->urgency);
    }

    public function displayName(): string
    {
        return $this->is_anonymous ? __t('একজন শুভানুধ্যায়ী') : ($this->requester->name ?? __t('একজন শুভানুধ্যায়ী'));
    }
}
