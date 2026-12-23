<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ListingThank;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'locale', 'avatar_path',
        'division_id', 'district_id', 'upazila_id', 'union_id',
        'karma_points', 'trust_tier', 'is_verified', 'nid_verified_at', 'hub_verified_at',
        'preferred_intent', 'onboarding_completed', 'onboarding_completed_at', 'onboarding_data',
        'show_phone', 'status', 'suspend_reason', 'is_flagged',
        'bio', 'lat', 'lng',
    ];

    // Custom onboarding answers are private profile data, never included in public/API serialization.
    protected $hidden = ['password', 'remember_token', 'onboarding_data'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'nid_verified_at' => 'datetime',
            'hub_verified_at' => 'datetime',
            'onboarding_completed_at' => 'datetime',
            'onboarding_data' => 'array',
            'password' => 'hashed',
            'is_verified' => 'boolean',
            'onboarding_completed' => 'boolean',
            'show_phone' => 'boolean',
            'is_flagged' => 'boolean',
            'password_set' => 'boolean',
            'lat' => 'float',
            'lng' => 'float',
            'karma_points' => 'integer',
            'account_deleted_at' => 'datetime',
        ];
    }

    /* ---------- সম্পর্ক ---------- */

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

    public function union(): BelongsTo
    {
        return $this->belongsTo(Union::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class, 'donor_id');
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class, 'requester_id');
    }

    public function handoversAsDonor(): HasMany
    {
        return $this->hasMany(Handover::class, 'donor_id');
    }

    public function handoversAsRecipient(): HasMany
    {
        return $this->hasMany(Handover::class, 'recipient_id');
    }

    public function mediatedHandovers(): HasMany
    {
        return $this->hasMany(Handover::class, 'mediator_id');
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class, 'author_id');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function savedListings()
    {
        return $this->belongsToMany(Listing::class, 'saved_listings')->withTimestamps();
    }

    /* ---------- সাহায্যকারী ---------- */

    public function initials(): string
    {
        return Str::of($this->name)->explode(' ')->take(2)
            ->map(fn ($p) => Str::substr($p, 0, 1))->implode('');
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['super-admin', 'moderator']);
    }

    public function isMediator(): bool
    {
        return $this->hasRole('mediator');
    }

    public function trustLabel(): string
    {
        return match ($this->trust_tier) {
            'trusted' => __t('বিশ্বস্ত'),
            'verified' => __t('যাচাইকৃত'),
            default => __t('নতুন সদস্য'),
        };
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /** এই সদস্য কতটি উপহার সফলভাবে দিয়েছেন (সম্পন্ন হস্তান্তর) */
    public function giftsGivenCount(): int
    {
        // মোট দান = এখনো তালিকায় আছে + সম্পন্ন — সব মিলিয়ে (বাতিল বাদে)
        return (int) $this->listings()
            ->whereNotIn('status', ['cancelled', 'rejected', 'draft'])
            ->count();
    }

    /** কতটি উপহার এখনো তালিকায় আছে */
    public function activeGiftsCount(): int
    {
        return (int) $this->listings()->where('status', 'approved')->count();
    }

    /** "Top Giver" ব্যাজ — টেকসই দানের জন্য */
    public function isTopGiver(): bool
    {
        return $this->giftsGivenCount() >= 3;
    }

    public function donorBadge(): ?string
    {
        $n = $this->giftsGivenCount();

        return $n >= 10 ? __t('স্বর্ণ দাতা') : ($n >= 5 ? __t('রুপা দাতা') : ($n >= 3 ? __t('নিয়মিত দাতা') : null));
    }

    /**
     * v17 — OTP/Google দিয়ে তৈরি অ্যাকাউন্টে পাসওয়ার্ড সেট করা নেই।
     * এমন সদস্য প্রোফাইল থেকে "বর্তমান পাসওয়ার্ড" ছাড়াই পাসওয়ার্ড বসাতে পারবে।
     */
    public function needsPassword(): bool
    {
        // DB-তে কলাম না থাকলে (পুরোনো ইনস্টল) পাসওয়ার্ড আছে ধরেই নিই
        if (! array_key_exists('password_set', $this->getAttributes())) {
            return false;
        }

        return ! (bool) $this->password_set;
    }

    /** v16 — এই দাতার সব উপহারে পাওয়া মোট দোয়া */
    public function thanksReceivedCount(): int
    {
        return (int) ListingThank::whereIn('listing_id', $this->listings()->select('id'))->count();
    }

    /** v16 — সম্পন্ন (হস্তান্তর হওয়া) দানের সংখ্যা */
    public function giftsCompletedCount(): int
    {
        return (int) $this->listings()->where('status', 'handed_over')->count();
    }

    /** v16 — পাবলিক প্রোফাইলের ঠিকানা (নামের slug) */
    public function publicSlug(): string
    {
        return Str::slug($this->name ?: 'donor') . '-' . $this->id;
    }

    /**
     * অ্যাভাটার — अपলোড থাকলে সেটি, নাহলে নিজেরাই আঁকা SVG data-URI।
     * (v16) বাইরের সার্ভিস (ui-avatars) বাদ — অফলাইনেও কাজ করে, বাংলা আদ্যক্ষর ঠিক দেখায়।
     */
    /**
     * v22 — ব্যবহারকারীর ছবি থাকলে তার ঠিকানা, নাহলে null।
     * আগে নামের আদ্যক্ষর দিয়ে SVG বানানো হতো; এখন ছবি না থাকলে
     * ভিউ-এ সাধারণ “ব্যক্তি” আইকন দেখানো হয় (ব্যবহারকারীর নির্দেশ)।
     */
    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? url('storage/'.$this->avatar_path) : null;
    }
}
