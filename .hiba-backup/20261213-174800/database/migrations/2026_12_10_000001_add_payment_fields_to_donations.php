<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // ব্যবহারকারীকে দেখানোর জন্য ছোট রেফারেন্স (HB-D-XXXXXX) — URL-এ ব্যবহৃত হয়
            $table->string('reference', 24)->nullable()->unique()->after('transaction_id');
            $table->string('payment_url', 500)->nullable()->after('reference');
            $table->string('failure_reason')->nullable()->after('payload');
        });

        // আগের রেকর্ডগুলোতে রেফারেন্স বসিয়ে দাও
        DB::table('donations')->whereNull('reference')->orderBy('id')
            ->each(function ($row) {
                DB::table('donations')->where('id', $row->id)
                    ->update(['reference' => 'HB-D-'.strtoupper(Str::random(6))]);
            });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropUnique(['reference']);
            $table->dropColumn(['reference', 'payment_url', 'failure_reason']);
        });
    }
};
