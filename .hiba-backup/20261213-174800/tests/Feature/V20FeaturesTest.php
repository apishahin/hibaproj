<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * v20 — নতুন ফিচার: লাইভ চ্যাট, CSV রপ্তানি, অ্যাকাউন্ট মুছে ফেলা,
 * API দিয়ে উপহার তৈরি, ম্যাপ ও এতিম ছবি পরিষ্কার।
 */
class V20FeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
        Storage::fake('public');
    }

    private function member(): User
    {
        return User::factory()->create(['status' => 'active', 'onboarding_completed' => true]);
    }

    private function admin(): User
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        return $admin;
    }

    /* ---------------- লাইভ চ্যাট ---------------- */

    public function test_chat_feed_returns_only_new_messages(): void
    {
        $donor = $this->member();
        $recipient = $this->member();
        $handover = Handover::factory()->create(['donor_id' => $donor->id, 'recipient_id' => $recipient->id]);

        $first = HandoverMessage::create(['handover_id' => $handover->id, 'sender_id' => $donor->id, 'body' => 'প্রথম বার্তা']);
        $second = HandoverMessage::create(['handover_id' => $handover->id, 'sender_id' => $recipient->id, 'body' => 'দ্বিতীয় বার্তা']);

        $this->actingAs($recipient)
            ->getJson(route('handovers.messages.feed', $handover).'?after='.$first->id)
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.body', 'দ্বিতীয় বার্তা')
            ->assertJsonPath('messages.0.mine', true)
            ->assertJsonPath('last_id', $second->id);
    }

    public function test_chat_feed_is_blocked_for_outsiders(): void
    {
        $donor = $this->member();
        $recipient = $this->member();
        $handover = Handover::factory()->create(['donor_id' => $donor->id, 'recipient_id' => $recipient->id]);

        $this->actingAs($this->member())
            ->getJson(route('handovers.messages.feed', $handover))
            ->assertForbidden();
    }

    public function test_ajax_message_post_returns_the_new_message(): void
    {
        $donor = $this->member();
        $recipient = $this->member();
        $handover = Handover::factory()->create(['donor_id' => $donor->id, 'recipient_id' => $recipient->id]);

        $this->actingAs($donor)
            ->postJson(route('handovers.message', $handover), ['body' => 'পেজ রিলোড ছাড়াই'])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('message.body', 'পেজ রিলোড ছাড়াই')
            ->assertJsonPath('message.mine', true);

        $this->assertSame(1, HandoverMessage::where('handover_id', $handover->id)->count());
        // ইন-অ্যাপ নোটিফিকেশনও যাবে (v19)
        $this->assertSame(1, $recipient->fresh()->notifications()->count());
    }

    public function test_handover_page_contains_live_chat_hooks(): void
    {
        $donor = $this->member();
        $recipient = $this->member();
        $handover = Handover::factory()->create(['donor_id' => $donor->id, 'recipient_id' => $recipient->id]);

        $this->actingAs($donor)->get(route('handovers.show', $handover))
            ->assertOk()
            ->assertSee('id="chat-box"', false)
            ->assertSee('data-chat-endpoint', false)
            ->assertSee('data-chat-form', false);
    }

    /* ---------------- CSV রপ্তানি ---------------- */

    public function test_admin_can_export_members_csv(): void
    {
        $this->member();

        $response = $this->actingAs($this->admin())->get(route('admin.export.download', 'members'));
        $response->assertOk();

        $csv = $response->streamedContent();
        $this->assertStringContainsString('আইডি,নাম,মোবাইল', $csv);
        $this->assertStringContainsString('সাদিয়া রহমান', $csv);
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv); // Excel-এর জন্য BOM
    }

    public function test_export_panel_lists_every_dataset(): void
    {
        $this->actingAs($this->admin())->get(route('admin.export.index'))
            ->assertOk()
            ->assertSee('সদস্য তালিকা')
            ->assertSee('অনুদান')
            ->assertSee('হস্তান্তর');
    }

    public function test_csv_export_escapes_formula_injection(): void
    {
        User::factory()->create(['name' => '=HYPERLINK("http://evil")', 'status' => 'active']);

        $csv = $this->actingAs($this->admin())
            ->get(route('admin.export.download', 'members'))
            ->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
    }

    public function test_unknown_dataset_returns_404(): void
    {
        $this->actingAs($this->admin())->get('/admin/export/secrets')->assertNotFound();
    }

    /* ---------------- অ্যাকাউন্ট মুছে ফেলা ---------------- */

    public function test_member_can_delete_own_account_with_password(): void
    {
        $user = User::factory()->create([
            'status' => 'active', 'password' => bcrypt('secret-pass'), 'phone' => '01712345678',
        ]);
        $user->forceFill(['password_set' => true])->save();
        Listing::factory()->create(['donor_id' => $user->id, 'status' => 'approved']);

        $this->actingAs($user)->delete(route('settings.account.destroy'), [
            'password' => 'secret-pass',
            'confirm' => 1,
        ])->assertRedirect(route('home'));

        $fresh = User::find($user->id);
        $this->assertSame('suspended', $fresh->status);
        $this->assertFalse(\Illuminate\Support\Facades\Hash::check('secret-pass', $fresh->password));
        $this->assertNull($fresh->phone);
        $this->assertNull($fresh->email);
        $this->assertSame('withdrawn', Listing::where('donor_id', $user->id)->first()->status);
        $this->assertGuest();
    }

    public function test_account_deletion_needs_the_correct_password(): void
    {
        $user = User::factory()->create(['status' => 'active', 'password' => bcrypt('secret-pass')]);
        $user->forceFill(['password_set' => true])->save();

        $this->actingAs($user)->delete(route('settings.account.destroy'), [
            'password' => 'ভুল-পাসওয়ার্ড',
            'confirm' => 1,
        ])->assertSessionHasErrors('password');

        $this->assertSame('active', $user->fresh()->status);
    }

    public function test_account_deletion_blocked_while_a_handover_is_running(): void
    {
        $user = User::factory()->create(['status' => 'active', 'password' => bcrypt('secret-pass')]);
        $user->forceFill(['password_set' => true])->save();
        $other = $this->member();
        Handover::factory()->create([
            'donor_id' => $user->id, 'recipient_id' => $other->id, 'status' => 'scheduled',
        ]);

        $this->actingAs($user)->delete(route('settings.account.destroy'), [
            'password' => 'secret-pass', 'confirm' => 1,
        ])->assertSessionHasErrors('account');

        $this->assertSame('active', $user->fresh()->status);
    }

    public function test_passwordless_member_confirms_with_phone(): void
    {
        $user = User::factory()->create([
            'status' => 'active', 'phone' => '01799999999',
        ]);
        // OTP/Google দিয়ে ঢোকা সদস্যের password_set = false
        $user->forceFill(['password_set' => false])->save();

        $this->actingAs($user)->delete(route('settings.account.destroy'), [
            'phone_confirm' => '01799999999', 'confirm' => 1,
        ])->assertRedirect(route('home'));

        $fresh = User::find($user->id);
        $this->assertSame('suspended', $fresh->status);
    }

    public function test_profile_page_shows_the_danger_zone(): void
    {
        $this->actingAs($this->member())->get(route('settings.profile'))
            ->assertOk()
            ->assertSee('অ্যাকাউন্ট মুছে ফেলা');
    }

    /* ---------------- API দিয়ে উপহার তৈরি ---------------- */

    public function test_api_can_create_a_listing_with_write_ability(): void
    {
        $user = $this->member();
        $token = $user->createToken('টেস্ট', ['listings:write'])->plainTextToken;
        $category = \App\Models\Category::first();

        $response = $this->withToken($token)->postJson('/api/v1/listings', [
            'title' => 'কাঠের চেয়ার',
            'description' => 'ঘরের জন্য খুব ভালো অবস্থার কাঠের চেয়ার, বিনামূল্যে দিচ্ছি।',
            'category_id' => $category->id,
            'condition' => 'good',
            'handover_modes' => ['safe_hub', 'pickup'],
        ]);

        $response->assertCreated()->assertJsonPath('data.status', 'pending');
        $this->assertDatabaseHas('listings', ['title' => 'কাঠের চেয়ার', 'donor_id' => $user->id]);
    }

    public function test_api_create_requires_the_write_ability(): void
    {
        $user = $this->member();
        $token = $user->createToken('পড়ার টোকেন', ['listings:read'])->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/listings', [
            'title' => 'চেয়ার', 'description' => 'বর্ণনা', 'category_id' => 1, 'condition' => 'good',
        ])->assertForbidden();
    }

    public function test_api_create_validates_input(): void
    {
        $user = $this->member();
        $token = $user->createToken('লেখার টোকেন', ['listings:write'])->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/listings', ['title' => 'ক'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'description', 'category_id', 'condition']);
    }

    /* ---------------- ম্যাপ ---------------- */

    public function test_map_page_renders_with_points(): void
    {
        $listing = Listing::factory()->create([
            'status' => 'approved', 'approved_at' => now(), 'lat' => 23.8103, 'lng' => 90.4125,
        ]);

        $this->get(route('map'))
            ->assertOk()
            ->assertSee('ম্যাপে উপহার')
            ->assertSee('id="hiba-map"', false)
            ->assertSee($listing->title);
    }

    public function test_map_data_endpoint_returns_json_points(): void
    {
        Listing::factory()->create(['status' => 'approved', 'approved_at' => now(), 'lat' => 23.75, 'lng' => 90.38]);

        $this->getJson(route('map.data'))
            ->assertOk()
            ->assertJsonStructure(['listings', 'hubs']);
    }

    public function test_map_lists_hub_markers(): void
    {
        \App\Models\SafeHub::query()->update(['latitude' => 23.79, 'longitude' => 90.40]);

        $data = $this->getJson(route('map.data'))->json();
        $this->assertNotEmpty($data['hubs']);
        $this->assertArrayHasKey('lat', $data['hubs'][0]);
    }

    /* ---------------- এতিম ছবি পরিষ্কার ---------------- */

    public function test_prune_media_removes_only_unused_old_files(): void
    {
        Storage::disk('public')->put('listings/used.jpg', 'used');
        Storage::disk('public')->put('listings/orphan.jpg', 'orphan');
        Storage::disk('public')->put('listings/fresh.jpg', 'fresh');

        Listing::factory()->create([
            'donor_id' => $this->member()->id, 'photos' => ['listings/used.jpg'],
        ]);

        // পুরোনো ফাইল বানাই, নতুনটা এখনই তৈরি
        $old = now()->subDays(3)->timestamp;
        touch(Storage::disk('public')->path('listings/orphan.jpg'), $old);
        touch(Storage::disk('public')->path('listings/used.jpg'), $old);

        $this->artisan('hiba:prune-media')->assertSuccessful();

        $this->assertTrue(Storage::disk('public')->exists('listings/used.jpg'));
        $this->assertFalse(Storage::disk('public')->exists('listings/orphan.jpg'));
        $this->assertTrue(Storage::disk('public')->exists('listings/fresh.jpg'), 'নতুন ফাইল মুছে ফেলা যাবে না');
    }

    public function test_prune_media_dry_run_deletes_nothing(): void
    {
        Storage::disk('public')->put('listings/orphan2.jpg', 'orphan');
        touch(Storage::disk('public')->path('listings/orphan2.jpg'), now()->subDays(5)->timestamp);

        $this->artisan('hiba:prune-media', ['--dry-run' => true])->assertSuccessful();

        $this->assertTrue(Storage::disk('public')->exists('listings/orphan2.jpg'));
    }

    /* ---------------- আপলোডে ম্যাপের কোঅর্ডিনেট ---------------- */

    public function test_listing_gets_map_coordinates_from_its_upazila(): void
    {
        $user = $this->member();
        $category = \App\Models\Category::first();
        $upazila = \App\Models\Upazila::whereNotNull('lat')->firstOrFail();

        $this->actingAs($user)->post(route('listings.store'), [
            'title' => 'ম্যাপ টেস্ট চেয়ার',
            'description' => 'উপজেলা থেকে কোঅর্ডিনেট নেওয়া হচ্ছে কি না দেখার জন্য একটি দীর্ঘ বর্ণনা।',
            'category_id' => $category->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'handover_modes' => ['safe_hub'],
            'upazila_id' => $upazila->id,
            'district_id' => $upazila->district_id,
        ])->assertRedirect();

        $listing = \App\Models\Listing::where('title', 'ম্যাপ টেস্ট চেয়ার')->firstOrFail();
        $this->assertNotNull($listing->lat);
        $this->assertNotNull($listing->lng);
        // উপজেলার কেন্দ্রবিন্দুর কাছাকাছি (±৩ কিমি)
        $this->assertEqualsWithDelta((float) $upazila->lat, (float) $listing->lat, 0.03);
    }
}
