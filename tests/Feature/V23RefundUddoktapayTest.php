<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\DonationRefund;
use App\Models\User;
use App\Services\Payment\PaymentService;
use App\Services\Payment\RefundException;
use App\Services\Payment\RefundService;
use App\Support\PaymentConfig;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * v23 — UddoktaPay পেমেন্ট মাধ্যম ও অনুদান ফেরত (রিফান্ড)।
 */
class V23RefundUddoktapayTest extends TestCase
{
    use RefreshDatabase;

    private int $phoneSeq = 0;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
    }

    private function user(string $role = 'member'): User
    {
        $this->phoneSeq++;
        $u = User::factory()->create([
            'status' => 'active',
            'onboarding_completed' => true,
            'phone' => '018'.str_pad((string) (20000000 + $this->phoneSeq), 8, '0', STR_PAD_LEFT),
        ]);

        if ($role === 'admin') {
            $u->assignRole('super-admin');
        }

        return $u;
    }

    private function liveUddokta(): void
    {
        Settings::fake([
            'payment.live' => true,
            'payment.uddoktapay_enabled' => true,
            'payment.uddoktapay_api_key' => '982d381360a69d419689740d9f2e26ce36fb7a50',
            'payment.uddoktapay_base_url' => 'https://sandbox.uddoktapay.com',
            'payment.refund_enabled' => true,
            'payment.refund_requires_approval' => true,
            'payment.refund_window_days' => 30,
        ]);
    }

    private function donation(?User $user = null, string $gateway = 'uddoktapay', float $amount = 1000, string $status = 'completed'): Donation
    {
        static $n = 0;
        $n++;

        return Donation::create([
            'user_id' => $user?->id,
            'gateway' => $gateway,
            'transaction_id' => 'HBA-TEST'.$n,
            'reference' => 'HB-D-T'.$n,
            'amount' => $amount,
            'currency' => 'BDT',
            'status' => $status,
            'verified_at' => $status === 'completed' ? now() : null,
            'published_to_public_ledger' => $status === 'completed',
            'payload' => ['uddoktapay' => ['transaction_id' => 'TRX'.$n, 'payment_method' => 'bkash']],
        ]);
    }

    /* ---------------- UddoktaPay: সেটিংস ও সুরক্ষা ---------------- */

    public function test_uddoktapay_is_disabled_without_api_key(): void
    {
        Settings::fake(['payment.uddoktapay_enabled' => true, 'payment.uddoktapay_api_key' => '']);

        $this->assertFalse(PaymentConfig::uddoktapayEnabled());
    }

    public function test_uddoktapay_option_only_appears_when_configured(): void
    {
        $user = $this->user();

        // key ছাড়া অপশন নেই
        $this->actingAs($user)->get(route('donations.create'))->assertOk()
            ->assertDontSee('value="uddoktapay"', false);

        $this->liveUddokta();

        $this->actingAs($user)->get(route('donations.create'))->assertOk()
            ->assertSee('value="uddoktapay"', false)
            ->assertSee('নগদ', false);
    }

    public function test_member_can_pay_with_uddoktapay_and_is_redirected_to_gateway(): void
    {
        $this->liveUddokta();
        Http::fake([
            'sandbox.uddoktapay.com/api/checkout-v2' => Http::response([
                'status' => true,
                'message' => 'Payment Url',
                'payment_url' => 'https://sandbox.uddoktapay.com/payment/abc123',
            ], 200),
        ]);

        $user = $this->user();

        $res = $this->actingAs($user)->post(route('donations.store'), [
            'amount' => 500,
            'gateway' => 'uddoktapay',
            'is_anonymous' => 1,
        ]);

        $donation = Donation::latest('id')->first();
        $res->assertRedirect(route('payments.start', $donation->reference));

        $this->assertSame('uddoktapay', $donation->gateway);
        $this->actingAs($user)->get(route('payments.start', $donation->reference))
            ->assertRedirect('https://sandbox.uddoktapay.com/payment/abc123');
        Http::assertSentCount(1); // redirect-follow করলে checkout API দ্বিতীয়বার ডাকা যাবে না

        // গেটওয়েতে কী পাঠানো হলো
        Http::assertSent(function (HttpRequest $req) use ($donation) {
            $body = $req->data();

            return str_contains($req->url(), '/api/checkout-v2')
                && $req->hasHeader('RT-UDDOKTAPAY-API-KEY')
                && ($body['metadata']['reference'] ?? null) === $donation->reference
                && (float) ($body['amount'] ?? 0) === 500.0
                && ($body['return_type'] ?? null) === 'GET';
        });
    }

    public function test_gateway_failure_keeps_donation_pending_with_a_reason(): void
    {
        $this->liveUddokta();
        Http::fake([
            'sandbox.uddoktapay.com/api/checkout-v2' => Http::response(['status' => false, 'message' => 'Invalid API Key'], 200),
        ]);

        $user = $this->user();

        $this->actingAs($user)->post(route('donations.store'), ['amount' => 300, 'gateway' => 'uddoktapay']);

        $donation = Donation::latest('id')->first();
        $this->assertSame('pending', $donation->status);
        $this->assertStringContainsString('Invalid API Key', (string) ($donation->payload['redirect_error'] ?? ''));
    }

    public function test_verifying_a_completed_uddoktapay_payment_marks_the_donation(): void
    {
        $this->liveUddokta();
        $donation = $this->donation(null, 'uddoktapay', 1000, 'pending');
        Http::fake([
            'sandbox.uddoktapay.com/api/verify-payment' => Http::response([
                'status' => 'COMPLETED',
                'transaction_id' => 'UDD-999',
                'payment_method' => 'bkash',
                'amount' => '1000',
                'invoice_id' => 'INV-1',
                'metadata' => ['reference' => $donation->reference],
            ], 200),
        ]);
        $result = app(PaymentService::class)->handleCallback($donation, ['invoice_id' => 'INV-1']);

        $this->assertTrue($result->success);
        $this->assertSame('completed', $donation->fresh()->status);
        $this->assertSame('UDD-999', $donation->fresh()->gateway_trx_id);
    }

    public function test_completed_uddoktapay_payment_with_wrong_amount_is_rejected(): void
    {
        $this->liveUddokta();
        Http::fake([
            'sandbox.uddoktapay.com/api/verify-payment' => Http::response([
                'status' => 'COMPLETED',
                'transaction_id' => 'UDD-WRONG',
                'amount' => '999',
                'invoice_id' => 'INV-WRONG',
            ], 200),
        ]);

        $donation = $this->donation(null, 'uddoktapay', 1000, 'pending');
        $result = app(PaymentService::class)->handleCallback($donation, ['invoice_id' => 'INV-WRONG']);

        $this->assertFalse($result->success);
        $this->assertSame('pending', $donation->fresh()->status);
    }

    public function test_pending_gateway_status_does_not_complete_the_donation(): void
    {
        $this->liveUddokta();
        Http::fake([
            'sandbox.uddoktapay.com/api/verify-payment' => Http::response(['status' => 'PENDING'], 200),
        ]);

        $donation = $this->donation(null, 'uddoktapay', 700, 'pending');
        $result = app(PaymentService::class)->handleCallback($donation, ['invoice_id' => 'INV-2']);

        $this->assertFalse($result->success);
        $this->assertSame('pending', $donation->fresh()->status);
    }

    /* ---------------- রিফান্ড: নিয়ম ---------------- */

    public function test_refund_requires_a_completed_donation(): void
    {
        $donation = $this->donation($this->user(), 'uddoktapay', 500, 'pending');

        $this->expectException(RefundException::class);
        app(RefundService::class)->request($donation, 100, 'পরীক্ষা');
    }

    public function test_refund_cannot_exceed_the_remaining_amount(): void
    {
        $donation = $this->donation($this->user(), 'uddoktapay', 500);

        $this->expectException(RefundException::class);
        app(RefundService::class)->request($donation, 900, 'বেশি দাবি');
    }

    public function test_partial_refunds_accumulate_and_report_the_remainder(): void
    {
        $this->liveUddokta();
        $donation = $this->donation($this->user(), 'uddoktapay', 1000);
        $admin = $this->user('admin');

        // অনুমোদনের অপেক্ষায় থাকবে
        $first = app(RefundService::class)->request($donation, 300, 'আংশিক', 'gateway', $admin);
        $this->assertSame('pending', $first->status);
        $this->assertEqualsWithDelta(1000.0, $donation->refundableAmount(), 0.01);

        // অনুমোদন → গেটওয়ে কল
        Http::fake(['sandbox.uddoktapay.com/api/refund-payment' => Http::response([
            'status' => true, 'message' => 'Refund successful', 'refund_id' => 'RFD-1',
        ], 200)]);

        $done = app(RefundService::class)->approve($first->fresh(), $admin);

        $this->assertSame('completed', $done->status);
        $this->assertEqualsWithDelta(700.0, $donation->fresh()->refundableAmount(), 0.01);
        $this->assertSame('completed', $donation->fresh()->status); // পুরো টাকা যায়নি
        Http::assertSent(fn (HttpRequest $r) => str_contains($r->url(), '/api/refund-payment')
            && (string) $r['amount'] === '300'
            && $r['payment_method'] === 'bkash'
            && filled($r['transaction_id']));
    }

    public function test_full_refund_marks_the_donation_refunded_and_updates_the_campaign(): void
    {
        $this->liveUddokta();
        $campaign = Campaign::first();
        $campaign->update(['raised_amount' => 1000, 'current_pledges' => 1]);

        $donation = $this->donation($this->user(), 'uddoktapay', 1000);
        $donation->update(['campaign_id' => $campaign->id]);

        Http::fake(['sandbox.uddoktapay.com/api/refund-payment' => Http::response(['status' => true, 'refund_id' => 'RFD-2'], 200)]);

        $admin = $this->user('admin');
        $refund = app(RefundService::class)->request($donation, 1000, 'পুরো টাকা', 'gateway', $admin);
        app(RefundService::class)->approve($refund, $admin);

        $donation->refresh();
        $this->assertSame('refunded', $donation->status);
        $this->assertFalse($donation->published_to_public_ledger);
        $this->assertNotNull($donation->refunded_at);
        $this->assertEqualsWithDelta(0.0, $donation->refundableAmount(), 0.01);
        $this->assertEqualsWithDelta(0.0, (float) $campaign->fresh()->raised_amount, 0.01);
        $this->assertSame(0, (int) $campaign->fresh()->current_pledges);
    }

    public function test_manual_refund_needs_no_gateway_call(): void
    {
        Settings::fake(['payment.refund_enabled' => true, 'payment.refund_requires_approval' => false]);
        Http::fake();

        $donation = $this->donation($this->user(), 'manual', 400);
        $refund = app(RefundService::class)->request($donation, 400, 'বিকাশে ফেরত', 'manual', $this->user('admin'));

        // অনুমোদন লাগে না — সাথে সাথেই সম্পন্ন
        $this->assertSame('completed', $refund->status);
        $this->assertSame('refunded', $donation->fresh()->status);
        Http::assertNothingSent();
    }

    public function test_gateway_refund_failure_leaves_the_donation_completed(): void
    {
        $this->liveUddokta();
        Http::fake(['sandbox.uddoktapay.com/api/refund-payment' => Http::response(['status' => false, 'message' => 'Insufficient balance'], 200)]);

        $donation = $this->donation($this->user(), 'uddoktapay', 500);
        $refund = app(RefundService::class)->request($donation, 500, 'টেস্ট', 'gateway', $this->user('admin'));

        try {
            app(RefundService::class)->approve($refund, $this->user('admin'));
            $this->fail('RefundException প্রত্যাশিত');
        } catch (RefundException $e) {
            $this->assertStringContainsString('Insufficient balance', $e->getMessage());
            $this->assertStringContainsString('ম্যানুয়াল রিফান্ড', $e->getMessage());
        }

        $this->assertSame('failed', $refund->fresh()->status);
        $this->assertSame('completed', $donation->fresh()->status);
        $this->assertEqualsWithDelta(500.0, $donation->fresh()->refundableAmount(), 0.01);
    }

    public function test_gateway_refund_is_refused_for_bkash_donations(): void
    {
        Settings::fake(['payment.refund_enabled' => true, 'payment.refund_requires_approval' => false]);
        $donation = $this->donation($this->user(), 'bkash', 300);

        $this->expectException(RefundException::class);
        app(RefundService::class)->request($donation, 100, 'গেটওয়ে রিফান্ড নেই', 'gateway');
    }

    public function test_refund_window_can_block_old_donations(): void
    {
        Settings::fake(['payment.refund_enabled' => true, 'payment.refund_window_days' => 7]);

        $donation = $this->donation($this->user(), 'uddoktapay', 300);
        $donation->created_at = now()->subDays(30);
        $donation->save();

        $this->expectException(RefundException::class);
        app(RefundService::class)->request($donation, 100, 'পুরোনো');
    }

    public function test_two_pending_requests_cannot_exceed_the_refundable_amount(): void
    {
        $this->liveUddokta();
        $this->assertTrue(RefundService::needsApproval());

        $donation = $this->donation($this->user(), 'uddoktapay', 500);
        app(RefundService::class)->request($donation, 400, 'প্রথম');

        $this->expectException(RefundException::class);
        app(RefundService::class)->request($donation, 300, 'দ্বিতীয়');
    }

    public function test_admin_can_reject_a_refund_request(): void
    {
        $this->liveUddokta();
        $donation = $this->donation($this->user(), 'uddoktapay', 500);
        $refund = app(RefundService::class)->request($donation, 500, 'কারণ');

        app(RefundService::class)->reject($refund, $this->user('admin'), 'প্রমাণ নেই');

        $this->assertSame('failed', $refund->fresh()->status);
        $this->assertEqualsWithDelta(500.0, $donation->fresh()->refundableAmount(), 0.01);
    }

    /* ---------------- রিফান্ড: HTTP ফ্লো ---------------- */

    public function test_member_can_request_a_refund_from_the_donation_page(): void
    {
        $this->liveUddokta();
        $user = $this->user();
        $donation = $this->donation($user, 'uddoktapay', 800);

        $this->actingAs($user)->get(route('donations.show', $donation->reference))
            ->assertOk()
            ->assertSee('অনুদান ফেরত চাই', false);

        $this->actingAs($user)->post(route('donations.refund.store', $donation->reference), [
            'amount' => 500,
            'method' => 'gateway',
            'reason' => 'ভুল করে দুবার পাঠিয়েছি',
        ])->assertRedirect(route('donations.show', $donation->reference));

        $this->assertSame(1, DonationRefund::where('donation_id', $donation->id)->count());
    }

    public function test_member_cannot_request_a_refund_for_someone_elses_donation(): void
    {
        Settings::fake(['payment.refund_enabled' => true]);
        $donation = $this->donation($this->user(), 'uddoktapay', 800);

        $this->actingAs($this->user())->post(route('donations.refund.store', $donation->reference), [
            'amount' => 100, 'method' => 'manual', 'reason' => 'চেষ্টা',
        ])->assertForbidden();
    }

    public function test_refund_is_hidden_when_the_feature_is_off(): void
    {
        Settings::fake(['payment.refund_enabled' => false]);
        $user = $this->user();
        $donation = $this->donation($user, 'uddoktapay', 800);

        $this->actingAs($user)->get(route('donations.show', $donation->reference))
            ->assertOk()
            ->assertDontSee('অনুদান ফেরত চাই', false);
    }

    public function test_admin_can_approve_a_pending_refund_from_the_panel(): void
    {
        $this->liveUddokta();
        Http::fake(['sandbox.uddoktapay.com/api/refund-payment' => Http::response(['status' => true, 'refund_id' => 'RFD-9'], 200)]);

        $admin = $this->user('admin');
        $donation = $this->donation($this->user(), 'uddoktapay', 600);
        $refund = app(RefundService::class)->request($donation, 200, 'আংশিক', 'gateway', $admin);

        $this->actingAs($admin)->get(route('admin.donations'))->assertOk()->assertSee('অনুমোদনের অপেক্ষায়', false);

        $this->actingAs($admin)->post(route('admin.refunds.approve', $refund))->assertRedirect();

        $this->assertSame('completed', $refund->fresh()->status);
        $this->assertEqualsWithDelta(400.0, $donation->fresh()->refundableAmount(), 0.01);
    }

    public function test_admin_can_start_a_refund_directly(): void
    {
        $this->liveUddokta();
        Http::fake(['sandbox.uddoktapay.com/api/refund-payment' => Http::response(['status' => true, 'refund_id' => 'RFD-10'], 200)]);

        $admin = $this->user('admin');
        $donation = $this->donation($this->user(), 'uddoktapay', 900);

        $this->actingAs($admin)->post(route('admin.donations.refund', $donation), [
            'amount' => 100, 'method' => 'gateway', 'reason' => 'পরীক্ষামূলক',
        ])->assertRedirect();

        $refund = DonationRefund::where('donation_id', $donation->id)->first();
        $this->assertNotNull($refund);
        $this->assertSame('completed', $refund->status); // অনুমোদন এখানেই
    }

    public function test_regular_member_cannot_touch_admin_refund_routes(): void
    {
        $donation = $this->donation($this->user(), 'uddoktapay', 900);

        $this->actingAs($this->user())->post(route('admin.donations.refund', $donation), [
            'amount' => 100, 'method' => 'manual', 'reason' => 'চেষ্টা',
        ])->assertForbidden();
    }

    /* ---------------- মাইগ্রেশন: gateway কলাম ---------------- */

    public function test_donations_accept_the_uddoktapay_gateway_value(): void
    {
        $donation = $this->donation(null, 'uddoktapay', 100, 'pending');

        $this->assertSame('uddoktapay', $donation->fresh()->gateway);
        $this->assertSame('UddoktaPay', $donation->gatewayLabel());
    }
}
