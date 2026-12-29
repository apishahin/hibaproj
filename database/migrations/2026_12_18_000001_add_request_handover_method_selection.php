<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            $table->json('requested_handover_methods')->nullable()->after('coordination_note');
            $table->string('donor_selected_handover_method', 32)->nullable()->after('requested_handover_methods');
        });
    }

    public function down(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            $table->dropColumn(['requested_handover_methods', 'donor_selected_handover_method']);
        });
    }
};
