<?php

namespace Database\Factories;

use App\Models\AbuseReport;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbuseReportFactory extends Factory
{
    protected $model = AbuseReport::class;

    public function definition(): array
    {
        return [
            'reportable_type' => Listing::class,
            'reportable_id' => Listing::factory(),
            'reason' => fake()->randomElement(array_keys(AbuseReport::REASONS)),
            'description' => fake()->randomElement([
                'তালিকায় দেওয়া তথ্য ও ছবি মিলছে না, জিনিসটি অন্য রকম।',
                'হস্তান্তরের সময় অসম্মানজনক আচরণ করা হয়েছে।',
                'সেফ হাবের বাইরে অন্য জায়গায় আসতে বলা হয়েছে — নিরাপত্তা ঝুঁকি মনে হচ্ছে।',
                'একই উপহার একাধিকবার পোস্ট করা হয়েছে বলে মনে হয়েছে।',
                'যোগাযোগের সময় বারবার ফোন নম্বর চাওয়া হয়েছে, যা নিয়মবিরুদ্ধ।',
            ]),
            'severity' => fake()->randomElement(['low', 'medium', 'high']),
            'status' => 'open',
        ];
    }
}
