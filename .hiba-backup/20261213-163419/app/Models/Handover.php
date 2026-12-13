<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Handover extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending_acceptance' => 'গ্রহীতার সম্মতির অপেক্ষায়',
        'scheduled' => 'সময় নির্ধারিত',
        'at_hub' => 'হাবে উপস্থিত',
        'completed' => 'সম্পন্ন',
        'cancelled' => 'বাতিল',
        'no_show' => 'অনুপস্থিত',
    ];

    /** PIN হ্যাশ কখনোই serialize হবে না */
    protected $guarded = ['id', 'pin_hash', 'pin_plain'];

    protected $hidden = ['pin_hash', 'pin_plain'];

    /**
     * গ্রহীতার নিজের PIN (ডেমো/পরীক্ষার জন্য)।
     * পূর্ণ নম্বরটি PIN নয় — প্রথম ৩ সংখ্যা ফোনে, শেষ ৩ সংখ্যা সেফ হাবে যাচাই হয়।
     * ডাটাবেসে এনক্রিপ্টেড অবস্থায় থাকে, শুধু গ্রহীতা ও মধ্যস্থতাকারী দেখতে পান।
     */
    protected $pinPlain = null;

    protected $casts = [
        'scheduled_at' => 'datetime',
        'verified_at' => 'datetime',
        'completed_at' => 'datetime',
        'pin_expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $h) {
            if (blank($h->reference_code)) {
                $h->reference_code = static::generateReference();
            }
            if (blank($h->pin_hash)) {
                [$pin, $display] = static::makePin();
                $h->pin_hash = Hash::make($pin);
                $h->pin_plain = $display;
                $h->pin_expires_at = now()->addDays(7);
            }
        });
    }

    public static function generateReference(): string
    {
        do {
            $code = 'HB-'.strtoupper(Str::random(6));
        } while (static::where('reference_code', $code)->exists());

        return $code;
    }

    public static function randomPin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /** পিন সেট করে এবং প্লেইন পিন ফেরত দেয় (কেবল দাতা/মধ্যস্থতাকারীকে দেখানো যাবে) */
    public function setPin(string $pin, ?string $plain = null): string
    {
        $this->pin_hash = Hash::make($pin);
        $this->pin_expires_at = now()->addDays(7);

        if ($plain !== null) {
            $this->pin_plain = $plain;
        }

        return $pin;
    }

    /** গ্রহীতাকে দেখানোর জন্য PIN (শুধু গ্রহীতা/মধ্যস্থতাকারীর জন্য কন্ট্রোলারে গেট করা) */
    public function getPinPlainAttribute(): ?string
    {
        $raw = $this->getRawOriginal('pin_plain');

        return $raw ? (string) decrypt($raw) : null;
    }

    public function setPinPlainAttribute(?string $value): void
    {
        $this->attributes['pin_plain'] = $value ? encrypt($value) : null;
    }

    public static function makePin(): array
    {
        $first = random_int(100, 999);
        $second = random_int(100, 999);

        return [$first.$second, $first.' '.$second];
    }

    public function verifyPin(string $pin): bool
    {
        if ($this->pin_attempts >= 5) {
            return false;
        }

        if (! Hash::check($pin, $this->pin_hash)) {
            $this->increment('pin_attempts');

            return false;
        }

        $this->forceFill([
            'status' => 'completed',
            'verified_at' => now(),
            'completed_at' => now(),
            'pin_attempts' => 0,
        ])->save();

        $this->listing?->update(['status' => 'handed_over']);
        $this->wish?->update(['status' => 'fulfilled']);

        $this->donor?->increment('karma_points', 10);
        $this->recipient?->increment('karma_points', 2);

        return true;
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function wish(): BelongsTo
    {
        return $this->belongsTo(Wish::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function hub(): BelongsTo
    {
        return $this->belongsTo(SafeHub::class, 'safe_hub_id');
    }

    public function mediator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mediator_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_mediator_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(HandoverMessage::class);
    }

    public function statusLabel(): string
    {
        return __t(self::STATUSES[$this->status] ?? $this->status);
    }

    public function isOpen(): bool
    {
        return ! in_array($this->status, ['completed', 'cancelled', 'no_show'], true);
    }

    public function forUser(User $user): bool
    {
        return in_array($user->id, [$this->donor_id, $this->recipient_id, $this->mediator_id], true);
    }

    /* ---------- v22: চ্যাটের অপঠিত বার্তা ---------- */

    public function reads()
    {
        return $this->hasMany(HandoverRead::class);
    }

    /** এই সদস্য এই হস্তান্তরের যতগুলো বার্তা পড়েননি */
    public function unreadCountFor(?User $user): int
    {
        if (! $user) {
            return 0;
        }

        $lastRead = $this->relationLoaded('reads')
            ? (int) ($this->reads->firstWhere('user_id', $user->id)?->last_read_message_id ?? 0)
            : (int) ($this->reads()->where('user_id', $user->id)->value('last_read_message_id') ?? 0);

        // ইনবক্সে withCount দিয়ে হিসাব দেওয়া থাকলে সেটাই ব্যবহার করি (N+1 এড়াতে)
        if (array_key_exists('unread_messages_count', $this->attributes)) {
            return (int) $this->attributes['unread_messages_count'];
        }

        return $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('id', '>', $lastRead)
            ->count();
    }

    /** সর্বশেষ বার্তা (ইনবক্সের প্রিভিউয়ের জন্য) */
    public function lastMessage()
    {
        return $this->hasOne(HandoverMessage::class)->latestOfMany();
    }

    /** কে আমার বার্তা পড়েছে — ইনবক্সে “পড়া হয়েছে” দেখাতে */
    public function partnerOf(?User $user): ?User
    {
        if (! $user) {
            return null;
        }

        return $this->donor_id === $user->id ? $this->recipient : $this->donor;
    }
}
