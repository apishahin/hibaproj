<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** গিফট কার্ড/ডিটেইল পাতার "অনুরোধ" বাটন — সম্পূর্ণ ফ্লো */
class GiftRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    private function gifts(): array
    {
        $donor = User::factory()->create(['is_verified' => true]);
        $asker = User::factory()->create(['onboarding_completed' => true]);
        $listing = Listing::create([
            'donor_id' => $donor->id,
            'category_id' => Category::factory()->create()->id,
            'title' => 'পড়ার টেবিল ল্যাম্প',
            'description' => 'ভালো অবস্থায় আছে।',
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'photos' => [],
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return [$donor, $asker, $listing];
    }

    public function test_approved_gift_can_be_requested_and_donor_sees_pending_handover(): void
    {
        [$donor, $asker, $listing] = $this->gifts();

        $res = $this->actingAs($asker)->post(route('gifts.request', $listing));

        $res->assertRedirect();
        $this->assertDatabaseHas('handovers', [
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $asker->id,
            'status' => 'pending_acceptance',
        ]);
        // সম্মতির আগে লিস্টিং এখনো খোলা থাকে
        $this->assertSame('approved', $listing->fresh()->status);
    }

    public function test_ajax_request_returns_json_message(): void
    {
        [, $asker, $listing] = $this->gifts();

        $this->actingAs($asker)
            ->postJson(route('gifts.request', $listing))
            ->assertOk()
            ->assertJson(['requested' => true])
            ->assertJsonStructure(['requested', 'count', 'message']);
    }

    public function test_donor_cannot_request_own_gift(): void
    {
        [$donor, , $listing] = $this->gifts();

        $this->actingAs($donor)
            ->postJson(route('gifts.request', $listing))
            ->assertStatus(422)
            ->assertJson(['requested' => false]);

        $this->assertSame(0, Handover::count());
    }

    public function test_duplicate_request_is_blocked(): void
    {
        [, $asker, $listing] = $this->gifts();

        $this->actingAs($asker)->post(route('gifts.request', $listing));
        $this->actingAs($asker)
            ->postJson(route('gifts.request', $listing))
            ->assertStatus(422)
            ->assertJson(['requested' => false]);

        $this->assertSame(1, Handover::count());
    }

    public function test_pending_gift_cannot_be_requested(): void
    {
        [, $asker, $listing] = $this->gifts();
        $listing->update(['status' => 'pending']);

        $this->actingAs($asker)
            ->postJson(route('gifts.request', $listing))
            ->assertStatus(422);
    }

    public function test_donor_accept_reserves_gift_and_notifies_asker(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing));
        $handover = Handover::firstOrFail();

        $this->actingAs($donor)->post(route('gifts.request.accept', $handover))->assertRedirect();

        $this->assertSame('scheduled', $handover->fresh()->status);
        $this->assertNotNull($handover->fresh()->scheduled_at);
        $this->assertSame('reserved', $listing->fresh()->status);
        $this->assertGreaterThan(0, $asker->fresh()->notifications()->count());
    }

    public function test_accept_is_forbidden_for_non_donor(): void
    {
        [, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing));
        $handover = Handover::firstOrFail();

        $this->actingAs($asker)->post(route('gifts.request.accept', $handover))->assertForbidden();
        $this->assertSame('pending_acceptance', $handover->fresh()->status);
    }

    public function test_cancel_withdraws_request(): void
    {
        [, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing));
        $handover = Handover::firstOrFail();

        $this->actingAs($asker)->postJson(route('gifts.request.cancel', $handover))
            ->assertOk()->assertJson(['cancelled' => true]);

        $this->assertSame('cancelled', $handover->fresh()->status);
        $this->assertSame('approved', $listing->fresh()->status);
    }

    public function test_card_shows_sent_state_after_request(): void
    {
        [, $asker, $listing] = $this->gifts();

        $before = $this->actingAs($asker)->get(route('listings.show', $listing));
        $before->assertOk();
        $this->assertStringNotContainsString('অনুরোধ পাঠানো', $before->getContent());

        $this->actingAs($asker)->post(route('gifts.request', $listing));

        $after = $this->actingAs($asker)->get(route('listings.show', $listing));
        $after->assertOk();
        $this->assertStringContainsString('অনুরোধ পাঠানো', $after->getContent());
    }

    public function test_guest_cannot_request(): void
    {
        [, , $listing] = $this->gifts();

        $this->post(route('gifts.request', $listing))->assertRedirect(route('login'));
    }
}
