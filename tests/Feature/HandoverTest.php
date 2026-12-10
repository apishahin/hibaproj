<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function makeHandover(): array
    {
        $donor = User::factory()->create();
        $recipient = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'reserved']);
        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $recipient->id,
            'status' => 'scheduled',
            'scheduled_at' => now()->addDay(),
        ]);

        return [$donor, $recipient, $handover];
    }

    public function test_pin_is_hidden_from_serialization(): void
    {
        [, , $handover] = $this->makeHandover();

        $this->assertArrayNotHasKey('pin_hash', $handover->toArray());
        $this->assertArrayNotHasKey('pin_plain', $handover->toArray());
    }

    public function test_recipient_cannot_verify_pin(): void
    {
        [, $recipient, $handover] = $this->makeHandover();

        $this->actingAs($recipient)
            ->post(route('handovers.pin.verify', $handover), ['pin' => '123456'])
            ->assertForbidden();
    }

    public function test_wrong_pin_increments_attempts(): void
    {
        [$donor, , $handover] = $this->makeHandover();

        $this->actingAs($donor)
            ->post(route('handovers.pin.verify', $handover), ['pin' => '000000'])
            ->assertSessionHasErrors('pin');

        $this->assertSame(1, $handover->fresh()->pin_attempts);
    }

    public function test_correct_pin_completes_handover_and_updates_listing(): void
    {
        [$donor, , $handover] = $this->makeHandover();
        $handover->setPin('654321');
        $handover->save();

        $this->actingAs($donor)
            ->post(route('handovers.pin.verify', $handover), ['pin' => '654321'])
            ->assertRedirect(route('handovers.show', $handover));

        $this->assertSame('completed', $handover->fresh()->status);
        $this->assertSame('handed_over', $handover->listing->fresh()->status);
    }

    public function test_recipient_sees_own_pin_but_never_hashes(): void
    {
        [$donor, $recipient, $handover] = $this->makeHandover();

        $this->actingAs($recipient)
            ->get(route('handovers.pin', $handover))
            ->assertOk()
            ->assertSee('আপনার যাচাই কোড')
            ->assertDontSee('pin_hash');

        // অন্য সদস্য এই পাতাটি দেখতে পারবে না
        $stranger = User::factory()->create();
        $this->actingAs($stranger)->get(route('handovers.pin', $handover))->assertForbidden();

        // দাতা যাচাই ফর্ম দেখেন, গ্রহীতার PIN দেখেন না
        $this->actingAs($donor)
            ->get(route('handovers.pin', $handover))
            ->assertOk()
            ->assertSee('যাচাই সম্পন্ন করুন')
            ->assertDontSee('আপনার যাচাই কোড');
    }

    public function test_unrelated_member_cannot_view_handover(): void
    {
        [, , $handover] = $this->makeHandover();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('handovers.show', $handover))->assertForbidden();
    }

    public function test_mediator_can_message_in_handover(): void
    {
        [, , $handover] = $this->makeHandover();
        $handover->update(['mediator_id' => User::factory()->create()->id]);

        $this->actingAs($handover->mediator)->post(route('handovers.message', $handover), [
            'body' => 'আসসালামু আলাইকুম, সময় নিশ্চিত হয়েছে।',
        ])->assertRedirect();

        $this->assertDatabaseHas('handover_messages', ['handover_id' => $handover->id]);
    }
}
