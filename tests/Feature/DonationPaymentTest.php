<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    private function member(): User
    {
        $u = User::factory()->create();
        $u->assignRole('member');

        return $u;
    }

    public function test_donation_starts_pending_and_gets_reference(): void
    {
        $user = $this->member();

        $this->actingAs($user)
            ->post(route('donations.store'), ['amount' => 500, 'gateway' => 'bkash'])
            ->assertRedirect();

        $donation = Donation::firstOrFail();
        $this->assertSame('pending', $donation->status);
        $this->assertStringStartsWith('HB-D-', $donation->reference);
        $this->assertNotNull($donation->payment_url);
    }

    public function test_live_donation_form_hides_unconfigured_api_gateways(): void
    {
        Settings::fake([
            'payment.live' => true,
            'payment.bkash_enabled' => false,
            'payment.sslcz_enabled' => false,
            'payment.uddoktapay_enabled' => false,
        ]);

        $this->actingAs($this->member())->get(route('donations.create'))
            ->assertOk()
            ->assertDontSee('value="bkash"', false)
            ->assertDontSee('value="sslcommerz"', false)
            ->assertDontSee('value="uddoktapay"', false)
            ->assertSee('value="manual"', false);
    }

    public function test_custom_amount_input_shows_current_minimum_and_maximum(): void
    {
        Settings::fake(['payment.min_amount' => 75, 'payment.max_amount' => 12000]);

        $this->actingAs($this->member())->get(route('donations.create'))
            ->assertOk()
            ->assertSee('name="custom_amount"', false)
            ->assertSee('min="75"', false)
            ->assertSee('max="12000"', false)
            ->assertSee('সর্বনিম্ন ৳75 থেকে সর্বোচ্চ ৳12,000 পর্যন্ত দিন।');
    }

    public function test_custom_amount_is_used_as_the_donation_amount(): void
    {
        $user = $this->member();

        $this->actingAs($user)->post(route('donations.store'), [
            'custom_amount' => 725,
            'gateway' => 'manual',
        ])->assertRedirect();

        $this->assertSame('725.00', Donation::latest('id')->firstOrFail()->amount);
    }

    public function test_amount_below_configured_minimum_shows_clear_message(): void
    {
        Settings::fake(['payment.min_amount' => 50, 'payment.max_amount' => 250000]);
        $user = $this->member();

        $response = $this->actingAs($user)
            ->from(route('donations.create'))
            ->post(route('donations.store'), ['custom_amount' => 20, 'gateway' => 'manual']);
        $response->assertRedirect(route('donations.create'))->assertSessionHasErrors('amount');
        $this->assertSame('সর্বনিম্ন অনুদান ৳50।', session('errors')->getBag('default')->first('amount'));

        $this->assertSame(0, Donation::count());
    }

    public function test_amount_above_configured_maximum_shows_clear_message(): void
    {
        Settings::fake(['payment.min_amount' => 50, 'payment.max_amount' => 250000]);
        $user = $this->member();

        $response = $this->actingAs($user)
            ->from(route('donations.create'))
            ->post(route('donations.store'), ['custom_amount' => 250001, 'gateway' => 'manual']);
        $response->assertRedirect(route('donations.create'))->assertSessionHasErrors('amount');
        $this->assertSame('সর্বোচ্চ অনুদান ৳250,000।', session('errors')->getBag('default')->first('amount'));

        $this->assertSame(0, Donation::count());
    }

    public function test_demo_payment_success_marks_completed_and_updates_campaign(): void
    {
        $user = $this->member();
        $campaign = Campaign::factory()->create(['raised_amount' => 1000, 'current_pledges' => 10]);

        $this->actingAs($user)->post(route('donations.store'), [
            'amount' => 750, 'gateway' => 'bkash', 'campaign_id' => $campaign->id,
        ]);

        $donation = Donation::firstOrFail();

        $this->actingAs($user)
            ->get(route('payment.demo.show', $donation->reference))
            ->assertOk()
            ->assertSee('ডেমো / স্যান্ডবক্স');

        $this->actingAs($user)
            ->post(route('payment.demo.confirm', $donation->reference), ['outcome' => 'success'])
            ->assertRedirect(route('donations.show', $donation->reference));

        $donation->refresh();
        $this->assertSame('completed', $donation->status);
        $this->assertTrue($donation->published_to_public_ledger);
        $this->assertNotNull($donation->gateway_trx_id);
        $this->assertSame('1750.00', $campaign->fresh()->raised_amount);
        $this->assertSame(11, (int) $campaign->fresh()->current_pledges);
    }

    public function test_demo_payment_failure_keeps_donation_failed(): void
    {
        $user = $this->member();
        $this->actingAs($user)->post(route('donations.store'), ['amount' => 100, 'gateway' => 'sslcommerz']);
        $donation = Donation::firstOrFail();

        $this->actingAs($user)
            ->post(route('payment.demo.confirm', $donation->reference), ['outcome' => 'fail']);

        $this->assertSame('failed', $donation->fresh()->status);
    }

    public function test_callback_is_idempotent(): void
    {
        $user = $this->member();
        $campaign = Campaign::factory()->create(['raised_amount' => 0, 'current_pledges' => 0]);
        $this->actingAs($user)->post(route('donations.store'), [
            'amount' => 200, 'gateway' => 'bkash', 'campaign_id' => $campaign->id,
        ]);
        $donation = Donation::firstOrFail();

        $this->actingAs($user)->post(route('payment.demo.confirm', $donation->reference), ['outcome' => 'success']);
        $this->actingAs($user)->post(route('payment.demo.confirm', $donation->reference), ['outcome' => 'success']);

        $this->assertSame('200.00', $campaign->fresh()->raised_amount, 'দুইবার কলব্যাক এলেও টাকা দুইবার যোগ হবে না');
    }

    public function test_other_member_cannot_see_or_confirm_someone_elses_donation(): void
    {
        $owner = $this->member();
        $stranger = $this->member();

        $this->actingAs($owner)->post(route('donations.store'), ['amount' => 100, 'gateway' => 'bkash']);
        $donation = Donation::firstOrFail();

        $this->actingAs($stranger)->get(route('payment.demo.show', $donation->reference))->assertForbidden();
        $this->actingAs($stranger)->post(route('payment.demo.confirm', $donation->reference), ['outcome' => 'success'])->assertForbidden();
    }

    public function test_admin_can_verify_manual_donation_once(): void
    {
        $member = $this->member();
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($member)->post(route('donations.store'), ['amount' => 300, 'gateway' => 'manual']);
        $donation = Donation::firstOrFail();
        $this->assertSame('manual', $donation->gateway);

        $this->actingAs($admin)->post(route('admin.donations.verify', $donation))->assertRedirect();
        $this->assertSame('completed', $donation->fresh()->status);

        $this->actingAs($admin)->post(route('admin.donations.verify', $donation))->assertStatus(409);
    }

    public function test_live_mode_callback_is_disabled_by_default(): void
    {
        $this->get(route('payment.callback', 'bkash'))->assertNotFound();
    }
}
