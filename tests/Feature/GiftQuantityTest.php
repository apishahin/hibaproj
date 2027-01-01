<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use App\Support\GiftQuantityUnits;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiftQuantityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        Settings::resetFake();
    }

    public function test_gift_form_offers_quantity_unit_and_partial_gifting_fields(): void
    {
        $member = User::factory()->create();
        $this->actingAs($member)->get(route('listings.create'))->assertOk()
            ->assertSee('name="quantity"', false)
            ->assertSee('name="quantity_unit"', false)
            ->assertSee('name="allow_partial"', false);

        $this->assertSame(['টি', 'জোড়া', 'সেট', 'বাক্স', 'কেজি', 'গ্রাম', 'লিটার', 'মিটার'], GiftQuantityUnits::all());
    }

    public function test_admin_can_customize_units_without_rewriting_existing_gift_unit_snapshot(): void
    {
        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);
        $listing = Listing::factory()->create([
            'quantity_total' => 3,
            'quantity_available' => 3,
            'quantity_unit' => 'টি',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)->get(route('admin.settings.group', 'gift_quantity_units'))->assertOk()
            ->assertSee('টি')->assertSee('মিটার');
        $this->actingAs($admin)->put(route('admin.settings.update', 'gift_quantity_units'), [
            'quantity_units' => "প্যাকেট\nডজন\nকেজি",
        ])->assertRedirect();

        $this->assertSame(['প্যাকেট', 'ডজন', 'কেজি'], GiftQuantityUnits::all());
        $this->assertSame('টি', $listing->fresh()->quantity_unit);
        $this->actingAs($admin)->get(route('listings.show', $listing))->assertOk()->assertSee('টি');
    }
}
