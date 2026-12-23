<?php

namespace Tests\Feature;

use App\Models\CommunityProfile;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
    }

    public function test_public_directory_shows_only_published_profiles_and_filters_by_category_and_area(): void
    {
        CommunityProfile::create([
            'name' => 'ঢাকা মডারেটর', 'category' => 'মোডারেটর', 'area' => 'মিরপুর, ঢাকা',
            'is_published' => true, 'publication_consent' => true,
        ]);
        CommunityProfile::create([
            'name' => 'চট্টগ্রাম শুভাকাঙ্ক্ষী', 'category' => 'শুভাকাঙ্ক্ষী', 'area' => 'চট্টগ্রাম',
            'is_published' => true, 'publication_consent' => true,
        ]);
        CommunityProfile::create([
            'name' => 'খসড়া প্রোফাইল', 'category' => 'অ্যাডমিন', 'is_published' => false,
            'publication_consent' => true,
        ]);

        $this->get(route('community.directory'))->assertOk()
            ->assertSee('ঢাকা মডারেটর')->assertSee('চট্টগ্রাম শুভাকাঙ্ক্ষী')->assertDontSee('খসড়া প্রোফাইল');
        $this->get(route('community.directory', ['category' => 'মোডারেটর', 'area' => 'মিরপুর']))
            ->assertOk()->assertSee('ঢাকা মডারেটর')->assertDontSee('চট্টগ্রাম শুভাকাঙ্ক্ষী');
    }

    public function test_directory_visibility_can_limit_access_to_members_or_hide_page(): void
    {
        Settings::put('community.directory_visibility', 'members', 'community');
        $this->get(route('community.directory'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('community.directory'))->assertOk();

        Settings::put('community.directory_visibility', 'hidden', 'community');
        $this->get(route('community.directory'))->assertNotFound();
    }

    public function test_admin_can_create_a_manual_profile_only_after_confirming_publication_permission(): void
    {
        $admin = User::where('email', 'admin@hiba.test')->firstOrFail();
        $payload = [
            'name' => 'সুমাইয়া রহমান', 'title' => 'এলাকা সমন্বয়ক', 'category' => 'শুভাকাঙ্ক্ষী',
            'area' => 'ধানমন্ডি, ঢাকা', 'bio' => 'কমিউনিটির কাজে সহযোগিতা করেন।', 'sort_order' => 3,
            'is_published' => '1',
        ];

        $this->actingAs($admin)->get(route('admin.community-profiles'))->assertOk()
            ->assertSee('নতুন প্রোফাইল যোগ করুন')->assertSee('কে ডিরেক্টরি দেখতে পারবে?');
        $this->post(route('admin.community-profiles.store'), $payload)
            ->assertSessionHasErrors('publication_consent');

        $this->post(route('admin.community-profiles.store'), $payload + ['publication_consent' => '1'])
            ->assertRedirect(route('admin.community-profiles'));

        $this->assertDatabaseHas('community_profiles', [
            'name' => 'সুমাইয়া রহমান', 'category' => 'শুভাকাঙ্ক্ষী', 'area' => 'ধানমন্ডি, ঢাকা',
            'is_published' => 1, 'publication_consent' => 1,
        ]);
        $this->get(route('community.directory'))->assertSee('সুমাইয়া রহমান');
    }

    public function test_admin_can_select_live_and_custom_homepage_impact_metrics(): void
    {
        $admin = User::where('email', 'admin@hiba.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.homepage.metrics'), [
            'metrics' => ['builtins' => [
                'moderators' => ['enabled' => '1', 'order' => 0],
                'wishes' => ['enabled' => '1', 'order' => 1],
            ]],
            'custom' => [
                ['label' => 'ঢাকার স্বেচ্ছাসেবক', 'value' => 12, 'enabled' => '1', 'order' => 2],
            ],
        ])->assertRedirect('/admin/homepage#impact-metrics');

        $saved = setting('home.impact_metrics');
        $this->assertTrue($saved['builtins']['moderators']['enabled']);
        $this->assertFalse($saved['builtins']['members']['enabled']);
        $this->assertSame('ঢাকার স্বেচ্ছাসেবক', $saved['custom'][0]['label']);

        $this->get(route('home'))->assertOk()->assertSee('ঢাকার স্বেচ্ছাসেবক');
    }
}
