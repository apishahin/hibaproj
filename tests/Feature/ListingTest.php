<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Union;
use App\Models\Upazila;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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

    public function test_create_and_edit_forms_do_not_include_voice_input_controls(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/gifts/create')
            ->assertOk()
            ->assertSee('name="title"', false)
            ->assertSee('name="description"', false)
            ->assertDontSee('data-voice=', false)
            ->assertDontSee('recognition.onerror', false)
            ->assertDontSee('>mic</span>', false);

        $listing = Listing::factory()->create(['donor_id' => $user->id]);
        $this->get(route('listings.edit', $listing))
            ->assertOk()
            ->assertSee('name="title"', false)
            ->assertDontSee('data-voice=', false)
            ->assertDontSee('recognition.onerror', false)
            ->assertDontSee('>mic</span>', false);
    }

    public function test_site_name_and_favicon_are_used_in_browser_branding(): void
    {
        Settings::put('site.name', 'FreeShare BD', 'general');
        Settings::put('site.favicon', 'branding/site-mark.png', 'general');

        $this->actingAs(User::factory()->create())->get('/gifts/create')
            ->assertOk()
            ->assertSee('<title>উপহার দিন — FreeShare BD</title>', false)
            ->assertSee('rel="icon"', false)
            ->assertSee('/storage/branding/site-mark.png', false);

        $admin = User::where('email', 'admin@hiba.test')->firstOrFail();
        $this->actingAs($admin)->get('/admin/settings/general')
            ->assertOk()
            ->assertSee('name="site_favicon"', false)
            ->assertSee('সাইটের নাম', false);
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
        $this->assertSame('পরীক্ষার-টেবিল-ল্যাম্প', $listing->slug);
    }

    public function test_member_can_create_listing_with_new_handover_modes_without_legacy_field(): void
    {
        $user = User::factory()->create();
        $category = Category::first();

        $this->actingAs($user)->post('/gifts', [
            'title' => 'স্পাইডার প্ল্যান্টের চারা',
            'description' => 'ইনডোর প্ল্যান্ট, যত্নে বড় হয়েছে।',
            'category_id' => $category->id,
            'condition' => 'good',
            'handover_modes' => ['pickup'],
            'person_to_person' => '1',
        ])->assertRedirect();

        $listing = Listing::where('title', 'স্পাইডার প্ল্যান্টের চারা')->firstOrFail();
        $this->assertSame(['pickup'], $listing->handover_modes);
        $this->assertTrue($listing->person_to_person);
        $this->assertTrue($listing->accepts_pickup);
        $this->assertSame('safe_hub', $listing->handover_mode);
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

    public function test_handover_page_method_toggles_are_together_in_gift_form_settings(): void
    {
        $admin = User::where('email', 'admin@hiba.test')->firstOrFail();
        $this->actingAs($admin)->get('/admin/settings/gift_form')->assertOk()
            ->assertSee('হস্তান্তর পেজ সেটিংস')
            ->assertSee('name="handover_options[safe_hub][enabled]"', false)
            ->assertSee('name="handover_options[public_landmark][enabled]"', false)
            ->assertSee('name="handover_options[courier][enabled]"', false);
        $this->actingAs($admin)->get('/admin/settings/features')->assertOk()
            ->assertDontSee('handovers_allow_safe_hub', false)
            ->assertDontSee('handovers_allow_custom_public_place', false);

        $options = \App\Support\GiftListingForm::handoverOptions();
        $options['safe_hub']['enabled'] = false;
        $options['safe_hub']['default'] = false;
        $options['public_landmark']['enabled'] = true;
        $options['public_landmark']['default'] = true;
        $options['courier']['enabled'] = true;
        $options['courier']['default'] = true;
        $formRules = \App\Support\GiftListingForm::rules();
        $this->actingAs($admin)->put(route('admin.settings.update', 'gift_form'), [
            'title_min' => $formRules['title_min'],
            'description_min' => $formRules['description_min'],
            'handover_options' => $options,
        ])->assertRedirect('/admin/settings/gift_form');

        $this->assertFalse(setting_bool('handovers.allow_safe_hub', true));
        $this->assertTrue(setting_bool('handovers.allow_custom_public_place', false));
        $this->assertTrue(\App\Support\GiftListingForm::handoverOptions()['courier']['enabled']);
    }

    public function test_admin_gift_form_builder_controls_rendering_and_server_side_choices(): void
    {
        $admin = User::where('email', 'admin@hiba.test')->firstOrFail();
        $formFields = \App\Support\GiftListingForm::fieldSettings();
        foreach ($formFields as $key => $field) {
            $formFields[$key] = [
                'label' => $field['label'], 'placeholder' => $field['placeholder'], 'hint' => $field['hint'],
                'enabled' => $field['enabled'] ? '1' : '0', 'order' => $field['order'],
            ];
            if ($key === 'photos') {
                $formFields[$key]['max_count'] = 2;
                $formFields[$key]['max_size_kb'] = 2048;
                $formFields[$key]['camera_label'] = $field['camera_label'];
            }
            if ($key === 'location') {
                $formFields[$key]['parts'] = $field['parts'];
                $formFields[$key]['detect_label'] = $field['detect_label'];
                $formFields[$key]['detect_busy_label'] = $field['detect_busy_label'];
            }
        }
        $formFields['title']['label'] = 'উপহারের শিরোনাম';
        $formFields['photos']['enabled'] = '0';
        $formFields['location']['enabled'] = '0';
        $formFields['preferred_hub_id']['enabled'] = '0';
        $formFields['address_note']['enabled'] = '0';

        $conditions = \App\Support\GiftListingForm::conditionOptions();
        foreach ($conditions as $key => &$option) {
            $option['enabled'] = $key === 'good' ? '1' : '0';
            $option['default'] = $key === 'good';
        }
        unset($option);
        $conditions['good']['label'] = 'চমৎকার অবস্থা';

        $handover = \App\Support\GiftListingForm::handoverOptions();
        foreach ($handover as $key => &$option) {
            $option['enabled'] = in_array($key, ['pickup', 'safe_hub'], true) ? '1' : '0';
            $option['default'] = $key === 'pickup';
        }
        unset($option);
        $handover['pickup']['label'] = 'গ্রহীতা এসে নেবেন';

        $this->actingAs($admin)->put(route('admin.settings.update', 'gift_form'), [
            'title_required' => '1', 'title_min' => 4, 'description_required' => '1', 'description_min' => 20,
            'form_fields' => $formFields, 'condition_options' => $conditions,
            'condition_default' => 'good', 'handover_options' => $handover,
        ])->assertRedirect('/admin/settings/gift_form');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/gifts/create')->assertOk()
            ->assertSee('উপহারের শিরোনাম')
            ->assertSee('চমৎকার অবস্থা')
            ->assertSee('গ্রহীতা এসে নেবেন')
            ->assertDontSee('name="photos[]"', false)
            ->assertDontSee('name="division_id"', false)
            ->assertDontSee('name="preferred_hub_id"', false)
            ->assertDontSee('name="address_note"', false);

        $this->post('/gifts', [
            'title' => 'টবের গাছ', 'description' => 'ভালোভাবে যত্ন নেওয়া একটি সুন্দর গাছ।',
            'category_id' => Category::first()->id, 'condition' => 'good', 'handover_modes' => ['pickup'],
        ])->assertRedirect();
        $listing = Listing::where('title', 'টবের গাছ')->firstOrFail();
        $this->assertSame(['pickup'], $listing->handover_modes);
        $this->assertSame('good', $listing->condition);
        $this->assertSame('safe_hub', $listing->handover_mode);
    }

    public function test_disabled_safe_hub_hides_preferred_hub_and_rejects_submission_value(): void
    {
        $handover = \App\Support\GiftListingForm::handoverOptions();
        foreach ($handover as $key => &$option) {
            $option['enabled'] = $key !== 'safe_hub';
            $option['default'] = $key === 'courier';
        }
        unset($option);
        Settings::put('listings.handover_options', $handover, 'listings');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/gifts/create')->assertOk()
            ->assertDontSee('name="preferred_hub_id"', false);

        $this->post('/gifts', [
            'title' => 'ছোট গাছ', 'description' => 'যত্নে বড় করা একটি ছোট গাছ।',
            'category_id' => Category::first()->id, 'condition' => 'good',
            'handover_modes' => ['courier'], 'preferred_hub_id' => '1',
        ])->assertSessionHasErrors('preferred_hub_id');
    }

    public function test_admin_photo_count_limit_is_enforced_on_submission(): void
    {
        $fieldSettings = \App\Support\GiftListingForm::fieldSettings();
        $fieldSettings['photos']['enabled'] = true;
        $fieldSettings['photos']['required'] = false;
        $fieldSettings['photos']['max_count'] = 1;
        \App\Support\Settings::put('listings.form_fields', $fieldSettings, 'listings');

        $this->actingAs(User::factory()->create())->from('/gifts/create')->post('/gifts', [
            'title' => 'ছোট গাছ', 'description' => 'যত্নে বড় করা একটি ছোট গাছ।',
            'category_id' => Category::first()->id, 'condition' => 'good', 'handover_modes' => ['safe_hub'],
            'photos' => [UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.jpg')],
        ])->assertRedirect('/gifts/create')->assertSessionHasErrors('photos');
    }

    public function test_admin_can_make_optional_gift_fields_required_and_server_enforces_them(): void
    {
        $fieldSettings = \App\Support\GiftListingForm::fieldSettings();
        foreach (['photos', 'location', 'address_note'] as $key) {
            $fieldSettings[$key]['enabled'] = true;
            $fieldSettings[$key]['required'] = true;
        }
        \App\Support\Settings::put('listings.form_fields', $fieldSettings, 'listings');

        $user = User::factory()->create();
        $this->actingAs($user)->from('/gifts/create')->post('/gifts', [
            'title' => 'বইয়ের তাক', 'description' => 'ভালো অবস্থায় কাঠের একটি বইয়ের তাক।',
            'category_id' => Category::first()->id, 'condition' => 'good', 'handover_modes' => ['safe_hub'],
        ])->assertRedirect('/gifts/create')->assertSessionHasErrors(['photos', 'division_id', 'district_id', 'address_note']);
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
        $this->post(route('listings.withdraw', $listing))->assertForbidden();
        $this->post(route('listings.publish', $listing))->assertForbidden();
    }

    public function test_owner_does_not_see_edit_or_request_controls_on_public_detail(): void
    {
        $owner = User::factory()->create();
        $listing = Listing::factory()->create([
            'donor_id' => $owner->id,
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $response = $this->actingAs($owner)->get('/gifts/'.$listing->slug)->assertOk();
        $response->assertDontSee(route('listings.edit', $listing), false);
        $response->assertDontSee(route('listings.withdraw', $listing), false);
        $response->assertDontSee(route('listings.publish', $listing), false);
        $response->assertDontSee('তালিকা সম্পাদনা');
        $response->assertDontSee('data-request-btn="'.$listing->slug.'"', false);
        $response->assertSee('নিজের উপহার নিজে অনুরোধ করা যাবে না।');
    }

    public function test_member_can_withdraw_and_resubmit_listing_without_deleting_it(): void
    {
        Settings::put('listings.auto_approve', false, 'listings');
        $owner = User::factory()->create();
        $listing = Listing::factory()->create([
            'donor_id' => $owner->id,
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $this->actingAs($owner)->get('/dashboard')->assertOk()
            ->assertSee(route('listings.withdraw', $listing), false);

        $this->post(route('listings.withdraw', $listing))->assertRedirect(route('dashboard'));
        $listing->refresh();
        $this->assertSame('withdrawn', $listing->status);
        $this->assertNull($listing->deleted_at);
        $this->actingAs(User::factory()->create())->get('/gifts/'.$listing->slug)->assertNotFound();
        $this->actingAs($owner)->get('/dashboard')->assertOk()
            ->assertSee($listing->statusLabel())
            ->assertSee(route('listings.publish', $listing), false);

        $this->post(route('listings.publish', $listing))->assertRedirect(route('dashboard'));
        $listing->refresh();
        $this->assertSame('pending', $listing->status);
        $this->assertNull($listing->approved_at);
        $this->assertNull($listing->deleted_at);
        $this->actingAs(User::factory()->create())->get('/gifts/'.$listing->slug)->assertNotFound();
        $this->actingAs($owner);

        // The existing edit-page withdrawal form must also stay reversible.
        $this->delete(route('listings.destroy', $listing))->assertRedirect(route('dashboard'));
        $this->assertSame('withdrawn', $listing->fresh()->status);
        $this->assertNull($listing->fresh()->deleted_at);
    }

    public function test_republishing_with_auto_approve_enabled_publishes_with_fresh_timestamp(): void
    {
        Settings::put('listings.auto_approve', true, 'listings');
        $owner = User::factory()->create();
        $listing = Listing::factory()->create([
            'donor_id' => $owner->id,
            'status' => 'withdrawn',
            'approved_at' => null,
        ]);

        $this->actingAs($owner)->post(route('listings.publish', $listing))->assertRedirect(route('dashboard'));

        $this->assertSame('approved', $listing->fresh()->status);
        $this->assertNotNull($listing->fresh()->approved_at);
        $this->actingAs(User::factory()->create())->get('/gifts/'.$listing->slug)->assertOk();
    }

    public function test_changes_requested_note_is_shown_and_edit_returns_to_moderation(): void
    {
        Settings::put('listings.auto_approve', false, 'listings');
        $fields = \App\Support\GiftListingForm::fieldSettings();
        $fields['location']['enabled'] = false;
        $fields['preferred_hub_id']['enabled'] = false;
        $fields['address_note']['enabled'] = false;
        Settings::put('listings.form_fields', $fields, 'listings');

        $owner = User::factory()->create();
        $listing = Listing::factory()->create([
            'donor_id' => $owner->id,
            'status' => 'changes_requested',
            'review_note' => 'ছবিতে উপহারের পুরো অংশটি দেখান।',
            'changes_requested_at' => now(),
        ]);

        $this->actingAs($owner)->get(route('listings.edit', $listing))->assertOk()
            ->assertSee('মডারেটর সংশোধন চেয়েছেন')
            ->assertSee('ছবিতে উপহারের পুরো অংশটি দেখান।');

        $this->put(route('listings.update', $listing), [
            'title' => 'সংশোধন করে জমা দেওয়া উপহার',
            'description' => 'মডারেটরের নোট অনুসারে তালিকা সংশোধন করে আবার জমা দিচ্ছি।',
            'category_id' => Category::firstOrFail()->id,
            'condition' => 'good',
            'handover_modes' => ['safe_hub'],
        ])->assertRedirect(route('listings.show', $listing));

        $listing->refresh();
        $this->assertSame('pending', $listing->status);
        $this->assertNull($listing->review_note);
        $this->assertNull($listing->changes_requested_at);
    }

    public function test_create_rejects_union_from_a_different_upazila(): void
    {
        $fields = \App\Support\GiftListingForm::fieldSettings();
        $fields['location']['enabled'] = true;
        $fields['location']['required'] = false;
        Settings::put('listings.form_fields', $fields, 'listings');

        $selectedUpazila = Upazila::whereHas('unions')->firstOrFail();
        $foreignUnion = Union::where('upazila_id', $selectedUpazila->id)->firstOrFail();
        $otherUpazila = Upazila::whereKeyNot($selectedUpazila->id)->firstOrFail();
        $district = $otherUpazila->district;
        $user = User::factory()->create();

        $this->actingAs($user)->post('/gifts', [
            'title' => 'পরীক্ষার লোকেশন তালিকা',
            'description' => 'লোকেশন যাচাই করার জন্য যথেষ্ট বর্ণনা দেওয়া হয়েছে।',
            'category_id' => Category::firstOrFail()->id,
            'condition' => 'good',
            'handover_modes' => ['safe_hub'],
            'division_id' => $district->division_id,
            'district_id' => $district->id,
            'upazila_id' => $otherUpazila->id,
            'union_id' => $foreignUnion->id,
        ])->assertSessionHasErrors('union_id');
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
