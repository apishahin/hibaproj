<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Story;
use App\Models\User;
use App\Support\HomeLayouts;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** hibav2 রিপো থেকে আনা "civic" হোম লেআউট */
class CivicHomeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
    }

    public function test_civic_layout_sections_are_in_hibav2_order(): void
    {
        $keys = array_column(HomeLayouts::sections('civic'), 'key');

        // v25.2 — hibav2-এর ক্রমেই, তবে ক্যাটাগরি এখন হিরোর ঠিক নিচে সরাসরি দেখায়
        // (টগল-কলাপ্স বাদ দেওয়া হয়েছে, তাই আলাদা category_rail আর নেই)
        $this->assertSame([
            'civic_hero', 'categories', 'civic_counters', 'campaign', 'civic_filters',
            'civic_grid', 'wishes', 'civic_protocol', 'stories', 'civic_cta',
        ], $keys);
    }

    public function test_admin_can_switch_to_civic_and_home_renders_it(): void
    {
        // v25 — আগের টেস্টের স্ট্যাটিক ওভাররাইড/ক্যাশ যেন না থাকে
        \App\Support\Settings::resetFake();
        \Illuminate\Support\Facades\Cache::flush();

        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);

        $this->actingAs($admin)->post('/admin/homepage/activate', ['layout' => 'civic'])->assertRedirect();
        $this->assertSame('civic', setting('home.layout'));

        Listing::factory()->count(3)->create(['status' => 'approved', 'approved_at' => now()]);
        Story::factory()->create(['status' => 'approved']);

        $res = $this->get('/');
        $res->assertOk();
        $res->assertSee('data-home-layout="civic"', false);
        $res->assertSee('নাগরিক পারস্পরিক সহায়তা নেটওয়ার্ক');
        $res->assertSee('লাইভ উপহার প্রবাহ');
        $res->assertSee('ঢাকায় এখন পাওয়া যাচ্ছে');
        $res->assertSee('মর্যাদার সাথে কাজ করে হীবা');
        $res->assertSee('আলমারিতে পড়ে থাকা জিনিসটি');
    }

    public function test_counters_are_real_not_seeded_marketing_numbers(): void
    {
        Settings::put('home.layout', 'civic', 'home');
        Listing::factory()->count(5)->create(['status' => 'approved', 'approved_at' => now()]);
        Listing::factory()->count(2)->create(['status' => 'pending', 'approved_at' => null]);

        $html = $this->get('/')->getContent();

        // বিনামূল্যের উপহার = শুধু অনুমোদিত ৫টি; পুরোনো +1480 কাউন্টার আর নেই
        $this->assertStringContainsString('বিনামূল্যের উপহার', $html);
        $this->assertStringNotContainsString('১,৪৮৫', $html);
        // টাইলের সংখ্যাটি আসল ৫ — কাউন্টার স্ট্রিপে "৫" দেখা যায়
        preg_match('/বিনামূল্যের উপহার<\/span>\s*<span[^>]*>\s*([0-9০-৯]+)\s*<\/span>/su', $html, $m);
        $this->assertNotEmpty($m, 'কাউন্টার টাইলে সংখ্যা পাওয়া যায়নি');
        $this->assertSame('5', strtr($m[1], ['০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4', '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9']));
    }

    public function test_filter_bar_filters_the_feed(): void
    {
        Settings::put('home.layout', 'civic', 'home');
        $cat = Category::where('slug', 'books')->firstOrFail();
        Listing::factory()->create(['status' => 'approved', 'approved_at' => now(), 'title' => 'পড়ার বইয়ের বান্ডেল', 'category_id' => $cat->id]);
        $other = Category::where('slug', 'household')->firstOrFail();
        Listing::factory()->create(['status' => 'approved', 'approved_at' => now(), 'title' => 'সিলিং ফ্যান মোটর', 'category_id' => $other->id]);

        $html = $this->get('/?category=books')->assertOk()->getContent();

        // গ্রিডে শুধু বই-শ্রেণির উপহার — অন্য শ্রেণির কার্ড আসে না
        $this->assertStringContainsString('পড়ার বইয়ের বান্ডেল', $html);
        $this->assertStringNotContainsString('সিলিং ফ্যান মোটর', $html);
    }

    public function test_public_pages_have_mobile_bottom_navigation(): void
    {
        Settings::put('home.layout', 'civic', 'home');

        foreach (['/', '/explore', '/stories'] as $path) {
            $res = $this->get($path);
            $res->assertOk();
            $res->assertSee('public-bottom-nav', false);
            $res->assertSee('id="requestModal"', false);
        }
    }
}
