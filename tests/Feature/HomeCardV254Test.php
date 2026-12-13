<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\HomeLayouts;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * v25.4 — মোবাইলে কার্ডের অ্যাকশন সারি ভাঙা ঠিক করা, দূরত্বের ব্যাজে আইকন বাদ,
 * আর অ্যাডমিন থেকে হোমপেজের কার্ডের অংশ দেখানো/লুকানো।
 */
class HomeCardV254Test extends TestCase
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

    private function gift(): Listing
    {
        $donor = User::factory()->create(['name' => 'ফাতেমা বেগম']);

        return Listing::factory()->create([
            'donor_id' => $donor->id,
            'category_id' => Category::first()->id,
            'status' => 'approved',
            'approved_at' => now(),
            'lat' => 23.81,
            'lng' => 90.41,
            'title' => 'শীতে কম্বল',
        ]);
    }

    public function test_distance_badge_has_no_icon_and_hides_until_known(): void
    {
        $listing = $this->gift();

        $html = $this->actingAs(User::factory()->create())->get('/?locale=bn')->assertOk()->getContent();

        // কার্ডের ভেতরের ব্যাজটাই দেখি (স্ক্রিপ্টের ভেতরের উল্লেখ নয়)
        $start = strpos($html, 'class="distance-badge');
        $this->assertNotFalse($start, 'দূরত্বের ব্যাজ থাকতে হবে');
        $chunk = substr($html, $start - 300, 1200);

        $this->assertStringNotContainsString('near_me', $chunk, 'দূরত্বের ব্যাজে আর আইকন নেই');
        // সংখ্যা জানা না থাকলে পুরো ব্যাজই লুকানো — একা “কিমি” কখনো দেখাবে না
        $this->assertMatchesRegularExpression('/distance-badge absolute[^"]*\bhidden\b/', $chunk);
        $this->assertStringContainsString('data-distance-value', $chunk);
        $this->assertStringNotContainsString('distance-only', $chunk, 'ভেতরের আলাদা গেট আর দরকার নেই');
    }

    public function test_card_action_buttons_do_not_shrink_on_small_screens(): void
    {
        $this->gift();

        $html = $this->actingAs(User::factory()->create())->get('/?locale=bn')->assertOk()->getContent();

        // অনুরোধ বাটন কখনো সংকুচিত হবে না (মোবাইলে লেখা ভাঙত)
        $this->assertStringContainsString('whitespace-nowrap', $html);
        $this->assertMatchesRegularExpression('/grow min-w-0 inline-flex items-center justify-center gap-1 rounded-lg whitespace-nowrap/', $html);
        // দোয়া/বুকমার্ক ছোট বর্গাকার আইকন-বাটন
        $this->assertStringContainsString('w-9 sm:w-auto', $html);
        $this->assertStringContainsString('items-stretch gap-1.5 min-w-0', $html);
    }

    public function test_bookmark_sits_on_the_image_not_in_the_button_row(): void
    {
        $this->gift();
        $user = User::factory()->create();

        $html = $this->actingAs($user)->get('/?locale=bn')->assertOk()->getContent();

        // প্রথম কার্ডটা আলাদা করি
        preg_match('/<article.*?<\/article>/s', $html, $m);
        $card = $m[0] ?? '';
        $this->assertNotSame('', $card);

        // বুকমার্ক কার্ডে আছে…
        $this->assertStringContainsString('data-save-btn', $card);
        // …কিন্তু ছবির <a> লিংকের ভেতরে নয় (HTML-এ a-এর ভেতর form চলবে না)
        preg_match('/<a [^>]*class="relative block gift-media.*?<\/a>/s', $card, $imgLink);
        $this->assertNotSame('', $imgLink[0] ?? '');
        $this->assertStringNotContainsString('data-save-btn', $imgLink[0], 'বুকমার্ক ছবির লিংকের ভেতরে থাকতে পারবে না');
        // বাটন-সারিতে বুকমার্ক নেই → মোবাইলে “অনুরোধ” পুরো জায়গা পায়
        preg_match('/<div class="mt-auto flex items-stretch.*?<\/div>/s', $card, $row);
        $this->assertStringNotContainsString('data-save-btn', $row[0] ?? '');
        $this->assertStringContainsString('whitespace-nowrap', $row[0] ?? '');
    }

    public function test_admin_can_hide_parts_of_home_gift_cards(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'civic',
            'settings' => [
                'home.card_donor' => 0,
                'home.card_actions' => 0,
                'home.card_distance' => 0,
                'home.card_title' => 1,
            ],
        ])->assertRedirect();

        // চালু থিম civic ধরে যাচাই
        Settings::put('home.layout', 'civic', 'home');
        $this->assertFalse(HomeLayouts::cardShows('card_donor'));
        $this->assertFalse(HomeLayouts::cardShows('card_actions'));
        $this->assertFalse(HomeLayouts::cardShows('card_distance'));
        $this->assertTrue(HomeLayouts::cardShows('card_title'));
        // যেগুলো পাঠানো হয়নি সেগুলো ডিফল্টে দেখাবে
        $this->assertTrue(HomeLayouts::cardShows('card_new_badge'));
    }

    public function test_hidden_card_parts_disappear_from_home_but_stay_on_explore(): void
    {
        $this->gift();
        $admin = $this->admin();

        // চালু থিম = civic
        \App\Support\Settings::put('home.layout', 'civic', 'home');
        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'civic',
            'settings' => ['home.card_donor' => 0, 'home.card_actions' => 0],
        ])->assertRedirect();

        $home = $this->actingAs(User::factory()->create())->get('/?locale=bn')->assertOk()->getContent();
        $this->assertStringNotContainsString('data-request-btn', $home, 'হোমপেজের কার্ডে অনুরোধ বাটন থাকবে না');
        $this->assertStringNotContainsString('/donors/', $home, 'হোমপেজের কার্ডে দাতার সারি থাকবে না');

        // explore-এ আগের মতোই সব
        $explore = $this->actingAs(User::factory()->create())->get('/explore?locale=bn')->assertOk()->getContent();
        $this->assertStringContainsString('data-request-btn', $explore, 'অন্য পাতায় বাটন আগের মতোই থাকবে');
    }

    public function test_card_flags_default_to_visible_for_old_settings(): void
    {
        // কিছুই সেট না থাকলে সব দেখাও (পুরোনো সাইট অপরিবর্তিত)
        foreach (array_keys(HomeLayouts::CARD_PARTS) as $part) {
            $this->assertTrue(HomeLayouts::cardShows($part), $part . ' ডিফল্টে দেখাতে হবে');
        }
    }

    public function test_admin_page_lists_all_card_parts(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/settings/home')->assertOk()->getContent();

        $this->assertStringContainsString('হোমপেজের উপহার-কার্ড', $html);
        foreach (array_keys(HomeLayouts::CARD_PARTS) as $part) {
            $this->assertStringContainsString('settings[home.' . $part . ']', $html, $part . ' টগল থাকতে হবে');
        }
    }
}
