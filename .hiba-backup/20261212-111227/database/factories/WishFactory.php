<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Wish;
use Illuminate\Database\Eloquent\Factories\Factory;

class WishFactory extends Factory
{
    protected $model = Wish::class;

    public function definition(): array
    {
        return [
            'requester_id' => User::factory(),
            'title' => fake()->randomElement(['শীতের কম্বল দরকার', 'স্কুল ব্যাগ', 'রক্তদানের সহায়তা', 'হুইলচেয়ার']),
            'story' => fake()->paragraph(3),
            'urgency' => fake()->randomElement(array_keys(Wish::URGENCIES)),
            'is_anonymous' => true,
            'status' => 'open',
        ];
    }
}
