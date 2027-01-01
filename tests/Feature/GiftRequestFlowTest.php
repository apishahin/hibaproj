<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** গিফট কার্ড/ডিটেইল পাতার "অনুরোধ" বাটন — সম্পূর্ণ ফ্লো */
class GiftRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    /** পপআপের আবশ্যক বার্তা */
    private const NOTE = ['note' => 'আসসালামু আলাইকুম, আমার ছোট বোনের পড়াশোনার জন্য এটি দরকার।'];

    private function gifts(): array
    {
        $donor = User::factory()->create(['is_verified' => true]);
        $asker = User::factory()->create(['onboarding_completed' => true]);
        // নতুন নিয়মে অনুরোধকারীকে অন্তত একটি প্রকাশিত উপহার থাকতে হয়।
        Listing::factory()->create(['donor_id' => $asker->id, 'status' => 'approved', 'approved_at' => now()]);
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

        $res = $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE);

        $res->assertRedirect();
        $this->assertDatabaseHas('handovers', [
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $asker->id,
            'status' => 'pending_acceptance',
        ]);
        // সম্মতির আগে লিস্টিং এখনো খোলা থাকে; default-off mode doesn't show a separate schedule step.
        $this->assertSame('approved', $listing->fresh()->status);
        $this->actingAs($asker)->get(route('handovers.show', Handover::firstOrFail()))
            ->assertOk()->assertSee('দাতা উপহার reserve করবেন')
            ->assertDontSee('দাতা সময় ও স্থান প্রস্তাব করবেন');
    }

    public function test_request_note_is_the_first_chat_message_and_parties_can_reply(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $handover = Handover::firstOrFail();

        $this->assertDatabaseHas('handover_messages', [
            'handover_id' => $handover->id,
            'sender_id' => $asker->id,
            'body' => self::NOTE['note'],
        ]);
        $this->actingAs($donor)->get(route('handovers.show', $handover))->assertOk()->assertSee(self::NOTE['note']);

        $reply = 'আপনার বার্তা পেয়েছি, সেফ হাবে দেখা হবে।';
        $this->actingAs($donor)->post(route('handovers.message', $handover), ['body' => $reply])->assertRedirect();
        $this->assertDatabaseHas('handover_messages', [
            'handover_id' => $handover->id,
            'sender_id' => $donor->id,
            'body' => $reply,
        ]);
        $this->actingAs($asker)->get(route('handovers.show', $handover))->assertOk()->assertSee($reply);
    }

    public function test_recipient_handover_page_omits_redundant_bottom_summary(): void
    {
        [, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $handover = Handover::firstOrFail();

        $html = $this->actingAs($asker)->get(route('handovers.show', $handover))
            ->assertOk()->getContent();

        $this->assertStringNotContainsString('class="min-w-0 space-y-4 sm:space-y-5 lg:sticky" style="top:1rem"', $html);
        $this->assertStringNotContainsString('আরও হস্তান্তর তথ্য', $html);
        $this->assertStringNotContainsString('আপনাদের পরিকল্পনা', $html);
        $this->assertStringNotContainsString('মধ্যস্থতাকারী', $html);
        $this->assertStringContainsString('হস্তান্তর বাতিলের বিকল্প', $html);
        $this->assertStringNotContainsString('হস্তান্তরের ধাপ', $html);
        $this->assertStringNotContainsString('আপনার পরের কাজ', $html);
    }

    public function test_ajax_request_returns_json_message(): void
    {
        [, $asker, $listing] = $this->gifts();

        $this->actingAs($asker)
            ->postJson(route('gifts.request', $listing), self::NOTE)
            ->assertOk()
            ->assertJson(['requested' => true])
            ->assertJsonStructure(['requested', 'count', 'message']);
    }

    public function test_donor_cannot_request_own_gift(): void
    {
        [$donor, , $listing] = $this->gifts();

        $this->actingAs($donor)
            ->postJson(route('gifts.request', $listing), self::NOTE)
            ->assertStatus(422)
            ->assertJson(['requested' => false]);

        $this->assertSame(0, Handover::count());
    }

    public function test_admin_master_switch_blocks_new_requests(): void
    {
        [, $asker, $listing] = $this->gifts();
        Settings::put('features.handovers', false, 'features');

        $this->actingAs($asker)->postJson(route('gifts.request', $listing), self::NOTE)
            ->assertStatus(423)->assertJson(['requested' => false]);
        $this->assertSame(0, Handover::count());
    }

    public function test_disabling_new_requests_does_not_block_receipt_confirmation_for_reserved_handover(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $handover = Handover::firstOrFail();
        $this->actingAs($donor)->post(route('gifts.request.accept', $handover), ['finalization_ack' => '1'])->assertRedirect();
        Settings::put('features.handovers', false, 'features');

        // Reservation is after chat; don't reopen the legacy multi-step planning flow.
        $this->actingAs($donor)->post(route('handovers.schedule', $handover), [
            'place_type' => 'custom_public', 'custom_place_name' => 'Central public park gate',
            'custom_place_details' => 'Main public entrance', 'date_pending' => '1',
        ])->assertForbidden();

        $this->actingAs($asker)->postJson(route('handovers.transfer.confirm', $handover))
            ->assertOk()->assertJsonPath('ok', true);
        $this->assertSame('completed', $handover->fresh()->status);
        $this->assertSame('handed_over', $listing->fresh()->status);
    }

    public function test_duplicate_request_is_blocked(): void
    {
        [, $asker, $listing] = $this->gifts();

        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE);
        $this->actingAs($asker)
            ->postJson(route('gifts.request', $listing), self::NOTE)
            ->assertStatus(422)
            ->assertJson(['requested' => false]);

        $this->assertSame(1, Handover::count());
    }

    public function test_pending_gift_cannot_be_requested(): void
    {
        [, $asker, $listing] = $this->gifts();
        $listing->update(['status' => 'pending']);

        $this->actingAs($asker)
            ->postJson(route('gifts.request', $listing), self::NOTE)
            ->assertStatus(422);
    }

    public function test_partial_gift_reserves_only_requested_quantity_and_cancellation_restores_it(): void
    {
        [$donor, $firstRecipient, $listing] = $this->gifts();
        $secondRecipient = User::factory()->create(['onboarding_completed' => true]);
        Listing::factory()->create(['donor_id' => $secondRecipient->id, 'status' => 'approved', 'approved_at' => now()]);
        $listing->update([
            'quantity_total' => 4.500,
            'quantity_available' => 4.500,
            'quantity_unit' => 'কেজি',
            'allow_partial' => true,
        ]);

        $this->actingAs($firstRecipient)->post(route('gifts.request', $listing), self::NOTE + ['quantity' => '1.500'])->assertRedirect();
        $this->actingAs($secondRecipient)->post(route('gifts.request', $listing), self::NOTE + ['quantity' => '2.000'])->assertRedirect();
        $first = Handover::where('listing_id', $listing->id)->where('recipient_id', $firstRecipient->id)->firstOrFail();
        $second = Handover::where('listing_id', $listing->id)->where('recipient_id', $secondRecipient->id)->firstOrFail();

        $this->actingAs($donor)->post(route('gifts.request.accept', $first), ['finalization_ack' => '1'])->assertRedirect();
        $this->assertSame('3.000', (string) $listing->fresh()->quantity_available);
        $this->assertSame('approved', $listing->fresh()->status);
        $this->assertTrue($first->fresh()->quantity_reserved);
        $this->assertSame('pending_acceptance', $second->fresh()->status);

        $this->actingAs($donor)->post(route('gifts.request.accept', $second), ['finalization_ack' => '1'])->assertRedirect();
        $this->assertSame('1.000', (string) $listing->fresh()->quantity_available);
        $this->assertSame('scheduled', $second->fresh()->status);

        $this->actingAs($donor)->post(route('handovers.cancel', $first), ['reason' => 'পরিমাণটি আর দিতে পারছি না'])->assertRedirect();
        $this->assertSame('2.500', (string) $listing->fresh()->quantity_available);
        $this->assertSame('approved', $listing->fresh()->status);
        $this->assertSame('scheduled', $second->fresh()->status);
        $this->assertFalse($first->fresh()->quantity_reserved);
    }

    public function test_last_partial_reservation_does_not_cancel_already_reserved_handover(): void
    {
        [$donor, $firstRecipient, $listing] = $this->gifts();
        $secondRecipient = User::factory()->create(['onboarding_completed' => true]);
        Listing::factory()->create(['donor_id' => $secondRecipient->id, 'status' => 'approved', 'approved_at' => now()]);
        $listing->update(['quantity_total' => 2.000, 'quantity_available' => 2.000, 'allow_partial' => true]);

        $this->actingAs($firstRecipient)->post(route('gifts.request', $listing), self::NOTE + ['quantity' => '1.250'])->assertRedirect();
        $this->actingAs($secondRecipient)->post(route('gifts.request', $listing), self::NOTE + ['quantity' => '0.750'])->assertRedirect();
        $first = Handover::where('listing_id', $listing->id)->where('recipient_id', $firstRecipient->id)->firstOrFail();
        $second = Handover::where('listing_id', $listing->id)->where('recipient_id', $secondRecipient->id)->firstOrFail();

        $this->actingAs($donor)->post(route('gifts.request.accept', $first), ['finalization_ack' => '1'])->assertRedirect();
        $this->actingAs($donor)->post(route('gifts.request.accept', $second), ['finalization_ack' => '1'])->assertRedirect();
        $this->assertSame('0.000', (string) $listing->fresh()->quantity_available);
        $this->assertSame('reserved', $listing->fresh()->status);
        $this->assertSame('scheduled', $first->fresh()->status);
        $this->assertSame('scheduled', $second->fresh()->status);
        $this->assertTrue($first->fresh()->quantity_reserved);
        $this->assertTrue($second->fresh()->quantity_reserved);
    }

    public function test_donor_finalizes_one_request_and_notifies_other_requesters(): void
    {
        [$donor, $firstRecipient, $listing] = $this->gifts();
        $secondRecipient = User::factory()->create(['onboarding_completed' => true]);
        Listing::factory()->create(['donor_id' => $secondRecipient->id, 'status' => 'approved', 'approved_at' => now()]);

        $this->actingAs($firstRecipient)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $this->actingAs($secondRecipient)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $this->getJson(route('gifts.request-count', $listing))->assertOk()->assertJson(['count' => 2]);

        $accepted = Handover::where('listing_id', $listing->id)->where('recipient_id', $firstRecipient->id)->firstOrFail();
        $competing = Handover::where('listing_id', $listing->id)->where('recipient_id', $secondRecipient->id)->firstOrFail();
        $this->actingAs($donor)->get(route('handovers.show', $accepted))->assertOk()
            ->assertSee('কথা চূড়ান্ত—পণ্য রিজার্ভ করুন')
            ->assertSee('name="finalization_ack"', false)
            ->assertSee('অন্য সক্রিয় অনুরোধগুলো বন্ধ হবে', false);

        $this->actingAs($donor)->post(route('gifts.request.accept', $accepted), ['finalization_ack' => '1'])->assertRedirect();
        $this->assertSame('reserved', $listing->fresh()->status);
        $this->assertSame('scheduled', $accepted->fresh()->status);
        $this->assertSame('cancelled', $competing->fresh()->status);
        $this->assertSame($donor->id, $competing->fresh()->cancelled_by);
        $this->assertStringContainsString('অন্য একজন অনুরোধকারীকে বেছে নিয়ে পণ্যটি reserve করেছেন', $competing->fresh()->cancellation_reason);

        $otherNotice = $secondRecipient->fresh()->notifications()->latest()->first();
        $this->assertNotNull($otherNotice);
        $this->assertSame('এই পণ্যটি অন্য অনুরোধকারীর জন্য reserve হয়েছে', $otherNotice->data['title']);
        $this->actingAs($secondRecipient)->get(route('handovers.index', ['role' => 'recipient']))
            ->assertOk()->assertSee('অন্য একজন অনুরোধকারীকে বেছে নিয়ে পণ্যটি reserve করেছেন');

        $this->actingAs($donor)->post(route('handovers.cancel', $accepted), ['reason' => 'পরিকল্পনা পরিবর্তিত হয়েছে'])->assertRedirect();
        $this->assertSame('approved', $listing->fresh()->status);
        $this->assertSame('cancelled', $accepted->fresh()->status);
        $this->assertSame('cancelled', $competing->fresh()->status);
    }

    public function test_donor_cannot_finalize_without_explicit_confirmation(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $handover = Handover::firstOrFail();

        $this->actingAs($donor)
            ->from(route('handovers.show', $handover))
            ->post(route('gifts.request.accept', $handover))
            ->assertRedirect(route('handovers.show', $handover))
            ->assertSessionHasErrors('finalization_ack');

        $this->assertSame('approved', $listing->fresh()->status);
        $this->assertSame('pending_acceptance', $handover->fresh()->status);
    }

    public function test_admin_schedule_toggle_adds_pending_schedule_step_then_recipient_confirms_receipt(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        Settings::put('handovers.gift_schedule_enabled', true, 'handovers');
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $handover = Handover::firstOrFail();

        $this->actingAs($asker)->get(route('handovers.show', $handover))
            ->assertOk()
            ->assertSee('দাতা সময় ও স্থান প্রস্তাব করবেন')
            ->assertSee('দুজনের সম্মতি ও রিজার্ভ');
        $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->assertSee('সময় ও স্থান নির্ধারণ শুরু করুন');

        $this->actingAs($donor)->post(route('gifts.request.accept', $handover), ['finalization_ack' => '1'])->assertRedirect();
        $this->assertSame('scheduled', $handover->fresh()->status);
        $this->assertSame('approved', $listing->fresh()->status, 'The gift stays open until both participants confirm the schedule.');
        $this->assertSame(0, (int) $handover->fresh()->logistics_version);
        $this->assertNotEmpty($handover->fresh()->pin_plain);
        $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->assertSee('id="schedule-form"', false);

        $this->actingAs($donor)->post(route('handovers.schedule', $handover), [
            'handover_method' => 'in_person',
            'place_type' => 'custom_public',
            'custom_place_name' => 'Central public park gate',
            'custom_place_details' => 'Main public entrance',
            'date_pending' => '0',
            'scheduled_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $this->actingAs($asker)->post(route('handovers.logistics.confirm', $handover))->assertRedirect();
        $this->assertSame('reserved', $listing->fresh()->status);
        $this->assertTrue($handover->fresh()->awaitingRecipientReceipt());

        $this->actingAs($asker)->postJson(route('handovers.transfer.confirm', $handover))
            ->assertOk()->assertJsonPath('ok', true);
        $this->assertSame('completed', $handover->fresh()->status);
        $this->assertSame('handed_over', $listing->fresh()->status);
    }

    public function test_donor_finalization_reserves_gift_and_notifies_selected_requester(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE);
        $handover = Handover::firstOrFail();

        $this->actingAs($donor)->post(route('gifts.request.accept', $handover), ['finalization_ack' => '1'])->assertRedirect();

        $this->assertSame('scheduled', $handover->fresh()->status);
        $this->assertNull($handover->fresh()->scheduled_at);
        $this->assertFalse($handover->fresh()->date_pending);
        $this->assertNotEmpty($handover->fresh()->pin_plain);
        $this->assertSame('reserved', $listing->fresh()->status);
        $notice = $asker->fresh()->notifications()->latest()->first();
        $this->assertNotNull($notice);
        $this->assertSame('আপনার অনুরোধ চূড়ান্ত হয়েছে', $notice->data['title']);
        $this->assertStringContainsString('উপহারটি আপনার জন্য reserve করেছেন', $notice->data['body']);
    }

    public function test_ajax_reserve_exposes_next_step_on_same_handover_page_for_both_parties(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE)->assertRedirect();
        $handover = Handover::firstOrFail();

        $beforeState = $this->actingAs($asker)
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertOk()->json('workflow_state');
        $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->assertSee('কথা চূড়ান্ত—পণ্য রিজার্ভ করুন')
            ->assertDontSee('id="schedule-form"', false);

        $this->actingAs($donor)
            ->postJson(route('gifts.request.accept', $handover), ['finalization_ack' => '1'])
            ->assertOk()->assertJsonPath('ok', true)->assertJsonStructure(['workflow_state']);

        $this->assertSame('scheduled', $handover->fresh()->status);
        $this->assertFalse($handover->fresh()->date_pending);
        $this->assertNotEmpty($handover->fresh()->pin_plain);
        $afterState = $this->actingAs($asker)
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertOk()->json('workflow_state');
        $this->assertNotSame($beforeState, $afterState, 'The recipient poll should detect the reservation state change.');

        $donorReservedPage = $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()->assertDontSee('id="schedule-form"', false)
            ->assertSee('গ্রহীতার পণ্য পাওয়ার নিশ্চিতকরণের অপেক্ষায়')
            ->assertSee('আর মাত্র ১টি ধাপ বাকি')
            ->assertSee('নিজের পেজে নিশ্চিত করলেই হস্তান্তর সম্পন্ন হবে')
            ->assertDontSee('হস্তান্তরের ধাপ')
            ->assertDontSee('আপনাদের পরিকল্পনা')
            ->assertDontSee('মধ্যস্থতাকারী')
            ->assertDontSee('class="min-w-0 space-y-4 sm:space-y-5 lg:sticky"', false)
            ->assertDontSee('পণ্য হাতে পেয়েছি')->getContent();
        $chatBoxPosition = strpos($donorReservedPage, 'id="chat-box"');
        $awaitingNoticePosition = strpos($donorReservedPage, 'গ্রহীতার পণ্য পাওয়ার নিশ্চিতকরণের অপেক্ষায়');
        $this->assertNotFalse($chatBoxPosition, 'The same-page chat should remain visible after reservation.');
        $this->assertNotFalse($awaitingNoticePosition);
        $this->assertGreaterThan($chatBoxPosition, $awaitingNoticePosition, 'Show the donor waiting notice after the chat.');
        $this->actingAs($asker)->get(route('handovers.show', $handover))
            ->assertOk()->assertDontSee('id="schedule-form"', false)
            ->assertSee('সমন্বয় চ্যাট')
            ->assertSee('হস্তান্তরের শেষ ধাপ')
            ->assertSee('আপনার নিশ্চিতকরণ বাকি')
            ->assertSee('hourglass_top')
            ->assertSee('আপনার হস্তান্তর PIN')
            ->assertSee('আমি পণ্যটি হাতে পেয়েছি');
    }

    public function test_recipient_receipt_confirmation_alone_completes_and_unlists_reserved_gift(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE);
        $handover = Handover::firstOrFail();
        $this->actingAs($donor)->post(route('gifts.request.accept', $handover), ['finalization_ack' => '1'])->assertRedirect();
        $pin = $handover->fresh()->pin_plain;
        $this->assertNotEmpty($pin);

        $this->actingAs($donor)->postJson(route('handovers.transfer.confirm', $handover))
            ->assertForbidden();
        $this->actingAs($donor)->postJson(route('handovers.schedule', $handover), [])
            ->assertForbidden();
        $this->assertSame('scheduled', $handover->fresh()->status, 'Donor-side confirmation must not complete this path.');

        $this->actingAs($asker)->get(route('handovers.show', $handover))
            ->assertOk()->assertSee($pin)->assertSee('আমি পণ্যটি হাতে পেয়েছি');
        $this->actingAs($asker)->postJson(route('handovers.transfer.confirm', $handover))
            ->assertOk()->assertJsonPath('ok', true);

        $this->assertSame('completed', $handover->fresh()->status);
        $this->assertNotNull($handover->fresh()->recipient_transfer_confirmed_at);
        $this->assertSame('handed_over', $listing->fresh()->status);
        foreach ([$asker, $donor] as $participant) {
            $completedPage = $this->actingAs($participant)->get(route('handovers.show', $handover))
                ->assertOk()
                ->assertSee('শেষ ধাপ সম্পন্ন')
                ->assertSee('হস্তান্তর সম্পন্ন হয়েছে')
                ->assertDontSee('হস্তান্তরের ধাপ')
                ->assertDontSee('আপনাদের পরিকল্পনা')
                ->assertDontSee('মধ্যস্থতাকারী')
                ->assertDontSee('data-request-method-row', false)
                ->getContent();
            $chatPosition = strpos($completedPage, 'id="chat-box"');
            $completedStepPosition = strpos($completedPage, 'শেষ ধাপ সম্পন্ন');
            $this->assertNotFalse($chatPosition);
            $this->assertNotFalse($completedStepPosition);
            $this->assertGreaterThan($chatPosition, $completedStepPosition, 'The completed step should appear after chat for both participants.');
        }
    }

    public function test_accept_is_forbidden_for_non_donor(): void
    {
        [, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE);
        $handover = Handover::firstOrFail();

        $this->actingAs($asker)->post(route('gifts.request.accept', $handover))->assertForbidden();
        $this->assertSame('pending_acceptance', $handover->fresh()->status);
    }

    public function test_cancel_withdraws_request(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE);
        $handover = Handover::firstOrFail();

        $this->actingAs($asker)->postJson(route('gifts.request.cancel', $handover), ['reason' => 'পরিকল্পনা বদলে গেছে'])
            ->assertOk()->assertJson(['cancelled' => true]);

        $this->assertSame('cancelled', $handover->fresh()->status);
        $this->assertSame('approved', $listing->fresh()->status);

        $this->actingAs($asker)->get(route('handovers.show', $handover))
            ->assertOk()
            ->assertSee('এই হস্তান্তর বাতিল হয়েছে')
            ->assertSee('পরিকল্পনা বদলে গেছে')
            ->assertDontSee('আপনাদের পরিকল্পনা')
            ->assertDontSee('মধ্যস্থতাকারী')
            ->assertDontSee('data-request-method-row', false)
            ->assertDontSee('class="min-w-0 space-y-4 sm:space-y-5 lg:sticky"', false);

        $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()
            ->assertSee('এই হস্তান্তর বাতিল হয়েছে')
            ->assertSee('পরিকল্পনা বদলে গেছে')
            ->assertDontSee('আপনাদের পরিকল্পনা')
            ->assertDontSee('মধ্যস্থতাকারী')
            ->assertDontSee('data-request-method-row', false)
            ->assertDontSee('class="min-w-0 space-y-4 sm:space-y-5 lg:sticky"', false);
    }

    public function test_card_shows_sent_state_after_request(): void
    {
        [, $asker, $listing] = $this->gifts();

        $before = $this->actingAs($asker)->get(route('listings.show', $listing));
        $before->assertOk();
        $this->assertStringNotContainsString('অনুরোধ পাঠানো', $before->getContent());

        $this->actingAs($asker)->post(route('gifts.request', $listing), self::NOTE);

        $after = $this->actingAs($asker)->get(route('listings.show', $listing));
        $after->assertOk();
        $this->assertStringContainsString('অনুরোধ পাঠানো', $after->getContent());
    }

    public function test_request_note_is_optional(): void
    {
        [, $asker, $listing] = $this->gifts();

        $this->actingAs($asker)->postJson(route('gifts.request', $listing), [])
            ->assertOk()->assertJson(['requested' => true]);

        $handover = Handover::firstOrFail();
        $this->assertNull($handover->coordination_note);
        $this->assertDatabaseMissing('handover_messages', ['handover_id' => $handover->id]);
    }

    public function test_preferred_time_and_methods_are_kept_on_the_request(): void
    {
        [, $asker, $listing] = $this->gifts();

        $this->actingAs($asker)->postJson(route('gifts.request', $listing), [
            'note' => 'আসসালামু আলাইকুম, ল্যাম্পটি আমার দরকার।',
            'preferred_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'handover_methods' => ['safe_hub', 'courier'],
        ])->assertOk()->assertJson(['requested' => true]);

        $note = Handover::firstOrFail()->coordination_note;
        $this->assertStringContainsString('পছন্দের উপায়: সেফ হাব, কুরিয়ার', $note);
        $this->assertStringContainsString('গ্রহণের সময়:', $note);
    }

    public function test_donor_can_choose_and_change_one_requested_method_and_requester_sees_the_update(): void
    {
        [$donor, $asker, $listing] = $this->gifts();
        $note = 'আসসালামু আলাইকুম, উপহারটি আমার দরকার।';

        $this->actingAs($asker)->postJson(route('gifts.request', $listing), [
            'note' => $note,
            'handover_methods' => ['safe_hub', 'courier'],
        ])->assertOk()->assertJson(['requested' => true]);

        $handover = Handover::firstOrFail();
        $this->assertSame(['safe_hub', 'courier'], $handover->requestedHandoverMethods());
        $firstMessage = HandoverMessage::where('handover_id', $handover->id)->firstOrFail();
        $this->assertSame($note, $firstMessage->body);
        $this->assertStringNotContainsString('পছন্দের উপায়:', $firstMessage->body);

        $this->actingAs($donor)->postJson(route('handovers.request-method.select', $handover), [
            'method' => 'safe_hub',
        ])->assertOk()->assertJson(['ok' => true, 'selected' => 'safe_hub']);
        $this->assertSame('safe_hub', $handover->fresh()->donor_selected_handover_method);

        $this->actingAs($donor)->postJson(route('handovers.request-method.select', $handover), [
            'method' => 'courier',
        ])->assertOk()->assertJson(['ok' => true, 'selected' => 'courier']);
        $this->assertSame('courier', $handover->fresh()->donor_selected_handover_method);
        $this->assertSame(3, HandoverMessage::where('handover_id', $handover->id)->count());
        $this->actingAs($asker)->get(route('handovers.show', $handover))
            ->assertOk()->assertSee('দাতার বর্তমান পছন্দ')->assertSee('কুরিয়ার');
    }

    public function test_non_donor_cannot_choose_a_method_for_the_handover(): void
    {
        [, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->postJson(route('gifts.request', $listing), [
            'handover_methods' => ['safe_hub'],
        ])->assertOk();
        $handover = Handover::firstOrFail();

        $this->actingAs($asker)->post(route('handovers.request-method.select', $handover), [
            'method' => 'safe_hub',
        ])->assertForbidden();
    }

    public function test_new_request_keeps_previous_cancelled_handover_and_audit_record(): void
    {
        [, $asker, $listing] = $this->gifts();
        $this->actingAs($asker)->postJson(route('gifts.request', $listing), self::NOTE)->assertOk();
        $first = Handover::firstOrFail();
        $this->actingAs($asker)->postJson(route('gifts.request.cancel', $first), ['reason' => 'এখন নিতে পারব না'])->assertOk();

        $this->actingAs($asker)->postJson(route('gifts.request', $listing), self::NOTE)->assertOk();

        $this->assertSame(2, Handover::count());
        $this->assertSame('cancelled', $first->fresh()->status);
        $this->assertSame('এখন নিতে পারব না', $first->fresh()->cancellation_reason);
        $this->assertSame('pending_acceptance', Handover::latest('id')->firstOrFail()->status);
    }

    public function test_request_requires_the_admin_configured_number_of_published_gifts(): void
    {
        Settings::put('requests.require_published_gift', true, 'listings');
        Settings::put('requests.min_approved_gifts', 2, 'listings');
        $asker = User::factory()->create();
        $donor = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved', 'approved_at' => now()]);

        $blocked = $this->actingAs($asker)->postJson(route('gifts.request', $listing), self::NOTE)
            ->assertStatus(422)->assertJsonPath('requested', false);
        $this->assertStringContainsString('২টি', $blocked->json('message'));
        Listing::factory()->pending()->create(['donor_id' => $asker->id]);
        $this->actingAs($asker)->postJson(route('gifts.request', $listing), self::NOTE)->assertStatus(422);
        Listing::factory()->create(['donor_id' => $asker->id, 'status' => 'approved', 'approved_at' => now()]);
        $this->actingAs($asker)->postJson(route('gifts.request', $listing), self::NOTE)->assertStatus(422);
        Listing::factory()->create(['donor_id' => $asker->id, 'status' => 'approved', 'approved_at' => now()]);
        $this->actingAs($asker)->postJson(route('gifts.request', $listing), self::NOTE)->assertOk()->assertJson(['requested' => true]);
    }

    public function test_admin_can_turn_off_contribution_gate_and_set_or_remove_active_request_limit(): void
    {
        Settings::put('requests.require_published_gift', false, 'listings');
        Settings::put('requests.max_active_per_user', 1, 'listings');
        $asker = User::factory()->create();
        $donorOne = User::factory()->create();
        $donorTwo = User::factory()->create();
        $first = Listing::factory()->create(['donor_id' => $donorOne->id, 'status' => 'approved', 'approved_at' => now()]);
        $second = Listing::factory()->create(['donor_id' => $donorTwo->id, 'status' => 'approved', 'approved_at' => now()]);

        $this->actingAs($asker)->postJson(route('gifts.request', $first), self::NOTE)->assertOk();
        $this->actingAs($asker)->postJson(route('gifts.request', $second), self::NOTE)->assertStatus(422)->assertJsonPath('requested', false);
        $handover = Handover::where('recipient_id', $asker->id)->firstOrFail();
        $this->actingAs($asker)->postJson(route('gifts.request.cancel', $handover), ['reason' => 'অন্য উপহারটি চেষ্টা করব'])->assertOk();
        $this->actingAs($asker)->postJson(route('gifts.request', $second), self::NOTE)->assertOk();

        Settings::put('requests.max_active_per_user', 0, 'listings');
        $third = Listing::factory()->create(['donor_id' => User::factory()->create()->id, 'status' => 'approved', 'approved_at' => now()]);
        $this->actingAs($asker)->postJson(route('gifts.request', $third), self::NOTE)->assertOk();
    }

    public function test_guest_cannot_request(): void
    {
        [, , $listing] = $this->gifts();

        $this->post(route('gifts.request', $listing), self::NOTE)->assertRedirect(route('login'));
    }
}
