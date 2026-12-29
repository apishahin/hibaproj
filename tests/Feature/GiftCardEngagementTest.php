<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\District;
use App\Models\Listing;
use App\Models\ListingThank;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiftCardEngagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function donorWithGifts(int $count = 2): array
    {
        $donor = User::factory()->create(['name' => 'রহিম উদ্দিন']);
        $district = District::where('name_en', 'Dhaka')->first();
        $category = Category::where('slug', 'books')->first() ?? Category::first();
        $gifts = [];
        for ($i = 1; $i <= $count; $i++) {
            $gifts[] = Listing::factory()->create([
                'donor_id' => $donor->id,
                'district_id' => $district?->id,
                'category_id' => $category?->id,
                'status' => 'approved',
                'title' => 'গift '.$i,
            ]);
        }

        return [$donor, $gifts];
    }

    public function test_gift_card_shows_donor_total_gifts_and_actions(): void
    {
        [$donor, $gifts] = $this->donorWithGifts(2);
        $member = User::factory()->create();

        $html = $this->actingAs($member)->get('/explore')->assertOk()->getContent();

        $this->assertStringContainsString('রহিম উদ্দিন', $html);
        $this->assertStringContainsString('টি দান', $html);
        $this->assertStringContainsString('অনুরোধ', $html);
        $this->assertStringContainsString('দোয়া', $html);
        $this->assertStringContainsString(route('thanks.toggle', $gifts[0]), $html);
    }

    public function test_donor_badge_tiers(): void
    {
        [$donor] = $this->donorWithGifts(3);
        $this->assertSame(3, $donor->giftsGivenCount());
        $this->assertSame('নিয়মিত দাতা', $donor->donorBadge());
        $this->assertTrue($donor->isTopGiver());

        [$big] = $this->donorWithGifts(6);
        $this->assertSame('রুপা দাতা', $big->donorBadge());

        [$small] = $this->donorWithGifts(1);
        $this->assertNull($small->donorBadge());
    }

    public function test_thank_you_toggles_and_counts(): void
    {
        [$donor, $gifts] = $this->donorWithGifts(1);
        $gift = $gifts[0];
        $member = User::factory()->create();

        $this->actingAs($member)->post('/gifts/'.$gift->slug.'/thanks', [])->assertRedirect();
        $this->assertSame(1, ListingThank::where('listing_id', $gift->id)->count());
        $this->assertTrue($gift->thankedBy($member));

        // আবার চাপলে প্রত্যাহার
        $this->actingAs($member)->post('/gifts/'.$gift->slug.'/thanks', [])->assertRedirect();
        $this->assertSame(0, ListingThank::where('listing_id', $gift->id)->count());
        $this->assertFalse($gift->fresh()->thankedBy($member));
    }

    public function test_thank_you_via_ajax_returns_json(): void
    {
        [$donor, $gifts] = $this->donorWithGifts(1);
        $member = User::factory()->create();

        $this->actingAs($member)
            ->postJson('/gifts/'.$gifts[0]->slug.'/thanks', ['note' => 'আল্লাহ আপনাকে ভালো রাখুন'])
            ->assertOk()
            ->assertJsonPath('thanked', true)
            ->assertJsonPath('count', 1);

        $this->assertSame('আল্লাহ আপনাকে ভালো রাখুন', ListingThank::first()->note);
    }

    public function test_guest_cannot_thank(): void
    {
        [$donor, $gifts] = $this->donorWithGifts(1);
        $this->post('/gifts/'.$gifts[0]->slug.'/thanks')->assertRedirect('/login');
        $this->assertSame(0, ListingThank::count());
    }

    public function test_saved_toggle_returns_json_for_ajax(): void
    {
        [$donor, $gifts] = $this->donorWithGifts(1);
        $member = User::factory()->create();

        $this->actingAs($member)->postJson('/gifts/'.$gifts[0]->slug.'/save')
            ->assertOk()->assertJsonPath('saved', true);

        $this->actingAs($member)->postJson('/gifts/'.$gifts[0]->slug.'/save')
            ->assertOk()->assertJsonPath('saved', false);
    }

    public function test_placeholder_categories_are_gone_and_real_ones_exist(): void
    {
        foreach (['harum', 'enim', 'maxime'] as $fake) {
            $this->assertNull(Category::where('name_bn', $fake)->first());
        }

        $this->assertGreaterThanOrEqual(12, Category::count());
        $this->assertNotNull(Category::where('slug', 'mobility')->first());
    }

    public function test_gift_detail_uses_storage_aware_lightbox_url_and_equal_action_buttons(): void
    {
        $gift = Listing::factory()->create([
            'photos' => ['listings/zoom-original.jpg'],
            'thumb_path' => 'listings/zoom-thumb.jpg',
        ]);

        $html = $this->get('/gifts/'.$gift->slug)->assertOk()->getContent();

        $this->assertStringContainsString('data-image="'.\App\Support\Media::url('listings/zoom-original.jpg').'"', $html);
        $this->assertStringContainsString('class="grid grid-cols-3 items-stretch gap-2"', $html);
        $this->assertGreaterThanOrEqual(3, substr_count($html, 'min-h-[5rem] w-full flex flex-col sm:flex-row'));
    }

    public function test_gift_detail_shows_donor_stats_and_actions(): void
    {
        [$donor, $gifts] = $this->donorWithGifts(2);
        $gift = $gifts[0];

        $this->get('/gifts/'.$gift->slug)->assertOk()
            ->assertSee('মোট দান')
            ->assertSee('দোয়া')
            ->assertSee('অনুরোধ');
    }
}
