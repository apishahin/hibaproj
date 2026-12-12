<?php

namespace Database\Factories;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CampaignFactory extends Factory
{
    protected $model = Campaign::class;

    /** বাংলা ক্যাম্পেইন কপি — সিডারে বিশ্বাসযোগ্য ডেমো ডেটার জন্য */
    public const DEMOS = [
        [
            'title' => 'শীতবস্ত্র সংগ্রহ অভিযান ২০২৬',
            'title_en' => 'Winter Drive 2026',
            'summary' => 'প্রান্তিক পরিবারের জন্য কম্বল, গরম কাপড় ও শিশুদের শীতের পোশাক সংগ্রহ।',
            'description' => 'ঢাকা ও চট্টগ্রামের ছয়টি সেফ হাবে শীতবস্ত্র বিতরণ করা হবে। প্রতিটি কম্বল আমাদের যাচাইকৃত মধ্যস্থতাকারীর মাধ্যমে সরাসরি পরিবারের হাতে পৌঁছাবে। অনুদানের পুরো হিসাব সর্বজনীন খতিয়ানে দেখা যাবে।',
            'target_amount' => 250000,
            'raised_amount' => 162000,
        ],
        [
            'title' => 'স্কুল ব্যাগ ও শিক্ষা উপকরণ',
            'title_en' => 'Back to School',
            'summary' => 'নিম্ন আয়ের পরিবারের শিশুদের জন্য ব্যাগ, খাতা ও কলম।',
            'description' => 'প্রতি সেটে একটি ব্যাগ, পাঁচটি খাতা, জ্যামিতি বক্স ও কলম থাকবে। ৩০০ শিশুর মধ্যে বিতরণের লক্ষ্য। স্কুল খোলার আগেই সব সেট পৌঁছে দেওয়া হবে।',
            'target_amount' => 180000,
            'raised_amount' => 74500,
        ],
        [
            'title' => 'জরুরি চিকিৎসা সহায়তা তহবিল',
            'title_en' => 'Emergency Care Fund',
            'summary' => 'হঠাৎ অসুস্থতায় পড়া পরিবারের জন্য তাৎক্ষণিক সহায়তা।',
            'description' => 'এই তহবিল থেকে ওষুধ, ডায়াগনস্টিক টেস্ট ও হাসপাতালে যাতায়াতের খরচ বহন করা হয়। প্রতিটি সহায়তার রেকর্ড ও রসিদ অডিট লগে সংরক্ষিত থাকে।',
            'target_amount' => 400000,
            'raised_amount' => 286000,
        ],
    ];

    public function definition(): array
    {
        static $i = 0;
        $demo = static::DEMOS[$i % count(static::DEMOS)];
        $i++;

        return [
            'slug' => Str::slug($demo['title']).'-'.fake()->unique()->numberBetween(1, 9999),
            'title' => $demo['title'],
            'title_en' => $demo['title_en'],
            'summary' => $demo['summary'],
            'description' => $demo['description'],
            'target_amount' => $demo['target_amount'],
            'raised_amount' => $demo['raised_amount'],
            'target_pledges' => 500,
            'current_pledges' => fake()->numberBetween(50, 480),
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->addDays(20),
            'status' => 'active',
        ];
    }
}
