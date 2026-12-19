<?php

namespace Tests\Feature;

use App\Services\Otp\OtpService;
use App\Services\Sms\SmsSender;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BulkSmsBdResponseTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Settings::resetFake();
        parent::tearDown();
    }

    private function configureSms(): void
    {
        Settings::fake([
            'sms.provider' => 'bulksmsbd',
            'sms.api_key' => 'test-key',
            'sms.api_url' => 'https://bulksmsbd.net/api/smsapi',
            'sms.sender_id' => 'HIBA',
            'otp.demo_mode' => '0',
        ]);
    }

    public function test_documented_202_plain_text_response_is_success(): void
    {
        $this->configureSms();
        Http::fake(['bulksmsbd.net/*' => Http::response('202|SMS Submitted Successfully', 200)]);
        $this->assertTrue(app(SmsSender::class)->send('01711111111', 'Test OTP'));
    }

    public function test_documented_202_json_response_is_success(): void
    {
        $this->configureSms();
        Http::fake(['bulksmsbd.net/*' => Http::response(['response_code' => 202], 200)]);
        $this->assertTrue(app(SmsSender::class)->send('01711111111', 'Test OTP'));
    }

    public function test_non_202_provider_code_is_a_failure(): void
    {
        $this->configureSms();
        Http::fake(['bulksmsbd.net/*' => Http::response('1007', 200)]);
        $this->assertFalse(app(SmsSender::class)->send('01711111111', 'Test OTP'));
    }

    public function test_otp_service_does_not_report_success_when_provider_rejects_sms(): void
    {
        $this->configureSms();
        Http::fake(['bulksmsbd.net/*' => Http::response(['response_code' => 1007], 200)]);

        $result = app(OtpService::class)->issue('01711111111', 'login', 'sms');
        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('OTP পাঠানো যায়নি', $result['message']);
    }
}
