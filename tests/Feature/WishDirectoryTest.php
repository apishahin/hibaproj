<?php

namespace Tests\Feature;

use App\Models\Wish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
    }

    public function test_wish_directory_shows_all_active_requests_across_pages(): void
    {
        Wish::factory()->count(13)->create(['status' => 'open']);
        Wish::factory()->create(['status' => 'fulfilled']);
        Wish::factory()->create(['status' => 'closed']);

        $response = $this->get('/wishes')->assertOk();
        $wishes = $response->viewData('wishes');

        $this->assertSame(13, $wishes->total());
        $this->assertSame(12, $wishes->count());
        $this->assertSame(2, $wishes->lastPage());
        $response->assertSee('কমিউনিটি উইশলিস্ট')->assertSee('১২')->assertSee('সব জেলা');
    }

    public function test_wish_directory_filters_by_search_and_urgency(): void
    {
        Wish::factory()->create([
            'title' => 'বইয়ের ব্যাগ দরকার',
            'story' => 'স্কুলে যাওয়ার জন্য একটি ব্যাগ প্রয়োজন।',
            'urgency' => 'urgent',
            'status' => 'open',
        ]);
        Wish::factory()->create([
            'title' => 'বই পড়ার বাতি',
            'story' => 'পড়াশোনার জন্য একটি বাতি দরকার।',
            'urgency' => 'normal',
            'status' => 'open',
        ]);

        $response = $this->get('/wishes?q=' . urlencode('বই') . '&urgency=urgent')->assertOk();
        $this->assertSame(1, $response->viewData('wishes')->total());
        $response->assertSee('বইয়ের ব্যাগ দরকার')->assertDontSee('বই পড়ার বাতি');
    }
}
