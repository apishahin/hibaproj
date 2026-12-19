<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\DemoAccounts;
use App\Support\DemoOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionSafetyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function tearDown(): void
    {
        config(['app.env' => 'testing']);
        \App\Support\Settings::resetFake();
        parent::tearDown();
    }

    public function test_login_page_does_not_publish_demo_admin_credentials(): void
    {
        $html = $this->get(route('login'))->assertOk()->getContent();

        $this->assertStringNotContainsString('ডেমো অ্যাকাউন্ট:', $html);
        $this->assertStringNotContainsString('admin@hiba.test', $html);
    }

    public function test_demo_identities_are_rejected_from_production_password_and_otp_login(): void
    {
        config(['app.env' => 'production']);

        $this->post(route('login.store'), [
            'identifier' => 'admin@hiba.test',
            'password' => 'this-is-not-a-demo-password',
        ])->assertSessionHasErrors('identifier');
        $this->assertGuest();

        $this->postJson(route('otp.send'), ['phone' => '01700000001'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('phone');

        $this->postJson(route('login.quick'), [
            'identifier' => 'admin@hiba.test',
            'password' => 'this-is-not-a-demo-password',
        ])->assertForbidden()->assertJsonPath('ok', false);

        $this->assertTrue(DemoAccounts::isBlockedIdentifier('admin@hiba.test'));
        $this->assertTrue(DemoAccounts::isBlockedIdentifier('+8801700000001'));
    }

    public function test_demo_otp_is_forced_off_in_production_even_if_setting_is_on(): void
    {
        config(['app.env' => 'production']);
        \App\Support\Settings::fake([
            'otp.demo_mode' => '1',
            'sms.provider' => 'bulksmsbd',
            'sms.api_key' => 'test-key',
            'sms.api_url' => 'https://bulksmsbd.net/api/smsapi',
        ]);
        \Illuminate\Support\Facades\Http::fake([
            'bulksmsbd.net/*' => \Illuminate\Support\Facades\Http::response('202', 200),
        ]);

        $this->assertFalse(DemoOtp::enabled());
        $response = $this->postJson(route('otp.send'), ['phone' => '01711112222'])->assertOk();
        $this->assertNull($response->json('demo_code'));

        \App\Support\Settings::resetFake();
    }

    public function test_existing_demo_admin_session_is_logged_out_on_production_request(): void
    {
        config(['app.env' => 'production']);
        $demoAdmin = User::where('email', 'admin@hiba.test')->firstOrFail();

        $this->actingAs($demoAdmin)->get('/admin')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_sms_sender_does_not_write_production_otp_to_logs_when_unconfigured(): void
    {
        config(['app.env' => 'production']);
        \App\Support\Settings::fake(['otp.demo_mode' => '1', 'sms.api_key' => '']);
        \Illuminate\Support\Facades\Log::spy();

        $this->assertFalse((new \App\Services\Sms\SmsSender())->send('01711112222', 'secret OTP 123456'));

        \Illuminate\Support\Facades\Log::shouldHaveReceived('warning')
            ->once()->with('[SMS] skipped: provider API key is not configured.');
        \Illuminate\Support\Facades\Log::shouldNotHaveReceived('info');
        \App\Support\Settings::resetFake();
    }

    public function test_demo_identities_remain_available_in_test_environment(): void
    {
        config(['app.env' => 'testing']);

        $this->assertFalse(DemoAccounts::isBlockedIdentifier('admin@hiba.test'));
        $this->assertFalse(DemoAccounts::isBlockedIdentifier('01700000001'));
    }

    public function test_web_responses_include_security_headers(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'geolocation=(self), camera=(), microphone=(), payment=()');

        $this->withHeader('X-Forwarded-Proto', 'https')->get(route('home'))
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_demo_reset_command_refuses_production_and_has_no_fresh_option(): void
    {
        $command = new \App\Console\Commands\DemoResetCommand();
        $this->assertStringNotContainsString('--fresh', $command->getDefinition()->getSynopsis());

        $app = app();
        $app->detectEnvironment(fn () => 'production');
        try {
            $this->artisan('hiba:reset-demo')->assertFailed();
        } finally {
            $app->detectEnvironment(fn () => 'testing');
        }
    }

    public function test_demo_seeder_is_a_no_op_in_production(): void
    {
        $before = User::count();
        $app = app();
        $app->detectEnvironment(fn () => 'production');

        try {
            (new \Database\Seeders\DemoSeeder())->run();
        } finally {
            $app->detectEnvironment(fn () => 'testing');
        }

        $this->assertSame($before, User::count());
    }
}
