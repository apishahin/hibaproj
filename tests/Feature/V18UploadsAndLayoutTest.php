<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\GiftListingForm;
use App\Services\Media\ImageOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * v18 — হোমপেজ বাটন উপরে-বাঁয়ে, হস্তান্তর অপশনের ক্রম/ডিফল্ট এডমিন থেকে,
 * ক্যামেরা দিয়ে ছবি তোলা, ছবির সাইজ কমানো এবং চাওয়ার (wish) ছবি।
 */
class V18UploadsAndLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\GeoFullSeeder::class);
        Storage::fake('public');
    }

    private function member(): User
    {
        return User::factory()->create(['status' => 'active', 'onboarding_completed' => true]);
    }

    public function test_member_header_has_home_button_top_left_on_create_dashboard_and_wish_pages(): void
    {
        $user = $this->member();

        foreach ([route('listings.create'), route('dashboard'), route('wishes.create')] as $url) {
            $html = $this->actingAs($user)->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('aria-label="হোমপেজ"', $html, $url . ' — হোমপেজ বাটন থাকবে');
            $this->assertStringContainsString(route('home'), $html);
        }
    }

    public function test_create_and_dashboard_no_longer_duplicate_home_button_in_content(): void
    {
        $user = $this->member();

        $create = $this->actingAs($user)->get(route('listings.create'))->assertOk()->getContent();
        // কনটেন্ট এরিয়ায় বাড়তি "হোমপেজ" বাটন আর নেই (শুধু হেডারে)
        $this->assertSame(1, substr_count($create, 'aria-label="হোমপেজ"'));

        $dash = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();
        $this->assertSame(1, substr_count($dash, 'aria-label="হোমপেজ"'), 'হোমপেজ বাটন একবারই (হেডারে)');
    }

    public function test_admin_can_order_handover_options_and_set_defaults(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');
        $handoverOptions = GiftListingForm::handoverOptions();
        $order = ['pickup' => 0, 'courier' => 1, 'safe_hub' => 2, 'public_landmark' => 3, 'self_drop' => 4];
        foreach ($order as $key => $position) {
            $handoverOptions[$key]['enabled'] = true;
            $handoverOptions[$key]['order'] = $position;
            $handoverOptions[$key]['default'] = in_array($key, ['pickup', 'courier'], true);
        }
        $formRules = GiftListingForm::rules();
        $this->actingAs($admin)->put(route('admin.settings.update', 'gift_form'), [
            'title_min' => $formRules['title_min'],
            'description_min' => $formRules['description_min'],
            'handover_options' => $handoverOptions,
        ])->assertRedirect();

        $this->assertSame(['pickup', 'courier', 'safe_hub', 'public_landmark', 'self_drop'], array_keys(Listing::enabledHandoverOptions()));
        $this->assertSame(['pickup', 'courier'], Listing::defaultHandoverModes());

        $html = $this->actingAs($this->member())->get(route('listings.create'))->assertOk()->getContent();
        $posPickup = strpos($html, 'গ্রহীতা এসে নেবে');
        $posCourier = strpos($html, 'কুরিয়ার / ডেলিভারি');
        $posSafe = strpos($html, 'নিরাপদ হাব');
        $this->assertTrue($posPickup < $posCourier && $posCourier < $posSafe, 'ক্রম অনুযায়ী দেখাবে');
    }

    public function test_default_modes_are_pre_checked_on_create_form(): void
    {
        \App\Support\Settings::put('intent.defaults', 'courier', 'listings');

        $html = $this->actingAs($this->member())->get(route('listings.create'))->assertOk()->getContent();
        // কুরিয়ার অপশনে checked আছে
        preg_match('/value="courier"(.{0,200}?)>/s', $html, $m);
        $this->assertNotEmpty($m);
        $this->assertStringContainsString('checked', $m[0]);
    }

    public function test_form_has_camera_capture_input(): void
    {
        $user = $this->member();

        foreach ([route('listings.create'), route('wishes.create')] as $url) {
            $html = $this->actingAs($user)->get($url)->assertOk()->getContent();
            if ($url === route('listings.create')) {
                $this->assertStringNotContainsString('capture="environment"', $html);
                $this->assertStringNotContainsString('ক্যামেরা দিয়ে তুলুন', $html);
            } else {
                $this->assertStringContainsString('capture="environment"', $html, $url . ' — ক্যামেরা ইনপুট');
                $this->assertStringContainsString('ক্যামেরা দিয়ে তুলুন', $html);
            }
        }
    }

    public function test_image_optimizer_shrinks_large_uploads_and_makes_thumb(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'src') . '.jpg';
        $img = imagecreatetruecolor(2400, 1800);
        for ($i = 0; $i < 800; $i++) {
            imagefilledellipse($img, rand(0, 2400), rand(0, 1800), rand(20, 200), rand(20, 200), imagecolorallocate($img, rand(0, 255), rand(0, 255), rand(0, 255)));
        }
        imagejpeg($img, $path, 96);
        imagedestroy($img);
        $before = filesize($path);

        $file = new UploadedFile($path, 'big.jpg', 'image/jpeg', null, true);
        [$stored, $thumb] = app(ImageOptimizer::class)->store($file, 'listings');

        $after = Storage::disk('public')->size($stored);
        $this->assertLessThan($before / 2, $after, 'ফাইল অর্ধেকের বেশি ছোট হবে');
        $this->assertNotNull($thumb);
        $this->assertLessThan($after, Storage::disk('public')->size($thumb), 'থাম্বনেইল আরও ছোট');

        $info = getimagesizefromstring(Storage::disk('public')->get($stored));
        $this->assertLessThanOrEqual(1600, max($info[0], $info[1]), 'বড় পাশ ১৬০০px-এ সীমিত');
    }

    public function test_listing_upload_uses_optimizer(): void
    {
        $user = $this->member();
        $small = UploadedFile::fake()->image('gift.jpg', 2000, 1500);

        $this->actingAs($user)->post(route('listings.store'), [
            'title' => 'ক্যামেরায় তোলা পুরোনো টেবিল',
            'description' => 'টেবিলটি ভালো অবস্থায় আছে, কোনো ভাঙা নেই এবং ব্যবহার করা যাবে।',
            'category_id' => Category::first()->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'handover_modes' => ['safe_hub'],
            'photos' => [$small],
        ])->assertRedirect();

        $listing = Listing::where('title', 'ক্যামেরায় তোলা পুরোনো টেবিল')->firstOrFail();
        $this->assertNotEmpty($listing->photos);
        Storage::disk('public')->assertExists($listing->photos[0]);
    }

    public function test_wish_can_be_created_with_photo_and_full_location(): void
    {
        $user = $this->member();
        $division = \App\Models\Division::first();
        $district = \App\Models\District::where('division_id', $division->id)->first();
        $upazila = \App\Models\Upazila::where('district_id', $district->id)->first();

        $this->actingAs($user)->post(route('wishes.store'), [
            'title' => 'বয়স্ক মায়ের জন্য হুইলচেয়ার দরকার',
            'story' => 'মা হাঁটতে পারেন না, ঘরের ভেতরে চলাচলের জন্য একটি ভাঁজযোগ্য হুইলচেয়ার প্রয়োজন।',
            'urgency' => 'urgent',
            'is_anonymous' => 1,
            'division_id' => $division->id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'photos' => [UploadedFile::fake()->image('chair.jpg', 1200, 900)],
        ])->assertRedirect();

        $wish = \App\Models\Wish::where('title', 'বয়স्क মায়ের জন্য হুইলচেয়ার দরকার')->first()
            ?? \App\Models\Wish::latest('id')->first();

        $this->assertNotNull($wish);
        $this->assertNotEmpty($wish->photos, 'চাওয়ার ছবি সেভ হবে');
        $this->assertSame($upazila->id, $wish->upazila_id);
        Storage::disk('public')->assertExists($wish->photos[0]);
    }

    public function test_wish_page_shows_photo(): void
    {
        $user = $this->member();
        $this->actingAs($user)->post(route('wishes.store'), [
            'title' => 'স্কুল ব্যাগ দরকার ছোট বোনের জন্য',
            'story' => 'ছোট বোনের স্কুলে যাওয়ার জন্য একটি ব্যাগ দরকার, পুরোনোটা ছিঁড়ে গেছে।',
            'urgency' => 'normal',
            'photos' => [UploadedFile::fake()->image('bag.jpg', 900, 700)],
        ])->assertRedirect();

        $wish = \App\Models\Wish::latest('id')->first();
        $this->get(route('wishes.show', $wish))->assertOk()
            ->assertSee('storage/' . $wish->photos[0], false);
    }

    public function test_media_settings_group_exists_and_defaults_are_sane(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        $this->actingAs($admin)->get('/admin/settings/media')->assertOk()->assertSee('ছবি ও স্টোরেজ');
        $this->assertSame('1600', \App\Support\Settings::DEFAULTS['media.max_side']);
        $this->assertSame('82', \App\Support\Settings::DEFAULTS['media.quality']);
    }

    public function test_admin_storage_page_lists_folders_and_settings(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        Storage::disk('public')->put('listings/demo.jpg', str_repeat('x', 4096));

        $this->actingAs($admin)->get(route('admin.maintenance.storage'))
            ->assertOk()
            ->assertSee('ছবি ও স্টোরেজ')
            ->assertSee('listings')
            ->assertSee('1600 px')
            ->assertSee('পুরোনো বড় ছবি ছোট করুন');
    }

    public function test_recompress_shrinks_oversized_images(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        $img = imagecreatetruecolor(2400, 1800);
        for ($i = 0; $i < 400; $i++) {
            imagefilledellipse($img, random_int(0, 2400), random_int(0, 1800), 90, 90, imagecolorallocate($img, random_int(0, 255), random_int(0, 255), random_int(0, 255)));
        }
        $path = storage_path('app/public/listings/big_test.jpg');
        @mkdir(dirname($path), 0777, true);
        imagejpeg($img, $path, 100);
        imagedestroy($img);
        $before = filesize($path);

        $this->actingAs($admin)->post(route('admin.maintenance.recompress'), ['limit_kb' => 300])
            ->assertRedirect();

        clearstatcache();
        $after = filesize($path);
        $size = getimagesize($path);
        $this->assertLessThan($before, $after);
        $this->assertLessThanOrEqual(1600, max($size[0], $size[1]));
    }
}
