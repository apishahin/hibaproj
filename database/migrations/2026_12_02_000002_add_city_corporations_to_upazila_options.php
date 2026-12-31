<?php

use App\Support\CityCorporationLocations;
use App\Support\GeoData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (CityCorporationLocations::RECORDS as $city) {
            $districtId = DB::table('districts')->where('name_en', $city['district_en'])->value('id');
            if (! $districtId) {
                // Fresh installs receive these rows from GeoFullSeeder after normal geo seeding.
                continue;
            }

            $now = now();
            DB::table('upazilas')->updateOrInsert(
                ['district_id' => $districtId, 'name_en' => $city['name_en']],
                [
                    'name_bn' => $city['name_bn'],
                    'lat' => null,
                    'lng' => null,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        GeoData::forget();
    }

    public function down(): void
    {
        foreach (CityCorporationLocations::RECORDS as $city) {
            $districtId = DB::table('districts')->where('name_en', $city['district_en'])->value('id');
            if ($districtId) {
                DB::table('upazilas')
                    ->where('district_id', $districtId)
                    ->where('name_en', $city['name_en'])
                    ->delete();
            }
        }

        GeoData::forget();
    }
};
