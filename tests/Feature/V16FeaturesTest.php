<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\District;
use App\Models\Listing;
use App\Models\ListingThank;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * v16 — দাতা প্রোফাইল ও দোয়ার সংখ্যা, একাধিক হস্তান্তর ধরন, অবস্থান ক্যাসকেড,
 * দূরত্ব, ফন্ট/SEO/বিজ্ঞাপন সেটিংস, ব্যাকআপ প্যানেল ও লগইন পদ্ধতি।
 */
class V16FeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\GeoSeeder::class);
    }

    private function admin(): User
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        return $admin;
    }

    public function test_gift_card_links_to_public_donor_profile_and_shows_thanks_total(): void
    {
        $donor = User::factory()->create(['name' => 'রহিম মিয়া', 'status' => 'active']);
        $listing = Listing::factory()->create([
            'donor_id' => $donor->id,
            'status' => 'approved',
            'approved_at' => now(),
            'thanks_count' => 0,
        ]);

        $viewer = User::factory()->create();
        ListingThank::create(['listing_id' => $listing->id, 'user_id' => $viewer->id]);

        $html = $this->get('/explore')->assertOk()->getContent();

        $this->assertStringContainsString(route('donors.show', $donor), $html, 'কার্ডে দাতার প্রোফাইল লিংক থাকবে');
        $this->assertStringContainsString('দোয়া', $html, 'কার্ডে দোয়ার সংখ্যা দেখা যাবে');
    }

    public function test_public_donor_profile_shows_contributions_and_thanks(): void
    {
        $donor = User::factory()->create([
            'name' => 'করিম সাহেব',
            'status' => 'active',
            'bio' => 'ঘরের পুরোনো জিনিস নতুন করে দিতে ভালোবাসি।',
        ]);

        $gift = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved', 'approved_at' => now()]);
        $receiver = User::factory()->create();
        ListingThank::create(['listing_id' => $gift->id, 'user_id' => $receiver->id, 'note' => 'আল্লাহ আপনার মঙ্গল করুন।']);

        $this->get(route('donors.show', $donor))
            ->assertOk()
            ->assertSee('করিম সাহেব')
            ->assertSee('দোয়ার দেয়াল')
            ->assertSee('মোট দান')
            ->assertSee('ঘরের পুরোনো জিনিস নতুন করে দিতে ভালোবাসি।');
    }

    public function test_donor_thanks_count_aggregates_every_gift(): void
    {
        $donor = User::factory()->create(['status' => 'active']);
        $a = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved']);
        $b = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved']);

        foreach ([$a, $b] as $listing) {
            foreach (User::factory()->count(2)->create() as $u) {
                ListingThank::create(['listing_id' => $listing->id, 'user_id' => $u->id]);
            }
        }

        $this->assertSame(4, $donor->fresh()->thanksReceivedCount());
    }

    public function test_thanks_toggle_keeps_counter_column_in_sync(): void
    {
        $donor = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved', 'thanks_count' => 0]);
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('thanks.toggle', $listing))->assertOk()->assertJson(['thanked' => true, 'count' => 1]);
        $this->assertSame(1, $listing->fresh()->thanks_count);

        $this->actingAs($user)->postJson(route('thanks.toggle', $listing))->assertOk()->assertJson(['count' => 0]);
        $this->assertSame(0, $listing->fresh()->thanks_count);
    }

    public function test_donor_can_pick_multiple_handover_modes_and_person_to_person(): void
    {
        $donor = User::factory()->create();
        $category = Category::first();
        $district = District::first();

        $this->actingAs($donor)->post(route('listings.store'), [
            'title' => 'পুরোনো সাইকেল ভালো অবস্থায়',
            'description' => 'সাইকেলটি প্রায় তিন বছর ব্যবহার করা, ব্রেক ঠিক আছে এবং চাকাও ভালো।',
            'category_id' => $category->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'handover_modes' => ['safe_hub', 'courier', 'pickup'],
            'person_to_person' => 1,
            'district_id' => $district?->id,
        ])->assertRedirect();

        $listing = Listing::where('title', 'পুরোনো সাইকেল ভালো অবস্থায়')->firstOrFail();

        $this->assertSame(['safe_hub', 'courier', 'pickup'], $listing->handover_modes);
        $this->assertTrue($listing->person_to_person);
        $this->assertTrue($listing->accepts_pickup);
        $this->assertTrue($listing->supportsPersonToPerson());
    }

    public function test_legacy_single_handover_mode_still_maps_to_modes(): void
    {
        $listing = Listing::factory()->create(['handover_mode' => 'courier', 'handover_modes' => null]);

        $this->assertSame(['courier'], $listing->handoverModes());
    }

    public function test_explore_filters_by_any_of_the_handover_modes(): void
    {
        Listing::factory()->create([
            'status' => 'approved', 'approved_at' => now(),
            'handover_modes' => ['safe_hub', 'pickup'], 'handover_mode' => 'safe_hub',
            'title' => 'গ্রহীতা নিজে এসে নেবে এমন উপহার',
        ]);
        Listing::factory()->create([
            'status' => 'approved', 'approved_at' => now(),
            'handover_modes' => ['courier'], 'handover_mode' => 'courier',
            'title' => 'শুধু কুরিয়ারে পাঠানো উপহার',
        ]);

        $html = $this->get('/explore?handover=pickup')->assertOk()->getContent();
        $this->assertStringContainsString('গ্রহীতা নিজে এসে নেবে এমন উপহার', $html);
        $this->assertStringNotContainsString('শুধু কুরিয়ারে পাঠানো উপহার', $html);
    }

    public function test_distance_is_calculated_and_sorted_when_coordinates_are_given(): void
    {
        $near = Listing::factory()->create([
            'status' => 'approved', 'approved_at' => now(),
            'lat' => 23.8103, 'lng' => 90.4125, 'title' => 'কাছে থাকা উপহার',
        ]);
        $far = Listing::factory()->create([
            'status' => 'approved', 'approved_at' => now(),
            'lat' => 22.3569, 'lng' => 91.7832, 'title' => 'দূরে থাকা উপহার',
        ]);

        $this->assertLessThan(5, Listing::distanceKm(23.81, 90.41, $near->lat, $near->lng));
        $this->assertGreaterThan(100, Listing::distanceKm(23.81, 90.41, $far->lat, $far->lng));

        $html = $this->get('/explore?lat=23.8103&lng=90.4125&sort=distance')->assertOk()->getContent();
        $this->assertStringContainsString('কিমি', $html);
        $this->assertLessThan(strpos($html, 'দূরে থাকা উপহার'), strpos($html, 'কাছে থাকা উপহার'));
    }

    public function test_home_has_no_automatic_location_bar_popup_or_gps_prompt(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // No unsolicited location UI under the homepage navbar; GPS must require an explicit action.
        $this->assertStringNotContainsString('hibaGeoBar(', $html);
        $this->assertStringNotContainsString('কাছের উপহারের দূরত্ব দেখতে অনুমতি দিন', $html);
        $this->assertStringNotContainsString('hibaLocation(', $html);
        $this->assertStringNotContainsString('hiba-loc-btn', $html);
    }

    public function test_location_picker_is_user_triggered_and_explore_has_a_clear_control(): void
    {
        $html = $this->get('/explore')->assertOk()->getContent();

        $this->assertStringContainsString('hibaLocation()', $html);
        $this->assertStringContainsString('data-open-location-picker', $html);
        $this->assertStringNotContainsString('geo.modal_autoopen', $html);
        $this->assertStringNotContainsString('if (autoAsk)', $html);
    }

    public function test_pwa_single_install_action_is_centered_and_touch_sized(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('flex flex-wrap justify-center gap-2 pt-1', $html);
        $this->assertStringContainsString('inline-flex min-h-11 items-center justify-center gap-1.5', $html);
    }

    public function test_listing_create_page_has_full_location_cascade(): void
    {
        $donor = User::factory()->create();

        $this->actingAs($donor)->get(route('listings.create'))
            ->assertOk()
            ->assertSee('name="division_id"', false)
            ->assertSee('name="district_id"', false)
            ->assertSee('name="upazila_id"', false)
            ->assertSee('name="union_id"', false)
            ->assertSee('আমার এলাকা শনাক্ত করুন')
            ->assertSee('name="handover_modes[]"', false)
            ->assertSee('ব্যক্তি-থেকে-ব্যক্তি');
    }

    public function test_cascade_endpoints_return_bengali_names(): void
    {
        $division = \App\Models\Division::first();
        $this->getJson('/location/divisions')->assertOk()->assertJsonStructure([['id', 'name_bn']]);

        if ($division) {
            $this->getJson('/location/districts/' . $division->id)->assertOk();
        }
    }

    public function test_admin_can_change_site_font_and_it_applies(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/settings/font')->assertOk()->assertSee('ফন্ট');

        $this->actingAs($admin)->put('/admin/settings/font', [
            'font_family' => 'Kalpurush',
            'font_heading_family' => 'SolaimanLipi',
            'font_size_scale' => '1.05',
            'font_load_google' => '1',
        ])->assertRedirect();

        $this->assertSame('Kalpurush', \App\Support\Settings::get('font.family'));

        $css = \App\Support\Theme::css();
        $this->assertStringContainsString('Kalpurush', $css);
        $this->assertStringContainsString('SolaimanLipi', $css);
    }



    public function test_alpine_and_hidden_panels_are_hidden_before_javascript_initializes(): void
    {
        $publicHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('[x-cloak], [hidden]', $publicHtml);
        $this->assertStringContainsString('display: none !important', $publicHtml);

        $member = User::factory()->create(['status' => 'active']);
        $memberHtml = $this->actingAs($member)->get('/handovers')->assertOk()->getContent();
        $this->assertStringContainsString('[x-cloak], [hidden]', $memberHtml);
        $this->assertStringContainsString('display: none !important', $memberHtml);

        $adminHtml = $this->actingAs($this->admin())->get('/admin/settings/language')->assertOk()->getContent();
        $this->assertStringContainsString('[x-cloak], [hidden]', $adminHtml);
        $this->assertStringContainsString('display: none !important', $adminHtml);
    }

    public function test_admin_font_family_loads_on_public_and_member_layouts(): void
    {
        \App\Support\Settings::put('font.family', 'Kalpurush', 'font');
        \App\Support\Settings::put('font.heading_family', 'SolaimanLipi', 'font');
        \App\Support\Settings::put('font.load_google', '1', 'font');

        $publicHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('fonts.googleapis.com/css2?family=Kalpurush', $publicHtml);
        $this->assertStringContainsString('family=SolaimanLipi:wght@600;700', $publicHtml);

        $member = User::factory()->create(['status' => 'active']);
        $memberHtml = $this->actingAs($member)->get('/handovers')->assertOk()->getContent();
        $this->assertStringContainsString('fonts.googleapis.com/css2?family=Kalpurush', $memberHtml);
        $this->assertStringContainsString('family=SolaimanLipi:wght@600;700', $memberHtml);
        $this->assertStringContainsString('--font-body:"Kalpurush"', $memberHtml);
    }

    public function test_admin_can_choose_site_timezone_and_dhaka_is_the_default(): void
    {
        $this->assertSame('Asia/Dhaka', \App\Support\Settings::DEFAULTS['lang.timezone']);
        $previousTimezone = config('app.timezone');
        $previousPhpTimezone = date_default_timezone_get();
        $admin = $this->admin();
        try {
            $this->actingAs($admin)->get('/admin/settings/language')
                ->assertOk()
                ->assertSee('Asia/Dhaka')
                ->assertSee('UTC+06:00 (GMT+6)');

            $this->actingAs($admin)->put('/admin/settings/language', ['lang_timezone' => 'Asia/Kolkata'])
                ->assertRedirect();
            $this->assertSame('Asia/Kolkata', \App\Support\Settings::get('lang.timezone'));

            $this->actingAs($admin)->get('/handovers')->assertOk();
            $this->assertSame('Asia/Kolkata', config('app.timezone'));
            $this->assertSame('Asia/Kolkata', date_default_timezone_get());

            $this->actingAs($admin)->put('/admin/settings/language', ['lang_timezone' => 'Invalid/Timezone'])
                ->assertSessionHasErrors('lang_timezone');
            $this->assertSame('Asia/Kolkata', \App\Support\Settings::get('lang.timezone'));
        } finally {
            config(['app.timezone' => $previousTimezone]);
            date_default_timezone_set($previousPhpTimezone);
            \App\Support\Settings::forget('lang.timezone');
        }
    }

    public function test_font_default_is_noto_sans_bengali(): void
    {
        $this->assertSame('Noto Sans Bengali', \App\Support\Settings::DEFAULTS['font.family']);
    }

    public function test_home_social_share_title_and_description_are_admin_configurable(): void
    {
        \App\Support\Settings::put('seo.social_title', 'ফ্রি শেয়ার বিডি — উপহার নিন, দিন', 'seo');
        \App\Support\Settings::put('seo.social_description', 'FreeShareBD-এ বিনামূল্যে উপহার দিন ও নিন।', 'seo');

        $this->actingAs($this->admin())->get('/admin/settings/seo')
            ->assertOk()
            ->assertSee('seo_social_title')
            ->assertSee('seo_social_description');

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('<meta property="og:title" content="ফ্রি শেয়ার বিডি — উপহার নিন, দিন">', $html);
        $this->assertStringContainsString('<meta name="twitter:title" content="ফ্রি শেয়ার বিডি — উপহার নিন, দিন">', $html);
        $this->assertStringContainsString('<meta property="og:description" content="FreeShareBD-এ বিনামূল্যে উপহার দিন ও নিন।">', $html);
        $this->assertStringContainsString('<meta name="twitter:description" content="FreeShareBD-এ বিনামূল্যে উপহার দিন ও নিন।">', $html);
    }

    public function test_seo_meta_and_sitemap_are_served(): void
    {
        Listing::factory()->create(['status' => 'approved', 'approved_at' => now()]);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('og:title', $html);
        $this->assertStringContainsString('application/ld+json', $html);
        $this->assertStringContainsString('rel="canonical"', $html);

        $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset', false);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap', false);
    }

    public function test_ad_code_slots_render_when_admin_fills_them(): void
    {
        \App\Support\Settings::put('ad.code_sidebar', '<div id="my-ad-slot">বিজ্ঞাপন</div>', 'ads');

        $html = $this->get('/explore')->assertOk()->getContent();
        $this->assertStringContainsString('my-ad-slot', $html);
    }

    public function test_adsense_head_code_renders(): void
    {
        \App\Support\Settings::put('ad.adsense_client', 'ca-pub-1234567890123456', 'ads');

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('ca-pub-1234567890123456', $html);
        $this->assertStringContainsString('pagead2.googlesyndication.com', $html);
    }

    public function test_admin_backup_panel_creates_and_lists_backup(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/maintenance')->assertOk()->assertSee('ব্যাকআপ');

        $this->actingAs($admin)->post('/admin/maintenance/backup')->assertRedirect();
        $this->assertNotEmpty(glob(storage_path('app/backups/*.zip')));

        foreach (glob(storage_path('app/backups/*.zip')) as $file) {
            @unlink($file);
        }
    }

    public function test_admin_can_clear_cache_from_panel(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/maintenance/clear-cache', ['what' => 'view'])
            ->assertRedirect();
    }

    public function test_otp_only_login_shows_phone_form_directly_on_login_page(): void
    {
        \App\Support\Settings::put('auth.otp_only', '1', 'auth');

        $this->get('/login')
            ->assertOk()
            ->assertSee('name="phone"', false)
            ->assertSee('OTP কোড পাঠান')
            ->assertDontSee('id="password"', false);
    }

    public function test_disabled_password_login_has_no_notice_and_keeps_otp_option(): void
    {
        \App\Support\Settings::put('auth.password', '0', 'auth');
        \App\Support\Settings::put('auth.otp', '1', 'auth');
        \App\Support\Settings::put('auth.otp_only', '0', 'auth');
        \App\Support\Settings::put('auth.google_only', '0', 'auth');

        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringNotContainsString('পাসওয়ার্ড লগইন বন্ধ রাখা হয়েছে — নিচের অপশন ব্যবহার করুন।', $html);
        $this->assertStringNotContainsString('id="password"', $html);
        $this->assertStringContainsString('data-otp-flow', $html);
        $this->assertStringContainsString('OTP কোড পাঠান', $html);
    }

    public function test_login_register_tabs_auto_hide_for_passwordless_login_and_admin_can_override(): void
    {
        \App\Support\Settings::put('auth.password', '0', 'auth');
        \App\Support\Settings::put('auth.otp', '1', 'auth');
        \App\Support\Settings::put('auth.otp_only', '0', 'auth');
        \App\Support\Settings::put('auth.google_only', '0', 'auth');
        \App\Support\Settings::put('auth.login_tabs_visibility', 'auto', 'auth');

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('role="tablist"', false)
            ->assertSee('OTP কোড পাঠান');

        \App\Support\Settings::put('auth.login_tabs_visibility', 'show', 'auth');
        $this->get('/login')->assertOk()->assertSee('role="tablist"', false);

        \App\Support\Settings::put('auth.login_tabs_visibility', 'hide', 'auth');
        $this->get('/login')->assertOk()->assertDontSee('role="tablist"', false);
    }

    public function test_login_page_hides_google_button_until_client_id_is_set(): void
    {
        \App\Support\Settings::put('auth.google', '1', 'auth');
        \App\Support\Settings::put('auth.google_client_id', '', 'auth');

        $this->get('/login')->assertOk()->assertDontSee('Google দিয়ে লগইন');

        \App\Support\Settings::put('auth.google_client_id', 'abc.apps.googleusercontent.com', 'auth');
        $this->get('/login')->assertOk()->assertSee('Google দিয়ে লগইন');
    }

    public function test_google_option_precedes_direct_otp_form_when_both_are_enabled(): void
    {
        \App\Support\Settings::put('auth.google', '1', 'auth');
        \App\Support\Settings::put('auth.google_client_id', 'abc.apps.googleusercontent.com', 'auth');
        \App\Support\Settings::put('auth.otp', '1', 'auth');
        \App\Support\Settings::put('auth.otp_only', '0', 'auth');

        $html = $this->get('/login')->assertOk()->getContent();
        $google = strpos($html, 'Google দিয়ে লগইন');
        $otp = strpos($html, 'মোবাইল নম্বর দিয়ে OTP লগইন');

        $this->assertNotFalse($google);
        $this->assertNotFalse($otp);
        $this->assertLessThan($otp, $google, 'Google অপশনটি সরাসরি OTP ফর্মের আগে থাকবে');
        $this->assertStringContainsString(route('otp.send'), $html);
        $this->assertStringContainsString('data-otp-verify-form', $html);
    }

    public function test_google_login_is_disabled_when_admin_turns_it_off(): void
    {
        \App\Support\Settings::put('auth.google', '0', 'auth');
        $this->get('/auth/google')->assertNotFound();
    }

    public function test_register_can_be_closed_from_admin(): void
    {
        \App\Support\Settings::put('features.registration', '0', 'features');

        $this->get('/register')->assertNotFound();

        \App\Support\Settings::put('features.registration', '1', 'features');
        $this->get('/register')->assertOk();
    }
}
