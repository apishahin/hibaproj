<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            $table->string('thumbnail_path')->nullable();   // কার্ড/লিস্টে দেখানোর ছবি
            $table->string('hero_path')->nullable();        // পেজের উপরে বড় ছবি
            $table->string('layout', 24)->default('page');  // page | wide | landing
            $table->boolean('show_in_footer')->default(false);
            $table->string('external_url')->nullable();     // থাকলে সরাসরি এই লিংকে যাবে
        });
    }

    public function down(): void
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            $table->dropColumn(['thumbnail_path', 'hero_path', 'layout', 'show_in_footer', 'external_url']);
        });
    }
};
