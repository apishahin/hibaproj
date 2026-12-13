<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->string('thumb_path')->nullable();
        });

        Schema::table('cms_pages', function (Blueprint $table) {
            $table->string('thumb_derived')->nullable();     // স্বয়ংক্রিয় রিসাইজ করা থাম্বনেইল
            $table->string('hero_derived')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('listings', fn (Blueprint $t) => $t->dropColumn('thumb_path'));
        Schema::table('cms_pages', fn (Blueprint $t) => $t->dropColumn(['thumb_derived', 'hero_derived']));
    }
};
