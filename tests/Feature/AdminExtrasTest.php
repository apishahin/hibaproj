<?php

namespace Tests\Feature;

use App\Mail\OtpCodeMail;
use App\Models\CmsPage;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** বাকি কাজের টেস্ট: SSLCommerz, OTP ইমেইল/রেজিস্ট্রেশন, CMS ছবি, অ্যালিয়াস, API টোকেন */
class AdminExtrasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@hiba.test')->firstOrFail();
    }

    private function member(): User
    {
        return User::where('email', 'member@hiba.test')->firstOrFail();
    }

    /* ---------------- পেমেন্ট ---------------- */

    public function test_manual_donation_survives_gateway_failure(): void
    {
        // live=true কিন্তু bKash ক্রেডেনশিয়াল নেই → গেটওয়ে ব্যর্থ হবে, তবু রেকর্ড থাকবে
        Settings::put('payment.live', true);
        Settings::put('payment.bkash_enabled', true);

        $this->actingAs($this->member())
            ->post(route('donations.store'), ['amount' => 300, 'gateway' => 'bkash'])
            ->assertRedirect();

        $donation = \App\Models\Donation::latest('id')->firstOrFail();
        $this->assertSame('pending', $donation->status);
        $this->assertNotEmpty($donation->reference);
        $this->assertNotEmpty($donation->payload['redirect_error'] ?? null);
        $this->actingAs($this->member())->get(route('donations.show', $donation->reference))
            ->assertOk()
            ->assertSee('পেমেন্ট শুরু করা যায়নি');
    }

    public function test_payment_amount_limits_can_exceed_999_and_are_ordered(): void
    {
        $this->actingAs($this->admin())->get(route('admin.settings.group', 'payment'))
            ->assertOk()
            ->assertSee('max="500000"', false);

        $this->actingAs($this->admin())->post(route('admin.settings.update', 'payment'), [
            'payment_min_amount' => '100',
            'payment_max_amount' => '25000',
        ])->assertRedirect();

        $this->assertSame(100, (int) setting('payment.min_amount'));
        $this->assertSame(25000, (int) setting('payment.max_amount'));

        $this->actingAs($this->admin())->post(route('admin.settings.update', 'payment'), [
            'payment_min_amount' => '30000',
            'payment_max_amount' => '25000',
        ])->assertSessionHasErrors('payment_min_amount');
    }

    public function test_payment_api_page_groups_gateways_and_never_renders_saved_secrets(): void
    {
        \App\Support\Settings::fake([
            'payment.live' => false,
            'payment.bkash_enabled' => true,
            'payment.bkash_username' => 'merchant-name',
            'payment.bkash_password' => 'bkash-secret-hidden',
            'payment.bkash_app_key' => 'bkash-app-key-hidden',
            'payment.bkash_app_secret' => 'bkash-app-secret-hidden',
            'payment.sslcz_enabled' => true,
            'payment.sslcz_store_id' => 'ssl-store',
            'payment.sslcz_store_password' => 'ssl-secret-hidden',
            'payment.uddoktapay_enabled' => true,
            'payment.uddoktapay_api_key' => 'uddokta-secret-hidden',
            'payment.uddoktapay_base_url' => 'https://sandbox.uddoktapay.com',
        ]);

        $this->actingAs($this->admin())->get(route('admin.settings.group', 'api'))
            ->assertOk()
            ->assertSee('bKash')
            ->assertSee('SSLCommerz')
            ->assertSee('UddoktaPay')
            ->assertSee('লাইভ পেমেন্ট বন্ধ — ডেমো মোড')
            ->assertSee('সংরক্ষিত আছে')
            ->assertDontSee('bkash-secret-hidden')
            ->assertDontSee('bkash-app-key-hidden')
            ->assertDontSee('bkash-app-secret-hidden')
            ->assertDontSee('ssl-secret-hidden')
            ->assertDontSee('uddokta-secret-hidden');
    }

    public function test_sslcommerz_settings_are_stored_and_masked(): void
    {
        $this->actingAs($this->admin())->post(route('admin.settings.update', 'api'), [
            'payment_sslcz_enabled' => '1',
            'payment_sslcz_mode' => 'sandbox',
            'payment_sslcz_store_id' => 'hiba_test',
            'payment_sslcz_store_password' => 'secret123',
        ])->assertRedirect();

        $this->assertTrue(setting_bool('payment.sslcz_enabled'));
        $this->assertSame('hiba_test', setting('payment.sslcz_store_id'));
        $this->assertTrue(\App\Support\PaymentConfig::sslcommerzEnabled());
        $audit = \App\Models\AuditLog::where('action', 'settings.updated')->latest('id')->firstOrFail();
        $this->assertSame('[REDACTED]', $audit->metadata['values']['payment.sslcz_store_password']);
        $this->assertStringNotContainsString('secret123', json_encode($audit->metadata));

        // গোপন পাসওয়ার্ড না দিয়ে সেভ করলে পুরোনো মানই থাকে
        $this->actingAs($this->admin())->post(route('admin.settings.update', 'api'), [
            'payment_sslcz_store_id' => 'hiba_test',
            'payment_sslcz_store_password' => '',
        ])->assertRedirect();

        $this->assertSame('secret123', setting('payment.sslcz_store_password'));
    }

    /* ---------------- OTP ---------------- */

    public function test_otp_can_be_sent_by_email(): void
    {
        Mail::fake();
        Settings::put('otp.demo_mode', false);
        Settings::put('otp.channel', 'email');

        $user = $this->member();

        $this->post(route('otp.send'), ['phone' => $user->email])->assertRedirect();

        Mail::assertSent(OtpCodeMail::class, fn ($mail) => $mail->hasTo($user->email));
        $this->assertDatabaseHas('otp_codes', ['identifier' => $user->email, 'channel' => 'email']);
    }

    public function test_registration_can_require_otp(): void
    {
        Settings::put('otp.require_on_register', true);
        Settings::put('otp.demo_mode', true);

        // কোড ছাড়া নিবন্ধন হবে না
        $this->post(route('register.store'), [
            'name' => 'নতুন সদস্য',
            'phone' => '01711112222',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'agree' => '1',
        ])->assertSessionHasErrors('otp');

        // কোড চেয়ে নিয়ে সঠিক কোড দিলে হবে
        $this->post(route('register.otp'), ['phone' => '01711112222'])->assertRedirect();
        $code = session('otp_demo_code');
        $this->assertNotNull($code);

        $this->post(route('register.store'), [
            'name' => 'নতুন সদস্য',
            'phone' => '01711112222',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'agree' => '1',
            'otp' => $code,
        ])->assertRedirect(route('onboarding.show'));

        $this->assertDatabaseHas('users', ['phone' => '01711112222', 'is_verified' => true]);
    }

    public function test_registration_switch_blocks_signup(): void
    {
        Settings::put('features.registration', false);

        $this->get(route('register'))->assertNotFound();
        $this->post(route('register.store'), [])->assertNotFound();
    }

    /* ---------------- CMS ---------------- */

    public function test_cms_page_accepts_images_and_derives_thumbnails(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('admin.cms.pages.store'), [
            'title_bn' => 'আমাদের গল্প',
            'slug' => 'our-story',
            'body_bn' => 'কিছু কথা।',
            'is_published' => '1',
            'show_in_footer' => '1',
            'layout' => 'landing',
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 1200, 800),
            'hero' => UploadedFile::fake()->image('hero.jpg', 2000, 900),
        ])->assertRedirect(route('admin.cms.pages.index'));

        $page = CmsPage::where('slug', 'our-story')->firstOrFail();
        $this->assertNotNull($page->thumbnail_path);
        $this->assertNotNull($page->hero_path);
        $this->assertSame('landing', $page->layout);
        Storage::disk('public')->assertExists($page->thumbnail_path);
        Storage::disk('public')->assertExists($page->hero_path);

        // ফুটার লিংক ও পাবলিক পেজ
        $this->get(route('cms.show', 'our-story'))->assertOk()->assertSee('আমাদের গল্প');
        $this->get('/')->assertOk()->assertSee('আমাদের গল্প');
    }

    public function test_terms_and_privacy_aliases_work(): void
    {
        $this->get('/terms')->assertOk()->assertSee('ব্যবহারের শর্তাবলি');
        $this->get('/privacy')->assertOk()->assertSee('গোপনীয়তা নীতি');

        // অ্যাডমিন CMS পেজ বানালে সেটিই দেখাবে
        CmsPage::create([
            'title_bn' => 'আমাদের শর্ত',
            'slug' => 'terms',
            'body_bn' => 'নতুন শর্তাবলি।',
            'is_published' => true,
        ]);

        $this->get('/terms')->assertOk()->assertSee('আমাদের শর্ত');
    }

    /* ---------------- API ---------------- */

    public function test_member_can_create_and_revoke_api_token(): void
    {
        $member = $this->member();
        $member->forceFill(['password' => \Illuminate\Support\Facades\Hash::make('password')])->save();

        $this->actingAs($member)->get(route('api.tokens.index'))->assertOk();

        // ভুল পাসওয়ার্ডে টোকেন হবে না
        $this->actingAs($member)->post(route('api.tokens.store'), [
            'name' => 'স্ক্রিপ্ট', 'password' => 'wrong-password', 'abilities' => ['listings:read'],
        ])->assertSessionHasErrors('password');

        $this->actingAs($member)->post(route('api.tokens.store'), [
            'name' => 'স্ক্রিপ্ট', 'password' => 'password', 'abilities' => ['listings:read'],
        ])->assertRedirect();

        $this->assertSame(1, $member->tokens()->count());
        $this->assertNotNull(session('plain_token'));

        $tokenId = $member->tokens()->first()->id;
        $this->actingAs($member)->post(route('api.tokens.destroy', $tokenId))->assertRedirect();
        $this->assertSame(0, $member->tokens()->count());
    }

    public function test_api_requires_token_and_returns_listings(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();

        $member = $this->member();
        $token = $member->createToken('test', ['profile:read'])->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/me')
            ->assertOk()->assertJsonPath('data.id', $member->id);

        Listing::factory()->create([
            'title' => 'API টেস্ট চেয়ার',
            'status' => 'approved',
            'approved_at' => now(),
        ]);
        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/listings')
            ->assertOk()
            ->assertJsonFragment(['title' => 'API টেস্ট চেয়ার']);
    }

    public function test_api_tokens_can_be_switched_off_from_admin(): void
    {
        Settings::put('features.api', false);

        $this->actingAs($this->member())->get(route('api.tokens.index'))->assertNotFound();
    }

    /* ---------------- লোকেশন ---------------- */

    public function test_admin_can_manage_location_hierarchy(): void
    {
        $admin = $this->admin();
        $division = \App\Models\Division::firstOrFail();

        $this->actingAs($admin)->post(route('admin.locations.store'), [
            'level' => 'district',
            'parent_id' => $division->id,
            'name_bn' => 'নতুন জেলা',
            'name_en' => 'New District',
        ])->assertRedirect();

        $district = \App\Models\District::where('name_en', 'New District')->firstOrFail();
        $this->assertSame($division->id, $district->division_id);
        $this->assertNotEmpty($district->slug);

        $this->actingAs($admin)->post(route('admin.locations.store'), [
            'level' => 'upazila',
            'parent_id' => $district->id,
            'name_bn' => 'নতুন উপজেলা',
            'name_en' => 'New Upazila',
        ])->assertRedirect();

        $upazila = \App\Models\Upazila::where('name_en', 'New Upazila')->firstOrFail();

        // নিষ্ক্রিয় করা
        $this->actingAs($admin)->post(route('admin.locations.toggle', ['upazila', $upazila->id]))->assertRedirect();
        $this->assertSame(0, (int) $upazila->fresh()->is_active);

        // মুছে ফেলা
        $this->actingAs($admin)->post(route('admin.locations.destroy', ['district', $district->id]))->assertRedirect();
        $this->assertDatabaseMissing('districts', ['id' => $district->id]);
        $this->assertDatabaseMissing('upazilas', ['id' => $upazila->id]); // cascade

        $this->actingAs($admin)->get(route('admin.locations.manage'))->assertOk();
    }
}
