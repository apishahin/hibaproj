<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HandoverMessage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['read_at' => 'datetime'];

    public function handover(): BelongsTo
    {
        return $this->belongsTo(Handover::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /* ---------- v21: সংযুক্তি ---------- */

    public function hasAttachment(): bool
    {
        return filled($this->attachment_path);
    }

    public function attachmentUrl(): ?string
    {
        return $this->attachment_path
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->attachment_path)
            : null;
    }

    public function attachmentThumbUrl(): ?string
    {
        foreach ([$this->attachment_thumb, $this->attachment_path] as $path) {
            if (filled($path)) {
                return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
            }
        }

        return null;
    }

    public function attachmentKb(): ?int
    {
        return $this->attachment_size ? (int) round($this->attachment_size / 1024) : null;
    }
}
