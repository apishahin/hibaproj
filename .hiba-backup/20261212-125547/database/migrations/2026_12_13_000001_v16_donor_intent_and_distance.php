<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * v16 — দাতার দেওয়ার ধরন (একাধিক), ব্যক্তি-থেকে-ব্যক্তি হস্তান্তর,
 * ব্রাউজার থেকে পাওয়া lat/lng (দূরত্ব হিসাবের জন্য) এবং দোয়ার মোট সংখ্যা দ্রুত দেখানোর কাউন্ট কলাম।
 */
return new class extends Migration
{
    public function up(): void
    {
        // v18 — চাওয়ার (wish) সাথে ছবি
        Schema::table('wishes', function (Blueprint $table) {
            if (! Schema::hasColumn('wishes', 'photos')) {
                $table->json('photos')->nullable()->after('story');
            }
            if (! Schema::hasColumn('wishes', 'thumb_path')) {
                $table->string('thumb_path')->nullable()->after('photos');
            }
        });

        Schema::table('listings', function (Blueprint $table) {
            if (! Schema::hasColumn('listings', 'handover_modes')) {
                $table->json('handover_modes')->nullable()->after('handover_mode');
            }
            if (! Schema::hasColumn('listings', 'person_to_person')) {
                $table->boolean('person_to_person')->default(false)->after('handover_modes');
            }
            if (! Schema::hasColumn('listings', 'accepts_pickup')) {
                $table->boolean('accepts_pickup')->default(true)->after('person_to_person');
            }
            if (! Schema::hasColumn('listings', 'lat')) {
                $table->decimal('lat', 10, 7)->nullable()->after('union_id');
            }
            if (! Schema::hasColumn('listings', 'lng')) {
                $table->decimal('lng', 10, 7)->nullable()->after('lat');
            }
            if (! Schema::hasColumn('listings', 'thanks_count')) {
                $table->unsignedInteger('thanks_count')->default(0)->after('views_count');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'lat')) {
                $table->decimal('lat', 10, 7)->nullable()->after('union_id');
            }
            if (! Schema::hasColumn('users', 'password_set')) {
                $table->boolean('password_set')->default(true)->after('password');
            }
            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('avatar_path');
            }
            if (! Schema::hasColumn('users', 'lng')) {
                $table->decimal('lng', 10, 7)->nullable()->after('lat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wishes', function (Blueprint $table) {
            foreach (['photos', 'thumb_path'] as $col) {
                if (Schema::hasColumn('wishes', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('listings', function (Blueprint $table) {
            foreach (['handover_modes', 'person_to_person', 'accepts_pickup', 'lat', 'lng', 'thanks_count'] as $col) {
                if (Schema::hasColumn('listings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach (['lat', 'lng', 'bio', 'password_set'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
