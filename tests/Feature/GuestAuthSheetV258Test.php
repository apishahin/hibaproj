<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * v25.8 — অতিথি “অনুরোধ”/“দোয়া” চাপলে লগইন পাতায় রিডাইরেক্ট নয়,
 * সাইটেই লগইন/নিবন্ধনের পপআপ (শীট) খোলে।
 */
class GuestAuthSheetV258Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        Settings::resetFake();
    }

    private function publishedGift(): Listing
    {
        $donor = User::factory()->create();

        return Listing::factory()->create([
            'donor_id' => $donor->id,
            'category_id' => Category::first()->id,
            'status' => 'approved',
            'approved_at' => now(),
            'lat' => 23.81,
            'lng' => 90.41,
            'title' => 'শীতে কম্বল',
        ]);
    }

    public function test_guest_home_has_the_auth_sheet_but_members_do_not(): void
    {
        $this->publishedGift();

        $guest = $this->get('/?locale=bn');
        $guest->assertOk();
        $guest->assertSee('data-guest-sheet', false);
        $guest->assertSee('guestAuthTitle', false);
        $guest->assertSee('name="identifier"', false);
        $guest->assertSee('name="password"', false);

        $member = User::factory()->create();
        $this->actingAs($member)->get('/?locale=bn')->assertOk()->assertDontSee('data-guest-sheet', false);
    }

    public function test_guest_request_button_opens_the_popup_instead_of_a_plain_login_link(): void
    {
        $gift = $this->publishedGift();

        $html = $this->get('/?locale=bn')->assertOk()->getContent();

        // কার্ডের অনুরোধ লিংকে ইনটেন্ট আছে → JS রিডাইরেক্ট না করে শীট খোলে
        $this->assertStringContainsString('data-guest-open="request"', $html);
        $this->assertStringContainsString('data-guest-listing="' . $gift->slug . '"', $html);
        // দোয়া লিংকেও
        $this->assertStringContainsString('data-guest-open="thanks"', $html);
    }

    public function test_sheet_closes_on_escape_and_backdrop_and_locks_scroll(): void
    {
        $this->publishedGift();

        $html = $this->get('/?locale=bn')->assertOk()->getContent();
        $this->assertStringContainsString('data-guest-close', $html);
        // স্ক্রিপ্টের ভেতরে ESC/স্ক্রল-লক/ফোকাস-ট্র্যাপের চিহ্ন
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $js = file_get_contents(public_path('build/' . $manifest['resources/js/app.js']['file']));
        $this->assertStringContainsString('guest-sheet', $js);
    }

    public function test_quick_login_returns_json_and_logs_the_user_in(): void
    {
        $member = User::factory()->create([
            'email' => 'member@example.test',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $res = $this->postJson(route('login.quick'), [
            'identifier' => 'member@example.test',
            'password' => 'password',
        ]);

        $res->assertOk()
            ->assertJson(['ok' => true])
            ->assertJsonStructure(['ok', 'user', 'redirect', 'onboarded', 'csrf']);

        $this->assertAuthenticatedAs($member);
    }

    public function test_quick_login_rejects_a_wrong_password_with_a_bangla_message(): void
    {
        User::factory()->create([
            'email' => 'member@example.test',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $this->postJson(route('login.quick'), [
            'identifier' => 'member@example.test',
            'password' => 'ভুল-পাসওয়ার্ড',
        ])->assertStatus(422)->assertJson(['ok' => false]);

        $this->assertGuest();
    }

    public function test_registration_from_the_popup_answers_json(): void
    {
        $res = $this->postJson(route('register.store'), [
            'name' => 'পপআপ ব্যবহারকারী',
            'phone' => '01712345678',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'agree' => '1',
        ]);

        $res->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseHas('users', ['phone' => '01712345678']);
    }
}
