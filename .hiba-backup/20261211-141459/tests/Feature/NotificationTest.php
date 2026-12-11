<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_donor_is_notified_when_listing_is_approved(): void
    {
        $moderator = User::where('email', 'moderator@hiba.test')->firstOrFail();
        $donor = User::factory()->create();
        $listing = Listing::factory()->pending()->create(['donor_id' => $donor->id]);

        $this->actingAs($moderator)->post(route('admin.moderation.approve', $listing));

        $this->assertSame(1, $donor->fresh()->notifications()->count());
        $this->assertSame('আপনার উপহার অনুমোদিত হয়েছে', $donor->fresh()->notifications()->first()->data['title']);
    }

    public function test_recipient_is_notified_on_new_chat_message(): void
    {
        $donor = User::factory()->create();
        $recipient = User::factory()->create();
        $handover = \App\Models\Handover::factory()->create([
            'donor_id' => $donor->id, 'recipient_id' => $recipient->id, 'status' => 'scheduled',
        ]);

        $this->actingAs($donor)->post(route('handovers.message', $handover), ['body' => 'সময় নিশ্চিত হয়েছে।']);

        $this->assertSame(1, $recipient->fresh()->notifications()->count());
        $this->assertSame(0, $donor->fresh()->notifications()->count());
    }

    public function test_member_can_mark_all_notifications_read(): void
    {
        $member = User::where('email', 'member@hiba.test')->firstOrFail();
        $this->assertGreaterThan(0, $member->unreadNotifications->count());

        $this->actingAs($member)->post(route('notifications.read-all'))->assertRedirect();

        $this->assertSame(0, $member->fresh()->unreadNotifications->count());
    }
}
