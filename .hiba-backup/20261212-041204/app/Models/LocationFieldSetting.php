<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationFieldSetting extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'is_visible' => 'boolean',
    ];

    public static function mandatoryLevels(): array
    {
        return static::where('is_mandatory', true)->pluck('level')->all();
    }
}
