<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SafeHub extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'geofence_radius_meters' => 'float',
        'has_canopy' => 'boolean',
        'is_step_free' => 'boolean',
        'has_wheelchair_access' => 'boolean',
        'has_cctv_coverage' => 'boolean',
        'is_active' => 'boolean',
        'safety_audit_score' => 'float',
        'daylight_rating_pct' => 'integer',
        'open_days' => 'array',
        'amenities' => 'array',
    ];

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

    public function mediator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_mediator_id');
    }

    public function handovers(): HasMany
    {
        return $this->hasMany(Handover::class);
    }

    /** v21 — ছবি/সুবিধা সংরক্ষণে অপ্রয়োজনীয় কলাম এড়াতে fillable-তালিকা */
    public function getFillable(): array
    {
        return array_merge(parent::getFillable(), [
            'division_id', 'district_id', 'upazila_id', 'name_bn', 'name_en', 'slug',
            'address_bn', 'address_landmark_bn', 'cover_path', 'summary_bn', 'open_days',
            'amenities', 'contact_note', 'phone', 'operating_hours', 'opens_at', 'closes_at',
            'latitude', 'longitude', 'geofence_radius_meters', 'max_daily_capacity',
            'authorized_tables', 'assigned_mediator_id', 'has_canopy', 'is_step_free',
            'has_wheelchair_access', 'has_cctv_coverage', 'is_active', 'safety_audit_score',
            'daylight_rating_pct',
        ]);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function accessibilityTags(): array
    {
        return array_values(array_filter([
            $this->is_step_free ? __t('সিঁড়িবিহীন') : null,
            $this->has_wheelchair_access ? __t('হুইলচেয়ার') : null,
            $this->has_canopy ? __t('ছাউনি') : null,
            $this->has_cctv_coverage ? __t('সিসিটিভি') : null,
        ]));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /* ---------- v21: প্রোফাইল সমৃদ্ধ করার সহায়ক ---------- */

    /** কোন কোন দিন খোলা (খালি = প্রতিদিন) */
    public function openDayLabels(): array
    {
        $map = [
            'sat' => __t('শনি'), 'sun' => __t('রবি'), 'mon' => __t('সোম'), 'tue' => __t('মঙ্গল'),
            'wed' => __t('বুধ'), 'thu' => __t('বৃহস্পতি'), 'fri' => __t('শুক্র'),
        ];

        $days = $this->open_days ?: array_keys($map);

        return array_values(array_filter(array_map(fn ($d) => $map[$d] ?? null, $days)));
    }

    /** ভেতরে কী কী সুবিধা — কোড থেকে বাংলা লেবেল */
    public const AMENITIES = [
        'waiting' => 'বসার ও অপেক্ষার ব্যবস্থা',
        'water' => 'পানির ব্যবস্থা',
        'toilet' => 'টয়লেট',
        'security_guard' => 'নিরাপত্তা প্রহরী',
        'cctv' => 'সিসিটিভি ক্যামেরা',
        'parking' => 'দুই চাকার পার্কিং',
        'wheelchair' => 'হুইলচেয়ার প্রবেশ',
        'charging' => 'মোবাইল চার্জিং',
        'first_aid' => 'প্রাথমিক চিকিৎসা',
        'prayer' => 'নামাজের জায়গা',
    ];

    public function amenityLabels(): array
    {
        return array_values(array_filter(array_map(
            fn ($a) => self::AMENITIES[$a] ?? null,
            $this->amenities ?: []
        )));
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->cover_path)
            : null;
    }

    public function mapUrl(): string
    {
        return route('map', array_filter([
            'lat' => $this->latitude,
            'lng' => $this->longitude,
        ]));
    }
}
