<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnalyticsDateFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\GeoSeeder::class);
    }

    public function test_custom_date_range_shows_daily_analytics_rows(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        $createdAt = now()->subDays(2)->setTime(12, 0, 0);
        User::factory()->create(['created_at' => $createdAt, 'updated_at' => $createdAt]);
        $day = $createdAt->toDateString();

        $this->actingAs($admin)
            ->get('/admin/analytics?period=custom&from='.$day.'&to='.$day)
            ->assertOk()
            ->assertSee('name="from"', false)
            ->assertSee('name="to"', false)
            ->assertSee('data-day="'.$day.'"', false);
    }
}
