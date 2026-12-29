<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use App\Models\Upazila;
use App\Models\User;
use App\Services\Geo\GeoLocator;
use App\Support\Locale;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeoLanguageTest extends TestCase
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

    /* ---------------- লোকেশন ডেটা ---------------- */

    public function test_full_bangladesh_geo_dataset_is_seeded(): void
    {
        $this->assertSame(8, Division::count());
        $this->assertSame(64, District::count());
        $this->assertSame(495, Upazila::count());
        $this->assertGreaterThanOrEqual(4500, Union::count());

        // প্রতিটি রেকর্ডে বাংলা নাম ও সমন্বয় আছে
        $this->assertNotNull(Upazila::where('name_bn', 'সাভার')->first()?->lat);
        $this->assertSame(0, Upazila::whereNull('name_bn')->count());
    }

    public function test_cascade_endpoints_return_json(): void
    {
        $dhaka = Division::where('name_en', 'Dhaka')->firstOrFail();

        $this->getJson('/location/divisions')->assertOk()->assertJsonCount(8);

        $districts = $this->getJson('/location/districts/' . $dhaka->id)->assertOk()->json();
        $this->assertGreaterThanOrEqual(13, count($districts));

        $district = District::where('name_en', 'Dhaka')->firstOrFail();
        $upazilas = $this->getJson('/location/upazilas/' . $district->id)->assertOk()->json();
        $this->assertContains('সাভার', array_column($upazilas, 'name_bn'));

        $upazila = Upazila::where('district_id', $district->id)->firstOrFail();
        $this->getJson('/location/unions/' . $upazila->id)->assertOk();
    }

    /* ---------------- অটো-ডিটেকশন ---------------- */

    public function test_gps_coordinates_map_to_nearest_upazila(): void
    {
        $geo = app(GeoLocator::class);

        // সাভারের স্থানাঙ্ক
        $loc = $geo->nearest(23.8583, 90.2667, 'gps');
        $this->assertNotNull($loc);
        $this->assertSame('সাভার', $loc['upazila']);
        $this->assertSame('ঢাকা', $loc['district']);

        // কক্সবাজারের স্থানাঙ্ক → কক্সবাজার সদর
        $cox = $geo->nearest(21.4272, 92.0058, 'gps');
        $this->assertSame('কক্সবাজার', $cox['district']);

        // সমুদ্রের মাঝখানে → কিছু পাওয়া যাবে না
        $this->assertNull($geo->nearest(15.0, 88.0, 'gps'));
    }

    public function test_detect_endpoint_remembers_location_in_session(): void
    {
        $res = $this->postJson('/location/detect', ['lat' => 24.8949, 'lng' => 91.8687]) // সিলেট
            ->assertOk()
            ->json();

        $this->assertSame('সিলেট', $res['location']['district']);
        $this->assertSame('gps', $res['location']['source']);
        $this->assertSame($res['location']['upazila_id'], session('geo.upazila_id'));

        // সেশন থেকেই current রুট তা ফেরত দেয়
        $this->getJson('/location/current')->assertOk()
            ->assertJsonPath('location.district', 'সিলেট');
    }

    public function test_manual_location_set_and_search(): void
    {
        $upazila = Upazila::where('name_bn', 'সাভার')->firstOrFail();

        $this->postJson('/location/set', ['upazila_id' => $upazila->id])->assertOk()
            ->assertJsonPath('location.upazila', 'সাভার')
            ->assertJsonPath('location.source', 'manual');

        $this->getJson('/location/search?q=সাভার')->assertOk()
            ->assertJsonFragment(['upazila_id' => $upazila->id]);

        // খুব ছোট কোয়েরি খালি ফেরত দেয়
        $this->getJson('/location/search?q=স')->assertOk()->assertJsonCount(0);
    }

    public function test_location_detection_can_be_switched_off_from_admin(): void
    {
        Settings::put('geo.autodetect', '0');
        $this->assertFalse(app(GeoLocator::class)->enabled());
        $this->getJson('/location/current')->assertOk()->assertJsonPath('autodetect', false);

        Settings::put('geo.autodetect', '1');
        $this->assertTrue(app(GeoLocator::class)->enabled());
    }

    /* ---------------- ভাষা ---------------- */

    public function test_language_settings_control_available_locales(): void
    {
        $this->assertSame(['bn', 'en'], Locale::available());

        Settings::put('lang.available', 'bn');
        $this->assertSame(['bn'], Locale::available());
        $this->assertFalse(Locale::switcherVisible('public'));

        Settings::put('lang.available', 'bn,en');
        Settings::put('lang.switcher_public', '0');
        $this->assertFalse(Locale::switcherVisible('public'));
        $this->assertTrue(Locale::switcherVisible('admin'));
    }

    public function test_public_language_switcher_is_compact_and_admin_controlled_on_mobile_home(): void
    {
        Settings::put('lang.available', 'bn,en');
        Settings::put('lang.force', '0');
        Settings::put('lang.switcher_public', '1');

        $this->get('/')->assertOk()->assertSee('data-mobile-locale-switcher', false);

        Settings::put('lang.switcher_public', '0');
        $this->get('/')->assertOk()->assertDontSee('data-mobile-locale-switcher', false);
    }

    public function test_locale_switch_url_changes_site_language(): void
    {
        $this->get('/?locale=en')->assertOk();
        $this->assertSame('en', session('locale'));

        // ইংরেজিতে অনুবাদ ফাইল থেকে স্ট্রিং আসে
        $this->assertSame('Home', __t('হোম'));
        $this->assertSame('District', __t('জেলা'));

        $this->get('/?locale=bn')->assertOk();
        $this->assertSame('হোম', __t('হোম'));
    }

    public function test_forced_language_ignores_switch(): void
    {
        Settings::put('lang.force', '1');
        Settings::put('lang.default', 'bn');

        $this->get('/?locale=en')->assertOk();
        $this->assertSame('bn', app()->getLocale());
        $this->assertFalse(Locale::switcherVisible('public'));
    }

    public function test_bengali_numbers_and_dates(): void
    {
        $this->app->setLocale('bn');
        $this->assertSame('১২৩', Locale::number(123));
        $this->assertStringContainsString('২০২৬', bd_date('2026-12-11'));

        $this->app->setLocale('en');
        $this->assertSame('123', Locale::number(123));
    }

    public function test_admin_can_open_language_and_geo_settings_tabs(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/settings/language')->assertOk()
            ->assertSee('lang.available', false)->assertSee('ভাষা ও লোকেল', false);

        $this->actingAs($admin)->get('/admin/settings/geo')->assertOk()
            ->assertSee('geo.autodetect', false)->assertSee('অটো-ডিটেকশন', false);

        $this->actingAs($admin)->post('/admin/settings/language', [
            'lang_default' => 'bn',
            'lang_timezone' => 'Asia/Dhaka',
            'lang_available' => 'bn,en',
            'lang_switcher_public' => '1',
            'lang_auto_from_browser' => '1',
        ])->assertRedirect('/admin/settings/language');

        $this->assertSame('bn,en', Settings::get('lang.available'));
    }
}
