<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * v21 — সেফ হাবের প্রোফাইলে সমৃদ্ধ তথ্য: ছবি, সংক্ষিপ্ত পরিচিতি,
 * কোন কোন দিন খোলা, ভেতরে কী কী সুবিধা আছে (নিরাপদ জায়গা, পানির ব্যবস্থা ইত্যাদি)।
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('safe_hubs', function (Blueprint $table) {
            if (! Schema::hasColumn('safe_hubs', 'cover_path')) {
                $table->string('cover_path')->nullable()->after('address_landmark_bn');
            }
            if (! Schema::hasColumn('safe_hubs', 'summary_bn')) {
                $table->text('summary_bn')->nullable()->after('cover_path');
            }
            if (! Schema::hasColumn('safe_hubs', 'open_days')) {
                $table->json('open_days')->nullable()->after('operating_hours');
            }
            if (! Schema::hasColumn('safe_hubs', 'amenities')) {
                $table->json('amenities')->nullable()->after('open_days');
            }
            if (! Schema::hasColumn('safe_hubs', 'contact_note')) {
                $table->string('contact_note')->nullable()->after('phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('safe_hubs', function (Blueprint $table) {
            foreach (['cover_path', 'summary_bn', 'open_days', 'amenities', 'contact_note'] as $col) {
                if (Schema::hasColumn('safe_hubs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
