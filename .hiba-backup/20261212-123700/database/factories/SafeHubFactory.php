<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Division;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SafeHubFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company();
        $division = Division::firstWhere('slug', 'dhaka');
        $district = $division ? District::where('division_id', $division->id)->first() : null;

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 9999),
            'name_bn' => $name,
            'name_en' => $name,
            'address_bn' => fake()->address(),
            'address_landmark_bn' => fake()->streetName(),
            'landmark' => fake()->streetName(),
            'division_id' => $division?->id,
            'district_id' => $district?->id,
            'latitude' => fake()->latitude(23.6, 23.9),
            'longitude' => fake()->longitude(90.3, 90.5),
            'geofence_radius_meters' => 150,
            'phone' => '02'.fake()->numerify('#########'),
            'opens_at' => '09:00:00',
            'closes_at' => '17:00:00',
            'operating_hours' => 'শনি–বৃহঃ, সকাল ৯টা – বিকাল ৫টা',
            'max_daily_capacity' => fake()->numberBetween(5, 20),
            'authorized_tables' => 4,
            'has_canopy' => fake()->boolean(70),
            'is_step_free' => fake()->boolean(60),
            'has_wheelchair_access' => fake()->boolean(50),
            'has_cctv_coverage' => fake()->boolean(80),
            'daylight_rating_pct' => fake()->numberBetween(50, 95),
            'safety_audit_score' => fake()->randomFloat(2, 3.5, 5),
            'is_active' => true,
        ];
    }
}
