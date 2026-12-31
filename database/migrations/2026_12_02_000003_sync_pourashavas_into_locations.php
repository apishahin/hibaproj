<?php

use App\Support\PourashavaLocations;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        PourashavaLocations::sync();
    }

    public function down(): void
    {
        // Keep imported location rows on rollback so saved listing/profile location IDs remain valid.
    }
};
