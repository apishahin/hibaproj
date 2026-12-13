<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\District;
use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * v21 — PWA, চ্যাটে ছবি, ম্যাপে খোঁজা ও ক্লাস্টার, সমৃদ্ধ হাব প্রোফাইল,
 *        ব্র্যান্ডেড নোটিফিকেশন মেইল।
 */
class V21FeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
        Storage::fake('public');
    }

    private function user(string $role = 'member'): User
    {
        $u = User::factory()->create(['status' => 'active', 'onboarding_completed' => true]);

        if ($role === 'admin') {
            $u->assignRole('super-admin');
        }

        return $u;
    }

    /* ---------------- PWA ---------------- */

    public function test_manifest_is_served_as_json_with_bengali_name(): void
    {
        $res = $this->get('/manifest.webmanifest');

        $res->assertOk();
        $res->assertHeader('content-type', 'application/manifest+json; charset=utf-8');
        $this->assertSame('হীবা', $res->json('short_name'));
        $this->assertSame('standalone', $res->json('display'));
    }

    public function test_service_worker_and_offline_page_are_reachable(): void
    {
        // sw.js সার্ভারের স্ট্যাটিক ফাইল (ওয়েব সার্ভারই দেয়) — শুধু উপস্থিতি যাচাই
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('icons/icon-192.png'));
        $this->assertFileExists(public_path('icons/icon-512.png'));
        $this->assertFileExists(public_path('manifest.webmanifest'));

        $this->get('/offline')->assertOk()->assertSee('অফলাইন', false);
    }

    public function test_layout_includes_pwa_partials(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('manifest.webmanifest', $html);
        $this->assertStringContainsString('serviceWorker', $html);
        $this->assertStringContainsString('theme-color', $html);
    }

    /* ---------------- চ্যাটে ছবি ---------------- */

    public function test_chat_accepts_an_image_attachment_without_text(): void
    {
        Storage::fake('public');
        $donor = $this->user();
        $member = $this->user();
        $listing = Listing::factory()->create(['status' => 'reserved']);
        $handover = Handover::factory()->create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $member->id,
            'status' => 'scheduled',
        ]);

        $res = $this->actingAs($donor)->postJson(route('handovers.message', $handover), [
            'attachment' => UploadedFile::fake()->image('gift.jpg', 1200, 900),
        ]);

        $res->assertOk()->assertJsonPath('ok', true);
        $res->assertJsonStructure(['message' => ['attachment' => ['url', 'thumb', 'kb']]]);

        $saved = HandoverMessage::where('handover_id', $handover->id)->latest('id')->first();
        $this->assertNotNull($saved->attachment_path);
        $this->assertNull($saved->body);
        Storage::disk('public')->assertExists($saved->attachment_path);
    }

    public function test_chat_rejects_non_image_and_empty_message(): void
    {
        Storage::fake('public');
        $donor = $this->user();
        $member = $this->user();
        $listing = Listing::factory()->create(['status' => 'reserved']);
        $handover = Handover::factory()->create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $member->id,
            'status' => 'scheduled',
        ]);

        $this->actingAs($donor)->post(route('handovers.message', $handover), [])
            ->assertSessionHasErrors('body');

        $this->actingAs($donor)->post(route('handovers.message', $handover), [
            'attachment' => UploadedFile::fake()->create('doc.pdf', 40, 'application/pdf'),
        ])->assertSessionHasErrors('attachment');

        $this->assertSame(0, HandoverMessage::where('handover_id', $handover->id)->count());
    }

    public function test_outsider_cannot_attach_to_someone_elses_handover(): void
    {
        Storage::fake('public');
        $donor = $this->user();
        $member = $this->user();
        $listing = Listing::factory()->create(['status' => 'reserved']);
        $handover = Handover::factory()->create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $member->id,
            'status' => 'scheduled',
        ]);

        $this->actingAs($this->user())->postJson(route('handovers.message', $handover), [
            'attachment' => UploadedFile::fake()->image('x.jpg'),
        ])->assertForbidden();
    }

    /* ---------------- ম্যাপ: খোঁজা ও ফিল্টার ---------------- */

    public function test_map_data_can_be_filtered_by_search_and_category(): void
    {
        $district = District::first();
        $cat = Category::first();

        $match = Listing::factory()->create([
            'status' => 'approved', 'category_id' => $cat->id, 'district_id' => $district?->id,
            'title' => 'কাঠের চেয়ার', 'lat' => 23.75, 'lng' => 90.38,
        ]);
        Listing::factory()->create([
            'status' => 'approved', 'category_id' => $cat->id, 'district_id' => $district?->id,
            'title' => 'পুরোনো টেবিল', 'lat' => 23.76, 'lng' => 90.39,
        ]);

        $byText = $this->getJson(route('map.data', ['q' => 'চেয়ার']))->assertOk()->json('listings');
        $this->assertCount(1, $byText);
        $this->assertSame($match->id, $byText[0]['id']);

        $byCat = $this->getJson(route('map.data', ['category' => $cat->slug]))->assertOk()->json('listings');
        $this->assertGreaterThanOrEqual(2, count($byCat));
    }

    public function test_map_page_renders_search_box_and_category_chips(): void
    {
        $html = $this->get(route('map'))->assertOk()->getContent();

        $this->assertStringContainsString('id="map-search"', $html);
        $this->assertStringContainsString('data-map-cat', $html);
        $this->assertStringContainsString('data-endpoint', $html);
    }

    /* ---------------- সেফ হাব প্রোফাইল ---------------- */

    public function test_hub_profile_shows_summary_days_and_amenities(): void
    {
        $hub = SafeHub::first();
        $hub->update([
            'summary_bn' => 'নিরাপত্তা প্রহরী সারাদিন থাকে।',
            'open_days' => ['sat', 'sun', 'mon'],
            'amenities' => ['water', 'cctv'],
        ]);

        $this->get(route('hubs.show', $hub))
            ->assertOk()
            ->assertSee('নিরাপত্তা প্রহরী সারাদিন থাকে।', false)
            ->assertSee('পানির ব্যবস্থা', false)
            ->assertSee('সিসিটিভি ক্যামেরা', false)
            ->assertSee('শনি', false)
            ->assertSee('ম্যাপে দেখুন', false);
    }

    public function test_hub_open_day_labels_fall_back_to_all_days(): void
    {
        $hub = SafeHub::first();
        $hub->update(['open_days' => null]);

        $this->assertCount(7, $hub->fresh()->openDayLabels());
    }

    /* ---------------- অ্যাডমিন: হাব ব্যবস্থাপনা ---------------- */

    public function test_admin_can_create_a_hub_with_amenities_and_cover(): void
    {
        Storage::fake('public');
        $admin = $this->user('admin');
        $district = District::first();

        $res = $this->actingAs($admin)->post(route('admin.hubs.store'), [
            'name_bn' => 'মিরপুর সেফ হাব',
            'district_id' => $district?->id,
            'latitude' => 23.80,
            'longitude' => 90.36,
            'summary_bn' => 'মিরপুর ১০ গোলচত্বরের পাশে।',
            'open_days' => ['sun', 'tue'],
            'amenities' => ['water', 'toilet', 'cctv'],
            'max_daily_capacity' => 15,
            'authorized_tables' => 3,
            'is_active' => 1,
            'cover' => UploadedFile::fake()->image('hub.jpg', 1600, 1000),
        ]);

        $res->assertRedirect(route('admin.hubs'));

        // সিডারেও নামটা থাকতে পারে — সর্বশেষ তৈরি রেকর্ডটাই আমাদের
        $hub = SafeHub::where('name_bn', 'মিরপুর সেফ হাব')->latest('id')->first();
        $this->assertNotNull($hub);
        $this->assertSame(['sun', 'tue'], $hub->open_days);
        $this->assertCount(3, $hub->amenityLabels());
        $this->assertNotNull($hub->cover_path);
        Storage::disk('public')->assertExists($hub->cover_path);
        $this->assertCount(2, $hub->openDayLabels());
    }

    public function test_admin_can_edit_a_hub_by_id_or_slug(): void
    {
        $admin = $this->user('admin');
        $hub = SafeHub::first();

        $this->actingAs($admin)->get("/admin/hubs/{$hub->id}/edit")->assertOk()->assertSee($hub->name_bn, false);
        $this->actingAs($admin)->get("/admin/hubs/{$hub->slug}/edit")->assertOk()->assertSee($hub->name_bn, false);
    }

    public function test_regular_member_cannot_manage_hubs(): void
    {
        $this->actingAs($this->user())->get(route('admin.hubs'))->assertForbidden();
    }

    public function test_admin_can_toggle_a_hub(): void
    {
        $admin = $this->user('admin');
        $hub = SafeHub::first();
        $before = $hub->is_active;

        $this->actingAs($admin)->post(route('admin.hubs.toggle', $hub->slug))->assertRedirect();

        $this->assertNotSame($before, $hub->fresh()->is_active);
    }

    /* ---------------- নোটিফিকেশন মেইল ব্র্যান্ডিং ---------------- */

    public function test_mail_branding_settings_are_saved(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->get('/admin/settings/mail_branding')->assertOk()->assertSee('নোটিফিকেশন মেইলের চেহারা', false);

        $this->actingAs($admin)->post('/admin/settings/mail_branding', [
            'header_note' => 'উপহার দিন, নতুন করে ব্যবহার করুন',
            'brand_color' => '#0a5c4a',
            'footer_note' => 'সহায়তায় ০১৭০০-০০০০০০',
            'show_logo' => '1',
        ])->assertRedirect();

        $this->assertSame('উপহার দিন, নতুন করে ব্যবহার করুন', Settings::get('mail.header_note'));
        $this->assertSame('#0a5c4a', Settings::get('mail.brand_color'));
    }

    public function test_notification_mail_uses_hiba_branding(): void
    {
        Settings::fake([
            'notify.email' => '1',
            'mail.header_note' => 'উপহার দিন, নতুন করে ব্যবহার করুন',
        ]);

        $member = $this->user();
        $html = (string) (new \App\Notifications\HibaNotice(
            'চ্যাটে নতুন বার্তা', 'রহিম একটি বার্তা পাঠিয়েছেন।', 'message', url('/'), 'message'
        ))->toMail($member)->render();

        $this->assertStringContainsString('উপহার দিন, নতুন করে ব্যবহার করুন', $html);
        $this->assertStringNotContainsString('Laravel', $html);
        $this->assertStringContainsString('স্বয়ংক্রিয় বার্তা', $html);
    }

    /* ---------------- ছবির ফলব্যাক রুট ---------------- */

    public function test_public_storage_fallback_serves_uploaded_images_safely(): void
    {
        $path = storage_path('app/public/chat/test.txt');
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, 'hello');

        $this->get('/storage/chat/test.txt')->assertOk();
        $this->get('/storage/chat/missing.txt')->assertNotFound();
        $this->get('/storage/../../.env')->assertNotFound();

        @unlink($path);
    }
}
