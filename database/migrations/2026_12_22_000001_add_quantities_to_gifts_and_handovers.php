<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->decimal('quantity_total', 12, 3)->default(1)->after('condition');
            $table->decimal('quantity_available', 12, 3)->default(1)->after('quantity_total');
            $table->string('quantity_unit', 40)->default('টি')->after('quantity_available');
            $table->boolean('allow_partial')->default(false)->after('quantity_unit');
        });

        Schema::table('handovers', function (Blueprint $table) {
            $table->decimal('requested_quantity', 12, 3)->default(1)->after('listing_id');
            $table->boolean('quantity_reserved')->default(false)->after('requested_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('handovers', function (Blueprint $table) {
            $table->dropColumn(['requested_quantity', 'quantity_reserved']);
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['quantity_total', 'quantity_available', 'quantity_unit', 'allow_partial']);
        });
    }
};
