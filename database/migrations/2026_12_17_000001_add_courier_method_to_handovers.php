<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            $table->string('handover_method', 20)->default('in_person')->after('place_type');
            $table->string('courier_name', 120)->nullable()->after('handover_method');
        });
    }

    public function down(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            $table->dropColumn(['handover_method', 'courier_name']);
        });
    }
};
