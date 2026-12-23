<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_member_can_login_with_email(): void
    {
        $user = User::factory()->create(['email' => 'test@hiba.test', 'password' => Hash::make('secret123')]);

        $this->post('/login', ['identifier' => 'test@hiba.test', 'password' => 'secret123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_member_can_login_with_phone(): void
    {
        $user = User::factory()->create(['phone' => '01712345678', 'password' => Hash::make('secret123')]);

        $this->post('/login', ['identifier' => '01712345678', 'password' => 'secret123'])
            ->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_shows_bengali_error(): void
    {
        User::factory()->create(['email' => 'x@hiba.test', 'password' => Hash::make('secret123')]);

        $this->post('/login', ['identifier' => 'x@hiba.test', 'password' => 'wrong'])
            ->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_suspended_member_cannot_login(): void
    {
        User::factory()->create([
            'email' => 's@hiba.test', 'password' => Hash::make('secret123'), 'status' => 'suspended',
        ]);

        $this->post('/login', ['identifier' => 's@hiba.test', 'password' => 'secret123'])
            ->assertSessionHasErrors('identifier');

        $this->assertGuest();
    }

    public function test_registration_requires_valid_bd_phone(): void
    {
        $this->post('/register', [
            'name' => 'পরীক্ষা ব্যবহারকারী',
            'phone' => '12345',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'agree' => '1',
        ])->assertSessionHasErrors('phone');

        $this->assertDatabaseMissing('users', ['name' => 'পরীক্ষা ব্যবহারকারী']);
    }

    public function test_registration_creates_member_and_redirects_to_onboarding(): void
    {
        $this->post('/register', [
            'name' => 'নতুন সদস্য',
            'phone' => '01911223344',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'agree' => '1',
        ])->assertRedirect(route('onboarding.show'));

        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->hasRole('member'));
    }

    public function test_onboarding_requires_charter_acceptance(): void
    {
        $user = User::factory()->create(['onboarding_completed' => false]);

        $this->actingAs($user)->post('/welcome', [
            'name' => 'পরীক্ষা সদস্য',
            'division_id' => 1, 'district_id' => 1, 'preferred_intent' => 'both',
        ])->assertSessionHasErrors('accept_charter');
    }

    public function test_onboarding_requires_a_name_of_at_least_two_characters(): void
    {
        $user = User::factory()->create(['onboarding_completed' => false]);
        $data = [
            'division_id' => 1,
            'district_id' => 1,
            'preferred_intent' => 'both',
            'accept_charter' => '1',
        ];

        $this->actingAs($user)->post('/welcome', $data)->assertSessionHasErrors('name');
        $this->post('/welcome', $data + ['name' => 'ক'])->assertSessionHasErrors('name');
    }

    public function test_onboarding_completes_and_marks_profile(): void
    {
        $user = User::factory()->create(['onboarding_completed' => false]);

        $this->actingAs($user)->post('/welcome', [
            'name' => 'নতুন সদস্য',
            'division_id' => 1, 'district_id' => 1, 'preferred_intent' => 'give', 'accept_charter' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertSame('নতুন সদস্য', $user->fresh()->name);
        $this->assertTrue($user->fresh()->onboarding_completed);
    }

    public function test_onboarding_renders_four_level_location_cascade(): void
    {
        $user = User::factory()->create(['name' => 'আগের নাম', 'onboarding_completed' => false]);

        $html = $this->actingAs($user)->get('/welcome')->assertOk()->getContent();
        foreach (['id="name" name="name"', 'value="আগের নাম"', 'name="division_id"', 'name="district_id"', 'name="upazila_id"', 'name="union_id"', 'আমার এলাকা শনাক্ত করুন'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
    }

    public function test_onboarding_persists_selected_upazila_and_union(): void
    {
        $district = \App\Models\District::whereHas('upazilas.unions')->firstOrFail();
        $upazila = \App\Models\Upazila::where('district_id', $district->id)->whereHas('unions')->firstOrFail();
        $union = \App\Models\Union::where('upazila_id', $upazila->id)->firstOrFail();
        $user = User::factory()->create(['onboarding_completed' => false]);

        $this->actingAs($user)->post('/welcome', [
            'name' => 'এলাকা সদস্য',
            'division_id' => $district->division_id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'union_id' => $union->id,
            'preferred_intent' => 'both',
            'accept_charter' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertSame($upazila->id, $user->fresh()->upazila_id);
        $this->assertSame($union->id, $user->fresh()->union_id);
    }
}
