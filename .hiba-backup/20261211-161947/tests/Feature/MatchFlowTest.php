<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatchFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_donor_can_accept_match_and_handover_is_created(): void
    {
        $donor = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved']);
        $wish = Wish::factory()->create(['status' => 'open']);

        $this->actingAs($donor)->post(route('matches.accept', $listing), [
            'wish_id' => $wish->id,
            'safe_hub_id' => \App\Models\SafeHub::first()->id,
        ])->assertRedirect();

        $this->assertSame('reserved', $listing->fresh()->status);
        $this->assertSame('matched', $wish->fresh()->status);
        $handover = Handover::where('listing_id', $listing->id)->firstOrFail();
        $this->assertSame($wish->requester_id, $handover->recipient_id);
        $this->assertSame('pending_acceptance', $handover->status);
    }

    public function test_other_member_cannot_accept_match_for_listing(): void
    {
        $listing = Listing::factory()->create(['status' => 'approved']);
        $wish = Wish::factory()->create(['status' => 'open']);

        $this->actingAs(User::factory()->create())
            ->post(route('matches.accept', $listing), ['wish_id' => $wish->id, 'safe_hub_id' => 1])
            ->assertForbidden();
    }

    public function test_recipient_can_accept_pending_handover(): void
    {
        $recipient = User::factory()->create();
        $handover = Handover::factory()->create([
            'recipient_id' => $recipient->id,
            'status' => 'pending_acceptance',
        ]);

        $this->actingAs($recipient)
            ->post(route('handovers.accept', $handover))
            ->assertRedirect();

        $this->assertSame('scheduled', $handover->fresh()->status);
    }
}
