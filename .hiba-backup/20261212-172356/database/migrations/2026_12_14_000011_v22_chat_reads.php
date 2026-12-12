<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * v22 — কোন হস্তান্তরের চ্যাট কে কতক্ষণ পর্যন্ত পড়েছে।
 * এতে “অপঠিত ৩টি বার্তা” দেখানো যায়, আর যার বার্তা তিনি জানতে পারেন পড়া হয়েছে কি না।
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('handover_reads')) {
            Schema::create('handover_reads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('handover_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('last_read_message_id')->default(0);
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
                $table->unique(['handover_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_reads');
    }
};
