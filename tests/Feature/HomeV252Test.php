<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\Story;
use App\Models\User;
use App\Models\Wish;
use App\Support\HomeLayouts;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * v25.2 — হোমপেজের ক্যাটাগরি (টগল ছাড়া), প্রতি-থিম আলাদা সেটিংস,
 * মোবাইল হেডার ও চ্যাট ডক-এর অবস্থান, এবং ম্যাপের পূর্ণ-জুম টাইল।
 */
class HomeV252Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        Settings::resetFake();
    }

    private function admin(): User
    {
        $u = User::factory()->create();
        $u->syncRoles(['super-admin']);

        return $u;
    }

    public function test_categories_are_always_visible_without_toggle(): void
    {
        $html = $this->get('/?locale=bn')->assertOk()->getContent();

        $this->assertStringContainsString('id="home-categories"', $html, 'ক্যাটাগরি সেকশন হোমপেজে থাকতে হবে');
        $this->assertStringContainsString('data-home-category=', $html, 'ক্যাটাগরি কার্ড দেখাতে হবে');

        // টগল/কলাপ্স আর নেই — সেকশনের ভেতরে কোনো বাটন থাকবে না
        $start = strpos($html, 'id="home-categories"');
        $chunk = substr($html, $start, 6000);
        $end = strpos($chunk, '</section>');
        $inner = substr($chunk, 0, $end ?: 6000);
        $this->assertStringNotContainsString('<button', $inner, 'ক্যাটাগরি সেকশনে টগল বাটন থাকবে না');
        $this->assertStringNotContainsString('x-collapse', $inner, 'কলাপ্স ডিরেক্টিভ থাকবে না');
        $this->assertStringNotContainsString('hibaCategories', $inner, 'পুরোনো টগল-স্ক্রিপ্ট থাকবে না');
    }

    public function test_categories_section_exists_in_every_layout(): void
    {
        foreach (array_keys(HomeLayouts::LAYOUTS) as $layout) {
            $keys = array_column(HomeLayouts::sections($layout), 'key');
            $this->assertContains('categories', $keys, "{$layout} লেআউটে ক্যাটাগরি সেকশন থাকতে হবে");
        }
    }

    public function test_each_layout_keeps_its_own_settings(): void
    {
        $admin = $this->admin();

        // ক্লাসিক থিমে ক্যাটাগরি সংখ্যা ৬ ও সাজ chips
        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'classic',
            'settings' => [
                'home.categories_count' => 6,
                'home.categories_style' => 'chips',
                'home.bg_color' => '#f0f7f4',
            ],
        ])->assertRedirect('/admin/settings/home?layout=classic');

        // অন্য থিম (civic) — ২০ ও list
        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'civic',
            'settings' => [
                'home.categories_count' => 20,
                'home.categories_style' => 'list',
                'home.bg_color' => '#fff7f0',
            ],
        ])->assertRedirect('/admin/settings/home?layout=civic');

        // দুই থিমের মান আলাদা রাখা হয়েছে
        $this->assertSame(6, (int) HomeLayouts::settingFor('classic', 'home.categories_count'));
        $this->assertSame(20, (int) HomeLayouts::settingFor('civic', 'home.categories_count'));
        $this->assertSame('chips', HomeLayouts::settingFor('classic', 'home.categories_style'));
        $this->assertSame('list', HomeLayouts::settingFor('civic', 'home.categories_style'));
        $this->assertSame('#fff7f0', HomeLayouts::settingFor('civic', 'home.bg_color'));
    }

    public function test_layout_setting_falls_back_to_general_value(): void
    {
        Settings::put('home.categories_count', 9, 'home');

        // কোনো থিম-নির্দিষ্ট মান নেই → সাধারণ মান
        $this->assertSame(9, (int) HomeLayouts::settingFor('impact', 'home.categories_count'));
    }

    public function test_admin_settings_page_is_scoped_to_one_layout(): void
    {
        $html = $this->actingAs($this->admin())
            ->get('/admin/settings/home?layout=classic')->assertOk()->getContent();

        $this->assertStringContainsString('data-component-id="home-layout-picker"', $html, 'থিম বাছাইকারী থাকতে হবে');
        $this->assertStringContainsString('input type="hidden" name="layout" value="classic"', $html);
        $this->assertStringContainsString('sections[hero][visible]', $html, 'ক্লাসিকের সেকশন দেখাতে হবে');
        $this->assertStringNotContainsString('sections[civic_grid][visible]', $html, 'অন্য থিমের সেকশন মিশে যাবে না');
    }

    public function test_saving_home_sections_does_not_touch_other_layouts(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'classic',
            'sections' => ['hero' => ['visible' => '1', 'order' => 1], 'categories' => ['visible' => '1', 'order' => 2]],
        ])->assertRedirect();

        $this->assertNotNull(\App\Models\PlatformSetting::find('home.sections.classic'));
        $this->assertNull(\App\Models\PlatformSetting::find('home.sections.civic'), 'civic থিম অক্ষত থাকবে');
    }

    public function test_admin_can_configure_home_listing_count_and_wish_placement(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'classic',
            'settings' => [
                'home.listings_count' => 7,
                'home.wishes_count' => 4,
                'home.hubs_count' => 5,
                'home.stories_count' => 6,
                'home.wishes_location' => 'both',
            ],
            'sections' => [
                'hero' => ['visible' => '1', 'order' => 0],
                'wishes' => ['visible' => '1', 'order' => 4],
            ],
        ])->assertRedirect('/admin/settings/home?layout=classic');

        $this->assertSame(7, (int) HomeLayouts::settingFor('classic', 'home.listings_count'));
        $this->assertSame(5, (int) HomeLayouts::settingFor('classic', 'home.hubs_count'));
        $this->assertSame(6, (int) HomeLayouts::settingFor('classic', 'home.stories_count'));
        $this->assertSame(4, (int) setting('home.wishes_count'));
        $this->assertSame('both', setting('home.wishes_location'));
        $this->assertStringContainsString('কমিউনিটি উইশলিস্ট', implode(' ', array_column(HomeLayouts::sections('classic'), 'label')));
    }

    public function test_home_listing_count_setting_limits_the_home_feed(): void
    {
        Settings::put('home.listings_count', 5, 'home');
        Listing::factory()->count(7)->create();

        $this->assertCount(5, HomeLayouts::data()['feed']);
    }

    public function test_admin_home_hub_and_gratitude_counts_limit_the_visible_cards(): void
    {
        SafeHub::factory()->count(5)->create();
        Story::factory()->count(5)->create(['status' => 'approved']);
        Settings::put(HomeLayouts::keyFor('classic', 'home.hubs_count'), 2, 'home');
        Settings::put(HomeLayouts::keyFor('classic', 'home.stories_count'), 4, 'home');

        $homeData = HomeLayouts::data();

        $this->assertCount(2, $homeData['nearbyHubs']);
        $this->assertCount(2, $homeData['hubs']);
        $this->assertCount(4, $homeData['stories']);
    }

    public function test_wishes_can_be_shown_on_home_or_listing_page_without_exposing_phone(): void
    {
        $requester = User::factory()->create(['phone' => '01712345678']);
        Wish::factory()->create([
            'requester_id' => $requester->id,
            'title' => 'দরকারি বাংলা বই',
            'story' => 'পরিবারের শিশুর পড়াশোনার জন্য কিছু বই দরকার।',
            'is_anonymous' => true,
            'status' => 'open',
        ]);

        Settings::put('home.wishes_location', 'home', 'home');
        $homeResponse = $this->get('/?locale=bn')->assertOk()->assertSee('দরকারি বাংলা বই');
        $homeHtml = $homeResponse->getContent();
        $wishStart = strpos($homeHtml, 'দরকারি বাংলা বই');
        $this->assertNotFalse($wishStart);
        $this->assertStringNotContainsString('01712345678', substr($homeHtml, max(0, $wishStart - 700), 1400));
        $this->get('/explore')->assertOk()->assertDontSee('দরকারি বাংলা বই');

        Settings::put('home.wishes_location', 'listings', 'home');
        $this->get('/?locale=bn')->assertOk()->assertDontSee('দরকারি বাংলা বই');
        $exploreResponse = $this->get('/explore')->assertOk()->assertSee('দরকারি বাংলা বই');
        $exploreHtml = $exploreResponse->getContent();
        $wishStart = strpos($exploreHtml, 'দরকারি বাংলা বই');
        $this->assertNotFalse($wishStart);
        $this->assertStringNotContainsString('01712345678', substr($exploreHtml, max(0, $wishStart - 700), 1400));
    }

    public function test_mobile_header_hides_profile_messages_and_language_icons(): void
    {
        $html = $this->actingAs(User::factory()->create())->get('/?locale=en')->assertOk()->getContent();

        // আইকনগুলো ডেস্কটপের জন্যই — মোবাইলে নিচের নেভ/ড্রয়ারে থাকে
        $this->assertMatchesRegularExpression(
            '/hidden lg:inline-flex">\s*<button[^>]*id="hiba-messages-btn"/s',
            $html,
            'হেডারের বার্তা আইকন শুধু বড় পর্দায় দেখাবে'
        );
        $this->assertStringNotContainsString('id="hiba-mobile-messages-btn"', $html, 'ভাসমান চ্যাট বাটন থাকায় নিচের নেভে বার্তা অপশন দরকার নেই');
        $this->assertStringContainsString('aria-label="Open chat"', $html, 'ভাসমান চ্যাট বাটন থাকতে হবে');
        $this->assertStringContainsString('>Me</span>', $html, 'ইংরেজি account label যেন এক অক্ষরের দাগের মতো না দেখায়');
    }

    public function test_chat_dock_sits_above_mobile_bottom_nav(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('#hiba-chat-dock', $css);
        $this->assertStringContainsString('bottom: calc(4.5rem + env(safe-area-inset-bottom))', $css,
            'ডক নিচের নেভের উপরে বসবে');
        $this->assertStringContainsString('@media (min-width: 640px)', $css, 'বড় পর্দায় আগের অবস্থান');
    }

    public function test_map_tiles_request_integer_zoom(): void
    {
        // OSM ভগ্নাংশ জুমে HTTP 400 দেয় — তাই টাইল সবসময় পূর্ণ জুমে আনতে হবে
        $src = file_get_contents(resource_path('views/public/map.blade.php'));

        $this->assertStringContainsString('const tz = TILE_AT(zoom);', $src, 'টাইলের পূর্ণ জুম');
        $this->assertStringContainsString('tile.openstreetmap.org/${tz}/', $src, 'টাইল URL-এ পূর্ণ জুম ব্যবহার হবে');

        $this->get('/map')->assertOk();
    }
}
