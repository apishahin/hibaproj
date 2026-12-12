<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\District;
use App\Models\Division;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListingFactory extends Factory
{
    protected $model = Listing::class;

    /** @var array<int, int|null> */
    protected static array $hubPool = [];

    protected static function hubId(): ?int
    {
        if (static::$hubPool === []) {
            static::$hubPool = SafeHub::query()->inRandomOrder()->limit(12)->pluck('id')->all();
        }

        return static::$hubPool === [] ? null : fake()->randomElement(static::$hubPool);
    }

    public function definition(): array
    {
        // static hub pool টেস্টের মধ্যে লিক করে (নতুন in-memory DB-তে পুরোনো id) — প্রতি ডিফিনিশনে রিফ্রেশ করি
        static::$hubPool = [];

        $title = fake()->randomElement([
            'ব্যবহৃত শিশুর সাইকেল', 'গরমের জ্যাকেট', 'পড়ার টেবিল ল্যাম্প', 'টিফিন বক্স ও ফ্লাস্ক',
            'শীতের কম্বল', 'মেডিকেল হুইলচেয়ার', 'স্কুল ব্যাগ', 'রান্নার হাঁড়ি সেট',
        ]);

        $division = Division::firstWhere('slug', 'dhaka');
        $district = $division ? District::where('division_id', $division->id)->first() : null;

        return [
            'donor_id' => User::factory(),
            // ডেমো সিডের জন্য আসল ক্যাটাগরি থাকলে সেটাই ব্যবহার করি — নাহলে ভুয়া নাম (harum/enim…) ঢুকে হোমপেজ এলোমেলো করে
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'title' => $title,
            'slug' => null,
            // ডেমোতে বাংলা বর্ণনা — নাহলে পাবলিক পাতায় lorem ipsum দেখায়
            'description' => fake()->randomElement([
                'পরিবারে আর ব্যবহার হচ্ছে না, তবে সম্পূর্ণ কার্যকর অবস্থায় আছে। কোনো মেরামতের প্রয়োজন নেই — যার সত্যিই দরকার তার কাছে পৌঁছে দিতে চাই। যাচাইকৃত সেফ হাবে হস্তান্তর হবে।',
                'কয়েক মাস ব্যবহার করা হয়েছে, খুব যত্ন করে রাখা। ছবিতে যেমন দেখাচ্ছে ঠিক তেমনই পাবেন, কোনো লুকানো সমস্যা নেই।',
                'বাসা বদলানোর সময় অতিরিক্ত হয়ে গেছে। ভালো অবস্থায় আছে, প্রয়োজনে নিজেই দেখে নিতে পারেন — সেফ হাবে সময় নিয়ে কথা বলে নেব।',
            ]),
            'condition' => fake()->randomElement(array_keys(Listing::CONDITIONS)),
            'handover_mode' => fake()->randomElement(array_keys(Listing::HANDOVER_MODES)),
            'photos' => [],
            'division_id' => $division?->id,
            'district_id' => $district?->id,
            'preferred_hub_id' => static::hubId(),
            'status' => 'approved',
            'approved_at' => now(),
            'is_featured' => fake()->boolean(20),
            'views_count' => fake()->numberBetween(0, 900),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => 'pending', 'approved_at' => null]);
    }

    public function reserved(): static
    {
        return $this->state(fn () => ['status' => 'reserved']);
    }
}
