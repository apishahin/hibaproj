<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\OnboardingForm;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingConfigurationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        Settings::resetFake();
        Settings::forget('onboarding.base_fields');
        Settings::forget('onboarding.custom_fields');
    }

    private function disableBaseFields(): void
    {
        Settings::put('onboarding.base_fields', [
            'name' => ['enabled' => false, 'required' => false],
            'location' => ['enabled' => false, 'required' => false],
            'preferred_intent' => ['enabled' => false, 'required' => false],
            'accept_charter' => ['enabled' => false, 'required' => false],
        ], 'onboarding');
    }

    private function customField(string $key = 'cf_favorite01', string $type = 'text', array $extra = []): array
    {
        return array_merge([
            'key' => $key,
            'label' => 'পছন্দের বিষয়',
            'type' => $type,
            'enabled' => true,
            'required' => true,
            'options' => [],
            'order' => 0,
        ], $extra);
    }

    public function test_admin_can_configure_visibility_requirement_and_custom_field_schema(): void
    {
        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);

        $this->actingAs($admin)->get('/admin/settings/onboarding')
            ->assertOk()
            ->assertSee('নতুন সদস্যের Onboarding')
            ->assertSee('বাধ্যতামূলক')
            ->assertSee('ফিল্ড যোগ করুন');

        $this->actingAs($admin)->put('/admin/settings/onboarding', [
            'base_fields' => [
                'name' => ['enabled' => '1', 'required' => '0'],
                'location' => ['enabled' => '0'],
                'preferred_intent' => ['enabled' => '1', 'required' => '1'],
                'accept_charter' => ['enabled' => '0'],
            ],
            'custom_fields' => [[
                'key' => '',
                'label' => 'প্রিয় রং',
                'type' => 'select',
                'enabled' => '1',
                'required' => '1',
                'options' => "সবুজ\nনীল",
                'order' => '1',
            ]],
        ])->assertRedirect('/admin/settings/onboarding');

        $base = OnboardingForm::baseFields();
        $this->assertTrue($base['name']['enabled']);
        $this->assertFalse($base['name']['required']);
        $this->assertFalse($base['location']['enabled']);
        $this->assertFalse($base['accept_charter']['enabled']);

        $fields = OnboardingForm::customFields();
        $this->assertCount(1, $fields);
        $this->assertMatchesRegularExpression('/^cf_[a-z0-9]{8,24}$/', $fields[0]['key']);
        $this->assertSame(['সবুজ', 'নীল'], $fields[0]['options']);
        $this->assertTrue($fields[0]['required']);
    }

    public function test_custom_fields_are_rendered_and_enforced_on_submit_and_private_from_serialization(): void
    {
        $this->disableBaseFields();
        Settings::put('onboarding.custom_fields', [
            $this->customField('cf_color001', 'select', ['options' => ['সবুজ', 'নীল']]),
        ], 'onboarding');
        $user = User::factory()->create(['name' => '', 'onboarding_completed' => false]);

        $html = $this->actingAs($user)->get('/welcome')->assertOk()->getContent();
        $this->assertStringContainsString('পছন্দের বিষয়', $html);
        $this->assertStringNotContainsString('name="accept_charter"', $html);
        $this->assertStringNotContainsString('name="division_id"', $html);

        $this->post('/welcome', [])->assertSessionHasErrors('custom_fields.cf_color001');
        $this->post('/welcome', ['custom_fields' => ['cf_color001' => 'লাল']])
            ->assertSessionHasErrors('custom_fields.cf_color001');

        $this->post('/welcome', ['custom_fields' => ['cf_color001' => 'নীল']])
            ->assertRedirect(route('dashboard'));
        $fresh = $user->fresh();
        $this->assertTrue($fresh->onboarding_completed);
        $this->assertSame('নীল', $fresh->onboarding_data['cf_color001']);
        $this->assertSame('', $fresh->name);
        $this->assertArrayNotHasKey('onboarding_data', $fresh->toArray());
    }

    public function test_optional_base_fields_can_be_left_blank_and_charter_records_negative_answer(): void
    {
        Settings::put('onboarding.base_fields', [
            'name' => ['enabled' => true, 'required' => false],
            'location' => ['enabled' => false, 'required' => false],
            'preferred_intent' => ['enabled' => true, 'required' => false],
            'accept_charter' => ['enabled' => true, 'required' => false],
        ], 'onboarding');
        $user = User::factory()->create(['name' => '', 'onboarding_completed' => false]);

        $html = $this->actingAs($user)->get('/welcome')->assertOk()->getContent();
        $this->assertStringContainsString('name="name"', $html);
        $this->assertStringContainsString('name="accept_charter"', $html);
        $this->post('/welcome', [])->assertRedirect(route('dashboard'));

        $fresh = $user->fresh();
        $this->assertSame('', $fresh->name);
        $this->assertFalse($fresh->onboarding_data['_community_charter_accepted']);
        $this->assertNull($fresh->division_id);
    }

    public function test_disabled_custom_field_is_not_rendered_required_or_overwritten_by_client_input(): void
    {
        $this->disableBaseFields();
        Settings::put('onboarding.custom_fields', [
            $this->customField('cf_hidden01', 'text', ['enabled' => false, 'required' => true]),
        ], 'onboarding');
        $user = User::factory()->create([
            'onboarding_completed' => false,
            'onboarding_data' => ['cf_hidden01' => 'আগের গোপন উত্তর'],
        ]);

        $html = $this->actingAs($user)->get('/welcome')->assertOk()->getContent();
        $this->assertStringNotContainsString('পছন্দের বিষয়', $html);
        $this->post('/welcome', ['custom_fields' => ['cf_hidden01' => 'tampered']])
            ->assertRedirect(route('dashboard'));

        $this->assertSame('আগের গোপন উত্তর', $user->fresh()->onboarding_data['cf_hidden01']);
    }

    public function test_member_can_edit_private_answers_from_profile(): void
    {
        Settings::put('onboarding.custom_fields', [
            $this->customField('cf_hobby001', 'textarea', ['required' => false, 'enabled' => false]),
        ], 'onboarding');
        $user = User::factory()->create([
            'phone' => '01712345678',
            'onboarding_data' => ['cf_hobby001' => 'বই পড়া', 'cf_deleted1' => 'পুরোনো উত্তর'],
        ]);

        $this->actingAs($user)->get('/settings/profile?step=1')
            ->assertOk()
            ->assertSee('ব্যক্তিগত onboarding তথ্য')
            ->assertSee('বই পড়া')
            ->assertSee('onboarding-এ লুকানো')
            ->assertSee('পুরোনো উত্তর');

        $this->put('/settings/profile', [
            'step' => 1,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'bio' => $user->bio,
            'custom_fields' => ['cf_hobby001' => 'গাছ লাগানো'],
            'legacy_answers' => ['cf_deleted1' => 'সম্পাদিত পুরোনো উত্তর'],
        ])->assertRedirect(route('settings.profile', ['step' => 1]))
            ->assertSessionHasNoErrors();

        $this->assertSame('গাছ লাগানো', $user->fresh()->onboarding_data['cf_hobby001']);
        $this->assertSame('সম্পাদিত পুরোনো উত্তর', $user->fresh()->onboarding_data['cf_deleted1']);
    }

    public function test_admin_can_view_and_edit_private_answers_but_member_cannot_open_admin_route(): void
    {
        Settings::put('onboarding.custom_fields', [
            $this->customField('cf_hobby001', 'text', ['required' => false]),
        ], 'onboarding');
        $member = User::factory()->create([
            'onboarding_data' => ['cf_hobby001' => 'বই পড়া', '_community_charter_accepted' => true],
        ]);
        $this->actingAs($member)->get(route('admin.users.onboarding-answers.edit', $member))->assertForbidden();

        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);
        $this->actingAs($admin)->get(route('admin.users.onboarding-answers.edit', $member))
            ->assertOk()
            ->assertSee('বই পড়া')
            ->assertSee('কমিউনিটি সনদে সম্মতি');

        $this->put(route('admin.users.onboarding-answers.update', $member), [
            'custom_fields' => ['cf_hobby001' => 'গান শোনা'],
            'charter_accepted' => '0',
        ])->assertRedirect(route('admin.users.onboarding-answers.edit', $member));

        $this->assertSame('গান শোনা', $member->fresh()->onboarding_data['cf_hobby001']);
        $this->assertFalse($member->fresh()->onboarding_data['_community_charter_accepted']);
    }

    public function test_select_custom_field_requires_two_distinct_options_in_admin_schema(): void
    {
        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);

        $this->actingAs($admin)->put('/admin/settings/onboarding', [
            'custom_fields' => [[
                'label' => 'একটি অপশন', 'type' => 'select', 'enabled' => '1',
                'required' => '1', 'options' => "শুধু একটি\nশুধু একটি", 'order' => 0,
            ]],
        ])->assertSessionHasErrors('custom_fields.0.options');
    }
}
