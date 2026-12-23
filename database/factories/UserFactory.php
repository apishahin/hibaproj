<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * বাংলা নামের তালিকা — Faker-এর bn_BD লোকেল ব্যবহার করা হয় না,
     * কারণ সেটির জন্য PHP `intl` এক্সটেনশন বাধ্যতামূলক (XAMPP-এ ডিফল্টে নাও থাকতে পারে)।
     */
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'রহিম উদ্দিন', 'ফাতেমা বেগম', 'সাব্বির আহমেদ', 'নুসরাত জাহান', 'তানভীর হোসেন',
                'মেহেদী হাসান', 'আফসানা মিমি', 'জাহিদুল ইসলাম', 'শারমিন আক্তার', 'ইমরান খান',
                'সুমাইয়া ইসলাম', 'আব্দুল করিম', 'রুবিনা পারভীন', 'হাসিবুল হক', 'তাসনিম আরা',
                'মাহমুদুল হাসান', 'ফরিদা ইয়াসমিন', 'সাইফুল ইসলাম', 'লামিয়া চৌধুরী', 'আরিফুল ইসলাম',
            ]),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '01'.fake()->randomElement(['3', '4', '5', '6', '7', '8', '9']).fake()->numerify('########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'locale' => 'bn',
            'karma_points' => fake()->numberBetween(0, 240),
            'trust_tier' => fake()->randomElement(['new', 'verified', 'trusted']),
            'is_verified' => fake()->boolean(60),
            'preferred_intent' => 'both',
            'onboarding_completed' => true,
            'onboarding_completed_at' => now(),
            'status' => 'active',
        ];
    }

    public function inDhaka(): static
    {
        return $this->state(function (array $attributes) {
            $division = Division::firstWhere('slug', 'dhaka');
            $district = $division ? District::where('division_id', $division->id)->first() : null;

            return [
                'division_id' => $division?->id,
                'district_id' => $district?->id,
            ];
        });
    }

    public function admin(): static
    {
        return $this->state(fn () => ['trust_tier' => 'trusted', 'is_verified' => true]);
    }
}
