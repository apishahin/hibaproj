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
        'preferred_intent', 'onboarding_completed', 'onboarding_completed_at',
        'show_phone', 'status', 'suspend_reason', 'is_flagged',
        'bio', 'lat', 'lng',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'nid_verified_at' => 'datetime',
            'hub_verified_at' => 'datetime',
            'onboarding_completed_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
            'onboarding_completed' => 'boolean',
            'show_phone' => 'boolean',
            'is_flagged' => 'boolean',
            'password_set' => 'boolean',
            'lat' => 'float',
            'lng' => 'float',
            'karma_points' => 'integer',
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
            'trusted' => 'বিশ্বস্ত',
            'verified' => 'যাচাইকৃত',
            default => 'নতুন সদস্য',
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

        return $n >= 10 ? 'স্বর্ণ দাতা' : ($n >= 5 ? 'রুপা দাতা' : ($n >= 3 ? 'নিয়মিত দাতা' : null));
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
    public function avatarUrl(): string
    {
        if ($this->avatar_path) {
            return url('storage/' . $this->avatar_path);
        }

        $initials = $this->initials() ?: 'হি';
        $bg = setting('theme.primary', '#005846');
        $fg = setting('theme.on_primary', '#ffffff');
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96">'
            . '<rect width="96" height="96" rx="48" fill="' . e($bg) . '"/>'
            . '<text x="48" y="62" text-anchor="middle" font-family="Noto Sans Bengali, Hind Siliguri, sans-serif" '
            . 'font-size="36" font-weight="600" fill="' . e($fg) . '">' . e(mb_substr($initials, 0, 2)) . '</text></svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
