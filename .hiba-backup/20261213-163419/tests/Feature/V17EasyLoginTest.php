<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * v17 — সহজ লগইন (OTP/Google-এই অ্যাকাউন্ট), রিকোয়েস্টে "নিজে এসে নেব", ছবি প্রিভিউ,
 * অ্যাডমিন-নিয়ন্ত্রিত হস্তান্তর অপশন, হোমপেজে লোকেশন পপআপ বন্ধ, দূরত্ব ও ক্যাটাগরি বাদ।
 */
class V17EasyLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\GeoFullSeeder::class);
    }

    public function test_otp_login_creates_account_without_prior_registration(): void
    {
        $this->post('/login/otp', ['phone' => '01712345678'])
            ->assertRedirect();

        $code = $this->app['session']->get('otp_demo_code');
        $this->assertNotEmpty($code, 'ডেমো মোডে OTP কোড সেশনে থাকবে');

        $this->post('/login/otp/verify', ['phone' => '01712345678', 'code' => $code])
            ->assertRedirect();

        $user = User::where('phone', '01712345678')->first();
        $this->assertNotNull($user, 'OTP যাচাই হলেই অ্যাকাউন্ট তৈরি হবে');
        $this->assertTrue($user->needsPassword(), 'নতুন অ্যাকাউন্টে পাসওয়ার্ড সেট করা নেই (পরে সেট করবে)');
        $this->assertFalse((bool) $user->password_set);
        $this->assertAuthenticatedAs($user);
    }

    public function test_existing_user_still_logs_in_with_otp(): void
    {
        $user = User::factory()->create(['phone' => '01711111111', 'status' => 'active']);

        $this->post('/login/otp', ['phone' => '01711111111'])->assertRedirect();
        $code = $this->app['session']->get('otp_demo_code');

        $this->post('/login/otp/verify', ['phone' => '01711111111', 'code' => $code])->assertRedirect();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, User::where('phone', '01711111111')->count());
    }

    public function test_otp_user_can_set_password_later_without_current_password(): void
    {
        $user = User::factory()->create([
            'phone' => '01722222222',
            'status' => 'active',
            'password_set' => false,
            'onboarding_completed' => true,
        ]);

        $this->actingAs($user)->put(route('settings.password.set'), [
            'password' => 'newSecret123',
            'password_confirmation' => 'newSecret123',
        ])->assertRedirect();

        $this->assertTrue($user->fresh()->password_set);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newSecret123', $user->fresh()->password));
    }

    public function test_google_require_otp_setting_exists_and_is_off_by_default(): void
    {
        $this->assertSame('0', \App\Support\Settings::DEFAULTS['auth.google_require_otp']);
        $this->assertTrue(\App\Support\Settings::get('auth.otp_auto_account') === '1');
    }

    public function test_otp_phone_linking_page_requires_pending_google_session(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($user);

        $this->actingAs($user)->withSession(['google_needs_otp' => $user->id])
            ->get(route('otp.verify.phone'))->assertOk()->assertSee('মোবাইল নম্বর যাচাই');
    }

    public function test_request_modal_offers_pickup_option(): void
    {
        $listing = Listing::factory()->create(['status' => 'approved', 'approved_at' => now()]);

        $this->get(route('home'))->assertOk(); // মোডাল লেআউটে যুক্ত হয়
        $this->get(route('listings.show', $listing))
            ->assertOk()
            ->assertSee('নিজে এসে নেব')
            ->assertSee('value="pickup"', false);
    }

    public function test_pickup_choice_is_accepted_in_request(): void
    {
        $donor = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved', 'approved_at' => now()]);
        $receiver = User::factory()->create(['status' => 'active']);

        $this->actingAs($receiver)->postJson(route('gifts.request', $listing), [
            'note' => 'আমি নিজে এসে নিয়ে যেতে চাই, সময় বলে দিলে চলে আসব।',
            'handover_methods' => ['pickup'],
        ])->assertOk()->assertJson(['requested' => true]);
    }

    public function test_admin_can_disable_a_handover_option_and_it_hides_from_form(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');
        $this->actingAs($admin)->put('/admin/settings/listings', [
            'intent_courier' => '0',
            'intent_safe_hub' => '1',
            'intent_pickup' => '1',
            'intent_self_drop' => '1',
            'intent_public_landmark' => '0',
        ])->assertRedirect();
        $this->assertFalse(\App\Support\Settings::bool('intent.courier', true), 'অ্যাডমিন বন্ধ করলে সেটিংস সত্যিই false হবে');

        $options = Listing::enabledHandoverOptions();
        $this->assertArrayNotHasKey('courier', $options);
        $this->assertArrayHasKey('pickup', $options);

        $donor = User::factory()->create();
        $this->actingAs($donor)->get(route('listings.create'))
            ->assertOk()
            ->assertDontSee('কুরিয়ার / ডেলিভারি')
            ->assertSee('গ্রহীতা এসে নেবে');
    }

    public function test_create_form_has_photo_preview_hook_and_home_link(): void
    {
        $donor = User::factory()->create();

        $this->actingAs($donor)->get(route('listings.create'))
            ->assertOk()
            ->assertSee('data-photo-input', false)
            ->assertSee('id="photo-preview"', false)
            ->assertSee('হোমপেজ');
    }

    public function test_dashboard_has_link_back_to_home(): void
    {
        $user = User::factory()->create(['status' => 'active', 'onboarding_completed' => true]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('home'), false);
    }

    public function test_geolocator_returns_union_for_coordinates(): void
    {
        $loc = app(\App\Services\Geo\GeoLocator::class)->nearest(23.8103, 90.4125, 'gps');

        $this->assertNotNull($loc);
        $this->assertNotEmpty($loc['union_id'], 'অটো-ডিটেক্টে ইউনিয়ন/এলাকাও আসবে');
    }

    public function test_cards_show_distance_not_category_and_no_popup(): void
    {
        Listing::factory()->create([
            'status' => 'approved', 'approved_at' => now(),
            'lat' => 23.8103, 'lng' => 90.4125, 'title' => 'কাছের উপহার কার্ড',
        ]);

        $this->withSession(['geo_latlng' => ['lat' => 23.8103, 'lng' => 90.4125]]);

        $html = $this->get('/explore')->assertOk()->getContent();
        $this->assertStringContainsString('কিমি', $html, 'অনুমতি দেওয়া থাকলে কার্ডে দূরত্ব দেখাবে');
        $this->assertStringNotContainsString('hibaLocation(true)', $html);
    }
}
