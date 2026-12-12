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

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function accessibilityTags(): array
    {
        return array_values(array_filter([
            $this->is_step_free ? 'সিঁড়িবিহীন' : null,
            $this->has_wheelchair_access ? 'হুইলচেয়ার' : null,
            $this->has_canopy ? 'ছাউনি' : null,
            $this->has_cctv_coverage ? 'সিসিটিভি' : null,
        ]));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
