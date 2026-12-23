<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Union;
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

    /** v16 — দাতা একাধিক ধরন টিক করতে পারে (ভাষা/আইকনসহ) */
    public const HANDOVER_OPTIONS = [
        'safe_hub' => ['label' => 'নিরাপদ হাব', 'en' => 'Safe hub', 'hint' => 'মধ্যস্থতাকারীর উপস্থিতি ও PIN যাচাই — সবচেয়ে নিরাপদ।', 'icon' => 'verified_user'],
        'public_landmark' => ['label' => 'পাবলিক ল্যান্ডমার্ক', 'en' => 'Public landmark', 'hint' => 'জনবহুল পরিচিত স্থানে সরাসরি হস্তান্তর।', 'icon' => 'tour'],
        'courier' => ['label' => 'কুরিয়ার / ডেলিভারি', 'en' => 'Courier', 'hint' => 'কুরিয়ারে পাঠানো — খরচ কে দেবে তা আগে ঠিক করুন।', 'icon' => 'local_shipping'],
        'self_drop' => ['label' => 'নিজে পৌঁছে দেব', 'en' => 'I will deliver', 'hint' => 'দাতা নিজেই গ্রহীতার কাছে পৌঁছে দেবেন।', 'icon' => 'directions_bike'],
        'pickup' => ['label' => 'গ্রহীতা এসে নেবে', 'en' => 'Receiver pickup', 'hint' => 'গ্রহীতা নিজে এসে নিয়ে যাবেন।', 'icon' => 'shopping_bag'],
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'photos' => 'array',
        'custom_fields' => 'array',
        'handover_modes' => 'array',
        'person_to_person' => 'boolean',
        'accepts_pickup' => 'boolean',
        'lat' => 'float',
        'lng' => 'float',
        'thanks_count' => 'integer',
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

    /** v16 — ইউনিয়ন/এলাকা (ক্যাসকেডের শেষ ধাপ) */
    public function union(): BelongsTo
    {
        return $this->belongsTo(Union::class);
    }

    /** কার্ডে দেখানোর ছবি — থাম্বনেইল থাকলে সেটি, নাহলে মূল ছবি */
    public function thumbUrl(): ?string
    {
        $path = $this->thumb_path ?: ($this->photos[0] ?? null);

        return $path ? \App\Support\Media::url($path) : null;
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
        return __t(self::STATUSES[$this->status] ?? $this->status);
    }

    public function conditionLabel(): string
    {
        return __t(self::CONDITIONS[$this->condition] ?? $this->condition);
    }

    /** হস্তান্তরের উপায় — ভাষা অনুযায়ী */
    public function handoverLabel(): string
    {
        return __t(self::HANDOVER_MODES[$this->handover_mode] ?? (string) $this->handover_mode);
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

    /**
     * v17 — অ্যাডমিন কোন কোন অপশন চালু রেখেছেন (ডিফল্ট সব চালু)।
     * সেটিংস: intent.safe_hub, intent.courier, intent.pickup ... = 0/1
     */
    public static function enabledHandoverOptions(): array
    {
        $order = array_filter(array_map('trim', explode(',', (string) setting('intent.order', ''))));
        $keys = $order ?: array_keys(self::HANDOVER_OPTIONS);

        $out = [];
        foreach ($keys as $key) {
            if (! isset(self::HANDOVER_OPTIONS[$key])) {
                continue;
            }
            if (setting_bool('intent.' . $key, true)) {
                $out[$key] = self::HANDOVER_OPTIONS[$key];
            }
        }

        // ক্রম-তালিকায় বাদ পড়ে যাওয়া চালু অপশনগুলোও শেষে যোগ করি
        foreach (self::HANDOVER_OPTIONS as $key => $opt) {
            if (! isset($out[$key]) && setting_bool('intent.' . $key, true)) {
                $out[$key] = $opt;
            }
        }

        return $out ?: ['safe_hub' => self::HANDOVER_OPTIONS['safe_hub']];
    }

    /** v18 — অ্যাডমিন যেগুলো আগেই টিক দিয়ে রেখেছেন (নতুন তালিকায় ডিফল্ট) */
    public static function defaultHandoverModes(): array
    {
        $enabled = self::enabledHandoverOptions();
        $picked = array_filter(array_map('trim', explode(',', (string) setting('intent.defaults', 'safe_hub'))));
        $picked = array_values(array_intersect($picked, array_keys($enabled)));

        return $picked ?: [array_key_first($enabled)];
    }

    /** v16 — টিক করা হস্তান্তর ধরনগুলো (পুরোনো একক handover_mode সহ) */
    public function handoverModes(): array
    {
        $modes = is_array($this->handover_modes) ? $this->handover_modes : [];

        if ($modes === [] && $this->handover_mode) {
            $modes = [$this->handover_mode];
        }

        return array_values(array_intersect(array_keys(self::HANDOVER_OPTIONS), $modes)) ?: ['safe_hub'];
    }

    /** v16 — ব্যক্তি-থেকে-ব্যক্তি (দাতা ↔ গ্রহীতা সরাসরি) সম্ভব কি না */
    public function supportsPersonToPerson(): bool
    {
        return (bool) $this->person_to_person
            || in_array('self_drop', $this->handoverModes(), true)
            || in_array('pickup', $this->handoverModes(), true);
    }

    /** v16 — দূরত্ব (কিমি), lat/lng দুটোই থাকলে; নাহলে null */
    public static function distanceKm(?float $lat1, ?float $lng1, ?float $lat2, ?float $lng2): ?float
    {
        if ($lat1 === null || $lng1 === null || $lat2 === null || $lng2 === null) {
            return null;
        }

        $r = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return round($r * 2 * atan2(sqrt($a), sqrt(1 - $a)), 1);
    }

    /** v16 — ব্যবহারকারীর অবস্থান থেকে এই উপহারের দূরত্ব */
    public function distanceFrom(?float $lat, ?float $lng): ?float
    {
        return self::distanceKm($lat, $lng, $this->lat, $this->lng);
    }
}
