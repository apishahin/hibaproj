<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * v22 — চ্যাট পড়ার চিহ্ন। প্রতি সদস্য + হস্তান্তরে একটি সারি;
 * last_read_message_id পর্যন্ত সব বার্তা পড়া হয়েছে ধরা হয়।
 */
class HandoverRead extends Model
{
    protected $fillable = ['handover_id', 'user_id', 'last_read_message_id', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];
}
