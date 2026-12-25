<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Models\Union;
use App\Models\User;
use App\Support\GeoData;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * v25.3 — অবস্থান ক্যাসকেড “সাথে সাথে”, ক্যাশড তালিকা, হিরোর ছবি (আপলোড/লিংক),
 * এবং হোমপেজের ক্যাটাগরি সেকশন থেকে সংখ্যা বাদ দেওয়া।
 */
class InstantGeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\GeoFullSeeder::class);
        Settings::resetFake();
        Cache::flush();
    }

    private function admin(): User
    {
        $u = User::factory()->create();
        $u->syncRoles(['super-admin']);

        return $u;
    }

    public function test_tree_endpoint_returns_whole_cascade_in_one_call(): void
    {
        $res = $this->getJson('/location/tree')->assertOk();
        $json = $res->json();

        $this->assertArrayHasKey('divisions', $json);
        $this->assertArrayHasKey('districts', $json);
        $this->assertArrayHasKey('upazilas', $json);
        $this->assertGreaterThan(5, count($json['divisions']));
        $this->assertGreaterThan(50, count($json['districts']));
        $this->assertGreaterThan(400, count($json['upazilas']));

        // জেলা ও উপজেলায় অভিভাবক আইডি থাকতে হবে (ক্লায়েন্টে ফিল্টার করার জন্য)
        $this->assertArrayHasKey('division_id', $json['districts'][0]);
        $this->assertArrayHasKey('district_id', $json['upazilas'][0]);

        // ব্রাউজার/সিডিএন ক্যাশের হেডার
        $this->assertStringContainsString('max-age', $res->headers->get('Cache-Control') ?? '');
    }

    public function test_tree_is_cached_and_matches_database(): void
    {
        $first = $this->getJson('/location/tree')->json();

        // ক্যাশ থেকে আসছে — ডেটাবেস পরিবর্তন হলে (ক্যাশ নাclear করে) পুরোনো মানই ফেরে
        Division::first()->update(['name_bn' => 'পরিবর্তিত']);
        $second = $this->getJson('/location/tree')->json();
        $this->assertSame(
            collect($first['divisions'])->pluck('name_bn')->all(),
            collect($second['divisions'])->pluck('name_bn')->all(),
            'দ্বিতীয় কলটি ক্যাশ থেকেই আসবে'
        );

        GeoData::forget();
        $third = $this->getJson('/location/tree')->json();
        $this->assertContains('পরিবর্তিত', collect($third['divisions'])->pluck('name_bn')->all());
    }

    public function test_district_and_upazila_endpoints_are_filtered_and_fast(): void
    {
        $division = Division::first();
        $res = $this->getJson('/location/districts/' . $division->id)->assertOk();
        $this->assertNotEmpty($res->json());
        $this->assertSame(
            [$division->id],
            collect($res->json())->pluck('division_id')->unique()->values()->all()
        );

        $district = District::where('division_id', $division->id)->first();
        $up = $this->getJson('/location/upazilas/' . $district->id)->assertOk()->json();
        $this->assertNotEmpty($up);
        $this->assertSame([$district->id], collect($up)->pluck('district_id')->unique()->values()->all());
    }

    public function test_unions_endpoint_returns_only_one_upazila(): void
    {
        $upazila = Upazila::whereHas('unions')->first();
        $this->assertNotNull($upazila, 'সিডারে অন্তত একটি ইউনিয়ন থাকতে হবে');

        $rows = $this->getJson('/location/unions/' . $upazila->id)->assertOk()->json();
        $this->assertNotEmpty($rows);
        $this->assertSame([$upazila->id], collect($rows)->pluck('upazila_id')->unique()->values()->all());
    }

    public function test_union_endpoint_deduplicates_same_area_names(): void
    {
        $original = Union::where('is_active', true)->firstOrFail();
        Union::create([
            'upazila_id' => $original->upazila_id,
            'name_bn' => $original->name_bn,
            'name_en' => $original->name_en,
            'type' => $original->type,
            'is_active' => true,
        ]);
        GeoData::forget();

        $rows = $this->getJson('/location/unions/'.$original->upazila_id)->assertOk()->json();
        $matchingNames = collect($rows)->where('name_bn', $original->name_bn);
        $this->assertCount(1, $matchingNames);
    }

    public function test_create_form_prefills_profile_location_without_saving_over_it(): void
    {
        $fields = \App\Support\GiftListingForm::fieldSettings();
        $fields['location']['enabled'] = true;
        $fields['location']['required'] = false;
        Settings::put('listings.form_fields', $fields, 'listings');

        $upazila = Upazila::whereHas('unions')->with('district', 'unions')->firstOrFail();
        $district = $upazila->district;
        $user = User::factory()->create([
            'division_id' => $district->division_id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'union_id' => $upazila->unions->first()->id,
        ]);

        $html = $this->actingAs($user)->get('/gifts/create')->assertOk()->getContent();
        $this->assertStringContainsString("divisionId: '{$user->division_id}'", $html);
        $this->assertStringContainsString("districtId: '{$user->district_id}'", $html);
        $this->assertStringContainsString("upazilaId: '{$user->upazila_id}'", $html);
        $this->assertStringContainsString("unionId: '{$user->union_id}'", $html);
        $this->assertSame($user->upazila_id, $user->fresh()->upazila_id);
    }

    public function test_create_gift_page_loads_location_tree_inline(): void
    {
        $user = User::factory()->create();

        $html = $this->actingAs($user)->get('/gifts/create')->assertOk()->getContent();

        // ট্রি পেজেই বসানো থাকে → প্রথম পেইন্টেও ড্রপডাউনে অপেক্ষা নেই
        $this->assertStringContainsString('window.__hibaGeoTree', $html);
        $this->assertStringContainsString('hibaCascade', $html);

        // পুরোনো তিন-ধাপের আলাদা fetch আর নেই (শুধু মন্তব্যে উল্লেখ আছে)
        $this->assertStringNotContainsString("fetch('/location/districts/'", preg_replace('/\/\*.*?\*\//s', '', $html));
    }

    public function test_member_layout_defines_translation_helper(): void
    {
        // __t ছাড়া ইনলাইন স্ক্রিপ্ট ভেঙে যেত (মোবাইলে ক্যাসকেড কাজ করত না)
        $html = $this->actingAs(User::factory()->create())->get('/gifts/create')->assertOk()->getContent();
        $this->assertStringContainsString('window.__t', $html);
    }

    public function test_home_categories_section_has_no_count_row(): void
    {
        $html = $this->get('/?locale=bn')->assertOk()->getContent();
        $start = strpos($html, 'id="home-categories"');
        $chunk = substr($html, $start, 4000);

        $this->assertStringNotContainsString('টি ক্যাটাগরি', $chunk, 'ক্যাটাগরির সংখ্যা আর দেখাবে না');
        $this->assertStringNotContainsString('<button', substr($chunk, 0, (int) strpos($chunk, 'data-home-category')));
    }

    public function test_hero_image_accepts_external_link_and_can_be_cleared(): void
    {
        $admin = $this->admin();
        $url = 'https://images.example.com/hero.jpg';

        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'classic',
            'settings' => ['home.hero_image' => $url],
        ])->assertRedirect();

        $this->assertSame($url, \App\Support\HomeLayouts::settingFor('classic', 'home.hero_image'));

        // হোমপেজে ছবিটাই ব্যাকগ্রাউন্ডে বসে
        $html = $this->get('/?locale=bn')->assertOk()->getContent();
        $this->assertStringContainsString($url, $html);

        // মুছে ফেলা যায়
        $this->actingAs($admin)->post(route('admin.settings.update', 'home'), [
            'layout' => 'classic',
            'settings_home_hero_image_clear' => 1,
        ])->assertRedirect();

        // মুছে ফেলা হয়েছে → খালি
        $this->assertSame('', (string) \App\Support\HomeLayouts::settingFor('classic', 'home.hero_image'));
    }

    public function test_invalid_hero_link_is_rejected_but_save_succeeds(): void
    {
        $this->actingAs($this->admin())->post(route('admin.settings.update', 'home'), [
            'layout' => 'classic',
            'settings' => ['home.hero_image' => 'javascript:alert(1)'],
        ])->assertRedirect();

        // বিপজ্জনক স্কিম কখনো সেভ হবে না (খালি হয়ে যায়)
        $this->assertSame('', (string) \App\Support\HomeLayouts::settingFor('classic', 'home.hero_image'));
    }

    public function test_admin_home_settings_page_offers_upload_and_link(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/settings/home')->assertOk()->getContent();

        $this->assertStringContainsString('enctype="multipart/form-data"', $html, 'ফাইল আপলোডের জন্য multipart লাগবে');
        $this->assertStringContainsString('name="settings_home_hero_image_file"', $html);
        $this->assertStringContainsString('name="settings_home_hero_image_clear"', $html);
        $this->assertStringContainsString('name="settings[home.hero_image]"', $html);
    }
}
