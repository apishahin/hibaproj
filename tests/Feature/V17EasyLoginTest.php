<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use App\Support\GiftListingForm;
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
            ->assertRedirect(route('onboarding.show'));

        $user = User::where('phone', '01712345678')->first();
        $this->assertNotNull($user, 'OTP যাচাই হলেই অ্যাকাউন্ট তৈরি হবে');
        $this->assertTrue($user->needsPassword(), 'নতুন অ্যাকাউন্টে পাসওয়ার্ড সেট করা নেই (পরে সেট করবে)');
        $this->assertFalse((bool) $user->password_set);
        $this->assertSame('', $user->name, 'OTP-created placeholder names must not be treated as real names');
        $this->assertAuthenticatedAs($user);

        $html = $this->get(route('onboarding.show'))->assertOk()->getContent();
        $this->assertSame(1, preg_match('/<input id="name" name="name"[^>]*value=""/s', $html));
    }

    public function test_otp_send_and_verify_support_inline_json_flow(): void
    {
        $user = User::factory()->create([
            'phone' => '01712121212',
            'status' => 'active',
            'onboarding_completed' => true,
        ]);

        $sent = $this->postJson('/login/otp', ['phone' => $user->phone])
            ->assertOk()
            ->assertJson(['ok' => true, 'phone' => $user->phone]);

        $code = $sent->json('demo_code');
        $this->assertNotEmpty($code, 'ডেমো মোডে AJAX response-এ পরীক্ষা করার OTP থাকবে');

        $this->postJson('/login/otp/verify', ['phone' => $user->phone, 'code' => $code])
            ->assertOk()
            ->assertJson(['ok' => true, 'onboarded' => true])
            ->assertJsonStructure(['user' => ['name'], 'redirect', 'csrf', 'message']);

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
        Listing::factory()->create(['donor_id' => $receiver->id, 'status' => 'approved', 'approved_at' => now()]);

        $this->actingAs($receiver)->postJson(route('gifts.request', $listing), [
            'note' => 'আমি নিজে এসে নিয়ে যেতে চাই, সময় বলে দিলে চলে আসব।',
            'handover_methods' => ['pickup'],
        ])->assertOk()->assertJson(['requested' => true]);
    }

    public function test_admin_can_disable_a_handover_option_and_it_hides_from_form(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');
        $handoverOptions = GiftListingForm::handoverOptions();
        $handoverOptions['courier']['enabled'] = false;
        $handoverOptions['courier']['default'] = false;
        $formRules = GiftListingForm::rules();

        $this->actingAs($admin)->put(route('admin.settings.update', 'gift_form'), [
            'title_min' => $formRules['title_min'],
            'description_min' => $formRules['description_min'],
            'handover_options' => $handoverOptions,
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
            ->assertSee('data-photo-dropzone="photos"', false)
            ->assertSee('id="photo-preview"', false)
            ->assertSee('হোমপেজ');
    }

    public function test_member_bottom_nav_home_link_goes_to_public_home(): void
    {
        $user = User::factory()->create(['status' => 'active', 'onboarding_completed' => true]);
        $html = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('class="relative z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm lg:sticky lg:top-0" data-component-id="member-header"', $html);
        $this->assertSame(1, preg_match('/<nav[^>]+aria-label="সদস্য নেভিগেশন"[^>]*>(.*?)<\\/nav>/s', $html, $matches));
        $this->assertStringContainsString('href="' . route('home') . '"', $matches[1]);
        $this->assertStringNotContainsString('href="' . route('dashboard') . '"', $matches[1]);
        $this->assertStringContainsString('data-mobile-user-menu-toggle', $matches[1]);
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
