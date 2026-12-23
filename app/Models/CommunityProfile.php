<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunityProfile extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_published' => 'boolean',
        'publication_consent' => 'boolean',
    ];

    public function photoUrl(): ?string
    {
        return $this->photo_path ? url('storage/' . ltrim($this->photo_path, '/')) : null;
    }
}
