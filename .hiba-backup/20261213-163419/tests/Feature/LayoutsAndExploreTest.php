<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\HomeLayouts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** v15: চার লেআউট আলাদা, হোমের কনটেইনার ঠিক, explore-এর ফিল্টার পূর্ণ */
class LayoutsAndExploreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
    }

    public function test_marketplace_and_impact_have_no_sections_in_common_except_intent(): void
    {
        $mp = array_column(HomeLayouts::sections('marketplace'), 'key');
        $impact = array_column(HomeLayouts::sections('impact'), 'key');

        // v25.2 — ক্যাটাগরি হিরোর নিচে সব লেআউটেই থাকে (ব্যবহারকারীর নির্দেশ: টগল বাদ, সবসময় দেখা যাবে)
        $common = array_values(array_intersect($mp, $impact));
        $this->assertSame(['categories'], $common, 'শুধু ক্যাটাগরি-তালিকাই সব লেআউটে কমন');

        // দেশটাই আলাদা: মার্কেটপ্লেস = ফিল্টার + গ্রিড, ইমপ্যাক্ট = গল্প + সংখ্যা
        $this->assertContains('filters', $mp);
        $this->assertContains('grid', $mp);
        $this->assertNotContains('stories', $mp);
        $this->assertContains('stories', $impact);
        $this->assertNotContains('grid', $impact);
    }

    public function test_every_layout_renders_without_overflow_markers(): void
    {
        Listing::factory()->count(10)->create(['status' => 'approved', 'approved_at' => now()]);

        foreach (array_keys(HomeLayouts::LAYOUTS) as $layout) {
            \App\Support\Settings::put('home.layout', $layout, 'home');
            $html = $this->get('/')->assertOk()->getContent();

            $this->assertStringContainsString('data-home-layout="' . $layout . '"', $html);

            // প্রতিটি হোম-সেকশন .shell কনটেইনারের ভেতরে — গ্রিড আর দুই পাশে কাটবে না
            $this->assertStringNotContainsString('<section class="max-w-7xl', $html);
        }
    }

    public function test_explore_filters_by_handover_mode_and_condition(): void
    {
        $cat = Category::where('slug', 'books')->firstOrFail();
        Listing::factory()->create(['status' => 'approved', 'approved_at' => now(), 'title' => 'কুরিয়ারে পাঠানো বই', 'category_id' => $cat->id, 'handover_mode' => 'courier', 'condition' => 'like_new']);
        Listing::factory()->create(['status' => 'approved', 'approved_at' => now(), 'title' => 'হাবে নেওয়া বই', 'category_id' => $cat->id, 'handover_mode' => 'safe_hub', 'condition' => 'good']);

        $this->get('/explore?handover=courier')
            ->assertOk()
            ->assertSee('কুরিয়ারে পাঠানো বই')
            ->assertDontSee('হাবে নেওয়া বই');

        $this->get('/explore?condition=good')
            ->assertOk()
            ->assertSee('হাবে নেওয়া বই')
            ->assertDontSee('কুরিয়ারে পাঠানো বই');
    }

    public function test_explore_shows_active_filter_chips_and_count(): void
    {
        $this->get('/explore?q=কম্বল&category=winter&handover=safe_hub')
            ->assertOk()
            ->assertSee('ফিল্টার')
            ->assertSee('“কম্বল”', false)
            ->assertSee('শীতবস্ত্র');
    }

    public function test_explore_page_has_mobile_filter_toggle(): void
    {
        $this->get('/explore')->assertOk()->assertSee('explore-filters', false);
    }

    public function test_home_stats_are_not_inflated(): void
    {
        Listing::factory()->count(4)->create(['status' => 'approved', 'approved_at' => now()]);
        User::factory()->count(3)->create();

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('১,৪৮', $html); // পুরোনো +1480 বাদ
        $this->assertStringNotContainsString('৩,১২', $html); // পুরোনো +3120 বাদ
    }
}
