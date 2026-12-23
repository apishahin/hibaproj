<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('title', 120)->nullable();
            $table->string('category', 80)->default('শুভাকাঙ্ক্ষী');
            $table->string('area', 120)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->boolean('publication_consent')->default(false);
            $table->timestamps();
            $table->index(['is_published', 'category', 'area']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_profiles');
    }
};
