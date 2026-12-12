<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Division;
use App\Models\LocationFieldSetting;
use App\Models\Union;
use App\Models\Upazila;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GeoSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = ['ঢাকা', 'চট্টগ্রাম', 'রাজশাহী', 'খুলনা', 'বরিশাল', 'সিলেট', 'রংপুর', 'ময়মনসিংহ'];

        foreach ($divisions as $i => $name) {
            Division::updateOrCreate(
                ['slug' => Str::slug(str_replace(' ', '-', $this->en($name)))],
                ['name_bn' => $name, 'name_en' => $this->en($name), 'is_active' => true]
            );
        }

        $map = [
            'ঢাকা' => ['ঢাকা', 'গাজীপুর', 'নারায়ণগঞ্জ', 'টাঙ্গাইল', 'কিশোরগঞ্জ'],
            'চট্টগ্রাম' => ['চট্টগ্রাম', 'কুমিল্লা', 'কক্সবাজার', 'নোয়াখালী'],
            'রাজশাহী' => ['রাজশাহী', 'বগুড়া', 'পাবনা', 'নাটোর'],
            'খুলনা' => ['খুলনা', 'যশোর', 'সাতক্ষীরা', 'কুষ্টিয়া'],
            'বরিশাল' => ['বরিশাল', 'পটুয়াখালী', 'ভোলা'],
            'সিলেট' => ['সিলেট', 'মৌলভীবাজার', 'হবিগঞ্জ'],
            'রংপুর' => ['রংপুর', 'দিনাজপুর', 'কুড়িগ্রাম'],
            'ময়মনসিংহ' => ['ময়মনসিংহ', 'জামালপুর', 'নেত্রকোণা'],
        ];

        foreach ($map as $divBn => $districts) {
            $division = Division::where('name_bn', $divBn)->first();
            if (! $division) {
                continue;
            }

            foreach ($districts as $distBn) {
                $district = District::updateOrCreate(
                    ['division_id' => $division->id, 'name_bn' => $distBn],
                    ['name_en' => $this->en($distBn), 'slug' => Str::slug($this->en($distBn)), 'is_active' => true]
                );

                foreach ([$distBn.' সদর', $this->en($distBn).' Sadar'] as $u => $upBn) {
                    $upazila = Upazila::updateOrCreate(
                        ['district_id' => $district->id, 'name_bn' => $upBn],
                        ['name_en' => $u === 0 ? $district->name_en.' Sadar' : $upBn, 'is_active' => true]
                    );

                    if ($distBn === 'ঢাকা' && $u === 0) {
                        foreach (['ধানমন্ডি', 'মিরপুর', 'উত্তরা', 'গুলশান'] as $unionBn) {
                            Union::updateOrCreate(
                                ['upazila_id' => $upazila->id, 'name_bn' => $unionBn],
                                ['name_en' => $this->en($unionBn), 'type' => 'city']
                            );
                        }
                    }
                }
            }
        }

        $defaults = [
            'division' => true,
            'district' => true,
            'upazila' => false,
            'union' => false,
        ];

        foreach ($defaults as $level => $mandatory) {
            LocationFieldSetting::updateOrCreate(
                ['level' => $level],
                ['is_mandatory' => $mandatory, 'is_visible' => true]
            );
        }
    }

    private function en(string $bn): string
    {
        return [
            'ঢাকা' => 'Dhaka', 'চট্টগ্রাম' => 'Chattogram', 'রাজশাহী' => 'Rajshahi', 'খুলনা' => 'Khulna',
            'বরিশাল' => 'Barishal', 'সিলেট' => 'Sylhet', 'রংপুর' => 'Rangpur', 'ময়মনসিংহ' => 'Mymensingh',
            'গাজীপুর' => 'Gazipur', 'নারায়ণগঞ্জ' => 'Narayanganj', 'টাঙ্গাইল' => 'Tangail',
            'কিশোরগঞ্জ' => 'Kishoreganj', 'কুমিল্লা' => 'Cumilla', 'কক্সবাজার' => 'Coxs Bazar',
            'নোয়াখালী' => 'Noakhali', 'বগুড়া' => 'Bogura', 'পাবনা' => 'Pabna', 'নাটোর' => 'Natore',
            'যশোর' => 'Jashore', 'সাতক্ষীরা' => 'Satkhira', 'কুষ্টিয়া' => 'Kushtia',
            'পটুয়াখালী' => 'Patuakhali', 'ভোলা' => 'Bhola', 'মৌলভীবাজার' => 'Moulvibazar',
            'হবিগঞ্জ' => 'Habiganj', 'দিনাজপুর' => 'Dinajpur', 'কুড়িগ্রাম' => 'Kurigram',
            'জামালপুর' => 'Jamalpur', 'নেত্রকোণা' => 'Netrokona', 'ধানমন্ডি' => 'Dhanmondi',
            'মিরপুর' => 'Mirpur', 'উত্তরা' => 'Uttara', 'গুলশান' => 'Gulshan',
        ][$bn] ?? $bn;
    }
}
