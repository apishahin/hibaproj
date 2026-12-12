<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_application_requires_availability_and_charter(): void
    {
        $this->post('/volunteer/apply', [
            'full_name' => 'পরীক্ষা আবেদনকারী',
            'phone' => '01712345678',
            'role_type' => 'volunteer',
            'motivation' => 'আমি প্রতিবেশীদের সহায়তা করতে চাই এবং weekends-এ সময় দিতে পারব।',
        ])->assertSessionHasErrors(['availability_days', 'agree']);
    }

    public function test_valid_application_is_stored_as_pending(): void
    {
        $this->post('/volunteer/apply', [
            'full_name' => 'পরীক্ষা আবেদনকারী',
            'phone' => '01712345678',
            'role_type' => 'mediator',
            'district_id' => 1,
            'availability_days' => ['fri', 'sat'],
            'motivation' => 'আমি প্রতিবেশীদের সহায়তা করতে চাই এবং শুক্র-শনিবার সময় দিতে পারব।',
            'agree' => '1',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('volunteer_applications', [
            'phone' => '01712345678',
            'status' => 'pending',
        ]);
    }
}
