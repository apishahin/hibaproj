<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_account_links', function (Blueprint $table) {
            $table->id();
            $table->char('device_hash', 64);
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('source', 24)->default('web_cookie');
            $table->timestamp('first_seen_at');
            $table->timestamp('last_seen_at');
            $table->timestamps();
            $table->unique(['device_hash', 'user_id']);
            $table->index(['user_id', 'last_seen_at']);
        });

        Schema::create('device_duplicate_reviews', function (Blueprint $table) {
            $table->id();
            $table->char('device_hash', 64);
            $table->foreignId('existing_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('duplicate_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source', 24)->default('web_cookie');
            $table->string('status', 24)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('decision', 32)->nullable();
            $table->text('decision_note')->nullable();
            $table->timestamp('detected_at');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['device_hash', 'duplicate_user_id']);
            $table->index(['status', 'detected_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_duplicate_reviews');
        Schema::dropIfExists('device_account_links');
    }
};
