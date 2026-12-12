<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * v21 — চ্যাটে ছবি সংযুক্তি।
 * ছবি অপটিমাইজার দিয়ে ছোট করে সংরক্ষণ হয়; শুধু ছবি, সর্বোচ্চ ৩টি ধরে রাখি।
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handover_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('handover_messages', 'attachment_path')) {
                $table->string('attachment_path')->nullable()->after('body');
                $table->string('attachment_thumb')->nullable()->after('attachment_path');
                $table->string('attachment_name')->nullable()->after('attachment_thumb');
                $table->unsignedInteger('attachment_size')->nullable()->after('attachment_name');
            }
        });

        Schema::table('handover_messages', function (Blueprint $table) {
            if (Schema::hasColumn('handover_messages', 'body')) {
                // ছবি-only বার্তাও পাঠানো যাবে — তাই body আর বাধ্যতামূলক নয়
                $table->text('body')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('handover_messages', function (Blueprint $table) {
            foreach (['attachment_path', 'attachment_thumb', 'attachment_name', 'attachment_size'] as $col) {
                if (Schema::hasColumn('handover_messages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
