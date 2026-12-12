<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ইমেইল ঐচ্ছিক — বাংলাদেশে মোবাইল নম্বরই প্রধান পরিচয়
            $table->string('email')->nullable()->change();
            $table->string('phone', 20)->nullable()->unique()->after('email');
            $table->string('locale', 5)->default('bn')->after('password');
            $table->string('avatar_path')->nullable();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->foreignId('upazila_id')->nullable()->constrained('upazilas')->nullOnDelete();
            $table->foreignId('union_id')->nullable()->constrained('unions')->nullOnDelete();
            $table->integer('karma_points')->default(0);
            $table->enum('trust_tier', ['new', 'verified', 'trusted'])->default('new');
            $table->boolean('is_verified')->default(false);
            $table->timestamp('nid_verified_at')->nullable();
            $table->timestamp('hub_verified_at')->nullable();
            $table->enum('preferred_intent', ['give', 'receive', 'both'])->default('both');
            $table->boolean('onboarding_completed')->default(false);
            $table->timestamp('onboarding_completed_at')->nullable();
            $table->boolean('show_phone')->default(false);
            $table->enum('status', ['active', 'suspended'])->default('active');
            $table->string('suspend_reason')->nullable();
            $table->boolean('is_flagged')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('union_id');
            $table->dropConstrainedForeignId('upazila_id');
            $table->dropConstrainedForeignId('district_id');
            $table->dropConstrainedForeignId('division_id');
            $table->dropColumn([
                'phone', 'locale', 'avatar_path', 'karma_points', 'trust_tier', 'is_verified',
                'nid_verified_at', 'hub_verified_at', 'preferred_intent', 'onboarding_completed',
                'onboarding_completed_at', 'show_phone', 'status', 'suspend_reason', 'is_flagged',
            ]);
        });
    }
};
