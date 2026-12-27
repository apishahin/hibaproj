<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementPopupTest extends TestCase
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

    public function test_announcement_popup_is_off_by_default(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-hiba-announcement-popup', false);
    }

    public function test_admin_can_enable_a_text_popup_with_clickthrough_and_frequency(): void
    {
        $this->actingAs($this->admin())->post('/admin/settings/popup', [
            'popup_enabled' => '1',
            'popup_text' => 'রমজানের সময়সূচি',
            'popup_link' => '/p/notice',
            'popup_delay' => '5',
            'popup_duration' => '15',
            'popup_frequency' => 'session',
        ])->assertRedirect('/admin/settings/popup');

        $this->get('/')->assertOk()
            ->assertSee('data-hiba-announcement-popup', false)
            ->assertSee('রমজানের সময়সূচি')
            ->assertSee('href="/p/notice"', false)
            ->assertSee('data-frequency="session"', false)
            ->assertSee('data-delay="5"', false)
            ->assertSee('data-duration="15"', false);
    }

    public function test_admin_can_show_custom_clickthrough_button(): void
    {
        $this->actingAs($this->admin())->post('/admin/settings/popup', [
            'popup_enabled' => '1',
            'popup_text' => 'বিস্তারিত জানতে বাটনে চাপুন',
            'popup_link' => '/p/notice',
            'popup_button_label' => 'বিস্তারিত দেখুন',
            'popup_button_bg' => '#0f766e',
            'popup_button_text_color' => '#ffffff',
            'popup_button_size' => 'lg',
            'popup_delay' => '0',
            'popup_frequency' => 'always',
        ])->assertRedirect('/admin/settings/popup');

        $this->get('/')->assertOk()
            ->assertSee('data-hiba-popup-cta', false)
            ->assertSee('href="/p/notice"', false)
            ->assertSee('data-button-size="lg"', false)
            ->assertSee('style="background-color: #0f766e; color: #ffffff;"', false)
            ->assertSee('বিস্তারিত দেখুন');
    }

    public function test_admin_can_upload_popup_image_and_clear_it(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin())->post('/admin/settings/popup', [
            'popup_enabled' => '1',
            'popup_image' => UploadedFile::fake()->image('notice.png', 640, 420),
            'popup_delay' => '0',
            'popup_frequency' => 'always',
        ])->assertRedirect('/admin/settings/popup');

        $path = (string) Settings::get('popup.image');
        $this->assertStringStartsWith('settings/', $path);
        Storage::disk('public')->assertExists($path);
        $this->get('/')->assertOk()->assertSee('data-hiba-announcement-popup', false);

        $this->actingAs($this->admin())->post('/admin/settings/popup', [
            'popup_enabled' => '0',
            'popup_image_clear' => '1',
            'popup_delay' => '3',
            'popup_frequency' => 'day',
        ])->assertRedirect('/admin/settings/popup');

        $this->assertSame('', Settings::get('popup.image'));
        $this->get('/')->assertOk()->assertDontSee('data-hiba-announcement-popup', false);
    }

    public function test_popup_rejects_script_urls_and_out_of_range_delay(): void
    {
        $this->actingAs($this->admin())->post('/admin/settings/popup', [
            'popup_enabled' => '1',
            'popup_text' => 'Notice',
            'popup_link' => 'javascript:alert(1)',
            'popup_image_url' => 'data:image/svg+xml,unsafe',
            'popup_delay' => '121',
            'popup_duration' => '601',
            'popup_button_bg' => 'red',
            'popup_button_text_color' => '#fff',
            'popup_button_size' => 'xl',
            'popup_frequency' => 'hourly',
        ])->assertSessionHasErrors(['popup_link', 'popup_image_url', 'popup_delay', 'popup_duration', 'popup_button_bg', 'popup_button_text_color', 'popup_button_size', 'popup_frequency']);
    }

    public function test_guest_cannot_access_popup_settings(): void
    {
        $this->get('/admin/settings/popup')->assertRedirect('/login');
    }
}
