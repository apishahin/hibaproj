<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoryInteractionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_story_has_a_full_detail_page_and_unapproved_story_is_hidden(): void
    {
        $story = Story::factory()->create(['title' => 'পরীক্ষার গল্প', 'body' => str_repeat('সম্পূর্ণ গল্পের লেখা। ', 20), 'status' => 'approved']);
        $this->get(route('stories.show', $story))
            ->assertOk()
            ->assertSee('পরীক্ষার গল্প')
            ->assertSee('সম্পূর্ণ গল্পের লেখা।');

        $pending = Story::factory()->create(['status' => 'pending']);
        $this->get(route('stories.show', $pending))->assertNotFound();
    }

    public function test_authenticated_user_can_toggle_love_and_count_updates_once_each_time(): void
    {
        $user = User::factory()->create();
        $story = Story::factory()->create(['status' => 'approved', 'likes_count' => 0]);

        $this->actingAs($user)->post(route('stories.love', $story), ['return_to' => 'index'])
            ->assertRedirect(route('stories.index'));
        $this->assertDatabaseHas('story_likes', ['story_id' => $story->id, 'user_id' => $user->id]);
        $this->assertSame(1, $story->fresh()->likes_count);

        $this->actingAs($user)->post(route('stories.love', $story), ['return_to' => 'show'])
            ->assertRedirect(route('stories.show', $story));
        $this->assertDatabaseMissing('story_likes', ['story_id' => $story->id, 'user_id' => $user->id]);
        $this->assertSame(0, $story->fresh()->likes_count);
    }

    public function test_guest_cannot_toggle_love(): void
    {
        $story = Story::factory()->create(['status' => 'approved', 'likes_count' => 0]);
        $this->post(route('stories.love', $story))->assertRedirect(route('login'));
        $this->assertSame(0, $story->fresh()->likes_count);
    }
}
