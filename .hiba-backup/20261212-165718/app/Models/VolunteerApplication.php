<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerApplication extends Model
{
    use HasFactory;

    public const ROLE_TYPES = [
        'volunteer' => 'স্বেচ্ছাসেবক',
        'mediator' => 'মধ্যস্থতাকারী',
    ];

    public const STATUSES = [
        'pending' => 'পর্যালোচনার অপেক্ষায়',
        'approved' => 'অনুমোদিত',
        'rejected' => 'প্রত্যাখ্যাত',
    ];

    public static array $availabilityOptions = [
        'sat' => 'শনিবার', 'sun' => 'রবিবার', 'mon' => 'সোমবার', 'tue' => 'মঙ্গলবার',
        'wed' => 'বুধবার', 'thu' => 'বৃহস্পতিবার', 'fri' => 'শুক্রবার',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'availability_days' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function roleLabel(): string
    {
        return __t(self::ROLE_TYPES[$this->role_type] ?? $this->role_type);
    }

    /**
     * ভূমিকা অনুমোদন — কেবল ভূমিকা প্রদান করে।
     * আবেদনকারীর জিও-তথ্য কখনোই পরিবর্তন করা হয় না (আগের বাগের প্রতিকার)।
     */
    public function approve(User $reviewer): void
    {
        $this->update([
            'status' => 'approved',
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        if ($this->user) {
            $this->user->assignRole($this->role_type === 'mediator' ? 'mediator' : 'member');
            if ($this->role_type === 'mediator') {
                $this->user->update(['trust_tier' => 'verified']);
            }
        }
    }

    public function reject(User $reviewer, ?string $note = null): void
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'review_note' => $note,
        ]);
    }
}
