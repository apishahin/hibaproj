<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            // Date and public place are planning data, never part of a public listing.
            $table->boolean('date_pending')->default(false)->after('scheduled_at');
            $table->string('place_type', 24)->default('safe_hub')->after('safe_hub_id');
            $table->string('custom_place_name', 180)->nullable()->after('place_type');
            $table->text('custom_place_details')->nullable()->after('custom_place_name');
            $table->unsignedInteger('logistics_version')->default(0)->after('custom_place_details');
            $table->foreignId('logistics_proposed_by')->nullable()->constrained('users')->nullOnDelete()->after('logistics_version');
            $table->unsignedInteger('donor_logistics_confirmed_version')->nullable()->after('logistics_proposed_by');
            $table->unsignedInteger('recipient_logistics_confirmed_version')->nullable()->after('donor_logistics_confirmed_version');
            $table->timestamp('donor_transfer_confirmed_at')->nullable()->after('verified_at');
            $table->timestamp('recipient_transfer_confirmed_at')->nullable()->after('donor_transfer_confirmed_at');
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete()->after('recipient_transfer_confirmed_at');
            $table->timestamp('cancelled_at')->nullable()->after('cancelled_by');
            $table->text('cancellation_reason')->nullable()->after('cancelled_at');
            $table->text('resolution_note')->nullable()->after('cancellation_reason');
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete()->after('resolution_note');
            $table->timestamp('resolved_at')->nullable()->after('resolved_by');
        });
    }

    public function down(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('resolved_by');
            $table->dropConstrainedForeignId('cancelled_by');
            $table->dropConstrainedForeignId('logistics_proposed_by');
            $table->dropColumn([
                'date_pending', 'place_type', 'custom_place_name', 'custom_place_details',
                'logistics_version', 'donor_logistics_confirmed_version',
                'recipient_logistics_confirmed_version', 'donor_transfer_confirmed_at',
                'recipient_transfer_confirmed_at', 'cancelled_at', 'cancellation_reason',
                'resolution_note', 'resolved_at',
            ]);
        });
    }
};
