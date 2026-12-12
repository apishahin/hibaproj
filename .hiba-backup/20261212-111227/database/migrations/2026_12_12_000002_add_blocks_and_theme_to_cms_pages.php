<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            if (! Schema::hasColumn('cms_pages', 'blocks')) {
                $table->json('blocks')->nullable()->after('body_en');
            }
            if (! Schema::hasColumn('cms_pages', 'theme')) {
                $table->json('theme')->nullable()->after('blocks');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            foreach (['theme', 'blocks'] as $c) {
                if (Schema::hasColumn('cms_pages', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
