<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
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

    public function test_create_and_edit_forms_place_compact_microphone_icons_inside_voice_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/gifts/create')
            ->assertOk()
            ->assertSee('data-voice="title"', false)
            ->assertSee('data-voice="description"', false)
            ->assertSee('aria-label="বাংলায় ভয়েস টাইপিং"', false)
            ->assertSee('>mic</span>', false)
            ->assertDontSee('🎙 বাংলায় ভয়েস টাইপিং</button>', false);

        $listing = Listing::factory()->create(['donor_id' => $user->id]);
        $this->get(route('listings.edit', $listing))
            ->assertOk()
            ->assertSee('data-voice="title"', false)
            ->assertSee('data-voice="description"', false)
            ->assertDontSee('🎙 বাংলায় ভয়েস টাইপিং</button>', false);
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

    public function test_admin_can_configure_gift_form_rules_and_custom_fields(): void
    {
        $admin = User::where('email', 'admin@hiba.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.settings.update', 'gift_form'), [
            'title_min' => 7, 'description_min' => 35,
            'custom_fields' => [
                ['key' => '', 'label' => 'রং', 'type' => 'select', 'enabled' => '1', 'required' => '1', 'options' => "নীল\nসবুজ", 'order' => 1],
            ],
        ])->assertRedirect('/admin/settings/gift_form');

        $rules = \App\Support\GiftListingForm::rules();
        $this->assertFalse($rules['title_required']);
        $this->assertSame(7, $rules['title_min']);
        $fields = \App\Support\GiftListingForm::customFields();
        $this->assertCount(1, $fields);
        $this->assertSame('select', $fields[0]['type']);
        $this->assertSame(['নীল', 'সবুজ'], $fields[0]['options']);
        $this->assertTrue($fields[0]['required']);
    }

    public function test_admin_gift_form_rules_are_enforced_server_side(): void
    {
        \App\Support\Settings::put('listings.form_rules', ['title_required' => true, 'title_min' => 8, 'description_required' => true, 'description_min' => 100], 'listings');
        $user = User::factory()->create();
        $this->actingAs($user)->from('/gifts/create')->post('/gifts', [
            'title' => 'ছোট', 'description' => 'এই বিবরণটি যথেষ্ট বড় নয়।', 'category_id' => Category::first()->id,
            'condition' => 'good', 'handover_mode' => 'safe_hub',
        ])->assertRedirect('/gifts/create')->assertSessionHasErrors(['title', 'description']);
    }

    public function test_admin_can_make_title_and_description_optional_and_custom_answers_are_public(): void
    {
        \App\Support\Settings::put('listings.form_rules', ['title_required' => false, 'title_min' => 8, 'description_required' => false, 'description_min' => 30], 'listings');
        \App\Support\Settings::put('listings.custom_fields', [[
            'key' => 'gf_testfield123', 'label' => 'রঙ', 'type' => 'select', 'enabled' => true,
            'required' => true, 'options' => ['নীল', 'সবুজ'], 'order' => 1,
        ]], 'listings');
        $user = User::factory()->create();
        $this->actingAs($user)->post('/gifts', [
            'title' => '', 'description' => '', 'custom_fields' => ['gf_testfield123' => 'নীল'],
            'category_id' => Category::first()->id, 'condition' => 'good', 'handover_mode' => 'safe_hub',
        ])->assertRedirect();
        $listing = Listing::where('donor_id', $user->id)->firstOrFail();
        $this->assertSame('', $listing->title);
        $this->assertSame('নীল', $listing->custom_fields['gf_testfield123']);
        $listing->update(['status' => 'approved', 'approved_at' => now()]);
        $this->get('/gifts/'.$listing->slug)->assertOk()->assertSee('রঙ')->assertSee('নীল');
    }

    public function test_required_custom_gift_field_is_validated(): void
    {
        \App\Support\Settings::put('listings.custom_fields', [[
            'key' => 'gf_testfield123', 'label' => 'রঙ', 'type' => 'text', 'enabled' => true,
            'required' => true, 'options' => [], 'order' => 1,
        ]], 'listings');
        $this->actingAs(User::factory()->create())->from('/gifts/create')->post('/gifts', [
            'title' => 'বইয়ের তাক', 'description' => 'ভালো অবস্থায় বই রাখার কাঠের তাক।',
            'category_id' => Category::first()->id, 'condition' => 'good', 'handover_mode' => 'safe_hub',
        ])->assertRedirect('/gifts/create')->assertSessionHasErrors('custom_fields.gf_testfield123');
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
