<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pending_listing_is_not_publicly_visible(): void
    {
        $listing = Listing::factory()->pending()->create();

        $this->get('/gifts/'.$listing->slug)->assertNotFound();
    }

    public function test_approved_listing_detail_renders(): void
    {
        $listing = Listing::factory()->create(['status' => 'approved', 'approved_at' => now()]);

        $this->get('/gifts/'.$listing->slug)->assertOk()->assertSee($listing->title);
    }

    public function test_guest_cannot_open_create_form(): void
    {
        $this->get('/gifts/create')->assertRedirect(route('login'));
    }

    public function test_member_can_create_listing_as_pending(): void
    {
        $user = User::factory()->create();
        $category = Category::first();

        $this->actingAs($user)->post('/gifts', [
            'title' => 'পরীক্ষার টেবিল ল্যাম্প',
            'description' => 'ভালো অবস্থায় আছে, কোনো সমস্যা নেই। পড়াশোনার জন্য উপযুক্ত।',
            'category_id' => $category->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'district_id' => 1,
        ])->assertRedirect();

        $listing = Listing::where('title', 'পরীক্ষার টেবিল ল্যাম্প')->firstOrFail();
        $this->assertSame('pending', $listing->status);
        $this->assertSame($user->id, $listing->donor_id);
    }

    public function test_donor_cannot_edit_another_members_listing(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $owner->id]);

        $this->actingAs($other)->get('/gifts/'.$listing->slug.'/edit')->assertForbidden();
    }

    public function test_search_filters_listings(): void
    {
        Listing::factory()->create(['title' => 'শীতের কম্বল', 'description' => 'কম্বল বিবরণ', 'status' => 'approved']);
        Listing::factory()->create(['title' => 'বৈদ্যুতিক সাইকেল', 'description' => 'সাইকেল বিবরণ', 'status' => 'approved']);

        $response = $this->get('/explore?q=কম্বল')->assertOk();
        $titles = $response->viewData('listings')->pluck('title');
        $this->assertTrue($titles->contains('শীতের কম্বল'));
        $this->assertFalse($titles->contains('বৈদ্যুতিক সাইকেল'));
    }
}
