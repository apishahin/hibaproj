<?php

namespace Database\Factories;

use App\Models\VolunteerApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

class VolunteerApplicationFactory extends Factory
{
    protected $model = VolunteerApplication::class;

    public function definition(): array
    {
        return [
            'role_type' => 'volunteer',
            'full_name' => fake()->name(),
            'phone' => '01'.fake()->numerify('#########'),
            'email' => fake()->safeEmail(),
            'availability_days' => ['fri', 'sat'],
            'motivation' => fake()->paragraph(2),
            'status' => 'pending',
        ];
    }
}
