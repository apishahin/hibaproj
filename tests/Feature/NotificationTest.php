<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Handover;
use App\Models\HandoverMessage;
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

    public function test_public_site_header_exposes_notification_center_and_unread_count(): void
    {
        $member = User::factory()->create();
        $member->notify(new \App\Notifications\HibaNotice(
            'নতুন সহায়তার খবর',
            'আপনার প্রস্তাবের উত্তর এসেছে।',
            'volunteer_activism',
            route('notifications.index'),
            \App\Services\Notify\Notifier::TYPE_REQUEST,
        ));
        $notification = $member->fresh()->notifications()->firstOrFail();

        $html = $this->actingAs($member)->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString(route('notifications.index'), $html);
        $this->assertStringContainsString('data-bell-count-wrap', $html);
        $this->assertStringContainsString('data-has-count="1"', $html);
        $this->assertStringContainsString('inline-flex lg:hidden', $html);
        $this->assertStringContainsString('data-notification-root', $html);
        $this->assertStringContainsString('data-notification-filter="unread"', $html);
        $this->assertStringContainsString('নতুন সহায়তার খবর', $html, 'সাম্প্রতিক নোটিফিকেশন খোলার আগেই HTML-এ থাকে');
        $this->assertStringContainsString(route('notifications.read', ['notification' => '__ID__']), $html);
        $this->assertStringContainsString(route('notifications.read-all'), $html);
        $this->assertStringContainsString('data-notification-mark-read', $html);
        $this->assertStringContainsString('data-notification-read-all', $html);
        $this->assertStringNotContainsString('data-notification-status', $html, 'প্রাথমিক notification তালিকায় loading placeholder নেই');
    }

    public function test_header_chat_dock_shows_latest_message_immediately_without_waiting_for_feed(): void
    {
        $donor = User::factory()->create();
        $recipient = User::factory()->create();
        $handover = Handover::factory()->create(['donor_id' => $donor->id, 'recipient_id' => $recipient->id]);
        HandoverMessage::create(['handover_id' => $handover->id, 'sender_id' => $recipient->id, 'body' => 'সেফ হাবে দেখা করার সময় ঠিক হয়েছে।']);

        $this->actingAs($donor)->get(route('home'))->assertOk()
            ->assertSee('data-chat-dock-open', false)
            ->assertSee('সেফ হাবে দেখা করার সময় ঠিক হয়েছে।');
    }

    public function test_notification_center_renders_saved_in_app_notifications(): void
    {
        $member = User::factory()->create();
        $member->notify(new \App\Notifications\HibaNotice(
            'উপহার অনুমোদিত হয়েছে',
            'আপনার বইটি এখন সবার জন্য দেখা যাচ্ছে।',
            'verified',
            route('listings.explore'),
            \App\Services\Notify\Notifier::TYPE_LISTING,
        ));

        $this->actingAs($member)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('উপহার অনুমোদিত হয়েছে')
            ->assertSee('আপনার বইটি এখন সবার জন্য দেখা যাচ্ছে।');
    }

    public function test_bell_feed_lists_only_the_signed_in_users_notifications_and_can_mark_one_read(): void
    {
        $member = User::factory()->create();
        $outsider = User::factory()->create();
        $member->notify(new \App\Notifications\HibaNotice(
            'আপনার জন্য নতুন খবর',
            'এখানে খবরের বিবরণ আছে।',
            'notifications',
            route('notifications.index'),
            \App\Services\Notify\Notifier::TYPE_GENERAL,
        ));
        $outsider->notify(new \App\Notifications\HibaNotice(
            'অন্য সদস্যের খবর', 'এটি অন্যের ব্যক্তিগত খবর।', 'notifications', route('home'),
            \App\Services\Notify\Notifier::TYPE_GENERAL,
        ));
        $notification = $member->fresh()->notifications()->firstOrFail();
        $otherNotification = $outsider->fresh()->notifications()->firstOrFail();

        $this->actingAs($member)->getJson(route('notifications.feed'))
            ->assertOk()
            ->assertJsonPath('items.0.id', (string) $notification->id)
            ->assertJsonPath('items.0.title', 'আপনার জন্য নতুন খবর')
            ->assertJsonPath('items.0.is_new', true)
            ->assertJsonPath('items.0.read', false);

        $this->actingAs($member)->postJson(route('notifications.read', $notification->id))
            ->assertOk()->assertJson(['ok' => true]);
        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($member)->postJson(route('notifications.read', $otherNotification->id))->assertNotFound();
    }

    public function test_chat_message_alerts_stay_out_of_the_notification_center(): void
    {
        $member = User::factory()->create();
        $member->notify(new \App\Notifications\HibaNotice(
            'নতুন বার্তা — আরিফ', 'আপনার চ্যাটে একটি বার্তা এসেছে।', 'forum',
            route('home'), \App\Services\Notify\Notifier::TYPE_MESSAGE,
        ));
        $member->notify(new \App\Notifications\HibaNotice(
            'উপহারের অনুরোধ গৃহীত হয়েছে', 'হস্তান্তরের সময় ঠিক করুন।', 'handshake',
            route('notifications.index'), \App\Services\Notify\Notifier::TYPE_HANDOVER,
        ));

        $this->actingAs($member)->getJson(route('notifications.feed'))
            ->assertOk()
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.title', 'উপহারের অনুরোধ গৃহীত হয়েছে');

        $this->actingAs($member)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('উপহারের অনুরোধ গৃহীত হয়েছে')
            ->assertDontSee('নতুন বার্তা — আরিফ');

        $chatAlert = $member->fresh()->notifications()->where('data->icon', 'forum')->firstOrFail();
        $siteAlert = $member->fresh()->notifications()->where('data->icon', 'handshake')->firstOrFail();
        $this->actingAs($member)->postJson(route('notifications.read-all'))->assertOk();
        $this->assertNull($chatAlert->fresh()->read_at, 'চ্যাটের alert বার্তা-পড়ার অবস্থাকে বদলাবে না');
        $this->assertNotNull($siteAlert->fresh()->read_at, 'Read all শুধু notification পড়া হিসেবে চিহ্নিত করবে');
    }

    public function test_notification_center_links_to_target_and_offers_individual_mark_read(): void
    {
        $member = User::factory()->create();
        $member->notify(new \App\Notifications\HibaNotice(
            'উপহার অনুমোদিত হয়েছে', 'আপনার গাছটি প্রকাশিত হয়েছে।', 'verified',
            route('listings.explore'), \App\Services\Notify\Notifier::TYPE_LISTING,
        ));
        $notification = $member->fresh()->notifications()->firstOrFail();

        $this->actingAs($member)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee(route('notifications.open', $notification->id), false)
            ->assertSee(route('notifications.read', $notification->id), false)
            ->assertSee('বিস্তারিত দেখুন')
            ->assertSee('পঠিত');
    }

    public function test_opening_a_notification_marks_it_read_and_redirects_to_its_safe_target(): void
    {
        $member = User::factory()->create();
        $member->notify(new \App\Notifications\HibaNotice(
            'আপনার জন্য খবর', 'বিস্তারিত আছে।', 'notifications',
            route('listings.explore'), \App\Services\Notify\Notifier::TYPE_GENERAL,
        ));
        $notification = $member->fresh()->notifications()->firstOrFail();

        $this->actingAs($member)->get(route('notifications.open', $notification->id))
            ->assertRedirect(route('listings.explore'));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_member_can_mark_one_notification_read_from_the_inbox_form(): void
    {
        $member = User::factory()->create();
        $member->notify(new \App\Notifications\HibaNotice(
            'একটি খবর', 'বিস্তারিত', 'notifications', route('notifications.index'),
            \App\Services\Notify\Notifier::TYPE_GENERAL,
        ));
        $notification = $member->fresh()->notifications()->firstOrFail();

        $this->actingAs($member)->from(route('notifications.index'))
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_header_can_mark_all_notifications_read_without_leaving_the_page(): void
    {
        $member = User::factory()->create();
        foreach (['এক নম্বর খবর', 'দুই নম্বর খবর'] as $title) {
            $member->notify(new \App\Notifications\HibaNotice(
                $title, 'বিস্তারিত', 'notifications', route('home'),
                \App\Services\Notify\Notifier::TYPE_GENERAL,
            ));
        }

        $this->actingAs($member)->postJson(route('notifications.read-all'))
            ->assertOk()->assertJson(['ok' => true]);

        $this->assertSame(0, $member->fresh()->unreadNotifications->count());
    }

    public function test_member_can_mark_all_notifications_read(): void
    {
        $member = User::where('email', 'member@hiba.test')->firstOrFail();
        $this->assertGreaterThan(0, $member->unreadNotifications->count());

        $this->actingAs($member)->post(route('notifications.read-all'))->assertRedirect();

        $remainingVisibleNotifications = $member->fresh()->unreadNotifications()
            ->where(fn ($query) => $query->whereNull('data->icon')->orWhere('data->icon', '!=', 'forum'))
            ->count();
        $this->assertSame(0, $remainingVisibleNotifications);
    }
}
