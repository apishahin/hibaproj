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
            'date_pending' => false,
            'logistics_version' => 1,
            'donor_logistics_confirmed_version' => 1,
            'recipient_logistics_confirmed_version' => 1,
            'donor_transfer_confirmed_at' => now(),
            'recipient_transfer_confirmed_at' => now(),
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

    public function test_same_page_pin_step_shows_code_only_to_recipient_and_ajax_verifies(): void
    {
        [$donor, $recipient, $handover] = $this->makeHandover();
        $recipientPin = $handover->pin_plain;

        $this->actingAs($recipient)->get(route('handovers.show', $handover))
            ->assertOk()->assertSee('আপনার যাচাই কোড')->assertSee($recipientPin);
        $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->assertSee('গ্রহীতার PIN')->assertDontSee($recipientPin);

        $this->actingAs($donor)
            ->postJson(route('handovers.pin.verify', $handover), ['pin' => str_replace(' ', '', $recipientPin)])
            ->assertOk()->assertJsonPath('ok', true)->assertJsonStructure(['workflow_state']);

        $this->assertSame('completed', $handover->fresh()->status);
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

    public function test_chat_feed_reports_counterpart_online_and_last_seen_after_five_minutes(): void
    {
        [$donor, $recipient, $handover] = $this->makeHandover();

        $this->actingAs($recipient)
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertOk()
            ->assertJsonPath('presence.online', false)
            ->assertJsonPath('presence.last_seen_human', null);

        $this->actingAs($donor)
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertOk()
            ->assertJsonPath('presence.online', true);

        $this->travel(6)->minutes();
        $offline = $this->actingAs($donor)
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertOk()
            ->assertJsonPath('presence.online', false);

        $this->assertNotNull($offline->json('presence.last_seen_human'));
        $this->assertDatabaseHas('handover_chat_presence', [
            'handover_id' => $handover->id,
            'user_id' => $recipient->id,
        ]);
    }

    public function test_chat_typing_state_is_visible_to_counterpart_and_can_be_cleared(): void
    {
        [$donor, $recipient, $handover] = $this->makeHandover();

        $this->actingAs($recipient)
            ->postJson(route('handovers.typing', $handover), ['typing' => true])
            ->assertOk()->assertJson(['ok' => true]);

        $this->actingAs($donor)
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertOk()->assertJsonPath('typing', true);

        $this->actingAs($recipient)
            ->postJson(route('handovers.typing', $handover), ['typing' => false])
            ->assertOk();

        $this->actingAs($donor)
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertOk()->assertJsonPath('typing', false);

        $stranger = User::factory()->create();
        $this->actingAs($stranger)
            ->postJson(route('handovers.typing', $handover), ['typing' => true])
            ->assertForbidden();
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

    public function test_schedule_infers_public_place_from_name_without_type_or_details(): void
    {
        [$donor, , $handover] = $this->makeHandover();

        $this->actingAs($donor)->post(route('handovers.schedule', $handover), [
            'custom_place_name' => 'Central public library entrance',
            'date_pending' => '1',
        ])->assertRedirect();

        $this->assertSame('custom_public', $handover->fresh()->place_type);
        $this->assertSame('Central public library entrance', $handover->fresh()->custom_place_name);
        $this->assertNull($handover->fresh()->custom_place_details);
        $this->assertTrue($handover->fresh()->date_pending);
    }

    public function test_donor_pending_listing_page_flows_from_product_to_chat_to_final_reservation(): void
    {
        $donor = User::factory()->create();
        $recipient = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved']);
        $handover = Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $recipient->id,
            'status' => 'pending_acceptance',
            'date_pending' => true,
            'coordination_note' => 'আগামীকাল বিকেলে নিলে সুবিধা হবে।',
        ]);

        $html = $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->getContent();
        $productPosition = strpos($html, 'data-handover-product-card');
        $chatPosition = strpos($html, 'id="chat-box-card"');
        $confirmationPosition = strpos($html, 'id="finalize-heading"');

        $this->assertNotFalse($productPosition);
        $this->assertNotFalse($chatPosition);
        $this->assertNotFalse($confirmationPosition);
        $this->assertTrue($productPosition < $chatPosition);
        $this->assertTrue($chatPosition < $confirmationPosition);
        $this->assertStringContainsString('name="finalization_ack" value="1"', $html);
        $this->assertStringContainsString('আগামীকাল বিকেলে নিলে সুবিধা হবে।', $html);
        $this->assertStringContainsString('কথা চূড়ান্ত—পণ্য রিজার্ভ করুন', $html);
        $this->assertStringNotContainsString('id="schedule-form"', $html);
        $this->assertStringNotContainsString('আপনাদের পরিকল্পনা', $html);
    }

    public function test_handover_detail_uses_admin_flags_for_place_date_and_chat_controls(): void
    {
        [$donor, , $handover] = $this->makeHandover();
        \App\Support\Settings::fake([
            'handovers.allow_safe_hub' => false,
            'handovers.allow_custom_public_place' => true,
            'handovers.allow_date_pending' => false,
            'features.chat' => false,
        ]);

        try {
            $this->actingAs($donor)->get(route('handovers.show', $handover))->assertOk()
                ->assertDontSee('name="handover_choice" value="safe_hub"', false)
                ->assertSee('name="custom_place_name"', false)
                ->assertDontSee('name="date_pending" value="1"', false)
                ->assertSee('name="date_pending" value="0"', false)
                ->assertDontSee('data-chat-form', false)
                ->assertSee('সমন্বয় চ্যাট এখন বন্ধ');

            $this->actingAs($donor)->post(route('handovers.message', $handover), ['body' => 'এটি পাঠানো উচিত নয়'])
                ->assertStatus(423);
            $this->actingAs($donor)->get(route('handovers.messages.feed', $handover))
                ->assertStatus(423);
        } finally {
            \App\Support\Settings::resetFake();
        }
    }

    public function test_handover_page_explains_when_admin_disables_all_handover_methods(): void
    {
        [$donor, , $handover] = $this->makeHandover();
        $handover->update(['place_type' => 'safe_hub', 'safe_hub_id' => null, 'custom_place_name' => null]);
        \App\Support\Settings::fake([
            'handovers.allow_safe_hub' => false,
            'handovers.allow_custom_public_place' => false,
            'listings.handover_options' => ['courier' => ['enabled' => false]],
        ]);

        try {
            $this->actingAs($donor)->get(route('handovers.show', $handover))->assertOk()
                ->assertSee('সব পদ্ধতি বন্ধ রেখেছেন')
                ->assertDontSee('data-handover-schedule data-initial-place=', false);
        } finally {
            \App\Support\Settings::resetFake();
        }
    }

    public function test_handover_detail_shows_product_summary_photo_and_fallback(): void
    {
        [$donor, , $handover] = $this->makeHandover();
        $listing = $handover->listing;
        $listing->update([
            'title' => 'মানি প্ল্যান্ট চারা',
            'photos' => ['listings/handover-original.jpg'],
            'thumb_path' => 'listings/handover-thumb.jpg',
        ]);
        $listing = $listing->fresh();
        $photoUrl = $listing->thumbUrl();

        $html = $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->getContent();
        $this->assertStringContainsString('data-handover-product-card', $html);
        $this->assertStringContainsString('data-handover-product-image', $html);
        $this->assertStringContainsString('src="'.$photoUrl.'"', $html);
        $this->assertStringContainsString('মানি প্ল্যান্ট চারা', $html);
        $this->assertStringContainsString(route('listings.show', $listing), $html);

        $listing->update(['photos' => [], 'thumb_path' => null]);
        $htmlWithoutPhoto = $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->getContent();
        $this->assertStringContainsString('data-handover-product-placeholder', $htmlWithoutPhoto);
        $this->assertStringNotContainsString('data-handover-product-image', $htmlWithoutPhoto);
    }

    public function test_courier_method_saves_optional_name_and_respects_admin_toggle(): void
    {
        [$donor, $recipient, $withName] = $this->makeHandover();
        $withName->listing->update(['handover_modes' => ['courier']]);
        \App\Support\Settings::fake([
            'listings.handover_options' => ['courier' => ['enabled' => true]],
            'handovers.allow_safe_hub' => false,
            'handovers.allow_custom_public_place' => false,
            'handovers.allow_date_pending' => true,
        ]);

        try {
            $this->actingAs($donor)->post(route('handovers.schedule', $withName), [
                'handover_method' => 'courier',
                'courier_name' => 'Pathao',
                'date_pending' => '1',
            ])->assertRedirect();
            $this->assertDatabaseHas('handovers', [
                'id' => $withName->id,
                'handover_method' => 'courier',
                'courier_name' => 'Pathao',
            ]);
            $this->actingAs($donor)->get(route('handovers.show', $withName))->assertOk()
                ->assertSee('কুরিয়ার')->assertSee('Pathao')
                ->assertSee('name="handover_choice" value="courier"', false)
                ->assertSee('Sundarban Courier Service')->assertSee('Steadfast Courier')
                ->assertSee('এখনো ঠিক করিনি / পরে ঠিক করব');
            $this->actingAs($recipient)->post(route('handovers.schedule', $withName), [
                'handover_method' => 'courier', 'courier_name' => 'RedX', 'date_pending' => '1',
            ])->assertRedirect();
            $this->assertDatabaseHas('handovers', ['id' => $withName->id, 'courier_name' => 'RedX']);
            $this->actingAs($recipient)->get(route('handovers.show', $withName))->assertOk()->assertSee('RedX');

            [$donorUnsupported, , $unsupported] = $this->makeHandover();
            $unsupported->listing->update(['handover_modes' => ['safe_hub'], 'handover_mode' => 'safe_hub']);
            $this->actingAs($donorUnsupported)->get(route('handovers.show', $unsupported))->assertOk()
                ->assertDontSee('name="courier_name"', false)
                ->assertDontSee('name="handover_choice" value="courier"', false);
            $this->actingAs($donorUnsupported)->post(route('handovers.schedule', $unsupported), [
                'handover_method' => 'courier', 'courier_name' => 'Pathao', 'date_pending' => '1',
            ])->assertStatus(422);

            [$donorWithoutName, , $withoutName] = $this->makeHandover();
            $withoutName->listing->update(['handover_modes' => ['courier']]);
            $this->actingAs($donorWithoutName)->post(route('handovers.schedule', $withoutName), [
                'handover_method' => 'courier',
                'courier_name' => '',
                'date_pending' => '1',
            ])->assertRedirect();
            $this->assertDatabaseHas('handovers', [
                'id' => $withoutName->id,
                'handover_method' => 'courier',
                'courier_name' => null,
            ]);

            \App\Support\Settings::fake(['listings.handover_options' => ['courier' => ['enabled' => false]]]);
            // Admin বন্ধ করলেও আগে থেকেই কুরিয়ারে থাকা handover একই পদ্ধতিতে এগোতে পারবে।
            $this->actingAs($donorWithoutName)->post(route('handovers.schedule', $withoutName), [
                'handover_method' => 'courier',
                'courier_name' => '',
                'date_pending' => '1',
            ])->assertRedirect();

            [$donorDisabled, , $disabled] = $this->makeHandover();
            $disabled->listing->update(['handover_modes' => ['courier']]);
            $this->actingAs($donorDisabled)->post(route('handovers.schedule', $disabled), [
                'handover_method' => 'courier',
                'courier_name' => 'Pathao',
                'date_pending' => '1',
            ])->assertStatus(422);
            $this->actingAs($donorDisabled)->get(route('handovers.show', $disabled))->assertOk()
                ->assertDontSee('name="courier_name"', false)
                ->assertDontSee('name="handover_choice" value="courier"', false);
        } finally {
            \App\Support\Settings::resetFake();
        }
    }

    public function test_handover_page_hides_redundant_place_fields_and_moves_cancellation_to_bottom(): void
    {
        [$donor, , $handover] = $this->makeHandover();

        $response = $this->actingAs($donor)->get(route('handovers.show', $handover))->assertOk();
        $response->assertDontSee('name="place_type"', false);
        $response->assertDontSee('name="custom_place_details"', false);
        $response->assertSee('হস্তান্তর বাতিলের বিকল্প');
    }

    public function test_custom_public_place_and_later_date_are_mutually_confirmed_separately_from_transfer(): void
    {
        [$donor, $recipient, $handover] = $this->makeHandover();
        $handover->update([
            'scheduled_at' => null, 'date_pending' => true, 'place_type' => 'custom_public',
            'custom_place_name' => 'Central public library entrance',
            'custom_place_details' => 'Main entrance, daytime only',
            'logistics_version' => 0,
            'donor_logistics_confirmed_version' => null,
            'recipient_logistics_confirmed_version' => null,
            'donor_transfer_confirmed_at' => null,
            'recipient_transfer_confirmed_at' => null,
        ]);

        $this->actingAs($donor)->post(route('handovers.schedule', $handover), [
            'place_type' => 'custom_public', 'custom_place_name' => 'Central public library entrance',
            'custom_place_details' => 'Main entrance, daytime only', 'date_pending' => '1',
        ])->assertRedirect();
        $this->assertTrue($handover->fresh()->date_pending);
        $this->assertSame(1, $handover->fresh()->donor_logistics_confirmed_version);
        $this->assertNull($handover->fresh()->recipient_logistics_confirmed_version);

        $this->actingAs($recipient)->post(route('handovers.logistics.confirm', $handover))->assertRedirect();
        $this->assertTrue($handover->fresh()->logisticsMutuallyConfirmed());
        $this->actingAs($donor)->get(route('handovers.pin', $handover))->assertForbidden();

        $this->actingAs($recipient)->post(route('handovers.schedule', $handover), [
            'place_type' => 'custom_public', 'custom_place_name' => 'Central public library entrance',
            'custom_place_details' => 'Main entrance, daytime only', 'date_pending' => '0',
            'scheduled_at' => now()->addDays(3)->format('Y-m-d\\TH:i'),
        ])->assertRedirect();
        $this->assertFalse($handover->fresh()->date_pending);
        $this->actingAs($donor)->post(route('handovers.logistics.confirm', $handover))->assertRedirect();

        $this->actingAs($donor)->post(route('handovers.transfer.confirm', $handover))->assertRedirect();
        $this->actingAs($recipient)->post(route('handovers.transfer.confirm', $handover))->assertRedirect();
        $handover->setPin('654321');
        $handover->save();
        $this->actingAs($donor)->post(route('handovers.pin.verify', $handover), ['pin' => '654321'])
            ->assertRedirect(route('handovers.show', $handover));
        $this->assertSame('completed', $handover->fresh()->status);
    }

    public function test_cancellation_by_either_party_records_optional_reason_invalidates_pin_and_republishes_eligible_listing(): void
    {
        [$donor, $recipient, $handover] = $this->makeHandover();
        $handover->listing->update(['approved_at' => now(), 'status' => 'reserved']);
        $originalHash = $handover->pin_hash;

        $this->actingAs($recipient)->postJson(route('handovers.cancel', $handover), ['reason' => 'পরিকল্পনা বদলে গেছে'])
            ->assertOk()->assertJson(['cancelled' => true]);

        $this->assertSame('cancelled', $handover->fresh()->status);
        $this->assertSame($recipient->id, $handover->fresh()->cancelled_by);
        $this->assertSame('পরিকল্পনা বদলে গেছে', $handover->fresh()->cancellation_reason);
        $this->assertNotSame($originalHash, $handover->fresh()->pin_hash);
        $this->assertNull($handover->fresh()->pin_expires_at);
        $this->assertSame('approved', $handover->listing->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'handover.cancelled', 'target_id' => $handover->id]);
    }

    public function test_handover_can_be_cancelled_without_a_reason(): void
    {
        [$donor, , $handover] = $this->makeHandover();

        $this->actingAs($donor)->postJson(route('handovers.cancel', $handover), [])
            ->assertOk()->assertJson(['cancelled' => true]);

        $this->assertSame('cancelled', $handover->fresh()->status);
        $this->assertNull($handover->fresh()->cancellation_reason);
    }

    public function test_completed_handover_cannot_be_ordinary_cancelled(): void
    {
        [$donor, , $handover] = $this->makeHandover();
        $handover->update(['status' => 'completed', 'completed_at' => now()]);
        $this->actingAs($donor)->post(route('handovers.cancel', $handover), ['reason' => 'এটি বাতিলের কারণ'])
            ->assertForbidden();
    }

}
