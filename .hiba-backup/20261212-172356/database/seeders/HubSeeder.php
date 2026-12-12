<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\SafeHub;
use Illuminate\Database\Seeder;

class HubSeeder extends Seeder
{
    public function run(): void
    {
        $hubs = [
            ['ধানমন্ডি কমিউনিটি সেন্টার', 'ধানমন্ডি', 23.7465, 90.3760, true, true, true, true, 92, 4.8],
            ['মিরপুর সেফ হাব', 'মিরপুর', 23.8069, 90.3687, true, false, true, true, 78, 4.4],
            ['উত্তরা মহিলা সংস্থা', 'উত্তরা', 23.8759, 90.3795, true, true, false, true, 85, 4.6],
            ['গুলশান পাঠাগার চত্বর', 'গুলশান', 23.7808, 90.4158, false, true, true, true, 71, 4.1],
            ['চট্টগ্রাম আগ্রাবাদ সেফ হাব', 'চট্টগ্রাম', 22.3312, 91.8021, true, true, true, false, 80, 4.3],
            ['রাজশাহী স্টেশন কমিউনিটি হল', 'রাজশাহী', 24.3745, 88.6042, true, false, false, true, 66, 3.9],
        ];

        foreach ($hubs as $i => [$name, $districtBn, $lat, $lng, $canopy, $stepFree, $wheel, $cctv, $daylight, $score]) {
            $district = District::where('name_bn', $districtBn)->first();

            SafeHub::updateOrCreate(
                ['slug' => 'hub-'.($i + 1)],
                [
                    'name_bn' => $name,
                    'name_en' => $name,
                    'address_bn' => $district ? $district->name_bn.' এলাকা, বাংলাদেশ' : 'বাংলাদেশ',
                    'address_landmark_bn' => $district ? 'প্রধান সড়ক সংলগ্ন' : null,
                    'landmark' => 'প্রধান সড়ক সংলগ্ন',
                    'division_id' => $district?->division_id,
                    'district_id' => $district?->id,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'geofence_radius_meters' => 150,
                    'phone' => '০৯৬১১-০০০০০'.$i,
                    'operating_hours' => 'শনি–বৃহঃ, সকাল ৯টা – বিকাল ৫টা',
                    'opens_at' => '09:00:00',
                    'closes_at' => '17:00:00',
                    'max_daily_capacity' => 12,
                    'authorized_tables' => 4,
                    'has_canopy' => $canopy,
                    'is_step_free' => $stepFree,
                    'has_wheelchair_access' => $wheel,
                    'has_cctv_coverage' => $cctv,
                    'daylight_rating_pct' => $daylight,
                    'safety_audit_score' => $score,
                    'is_active' => true,
                ]
            );
        }
    }
}
