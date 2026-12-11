<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            if (! Schema::hasColumn('districts', 'bbs_code')) {
                $table->string('bbs_code', 20)->nullable()->after('slug');
            }
        });

        Schema::table('upazilas', function (Blueprint $table) {
            if (! Schema::hasColumn('upazilas', 'bbs_code')) {
                $table->string('bbs_code', 20)->nullable()->after('name_en');
            }
            if (! Schema::hasColumn('upazilas', 'slug')) {
                $table->string('slug')->nullable()->after('bbs_code');
            }
        });

        Schema::table('unions', function (Blueprint $table) {
            if (! Schema::hasColumn('unions', 'bbs_code')) {
                $table->string('bbs_code', 20)->nullable()->after('type');
            }
            if (! Schema::hasColumn('unions', 'lat')) {
                $table->decimal('lat', 10, 7)->nullable()->after('bbs_code');
            }
            if (! Schema::hasColumn('unions', 'lng')) {
                $table->decimal('lng', 10, 7)->nullable()->after('lat');
            }
        });

        // ব্যবহারকারীর অবস্থান — অটো-ডিটেকশনের ফল
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'detected_division_id')) {
                $table->unsignedBigInteger('detected_division_id')->nullable()->after('locale');
                $table->unsignedBigInteger('detected_district_id')->nullable()->after('detected_division_id');
                $table->unsignedBigInteger('detected_upazila_id')->nullable()->after('detected_district_id');
                $table->string('detected_source', 20)->nullable()->after('detected_upazila_id');
                $table->timestamp('detected_at')->nullable()->after('detected_source');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['detected_at', 'detected_source', 'detected_upazila_id', 'detected_district_id', 'detected_division_id'] as $c) {
                if (Schema::hasColumn('users', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
        Schema::table('unions', function (Blueprint $table) {
            foreach (['lng', 'lat', 'bbs_code'] as $c) {
                if (Schema::hasColumn('unions', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
        Schema::table('upazilas', function (Blueprint $table) {
            foreach (['slug', 'bbs_code'] as $c) {
                if (Schema::hasColumn('upazilas', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
        Schema::table('districts', function (Blueprint $table) {
            if (Schema::hasColumn('districts', 'bbs_code')) {
                $table->dropColumn('bbs_code');
            }
        });
    }
};
