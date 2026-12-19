<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Story extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['is_anonymous' => 'boolean'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function lovers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'story_likes')->withTimestamps();
    }

    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }

    public function displayAuthor(): string
    {
        return $this->is_anonymous ? __t('একজন শুভানুধ্যায়ী') : ($this->author->name ?? '—');
    }
}
