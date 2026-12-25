<?php

namespace Tests\Feature;

use App\Models\Union;
use App\Models\Upazila;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileLocationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
    }

    public function test_member_can_save_profile_union_for_selected_upazila(): void
    {
        $upazila = Upazila::whereHas('unions')->with('district')->firstOrFail();
        $union = Union::where('upazila_id', $upazila->id)->firstOrFail();
        $district = $upazila->district;
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.profile.update'), [
            'step' => 2,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'division_id' => $district->division_id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'union_id' => $union->id,
        ])->assertRedirect(route('settings.profile', ['step' => 2]))
            ->assertSessionHasNoErrors();

        $this->assertSame((int) $union->id, (int) $user->fresh()->union_id);
    }

    public function test_profile_rejects_union_from_a_different_upazila(): void
    {
        $selectedUpazila = Upazila::whereHas('unions')->with('district')->firstOrFail();
        $foreignUnion = Union::where('upazila_id', '<>', $selectedUpazila->id)->firstOrFail();
        $district = $selectedUpazila->district;
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.profile.update'), [
            'step' => 2,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'division_id' => $district->division_id,
            'district_id' => $district->id,
            'upazila_id' => $selectedUpazila->id,
            'union_id' => $foreignUnion->id,
        ])->assertSessionHasErrors('union_id');

        $this->assertNull($user->fresh()->union_id);
    }
}
