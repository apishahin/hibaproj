<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use App\Models\Wish;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ModerationAndEditingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        Settings::resetFake();
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->syncRoles(['super-admin']);

        return $user;
    }

    public function test_wish_is_held_for_moderation_and_only_published_after_admin_approval(): void
    {
        $requester = User::factory()->create();
        Settings::put('wishes.auto_approve', false, 'wishes');

        $this->actingAs($requester)->post(route('wishes.store'), [
            'title' => 'শিশুর জন্য স্কুল ব্যাগ',
            'story' => 'স্কুলে যাওয়ার জন্য একটি ভালো ব্যাগ খুব দরকার।',
            'urgency' => 'normal',
            'is_anonymous' => '1',
        ])->assertRedirect();

        $wish = Wish::where('requester_id', $requester->id)->firstOrFail();
        $this->assertSame('pending', $wish->status);
        $this->get('/wishes')->assertOk()->assertDontSee('শিশুর জন্য স্কুল ব্যাগ');
        $this->actingAs($requester)->get(route('wishes.show', $wish))->assertOk()->assertSee('পর্যালোচনার অপেক্ষায়');

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.wishes.review'))->assertOk()->assertSee('শিশুর জন্য স্কুল ব্যাগ')->assertSee('wish-bulk-approve', false)->assertSee('data-bulk-select', false);
        $this->actingAs($admin)->post(route('admin.wishes.approve', $wish), ['note' => 'যাচাই করা হয়েছে।'])
            ->assertRedirect();

        $this->assertSame('open', $wish->fresh()->status);
        $this->get('/wishes')->assertOk()->assertSee('শিশুর জন্য স্কুল ব্যাগ');
    }

    public function test_donor_listing_moderation_is_separate_and_admin_controllable(): void
    {
        $admin = $this->admin();
        $donor = User::factory()->create();
        $category = \App\Models\Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.settings.update', 'listings'), [
            'listings_auto_approve' => '0',
            'listings_require_photo' => '0',
            'listings_review_note_required' => '1',
            'listings_max_active_per_user' => '20',
        ])->assertRedirect('/admin/settings/listings');

        $payload = [
            'title' => 'পরিবারের জন্য ব্যবহারযোগ্য চেয়ার',
            'description' => 'কাঠের মজবুত চেয়ারটি ভালো অবস্থায় আছে এবং ব্যবহারযোগ্য।',
            'category_id' => $category->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
        ];
        $this->actingAs($donor)->post(route('listings.store'), $payload)->assertRedirect();
        $pending = Listing::where('donor_id', $donor->id)->firstOrFail();
        $this->assertSame('pending', $pending->status);
        $this->get('/explore')->assertOk()->assertDontSee('পরিবারের জন্য ব্যবহারযোগ্য চেয়ার');

        $this->actingAs($admin)->post(route('admin.settings.update', 'listings'), [
            'listings_auto_approve' => '1',
            'listings_require_photo' => '0',
            'listings_review_note_required' => '1',
            'listings_max_active_per_user' => '20',
        ])->assertRedirect('/admin/settings/listings');

        $payload['title'] = 'প্রকাশিত হওয়ার মতো ছোট টেবিল';
        $this->actingAs($donor)->post(route('listings.store'), $payload)->assertRedirect();
        $published = Listing::where('title', 'প্রকাশিত হওয়ার মতো ছোট টেবিল')->firstOrFail();
        $this->assertSame('approved', $published->status);
        $this->get('/explore')->assertOk()->assertSee('প্রকাশিত হওয়ার মতো ছোট টেবিল');
    }

    public function test_admin_can_turn_wish_auto_approval_on(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.settings.update', 'wishes'), [
            'wishes_auto_approve' => '1',
            'wishes_review_note_required' => '1',
        ])->assertRedirect('/admin/settings/wishes');

        $requester = User::factory()->create();
        $this->actingAs($requester)->post(route('wishes.store'), [
            'title' => 'শীতের জন্য গরম কম্বল',
            'story' => 'রাতে খুব ঠান্ডা লাগে, একটি কম্বল প্রয়োজন।',
            'urgency' => 'urgent',
        ])->assertRedirect();

        $this->assertSame('open', Wish::where('requester_id', $requester->id)->firstOrFail()->status);
    }

    public function test_wish_owner_can_edit_but_other_member_cannot_and_edits_reenter_moderation(): void
    {
        $owner = User::factory()->create();
        $wish = Wish::factory()->create(['requester_id' => $owner->id, 'status' => 'open']);
        $other = User::factory()->create();

        $this->actingAs($other)->get(route('wishes.edit', $wish))->assertForbidden();
        $this->actingAs($owner)->get(route('wishes.edit', $wish))->assertOk();

        Settings::put('wishes.auto_approve', false, 'wishes');
        $this->actingAs($owner)->put(route('wishes.update', $wish), [
            'title' => 'হালনাগাদ করা স্কুল ব্যাগ',
            'story' => 'শিশুর স্কুলে যাওয়ার জন্য এখনো একটি ভালো ব্যাগ দরকার।',
            'urgency' => 'urgent',
            'is_anonymous' => '1',
        ])->assertRedirect(route('wishes.show', $wish));

        $this->assertSame('হালনাগাদ করা স্কুল ব্যাগ', $wish->fresh()->title);
        $this->assertSame('pending', $wish->fresh()->status);
    }

    public function test_moderator_can_edit_decline_and_delete_a_wish(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $wish = Wish::factory()->create(['status' => 'pending']);

        $this->actingAs($moderator)->put(route('admin.wishes.update', $wish), [
            'title' => 'মডারেটর সংশোধিত চাওয়া',
            'story' => 'এই চাওয়ার বিবরণটি মডারেটর পরিষ্কার ও সম্মানজনক ভাষায় সম্পাদনা করেছেন।',
            'urgency' => 'urgent',
        ])->assertRedirect();
        $this->assertSame('মডারেটর সংশোধিত চাওয়া', $wish->fresh()->title);
        $this->actingAs($moderator)->post(route('admin.wishes.reject', $wish), ['note' => 'নীতিমালা যাচাইয়ের পর প্রকাশ করা সম্ভব নয়।'])->assertRedirect();
        $this->assertSame('rejected', $wish->fresh()->status);
        $this->actingAs($moderator)->post(route('admin.wishes.approve', $wish), ['note' => 'সংশোধনের পর পুনরায় প্রকাশ।'])->assertRedirect();
        $this->assertSame('open', $wish->fresh()->status);
        $this->actingAs($moderator)->post(route('admin.wishes.reject', $wish), ['note' => 'নিরাপত্তা কারণে প্রকাশ থেকে সরানো হয়েছে।'])->assertRedirect();
        $this->assertSame('rejected', $wish->fresh()->status);
        $this->actingAs($moderator)->delete(route('admin.wishes.destroy', $wish))->assertRedirect();
        $this->assertDatabaseMissing('wishes', ['id' => $wish->id]);
    }

    public function test_moderator_can_change_pending_gift_slug_during_review(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $listing = Listing::factory()->pending()->create(['title' => 'পুরোনো নাম']);

        $response = $this->actingAs($moderator)->post(route('admin.review.update', $listing), [
            'title' => 'দারুণ কাঠের চেয়ার',
            'slug' => 'দারুণ-কাঠের-চেয়ার',
            'description' => 'ভালো অবস্থায় আছে, কোনো ভাঙা নেই এবং ব্যবহারযোগ্য।',
            'category_id' => $listing->category_id,
            'condition' => $listing->condition,
        ]);

        $response->assertRedirect(route('admin.review.show', $listing->fresh()));
        $this->assertSame('দারুণ-কাঠের-চেয়ার', $listing->fresh()->slug);
    }

    public function test_moderator_can_remove_a_listing_from_review_queue(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $listing = Listing::factory()->create(['status' => 'pending']);

        $this->actingAs($moderator)->delete(route('admin.review.destroy', $listing))
            ->assertRedirect(route('admin.review.queue', ['tab' => 'pending']));
        $this->assertSoftDeleted('listings', ['id' => $listing->id]);
    }

    public function test_moderator_cannot_delete_gift_with_an_active_handover(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $listing = Listing::factory()->create(['status' => 'reserved']);
        Handover::factory()->scheduled()->create([
            'listing_id' => $listing->id,
            'donor_id' => $listing->donor_id,
        ]);

        $this->actingAs($moderator)->from(route('admin.review.show', $listing))
            ->delete(route('admin.review.destroy', $listing))
            ->assertRedirect(route('admin.review.show', $listing))
            ->assertSessionHasErrors('listing');
        $this->assertNotSoftDeleted('listings', ['id' => $listing->id]);
    }

    public function test_moderator_cannot_delete_wish_with_an_active_handover(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $wish = Wish::factory()->create(['status' => 'matched']);
        Handover::factory()->create([
            'wish_id' => $wish->id,
            'recipient_id' => $wish->requester_id,
            'status' => 'at_hub',
        ]);

        $this->actingAs($moderator)->from(route('admin.wishes.review'))
            ->delete(route('admin.wishes.destroy', $wish))
            ->assertRedirect(route('admin.wishes.review'))
            ->assertSessionHasErrors('wish');
        $this->assertDatabaseHas('wishes', ['id' => $wish->id]);
    }

    public function test_dashboard_offers_gratitude_story_and_hides_api_menu_when_disabled(): void
    {
        Settings::fake([
            'features.api' => false,
            'features.stories' => true,
            'usermenu.items' => [['label' => 'API টোকেন', 'route' => 'api.tokens.index', 'visible' => true]],
        ]);
        $member = User::factory()->create();
        $this->actingAs($member)->get(route('dashboard'))->assertOk()
            ->assertSee('কৃতজ্ঞতার গল্প লিখুন')
            ->assertDontSee('/settings/api-tokens');
    }

    public function test_moderator_can_bulk_reject_and_delete_gifts_without_partial_changes(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $rejectOne = Listing::factory()->create(['status' => 'pending']);
        $rejectTwo = Listing::factory()->create(['status' => 'changes_requested']);

        $this->actingAs($moderator)->post(route('admin.review.bulk'), [
            'action' => 'reject', 'ids' => [$rejectOne->id, $rejectTwo->id], 'note' => 'নীতিমালা যাচাইয়ের পর প্রকাশ করা যাচ্ছে না।',
        ])->assertRedirect();
        $this->assertSame('rejected', $rejectOne->fresh()->status);
        $this->assertSame('rejected', $rejectTwo->fresh()->status);
        $this->assertDatabaseHas('listing_reviews', ['listing_id' => $rejectOne->id, 'action' => 'rejected']);

        $safeToDelete = Listing::factory()->create(['status' => 'pending']);
        $blocked = Listing::factory()->create(['status' => 'reserved']);
        Handover::factory()->scheduled()->create([
            'listing_id' => $blocked->id,
            'donor_id' => $blocked->donor_id,
        ]);
        $this->actingAs($moderator)->post(route('admin.review.bulk'), [
            'action' => 'delete', 'ids' => [$safeToDelete->id, $blocked->id],
        ])->assertSessionHasErrors('ids');
        $this->assertNotSoftDeleted('listings', ['id' => $safeToDelete->id]);

        $this->actingAs($moderator)->post(route('admin.review.bulk'), [
            'action' => 'delete', 'ids' => [$safeToDelete->id],
        ])->assertRedirect();
        $this->assertSoftDeleted('listings', ['id' => $safeToDelete->id]);
    }

    public function test_moderator_can_bulk_approve_pending_gifts(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $one = Listing::factory()->create(['status' => 'pending']);
        $two = Listing::factory()->create(['status' => 'pending']);

        $this->actingAs($moderator)->post(route('admin.review.bulk-approve'), ['ids' => [$one->id, $two->id]])
            ->assertRedirect();
        $this->assertSame('approved', $one->fresh()->status);
        $this->assertSame('approved', $two->fresh()->status);
        $this->assertDatabaseHas('listing_reviews', ['listing_id' => $one->id, 'action' => 'approved']);
        $this->assertDatabaseHas('listing_reviews', ['listing_id' => $two->id, 'action' => 'approved']);
    }

    public function test_moderator_can_bulk_reject_and_delete_wishes(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $one = Wish::factory()->create(['status' => 'pending']);
        $two = Wish::factory()->create(['status' => 'open']);

        $this->actingAs($moderator)->post(route('admin.wishes.bulk'), [
            'action' => 'reject', 'ids' => [$one->id, $two->id], 'note' => 'যাচাইয়ের পর নীতিমালার সাথে মেলেনি।',
        ])->assertRedirect();
        $this->assertSame('rejected', $one->fresh()->status);
        $this->assertSame('rejected', $two->fresh()->status);

        $this->actingAs($moderator)->post(route('admin.wishes.bulk'), [
            'action' => 'delete', 'ids' => [$one->id, $two->id],
        ])->assertRedirect();
        $this->assertDatabaseMissing('wishes', ['id' => $one->id]);
        $this->assertDatabaseMissing('wishes', ['id' => $two->id]);
    }

    public function test_moderator_can_bulk_approve_pending_wishes(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $one = Wish::factory()->create(['status' => 'pending']);
        $two = Wish::factory()->create(['status' => 'pending']);

        $this->actingAs($moderator)->post(route('admin.wishes.bulk-approve'), ['ids' => [$one->id, $two->id]])
            ->assertRedirect();
        $this->assertSame('open', $one->fresh()->status);
        $this->assertSame('open', $two->fresh()->status);
    }

    public function test_moderator_can_bulk_reject_and_delete_stories(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $one = \App\Models\Story::factory()->create(['status' => 'pending']);
        $two = \App\Models\Story::factory()->create(['status' => 'approved']);

        $this->actingAs($moderator)->post(route('admin.stories.bulk'), [
            'action' => 'reject', 'ids' => [$one->id, $two->id],
        ])->assertRedirect();
        $this->assertSame('rejected', $one->fresh()->status);
        $this->assertSame('rejected', $two->fresh()->status);

        $this->actingAs($moderator)->post(route('admin.stories.bulk'), [
            'action' => 'delete', 'ids' => [$one->id, $two->id],
        ])->assertRedirect();
        $this->assertDatabaseMissing('stories', ['id' => $one->id]);
        $this->assertDatabaseMissing('stories', ['id' => $two->id]);
    }

    public function test_moderator_can_bulk_approve_pending_stories(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $one = \App\Models\Story::factory()->create(['status' => 'pending']);
        $two = \App\Models\Story::factory()->create(['status' => 'pending']);

        $this->actingAs($moderator)->post(route('admin.stories.bulk-approve'), ['ids' => [$one->id, $two->id]])
            ->assertRedirect();
        $this->assertSame('approved', $one->fresh()->status);
        $this->assertSame('approved', $two->fresh()->status);
    }

    public function test_story_moderator_can_edit_approve_decline_and_delete_stories(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);
        $story = \App\Models\Story::factory()->create(['status' => 'pending']);

        $this->actingAs($moderator)->get(route('admin.stories.review'))->assertOk()->assertSee($story->title)->assertSee('story-bulk-approve', false)->assertSee('data-bulk-select', false);
        $this->actingAs($moderator)->put(route('admin.stories.update', $story), [
            'title' => 'সম্পাদিত কৃতজ্ঞতার গল্প',
            'body' => 'এই কৃতজ্ঞতার গল্পে সহায়তা পাওয়ার অভিজ্ঞতা সুন্দরভাবে তুলে ধরা হয়েছে। অনেক ধন্যবাদ সবাইকে।',
        ])->assertRedirect();
        $this->assertSame('সম্পাদিত কৃতজ্ঞতার গল্প', $story->fresh()->title);
        $this->actingAs($moderator)->post(route('admin.stories.decide', [$story, 'approved']))->assertRedirect();
        $this->assertSame('approved', $story->fresh()->status);
        $this->actingAs($moderator)->post(route('admin.stories.decide', [$story, 'rejected']))->assertRedirect();
        $this->assertSame('rejected', $story->fresh()->status);
        $this->actingAs($moderator)->delete(route('admin.stories.destroy', $story))->assertRedirect();
        $this->assertDatabaseMissing('stories', ['id' => $story->id]);
    }

    public function test_wish_offer_starts_a_real_two_way_chat_thread(): void
    {
        $donor = User::factory()->create();
        $requester = User::factory()->create();
        $wish = Wish::factory()->create(['requester_id' => $requester->id, 'status' => 'open']);
        $offer = 'আমার কাছে ভালো অবস্থার একটি চেয়ার আছে, দিতে পারি।';

        $this->actingAs($donor)->post(route('wishes.offer', $wish), ['message' => $offer])->assertRedirect();
        $handover = Handover::where('wish_id', $wish->id)->firstOrFail();

        $this->assertNull($handover->listing_id);
        $this->assertSame('matched', $wish->fresh()->status);
        $this->assertGreaterThan(0, $requester->fresh()->notifications()->count());
        $this->assertDatabaseHas('handover_messages', [
            'handover_id' => $handover->id,
            'sender_id' => $donor->id,
            'body' => $offer,
        ]);
        $this->actingAs($requester)->get(route('handovers.show', $handover))->assertOk()->assertSee($offer);

        $reply = 'ধন্যবাদ, আমি প্রস্তাবটি গ্রহণ করছি।';
        $this->actingAs($requester)->post(route('handovers.message', $handover), ['body' => $reply])->assertRedirect();
        $this->actingAs($donor)->get(route('handovers.show', $handover))->assertOk()->assertSee($reply);
    }

    public function test_cancelling_a_wish_offer_reopens_the_wish_for_other_donors(): void
    {
        $donor = User::factory()->create();
        $requester = User::factory()->create();
        $wish = Wish::factory()->create(['requester_id' => $requester->id, 'status' => 'open']);

        $this->actingAs($donor)->post(route('wishes.offer', $wish), [
            'message' => 'আমার কাছে আপনার জন্য ব্যবহারযোগ্য একটি টেবিল আছে।',
        ])->assertRedirect();
        $handover = Handover::where('wish_id', $wish->id)->firstOrFail();
        $this->assertSame('matched', $wish->fresh()->status);

        $this->actingAs($donor)->post(route('gifts.request.cancel', $handover), ['reason' => 'এই প্রস্তাব আর চালিয়ে যাব না'])->assertRedirect();
        $this->assertSame('cancelled', $handover->fresh()->status);
        $this->assertSame('open', $wish->fresh()->status);
        $this->get('/wishes')->assertOk()->assertSee($wish->title);
    }

    public function test_role_permission_controls_editing_other_members_products(): void
    {
        $owner = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $owner->id, 'status' => 'approved']);
        $other = User::factory()->create();

        $this->actingAs($other)->get(route('listings.edit', $listing))->assertForbidden();

        $editorRole = Role::create(['name' => 'gift-editor-test', 'guard_name' => 'web']);
        $editorRole->givePermissionTo('listings.edit');
        $editor = User::factory()->create();
        $editor->assignRole($editorRole);
        $this->actingAs($editor)->get(route('listings.edit', $listing))->assertOk();
    }

    public function test_owner_edit_of_approved_listing_returns_it_to_review_when_moderation_is_on(): void
    {
        $listing = Listing::factory()->create(['status' => 'approved', 'approved_at' => now()]);
        Settings::put('listings.auto_approve', false, 'listings');

        $this->actingAs($listing->donor)->put(route('listings.update', $listing), [
            'title' => 'Updated listing title',
            'description' => 'Updated description for a useful household item.',
            'category_id' => $listing->category_id,
            'condition' => $listing->condition,
            'handover_mode' => $listing->handover_mode,
            'district_id' => $listing->district_id,
        ])->assertRedirect();

        $this->assertSame('pending', $listing->fresh()->status);
        $this->assertNull($listing->fresh()->approved_at);
    }
}
