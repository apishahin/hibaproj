<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_bn');
            $table->string('name_en');
            $table->string('icon')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('safe_hubs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_bn');
            $table->string('name_en')->nullable();
            $table->text('address_bn')->nullable();
            $table->string('address_landmark_bn')->nullable();
            $table->string('landmark')->nullable();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->foreignId('upazila_id')->nullable()->constrained('upazilas')->nullOnDelete();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('geofence_radius_meters', 8, 2)->default(150);
            $table->string('phone', 20)->nullable();
            $table->string('operating_hours')->nullable();
            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();
            $table->integer('max_daily_capacity')->default(10);
            $table->integer('authorized_tables')->default(4);
            $table->boolean('has_canopy')->default(false);
            $table->boolean('is_step_free')->default(false);
            $table->boolean('has_wheelchair_access')->default(false);
            $table->boolean('has_cctv_coverage')->default(false);
            $table->integer('daylight_rating_pct')->default(70);
            $table->decimal('safety_audit_score', 4, 2)->default(0);
            $table->foreignId('assigned_mediator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['district_id', 'is_active']);
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['ngo', 'corporate', 'community'])->default('community');
            $table->string('logo_path')->nullable();
            $table->string('contact_email')->nullable();
            $table->json('districts')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
        Schema::dropIfExists('safe_hubs');
        Schema::dropIfExists('categories');
    }
};
