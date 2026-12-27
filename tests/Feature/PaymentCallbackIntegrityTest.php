<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Services\Payment\PaymentService;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentCallbackIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
    }

    private function pendingDonation(string $gateway, float $amount = 500): Donation
    {
        static $sequence = 0;
        $sequence++;

        return Donation::create([
            'gateway' => $gateway,
            'transaction_id' => 'HBA-CALLBACK-'.$sequence,
            'reference' => 'HB-D-CALLBACK-'.$sequence,
            'amount' => $amount,
            'currency' => 'BDT',
            'status' => 'pending',
            'payload' => [],
        ]);
    }

    public function test_uddoktapay_return_requires_signature_and_never_uses_latest_pending_donation(): void
    {
        Settings::fake([
            'payment.live' => true,
            'payment.uddoktapay_enabled' => true,
            'payment.uddoktapay_api_key' => 'test-key',
            'payment.uddoktapay_base_url' => 'https://sandbox.uddoktapay.com',
        ]);
        $donation = $this->pendingDonation('uddoktapay');

        $this->get(route('payment.callback', [
            'gateway' => 'uddoktapay',
            'reference' => $donation->reference,
            'invoice_id' => 'INV-OTHER',
        ]))->assertNotFound();

        $signedUrl = route('payment.callback', [
            'gateway' => 'uddoktapay',
            'reference' => 'NOT-A-DONATION',
            'sig' => hash_hmac('sha256', 'NOT-A-DONATION', (string) config('app.key')),
            'invoice_id' => 'INV-OTHER',
        ]);

        $this->get($signedUrl)->assertNotFound();
        $this->assertSame('pending', $donation->fresh()->status);
        Http::assertNothingSent();
    }

    public function test_valid_uddoktapay_return_verifies_amount_before_completing(): void
    {
        Settings::fake([
            'payment.live' => true,
            'payment.uddoktapay_enabled' => true,
            'payment.uddoktapay_api_key' => 'test-key',
            'payment.uddoktapay_base_url' => 'https://sandbox.uddoktapay.com',
        ]);
        $donation = $this->pendingDonation('uddoktapay', 500);
        Http::fake([
            'sandbox.uddoktapay.com/api/verify-payment' => Http::response([
                'status' => 'COMPLETED',
                'transaction_id' => 'UDD-TRX-1',
                'amount' => '500',
                'invoice_id' => 'INV-1',
                'metadata' => ['reference' => $donation->reference],
            ], 200),
        ]);

        $url = route('payment.callback', [
            'gateway' => 'uddoktapay',
            'reference' => $donation->reference,
            'sig' => hash_hmac('sha256', $donation->reference, (string) config('app.key')),
            'invoice_id' => 'INV-1',
        ]);

        $this->get($url)->assertRedirect(route('donations.show', $donation->reference));
        $this->assertSame('completed', $donation->fresh()->status);
        $this->assertSame('INV-1', $donation->fresh()->payload['uddoktapay_invoice']);
    }

    public function test_bkash_callback_accepts_legacy_ref_and_checks_execute_response(): void
    {
        Settings::fake([
            'payment.live' => true,
            'payment.bkash_enabled' => true,
            'payment.bkash_app_key' => 'app-key',
            'payment.bkash_app_secret' => 'app-secret',
            'payment.bkash_username' => 'merchant-user',
            'payment.bkash_password' => 'merchant-password',
            'payment.bkash_base_url' => 'https://tokenized.sandbox.bka.sh/v2',
        ]);
        $donation = $this->pendingDonation('bkash', 500);
        Http::fake([
            'tokenized.sandbox.bka.sh/v2/tokenized-checkout/auth/grant-token' => Http::response(['statusCode' => '0000', 'id_token' => 'token-1'], 200),
            'tokenized.sandbox.bka.sh/v2/tokenized-checkout/payment/execute' => Http::response([
                'transactionStatus' => 'Completed',
                'amount' => '500',
                'currency' => 'BDT',
                'merchantInvoiceNumber' => $donation->reference,
                'trxId' => 'BK-TRX-1',
            ], 200),
        ]);

        $this->get(route('payment.callback', [
            'gateway' => 'bkash',
            'ref' => $donation->reference,
            'paymentID' => 'PAY-1',
        ]))->assertRedirect(route('donations.show', $donation->reference));

        $this->assertSame('completed', $donation->fresh()->status);
        $this->assertSame('BK-TRX-1', $donation->fresh()->gateway_trx_id);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/v2/tokenized-checkout/auth/grant-token')
            && $request->hasHeader('Content-Type', 'application/json')
            && $request->data() === ['app_key' => 'app-key', 'app_secret' => 'app-secret']);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/v2/tokenized-checkout/payment/execute')
            && $request->data() === ['paymentId' => 'PAY-1']);
        $this->assertSame('token-1', app(\App\Services\Payment\BkashGateway::class)->grantToken());
        Http::assertSentCount(2); // shared cache avoids another Grant Token API call
    }

    public function test_sslcommerz_requires_validated_reference_amount_and_currency(): void
    {
        Settings::fake([
            'payment.live' => true,
            'payment.sslcz_enabled' => true,
            'payment.sslcz_mode' => 'sandbox',
            'payment.sslcz_store_id' => 'store-test',
            'payment.sslcz_store_password' => 'password-test',
        ]);
        $donation = $this->pendingDonation('sslcommerz', 500);
        Http::fake([
            'sandbox.sslcommerz.com/validator/api/validationserverAPI.php*' => Http::response([
                'status' => 'VALID',
                'tran_id' => $donation->reference,
                'amount' => '499',
                'currency' => 'BDT',
                'bank_tran_id' => 'BANK-1',
            ], 200),
        ]);

        $result = app(PaymentService::class)->handleCallback($donation, [
            'ssl_status' => 'success',
            'reference' => $donation->reference,
            'val_id' => 'VAL-1',
        ]);

        $this->assertFalse($result->success);
        $this->assertNotSame('completed', $donation->fresh()->status);
    }
}
