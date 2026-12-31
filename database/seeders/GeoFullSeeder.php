<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Division;
use App\Models\LocationFieldSetting;
use App\Models\Union;
use App\Models\Upazila;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * সম্পূর্ণ বাংলাদেশ লোকেশন — ৮ বিভাগ · ৬৪ জেলা · ৪৯৫ উপজেলা · ৪,৫৪০ ইউনিয়ন।
 * ডেটা: database/data/bd_geo.json (BBS জিওকোড + বাংলা নাম), উৎস nuhil/bangladesh-geocode (MIT)।
 *
 * চালান: php artisan db:seed --class=GeoFullSeeder
 * চাইলে আগের হাতে-বানানো রেকর্ডগুলো মুছে দিতে: --delete
 */
class GeoFullSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/bd_geo.json');
        if (! is_file($path)) {
            $this->command?->error('database/data/bd_geo.json পাওয়া যায়নি — সিডার থামানো হলো।');

            return;
        }

        $data = json_decode(file_get_contents($path), true);
        $now = now();

        $this->command?->info('লোকেশন বসানো হচ্ছে — ৫,১০৭ রেকর্ড ...');

        DB::transaction(function () use ($data, $now) {
            /* ---------- বিভাগ ---------- */
            $divMap = [];
            foreach ($data['divisions'] as $d) {
                $row = Division::updateOrCreate(
                    ['slug' => Str::slug($d['en'])],
                    ['name_bn' => $d['bn'], 'name_en' => $d['en'], 'lat' => $d['lat'], 'lng' => $d['lng'], 'is_active' => true]
                );
                $divMap[$d['id']] = $row->id;
            }

            /* ---------- জেলা ---------- */
            $disMap = [];
            foreach ($data['districts'] as $d) {
                $row = District::updateOrCreate(
                    ['division_id' => $divMap[$d['div']], 'name_en' => $d['en']],
                    [
                        'name_bn' => $d['bn'],
                        'slug' => Str::slug($d['en']),
                        'bbs_code' => null,
                        'lat' => $d['lat'],
                        'lng' => $d['lng'],
                        'is_active' => true,
                    ]
                );
                $disMap[$d['id']] = $row->id;
            }

            /* ---------- উপজেলা ---------- */
            $upaMap = [];
            foreach ($data['upazilas'] as $u) {
                $row = Upazila::updateOrCreate(
                    ['district_id' => $disMap[$u['dis']], 'name_en' => $u['en']],
                    [
                        'name_bn' => $u['bn'],
                        'slug' => Str::slug($u['en']),
                        'lat' => $u['lat'],
                        'lng' => $u['lng'],
                        'is_active' => true,
                    ]
                );
                $upaMap[$u['id']] = $row->id;
            }

            /* ---------- সিটি কর্পোরেশন — উপজেলা-স্তরের বাছাইযোগ্য এলাকা ---------- */
            foreach (\App\Support\CityCorporationLocations::RECORDS as $city) {
                $districtId = District::where('name_en', $city['district_en'])->value('id');
                if (! $districtId) {
                    continue;
                }

                Upazila::updateOrCreate(
                    ['district_id' => $districtId, 'name_en' => $city['name_en']],
                    ['name_bn' => $city['name_bn'], 'lat' => null, 'lng' => null, 'is_active' => true]
                );
            }

            /* ---------- ইউনিয়ন ---------- */
            $rows = [];
            foreach ($data['unions'] as $x) {
                $rows[] = [
                    'upazila_id' => $upaMap[$x['upa']] ?? null,
                    'name_bn' => $x['bn'],
                    'name_en' => $x['en'],
                    'type' => 'union',
                    'lat' => $x['lat'],
                    'lng' => $x['lng'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach (array_chunk(array_filter($rows, fn ($r) => $r['upazila_id']), 400) as $chunk) {
                Union::insertOrIgnore($chunk);
            }

            /* ---------- পৌরসভা — একই ইউনিয়ন/এলাকা ক্যাসকেডে ---------- */
            \App\Support\PourashavaLocations::sync();
        });

        /* ---------- অঞ্চল-ভিত্তিক সেটিংসের ডিফল্ট ---------- */
        foreach (['division', 'district', 'upazila', 'union'] as $level) {
            LocationFieldSetting::firstOrCreate(['level' => $level], ['is_mandatory' => $level !== 'union', 'is_visible' => true]);
        }

        $this->command?->info(sprintf(
            'সম্পন্ন — বিভাগ %d · জেলা %d · উপজেলা %d · ইউনিয়ন %d',
            Division::count(), District::count(), Upazila::count(), Union::count()
        ));
    }
}
