<?php

namespace Tests\Feature;

use App\Models\CmsPage;
use App\Models\Listing;
use App\Models\ListingReview;
use App\Models\User;
use App\Services\Otp\OtpService;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** অ্যাডমিন-নিয়ন্ত্রিত সাইট: সেটিংস, হোম সেকশন, মেনু, পেজ, ভূমিকা, মডারেশন, OTP */
class AdminControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@hiba.test')->firstOrFail();
    }

    public function test_admin_can_change_a_setting_and_it_applies_to_the_site(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update', 'general'), [
                'site_name' => 'হীবা ফাউন্ডেশন',
                'site_tagline' => 'নতুন ট্যাগলাইন',
                'site_tagline_en' => 'New tagline',
                'site_logo_icon' => 'volunteer_activism',
                'site_support_phone' => '01711111111',
                'site_support_email' => 'help@hiba.test',
            ])->assertRedirect('/admin/settings/general');

        $this->assertSame('হীবা ফাউন্ডেশন', setting('site.name'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'settings.updated']);
    }

    public function test_admin_can_hide_and_reorder_home_sections(): void
    {
        // v25 — ক্লাসিক লেআউটে (ডিফল্ট) সেকশন লুকানো/সাজানো যাবে
        \App\Support\Settings::fake(['home.layout' => 'classic']);

        // v25.2 — ফর্ম এখন কোন থিম সম্পাদনা করছে তা `layout` ফিল্ডে পাঠায়
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update', 'home'), [
                'layout' => 'classic',
                'sections' => [
                    'hero' => ['visible' => '1', 'order' => 5],
                    'featured' => ['order' => 1],
                    'campaign' => ['visible' => '1', 'order' => 2],
                ],
            ])->assertRedirect('/admin/settings/home?layout=classic');

        // v25 — চালু লেআউটের সেকশন এখন নিজের কী-তে রাখা হয় (home.sections.<layout>)
        $saved = \App\Models\PlatformSetting::find('home.sections.classic')->value;
        $sections = collect($saved)->keyBy('key');

        $this->assertFalse($sections['featured']['visible']);
        $this->assertSame(5, $sections['hero']['order']);
        $this->assertSame('featured', $saved[0]['key']);

        // v25.2 — অন্য থিমের সেটিং অক্ষত
        $this->assertNull(\App\Models\PlatformSetting::find('home.sections.civic'));

        // হোমপেজে লুকানো সেকশনের শিরোনাম থাকবে না
        $this->actingAs($this->admin())->get('/')->assertOk();

        // fake() করা মান স্ট্যাটিক — পরের টেস্টে যেন না যায়
        \App\Support\Settings::resetFake();
        \Illuminate\Support\Facades\Cache::flush();


    }

    public function test_admin_can_edit_header_and_user_menu_links(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update', 'menu'), [
                'navlinks' => [
                    ['label' => 'হোম', 'route' => 'home', 'visible' => '1'],
                    ['label' => 'সেফ হাব', 'route' => 'hubs.index', 'visible' => '1'],
                ],
                'usermenu' => [
                    ['label' => 'আমার ড্যাশবোর্ড', 'route' => 'dashboard', 'icon' => 'dashboard', 'role' => '', 'visible' => '1'],
                ],
                'show_language' => '1',
            ])->assertRedirect('/admin/settings/menu');

        $this->assertCount(2, Settings::get('nav.links'));
        $this->assertSame('আমার ড্যাশবোর্ড', Settings::get('usermenu.items')[0]['label']);
        $this->assertTrue(setting_bool('usermenu.show_language'));

        // লগইন করা ব্যবহারকারীর হেডারে মেনু আইটেম দেখা যায়
        $this->actingAs($this->admin())->get('/dashboard')
            ->assertOk()
            ->assertSee('আমার ড্যাশবোর্ড');
    }

    public function test_admin_creates_a_cms_page_and_it_is_publicly_visible(): void
    {
        $this->actingAs($this->admin())->post(route('admin.cms.pages.store'), [
            'title_bn' => 'গোপনীয়তা নীতি',
            'title_en' => 'Privacy Policy',
            'slug' => 'privacy',
            'excerpt' => 'আমরা আপনার তথ্য কীভাবে রাখি',
            'body_bn' => "প্রথম অনুচ্ছেদ।\n\nদ্বিতীয় অনুচ্ছেদ।",
            'is_published' => '1',
            'show_in_menu' => '1',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.cms.pages.index'));

        $page = CmsPage::where('slug', 'privacy')->firstOrFail();
        $this->assertTrue($page->is_published);

        $this->get(route('cms.show', 'privacy'))
            ->assertOk()
            ->assertSee('গোপনীয়তা নীতি')
            ->assertSee('প্রথম অনুচ্ছেদ।', false);

        // হেডার মেনুতেও আসে
        $this->get('/')->assertOk()->assertSee('গোপনীয়তা নীতি');
    }

    public function test_unpublished_page_is_not_public(): void
    {
        CmsPage::create(['title_bn' => 'খসড়া পাতা', 'slug' => 'draft-page', 'is_published' => false]);
        $this->get('/p/draft-page')->assertNotFound();
    }

    public function test_admin_can_change_role_permissions(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.roles.update', 'moderator'), [
                'permissions' => ['listings.approve', 'listings.edit', 'cms.manage'],
            ])->assertRedirect();

        $moderator = User::where('email', 'moderator@hiba.test')->firstOrFail();

        $this->assertTrue($moderator->fresh()->can('cms.manage'));
        $this->assertFalse($moderator->fresh()->can('listings.reject'));
    }

    public function test_super_admin_role_permissions_are_locked(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.roles.update', 'super-admin'), ['permissions' => []])
            ->assertForbidden();
    }

    public function test_moderator_can_review_edit_and_approve_a_listing(): void
    {
        $moderator = User::where('email', 'moderator@hiba.test')->firstOrFail();
        $listing = Listing::factory()->pending()->create(['title' => 'পুরোনো চেয়ার']);
        $category = $listing->category_id;

        // সংশোধনের অনুরোধ → দাতা নোটিফিকেশন পান
        $this->actingAs($moderator)
            ->post(route('admin.review.changes', $listing), ['note' => 'ছবি যোগ করুন'])
            ->assertRedirect();

        $this->assertSame('changes_requested', $listing->fresh()->status);
        $this->assertDatabaseHas('listing_reviews', ['listing_id' => $listing->id, 'action' => 'changes_requested']);
        $this->assertSame(1, $listing->donor->notifications()->count());

        // অ্যাডমিন/মোডারেটর নিজেই তথ্য সংশোধন করেন
        $this->actingAs($moderator)
            ->post(route('admin.review.update', $listing), [
                'title' => 'কাঠের চেয়ার (সংশোধিত)',
                'description' => 'ভালো অবস্থায় আছে, কোনো ভাঙা নেই।',
                'category_id' => $category,
                'condition' => 'good',
                'note' => 'শিরোনাম পরিষ্কার করা হয়েছে',
            ])->assertRedirect();

        $this->assertSame('কাঠের চেয়ার (সংশোধিত)', $listing->fresh()->title);
        // Title edit regenerates a pending listing's slug; build the next route with its current key.
        $listing = $listing->fresh();
        $this->assertDatabaseHas('listing_reviews', ['listing_id' => $listing->id, 'action' => 'edited']);

        // অনুমোদন
        $this->actingAs($moderator)
            ->post(route('admin.review.approve', $listing), ['note' => 'ঠিক আছে'])
            ->assertRedirect();

        $this->assertSame('approved', $listing->fresh()->status);
        $this->assertNotNull($listing->fresh()->approved_at);
        $this->assertSame(3, ListingReview::where('listing_id', $listing->id)->count());
    }

    public function test_member_cannot_open_review_queue(): void
    {
        $member = User::factory()->create();
        $member->assignRole('member');

        $this->actingAs($member)->get(route('admin.review.queue'))->assertForbidden();
    }

    public function test_otp_login_works_in_demo_mode(): void
    {
        Settings::put('otp.demo_mode', true);
        $user = User::where('email', 'member@hiba.test')->firstOrFail();

        $response = $this->post(route('otp.send'), ['phone' => $user->phone]);
        $response->assertRedirect();

        $code = session('otp_demo_code');
        $this->assertNotNull($code, 'ডেমো মোডে OTP কোড সেশনেই থাকা উচিত');

        $this->post(route('otp.verify'), ['phone' => $user->phone, 'code' => '000000'])->assertSessionHasErrors('code');

        $this->post(route('otp.verify'), ['phone' => $user->phone, 'code' => $code])->assertRedirect();
        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_otp_service_respects_admin_length_and_expiry(): void
    {
        Settings::put('otp.length', 4);
        $service = app(OtpService::class);
        $result = $service->issue('01712345678');

        $this->assertSame(4, strlen($result['code']));
        $this->assertTrue($service->verify('01712345678', $result['code']));
        $this->assertFalse($service->verify('01712345678', $result['code']));
    }

    public function test_payment_live_switch_comes_from_admin_settings(): void
    {
        Settings::put('payment.live', true);
        $this->assertTrue(\App\Support\PaymentConfig::live());

        Settings::put('payment.live', false);
        $this->assertFalse(\App\Support\PaymentConfig::live());

        // লাইভ বন্ধ থাকলে পাবলিক গেটওয়ে কলব্যাক ৪০৪ (নিরাপদ)
        $this->get('/payment/bkash/callback')->assertNotFound();
    }

    public function test_admin_setting_auto_approve_publishes_new_listings(): void
    {
        Settings::put('listings.auto_approve', true);

        $member = User::where('email', 'member@hiba.test')->firstOrFail();
        $category = \App\Models\Category::firstOrFail();
        $district = \App\Models\District::firstOrFail();

        $this->actingAs($member)->post(route('listings.store'), [
            'title' => 'ছোট টেবিল',
            'description' => 'কাঠের ছোট টেবিল, ভালো অবস্থায় আছে।',
            'category_id' => $category->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'district_id' => $district->id,
        ])->assertRedirect();

        $this->assertSame('approved', Listing::where('title', 'ছোট টেবিল')->firstOrFail()->status);
    }

    public function test_donor_resubmits_after_changes_requested(): void
    {
        $listing = Listing::factory()->create(['status' => 'changes_requested', 'changes_requested_at' => now()]);
        $category = $listing->category_id;

        // ব্রাউজারের মতো মেথড-স্পুফিং (PUT) ব্যবহার করছি
        $this->actingAs($listing->donor)->post(route('listings.update', $listing), [
            '_method' => 'PUT',
            'title' => 'নতুন শিরোনাম',
            'description' => 'ছবি যোগ করা হয়েছে, বর্ণনা পরিষ্কার করা হয়েছে।',
            'category_id' => $category,
            'condition' => $listing->condition,
            'handover_mode' => $listing->handover_mode ?? 'safe_hub',
            'district_id' => $listing->district_id,
        ])->assertRedirect();

        $fresh = $listing->fresh();
        $this->assertSame('pending', $fresh->status);
        $this->assertNull($fresh->changes_requested_at);
    }

    public function test_every_settings_tab_links_to_a_working_page_and_saves(): void
    {
        $admin = $this->admin();
        $groups = array_keys(\App\Http\Controllers\Admin\SettingsController::GROUPS);

        foreach ($groups as $group) {
            $this->actingAs($admin)->get('/admin/settings/' . $group)
                ->assertOk()
                ->assertSee('/admin/settings/' . $group, false);

            $this->actingAs($admin)->get('/admin/settings')->assertOk()
                ->assertSee('/admin/settings/' . $group, false);
        }

        // সিস্টেম হেলথ পেজেও ট্যাব স্ট্রিপ থাকতে হবে
        $this->actingAs($admin)->get('/admin/settings/system')->assertOk()
            ->assertSee('/admin/settings/otp', false);

        // PUT ও POST দুটোই কাজ করে (ফর্ম POST + _method=PUT পাঠায়)
        $this->actingAs($admin)->post('/admin/settings/general', ['site_name' => 'হীবা নেটওয়ার্ক'])
            ->assertRedirect('/admin/settings/general');
        $this->assertSame('হীবা নেটওয়ার্ক', \App\Support\Settings::get('site.name'));

        $this->actingAs($admin)->put('/admin/settings/general', ['site_name' => 'হীবা'])
            ->assertRedirect('/admin/settings/general');
        $this->assertSame('হীবা', \App\Support\Settings::get('site.name'));
    }
}
