<?php

namespace Tests\Feature;

use App\Models\CmsPage;
use App\Models\User;
use App\Support\HomeLayouts;
use App\Support\Settings;
use App\Support\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeThemeCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        $user = User::where('email', 'admin@hiba.test')->firstOrFail();
        $user->assignRole('super-admin');

        return $user;
    }

    /* ---------------- তিনটি হোম লেআউট ---------------- */

    public function test_three_home_layouts_exist_and_can_be_switched(): void
    {
        // v14: hibav2 রিপো থেকে আনা "civic" লেআউটসহ মোট ৪টি
        $this->assertCount(4, HomeLayouts::LAYOUTS);
        $this->assertArrayHasKey('civic', HomeLayouts::LAYOUTS);
        $this->assertSame('classic', HomeLayouts::current());

        $admin = $this->admin();

        foreach (array_keys(HomeLayouts::LAYOUTS) as $layout) {
            $this->actingAs($admin)->post('/admin/homepage/activate', ['layout' => $layout])
                ->assertRedirect('/admin/homepage');
            $this->assertSame($layout, Settings::get('home.layout'));

            // হোমপেজ সত্যিই ওই লেআউটে রেন্ডার হয়
            $this->get('/')->assertOk()->assertSee('data-home-layout="' . $layout . '"', false);
        }

        Settings::put('home.layout', 'classic');
    }

    public function test_home_sections_can_be_reordered_and_hidden(): void
    {
        Settings::put('home.layout', 'marketplace');
        $admin = $this->admin();

        // filters লুকিয়ে, grid সবার আগে
        $payload = [];
        foreach (HomeLayouts::SECTIONS['marketplace'] as $key) {
            $payload[$key] = ['visible' => $key !== 'filters' ? 1 : 0, 'order' => $key === 'grid' ? 0 : 5];
        }

        $this->actingAs($admin)->post('/admin/homepage/sections/marketplace', ['sections' => $payload])
            ->assertRedirect('/admin/homepage#layout-marketplace');

        $saved = Settings::get('home.sections.marketplace');
        $this->assertIsArray($saved);
        $keys = array_column($saved, 'key');
        $this->assertSame('grid', $keys[0]);

        // filters সংরক্ষিত থাকে কিন্তু visible=false — তাই সাইটে দেখায় না
        $filters = collect($saved)->firstWhere('key', 'filters');
        $this->assertFalse((bool) $filters['visible']);

        // পেজে ফিল্টার সেকশন আর নেই
        $this->get('/')->assertOk()->assertDontSee('id="home-q"', false);
    }

    public function test_layout_rejects_unknown_key(): void
    {
        $this->actingAs($this->admin())->post('/admin/homepage/activate', ['layout' => 'hacked'])
            ->assertSessionHasErrors('layout');
        $this->assertSame('classic', Settings::get('home.layout'));
    }

    /* ---------------- থিম ---------------- */

    public function test_theme_css_reflects_admin_settings(): void
    {
        Settings::put('theme.primary', '#0b4f8a');
        Settings::put('theme.radius', '20');
        Settings::put('theme.font_scale', '1.1');

        $css = Theme::css();
        $this->assertStringContainsString('--color-primary:#0b4f8a', $css);
        $this->assertStringContainsString('--radius-xl:20px', $css);
        $this->assertStringContainsString('font-size:17.6px', $css);

        // হোমপেজে থিম ব্লক বসে
        $this->get('/')->assertOk()->assertSee('hiba-theme', false)->assertSee('#0b4f8a', false);

        // অবৈধ হেক্স ডিফল্টে ফিরে যায়
        Settings::put('theme.primary', 'javascript:alert(1)');
        $this->assertStringContainsString('--color-primary:#005846', Theme::css());
    }

    public function test_theme_presets_and_reset(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/branding-and-appearance/preset/sea')->assertRedirect();
        $this->assertSame(Theme::PRESETS['sea']['primary'], Settings::get('theme.primary'));

        $this->actingAs($admin)->post('/admin/branding-and-appearance/reset')->assertRedirect();
        $this->assertSame('#005846', Settings::get('theme.primary'));

        $this->actingAs($admin)->post('/admin/branding-and-appearance/preset/nope')->assertNotFound();
    }

    public function test_admin_can_open_homepage_and_branding_screens(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/homepage')->assertOk()
            ->assertSee('হোমপেজ লেআউট')->assertSee('মার্কেটপ্লেস');

        $this->actingAs($admin)->get('/admin/branding-and-appearance')->assertOk()
            ->assertSee('প্রিসেট')->assertSee('সমুদ্র');

        $this->actingAs($admin)->get('/admin/settings/theme')->assertOk()
            ->assertSee('theme.primary', false);
    }

    /* ---------------- CMS ব্লক-বিল্ডার ---------------- */

    public function test_cms_page_saves_blocks_and_renders_them(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/cms/pages', [
            'title_bn' => 'আমাদের গল্প',
            'slug' => 'golpo',
            'is_published' => 1,
            'blocks' => [
                ['type' => 'hero', 'title' => 'প্রতিবেশীর হাত ধরে', 'subtitle' => 'হীবা', 'button_label' => 'শুরু', 'button_url' => '/gifts'],
                ['type' => 'cards', 'heading' => 'আমরা যা করি', 'items' => "volunteer_activism | উপহার | জিনিস দিন"],
                ['type' => 'faq', 'heading' => 'প্রশ্ন', 'items' => "টাকা লাগে? | না"],
                ['type' => 'rich_text', 'body' => '<p>আমাদের কথা</p>'],
            ],
        ])->assertRedirect('/admin/cms/pages');

        $page = CmsPage::where('slug', 'golpo')->firstOrFail();
        $this->assertCount(4, $page->blocks);
        $this->assertSame('প্রতিবেশীর হাত ধরে', $page->blocks[0]['title']);

        // প্রথম rich_text ব্লক পুরোনো body_bn-এ যায় (সার্চ/SEO)
        $this->assertStringContainsString('আমাদের কথা', $page->body_bn);

        $this->get('/p/golpo')->assertOk()
            ->assertSee('প্রতিবেশীর হাত ধরে')
            ->assertSee('আমরা যা করি')
            ->assertSee('টাকা লাগে?');

        // থিম
        $this->actingAs($admin)->post('/admin/cms/pages/' . $page->slug, [
            'title_bn' => 'আমাদের গল্প',
            'slug' => 'golpo',
            'is_published' => 1,
            'theme_accent' => '#9d002c',
            'theme_width' => 'wide',
            'theme_hero_align' => 'center',
            'blocks' => [['type' => 'rich_text', 'body' => '<p>নতুন</p>']],
        ])->assertRedirect();

        $page->refresh();
        $this->assertSame('#9d002c', $page->theme['accent']);
        $this->assertSame('wide', $page->theme['width']);
        $this->get('/p/golpo')->assertOk()->assertSee('#9d002c', false);
    }

    public function test_empty_and_invalid_blocks_are_dropped(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/cms/pages', [
            'title_bn' => 'ফাঁকা পেজ',
            'slug' => 'faka',
            'blocks' => [
                ['type' => 'rich_text', 'body' => ''],
                ['type' => 'evil_script', 'body' => 'alert(1)'],
                ['type' => 'rich_text', 'body' => 'আসল লেখা'],
            ],
        ])->assertRedirect();

        $page = CmsPage::where('slug', 'faka')->firstOrFail();
        $this->assertCount(1, $page->blocks);
        $this->assertSame('আসল লেখা', $page->blocks[0]['body']);
    }

    public function test_admin_can_add_a_block_from_the_editor_button(): void
    {
        $admin = $this->admin();
        // নোট: খালি array DB-তে null হয়ে যায় — তাই প্রথম ব্লক যোগই পরীক্ষা
        $page = CmsPage::create(['title_bn' => 'টেস্ট', 'slug' => 'test-blk', 'is_published' => true]);

        $this->actingAs($admin)->post('/admin/cms/pages/blocks/add/' . $page->id, ['block_type' => 'faq'])
            ->assertRedirect('/admin/cms/pages/' . $page->slug . '/edit');

        $this->assertCount(1, $page->fresh()->blocks);
        $this->assertSame('faq', $page->fresh()->blocks[0]['type']);

        $this->actingAs($admin)->post('/admin/cms/pages/blocks/add/' . $page->id, ['block_type' => 'nope'])
            ->assertNotFound();
    }

    public function test_old_pages_without_blocks_still_render(): void
    {
        $page = CmsPage::create([
            'title_bn' => 'পুরোনো পেজ',
            'slug' => 'purano',
            'is_published' => true,
            'body_bn' => '<p>পুরোনো লেখা</p>',
            'blocks' => null,
        ]);

        $this->get('/p/purano')->assertOk()->assertSee('পুরোনো লেখা', false);
    }
}
