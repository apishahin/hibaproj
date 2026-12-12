<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Listing extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'pending' => 'পর্যালোচনার অপেক্ষায়',
        'approved' => 'অনুমোদিত',
        'reserved' => 'সংরক্ষিত',
        'handed_over' => 'হস্তান্তর সম্পন্ন',
        'changes_requested' => 'সংশোধন প্রয়োজন',
        'rejected' => 'প্রত্যাখ্যাত',
        'withdrawn' => 'প্রত্যাহৃত',
    ];

    public const CONDITIONS = [
        'new' => 'একদম নতুন',
        'like_new' => 'প্রায় নতুন',
        'good' => 'ভালো অবস্থা',
        'functional' => 'চলাচলযোগ্য',
    ];

    public const HANDOVER_MODES = [
        'safe_hub' => 'নিরাপদ হাব',
        'public_landmark' => 'পাবলিক ল্যান্ডমার্ক',
        'courier' => 'কুরিয়ার',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'photos' => 'array',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $listing) {
            if (blank($listing->slug)) {
                $listing->slug = static::uniqueSlug($listing->title);
            }
        });
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'gift';
        $slug = $base;
        $i = 1;
        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(Upazila::class);
    }

    /** কার্ডে দেখানোর ছবি — থাম্বনেইল থাকলে সেটি, নাহলে মূল ছবি */
    public function thumbUrl(): ?string
    {
        $path = $this->thumb_path ?: ($this->photos[0] ?? null);

        return $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ListingReview::class)->latest();
    }

    /** পুরোনো কোডে '$listing->hub' নামে ব্যবহার হয়েছে — সমার্থক */
    public function hub(): BelongsTo
    {
        return $this->preferredHub();
    }

    public function preferredHub(): BelongsTo
    {
        return $this->belongsTo(SafeHub::class, 'preferred_hub_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function handovers(): HasMany
    {
        return $this->hasMany(Handover::class);
    }

    public function activeHandover(): ?Handover
    {
        return $this->handovers()
            ->whereNotIn('status', ['completed', 'cancelled', 'no_show'])
            ->latest()
            ->first();
    }

    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('status', 'approved');
    }

    public function scopeInDistrict(Builder $q, ?int $districtId): Builder
    {
        return $districtId ? $q->where('district_id', $districtId) : $q;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function conditionLabel(): string
    {
        return self::CONDITIONS[$this->condition] ?? $this->condition;
    }

    public function isReserved(): bool
    {
        return $this->status === 'reserved';
    }

    public function coverUrl(): ?string
    {
        $first = $this->photos[0] ?? null;

        return $first ? asset('storage/'.$first) : null;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** এই উপহারে যতবার "দোয়া" পড়েছে */
    public function thanks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ListingThank::class);
    }

    public function thankedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->thanks()->where('user_id', $user->id)->exists();
    }
}
