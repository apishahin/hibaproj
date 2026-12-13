<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Settings;
use App\Support\TextOverrides;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * v25.5 — সুপার-অ্যাডমিন সাইটের ডিফল্ট লেখা নিজের মতো বদলাতে পারেন
 * (অনুবাদ নয় — “এই শব্দ/বাক্যটা আমার পছন্দ না, এভাবে লেখো”)।
 */
class SiteTextsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        Settings::resetFake();
        TextOverrides::resetFake();
        \App\Http\Controllers\Admin\TextCatalog::forgetCache();
    }

    private function admin(): User
    {
        $u = User::factory()->create();
        $u->syncRoles(['super-admin']);

        return $u;
    }

    public function test_overrides_help_text_returns_original_when_absent(): void
    {
        $this->assertSame('স্বাগতম', __t('স্বাগতম'));
        $this->assertNull(TextOverrides::get('স্বাগতম'));
    }

    public function test_override_replaces_text_in_every_locale(): void
    {
        TextOverrides::fake(['স্বাগতম' => 'শুভেচ্ছা রইল']);

        $this->app->setLocale('bn');
        $this->assertSame('শুভেচ্ছা রইল', __t('স্বাগতম'));

        $this->app->setLocale('en');
        $this->assertSame('শুভেচ্ছা রইল', __t('স্বাগতম'), 'ওভাররাইড ইংরেজি ভাষাতেও প্রযোজ্য');
    }

    public function test_override_keeps_placeholders(): void
    {
        TextOverrides::fake(['আপনার :number টি উপহার' => 'মোট :number টি উপহার']);
        $this->assertSame('মোট ৩ টি উপহার', __t('আপনার :number টি উপহার', [':number' => '৩']));
    }

    public function test_copy_line_halves_are_edited_separately(): void
    {
        TextOverrides::fake(['কম্বল' => 'শীতবস্ত্র', 'শীতের জন্য উষ্ণ কম্বল' => 'গরম কাপড়']);

        $this->assertSame('শীতবস্ত্র::গরম কাপড়', __t('কম্বল::শীতের জন্য উষ্ণ কম্বল'));
    }

    public function test_saving_from_admin_changes_the_public_site(): void
    {
        $this->seed(\Database\Seeders\CategorySeeder::class);

        $this->actingAs($this->admin())->post(route('admin.site-texts.update'), [
            'texts' => [
                'উপহার দিন' => 'কিছু দিন',
                'খুঁজুন' => 'খোঁজ নিন',
            ],
        ])->assertRedirect();

        $this->app->setLocale('bn');
        $this->assertSame('কিছু দিন', __t('উপহার দিন'));
        $this->assertSame('খোঁজ নিন', __t('খুঁজুন'));

        // সাইটেও দেখা যায়
        $html = $this->get('/?locale=bn')->assertOk()->getContent();
        $this->assertStringContainsString('কিছু দিন', $html);
    }

    public function test_empty_value_restores_original_wording(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.site-texts.update'), ['texts' => ['খুঁজুন' => 'খোঁজ নিন']]);
        $this->assertSame('খোঁজ নিন', __t('খুঁজুন'));

        $this->actingAs($admin)->post(route('admin.site-texts.update'), ['texts' => ['খুঁজুন' => '']]);
        $this->assertSame('খুঁজুন', __t('খুঁজুন'), 'খালি রাখলে আগের লেখা ফিরে আসে');
    }

    public function test_unknown_keys_are_ignored(): void
    {
        $this->actingAs($this->admin())->post(route('admin.site-texts.update'), [
            'texts' => ['এমন কোনো লেখা নেই ১২৩৪৫' => 'হ্যাক'],
        ]);

        $this->assertSame(0, TextOverrides::count(), 'তালিকায় নেই এমন কী সেভ হবে না');
    }

    public function test_purge_restores_everything(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.site-texts.update'), ['texts' => ['খুঁজুন' => 'খোঁজ নিন']]);
        $this->assertSame(1, TextOverrides::count());

        $this->actingAs($admin)->post(route('admin.site-texts.purge'))->assertRedirect();
        $this->assertSame(0, TextOverrides::count());
        $this->assertSame('খুঁজুন', __t('খুঁজুন'));
    }

    public function test_reset_single_line(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.site-texts.update'), [
            'texts' => ['খুঁজুন' => 'খোঁজ নিন', 'উপহার দিন' => 'কিছু দিন'],
        ]);

        $this->actingAs($admin)->post(route('admin.site-texts.reset'), ['key' => 'খুঁজুন'])->assertRedirect();

        $this->assertSame('খুঁজুন', __t('খুঁজুন'));
        $this->assertSame('কিছু দিন', __t('উপহার দিন'), 'অন্য লেখা অক্ষত');
    }

    public function test_only_super_admin_can_open_the_editor(): void
    {
        $moderator = User::factory()->create();
        $moderator->syncRoles(['moderator']);

        $this->actingAs($moderator)->get('/admin/site-texts')->assertForbidden();

        $member = User::factory()->create();
        $this->actingAs($member)->get('/admin/site-texts')->assertForbidden();
    }

    public function test_editor_lists_texts_and_shows_current_override(): void
    {
        $this->actingAs($this->admin())->post(route('admin.site-texts.update'), ['texts' => ['খুঁজুন' => 'খোঁজ নিন']]);

        $html = $this->actingAs($this->admin())->get('/admin/site-texts?q=খুঁজুন')->assertOk()->getContent();

        $this->assertStringContainsString('সাইটের লেখা', $html);
        $this->assertStringContainsString('খুঁজুন', $html);
        $this->assertStringContainsString('খোঁজ নিন', $html);
        $this->assertStringContainsString('name="texts[', $html);
    }

    public function test_catalog_is_not_empty_and_contains_real_ui_text(): void
    {
        $all = \App\Http\Controllers\Admin\TextCatalog::all();

        $this->assertGreaterThan(500, count($all), 'সাইটের লেখার তালিকা বড় হওয়া উচিত');
        $this->assertArrayHasKey('খুঁজুন', array_change_key_case($all) + $all);
    }

    public function test_override_survives_a_fresh_request(): void
    {
        $this->actingAs($this->admin())->post(route('admin.site-texts.update'), ['texts' => ['খুঁজুন' => 'খোঁজ নিন']]);

        // নতুন রিকোয়েস্ট → স্ট্যাটিক ক্যাশ পরিষ্কার
        TextOverrides::fake(null);
        $this->assertSame('খোঁজ নিন', TextOverrides::get('খুঁজুন'));
    }
}
