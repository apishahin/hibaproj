<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** হোমপেজ/সার্চে যেন কখনো ভুয়া demo ক্যাটাগরি (harum-8708, enim-6246) না ওঠে */
class CategorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_twelve_real_categories(): void
    {
        $this->seed(CategorySeeder::class);

        $this->assertSame(12, Category::count());
        $this->assertDatabaseHas('categories', ['slug' => 'mobility', 'name_bn' => 'চলাচল সহায়তা']);
        $this->assertDatabaseHas('categories', ['slug' => 'others', 'name_bn' => 'অন্যান্য']);
    }

    public function test_is_idempotent(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(CategorySeeder::class);

        $this->assertSame(12, Category::count());
    }

    public function test_removes_faker_junk_categories_and_remaps_their_listings(): void
    {
        $junk = Category::create([
            'slug' => 'harum-8708', 'name_bn' => 'harum', 'name_en' => 'Harum',
            'icon' => 'category', 'sort_order' => 30, 'is_active' => true,
        ]);
        $listing = Listing::factory()->create(['category_id' => $junk->id]);

        $this->seed(CategorySeeder::class);

        $this->assertDatabaseMissing('categories', ['slug' => 'harum-8708']);
        $this->assertSame(Category::where('slug', 'others')->value('id'), $listing->fresh()->category_id);
    }

    public function test_keeps_admin_made_bengali_categories(): void
    {
        $mine = Category::create([
            'slug' => 'school-bag', 'name_bn' => 'স্কুল ব্যাগ', 'name_en' => 'School Bag',
            'icon' => 'backpack', 'sort_order' => 31, 'is_active' => true,
        ]);

        $this->seed(CategorySeeder::class);

        $this->assertDatabaseHas('categories', ['id' => $mine->id, 'name_bn' => 'স্কুল ব্যাগ']);
    }
}
