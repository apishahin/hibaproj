<?php

namespace Database\Factories;

use App\Models\Handover;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class HandoverFactory extends Factory
{
    protected $model = Handover::class;

    public function definition(): array
    {
        return [
            'donor_id' => User::factory(),
            'recipient_id' => User::factory(),
            'status' => 'pending_acceptance',
        ];
    }

    public function scheduled(): static
    {
        return $this->state(fn () => [
            'status' => 'scheduled',
            'scheduled_at' => now()->addDays(2),
        ]);
    }
}
