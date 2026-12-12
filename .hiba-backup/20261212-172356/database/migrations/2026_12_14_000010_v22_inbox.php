<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * v22 — “বার্তা” কেন্দ্র (ইনবক্স) ও বেল-এ সাধারণ খবর বাদ দিয়ে শুধু বার্তা দেখানো।
 * নতুন কলাম লাগে না; শুধু দ্রুত খোঁজার জন্য ইনডেক্স বসাই।
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handover_messages', function (Blueprint $table) {
            if (! Schema::hasIndex('handover_messages', 'handover_messages_sender_created_idx')) {
                $table->index(['sender_id', 'created_at'], 'handover_messages_sender_created_idx');
            }
        });

        Schema::table('notifications', function (Blueprint $table) {
            if (! Schema::hasIndex('notifications', 'notifications_notifiable_read_idx')) {
                $table->index(['notifiable_id', 'read_at'], 'notifications_notifiable_read_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('handover_messages', function (Blueprint $table) {
            $table->dropIndex('handover_messages_sender_created_idx');
        });
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_notifiable_read_idx');
        });
    }
};
