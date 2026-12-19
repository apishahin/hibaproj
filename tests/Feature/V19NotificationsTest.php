<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use App\Notifications\HibaNotice;
use App\Services\Notify\Notifier;
use App\Services\Sms\SmsSender;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * v19 — নোটিফিকেশন: ইন-অ্যাপ সবসময়, ইমেইল/SMS অ্যাডমিনের অনুমতি সাপেক্ষে।
 */
class V19NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // আগের টেস্টের Settings::fake() যেন এই টেস্টে না আসে
        Settings::resetFake();
        $this->seed();
    }

    /** সেটিংস সরাসরি ডাটাবেসে (ক্যাশে ছাড়া) — provider বুট টেস্টের জন্য */
    private function setSettingsRow(string $key, string $value): void
    {
        \App\Models\PlatformSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'mail']);
    }

    public function test_in_app_notification_is_always_stored(): void
    {
        $user = User::factory()->create(['email' => 'x@example.com', 'phone' => '01700000000']);

        Notifier::send($user, new HibaNotice('শিরোনাম', 'বিস্তারিত', 'info', null, Notifier::TYPE_LISTING), Notifier::TYPE_LISTING);

        $this->assertSame(1, $user->fresh()->notifications()->count());
    }

    public function test_email_channel_is_used_only_when_admin_enables_it(): void
    {
        $user = User::factory()->create(['email' => 'mail@example.com']);
        Settings::fake(['notify.email' => '0']);

        Notification::fake();
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_LISTING);
        Notification::assertSentTo($user, HibaNotice::class, function ($n) {
            return $n->via(new User) === ['database'];
        });

        Settings::fake(['notify.email' => '1']);
        Notification::fake();
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_LISTING);
        Notification::assertSentTo($user, HibaNotice::class, function ($n) {
            return in_array('mail', $n->via(new User), true);
        });
    }

    public function test_mail_is_skipped_for_members_without_email(): void
    {
        $user = User::factory()->create(['email' => null]);
        Settings::fake(['notify.email' => '1']);

        Notification::fake();
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_MESSAGE);

        Notification::assertSentTo($user, HibaNotice::class, function ($n) {
            return ! in_array('mail', $n->via(new User), true);
        });
    }

    public function test_type_filter_blocks_disabled_types(): void
    {
        $user = User::factory()->create();
        Settings::fake(['notify.types' => 'listing,request']);

        Notification::fake();

        // বন্ধ টাইপ — কিছুই যাবে না
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_MESSAGE);
        Notification::assertNothingSent();

        // চালু টাইপ — যাবে
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_REQUEST);
        Notification::assertSentTo($user, HibaNotice::class);
    }

    public function test_disabled_type_is_not_stored_either(): void
    {
        $user = User::factory()->create();
        Settings::fake(['notify.types' => 'listing']);

        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_MESSAGE);

        $this->assertSame(0, $user->fresh()->notifications()->count());
    }

    public function test_sms_goes_out_only_when_enabled_and_within_daily_quota(): void
    {
        $user = User::factory()->create(['phone' => '01711111111']);
        Settings::fake([
            'notify.sms' => '1',
            'notify.sms_types' => 'request',
            'notify.sms_max_per_day' => 2,
            // SmsSender::enabled() মানে demo_mode বন্ধ + api key দেওয়া
            'otp.demo_mode' => '0',
            'sms.api_key' => 'test-key',
            'sms.api_url' => 'https://example.test/sms',
            'sms.provider' => 'sslwireless',
        ]);

        \Illuminate\Support\Facades\Http::fake(['example.test/*' => \Illuminate\Support\Facades\Http::response('ok', 200)]);

        $sms = app(SmsSender::class);
        $this->assertTrue($sms->enabled(), 'SMS sender should be enabled with key + demo off');

        // ভুল টাইপ — SMS যাবে না
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_MESSAGE);
        $this->assertSame(0, Notifier::smsCountToday($user));

        // ঠিক টাইপ — দুইবার যাবে
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_REQUEST);
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_REQUEST);
        $this->assertSame(2, Notifier::smsCountToday($user));

        // কোটা শেষ — তৃতীয়টি আর যাবে না
        $this->assertFalse(Notifier::smsQuotaLeft($user));
        Notifier::send($user, new HibaNotice('টি', 'বি'), Notifier::TYPE_REQUEST);
        $this->assertSame(2, Notifier::smsCountToday($user));
    }

    public function test_gift_request_notifies_the_donor(): void
    {
        $donor = User::factory()->create();
        $asker = User::factory()->create();
        Listing::factory()->create(['donor_id' => $asker->id, 'status' => 'approved', 'approved_at' => now()]);
        $listing = Listing::factory()->create(['donor_id' => $donor->id, 'status' => 'approved', 'approved_at' => now()]);

        $this->actingAs($asker)->post(route('gifts.request', $listing), [
            'note' => 'আমার বাচ্চার জন্য这本书 দরকার।',
        ]);

        $this->assertSame(1, $donor->fresh()->notifications()->count());
        $this->assertSame('কেউ আপনার উপহার চেয়েছেন', $donor->fresh()->notifications()->first()->data['title']);
    }

    public function test_admin_mail_and_sms_settings_pages_render(): void
    {
        Settings::resetFake();
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        $this->actingAs($admin)->get('/admin/settings/notify')->assertOk()->assertSee('নোটিফিকেশন');
        $this->actingAs($admin)->get('/admin/settings/mail')->assertOk()->assertSee('SMTP Host');
        $this->actingAs($admin)->get(route('admin.maintenance'))->assertOk()->assertSee('টেস্ট মেইল');
    }

    public function test_smtp_settings_override_mail_config(): void
    {
        $this->setSettingsRow('mail.host', 'smtp.example.test');
        $this->setSettingsRow('mail.port', '2525');
        $this->setSettingsRow('mail.username', 'robot@example.test');
        $this->setSettingsRow('mail.from_address', 'robot@example.test');
        \Illuminate\Support\Facades\Cache::flush();

        // বুট ধাপটা আবার চালাই (আসল অ্যাপে প্রতিটি রিকোয়েস্টে এটাই হয়)
        (new \App\Providers\AppServiceProvider($this->app))->boot();

        $this->assertSame('smtp.example.test', config('mail.mailers.smtp.host'));
        $this->assertSame(2525, config('mail.mailers.smtp.port'));
        $this->assertSame('robot@example.test', config('mail.from.address'));
    }

    public function test_test_sms_endpoint_explains_when_not_configured(): void
    {
        $admin = User::factory()->create(['status' => 'active', 'phone' => '01722222222']);
        $admin->assignRole('super-admin');

        Settings::fake(['otp.demo_mode' => '1', 'sms.api_key' => '']);

        $this->actingAs($admin)->post(route('admin.maintenance.test-sms'), ['phone' => '01722222222'])
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_handover_message_notifies_only_the_other_side(): void
    {
        Settings::resetFake();
        $donor = User::factory()->create();
        $recipient = User::factory()->create();
        $handover = Handover::factory()->create([
            'donor_id' => $donor->id, 'recipient_id' => $recipient->id, 'status' => 'scheduled',
        ]);

        $this->actingAs($donor)->post(route('handovers.message', $handover), ['body' => 'কাল ৫টায় হাবে দেখা হবে।']);

        $this->assertSame(1, $recipient->fresh()->notifications()->count());
        $this->assertSame(0, $donor->fresh()->notifications()->count());
    }

    public function test_admin_can_save_smtp_from_the_panel_and_it_applies(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        $this->actingAs($admin)->put('/admin/settings/mail', [
            'mail_host' => 'smtp.hostinger.test',
            'mail_port' => 465,
            'mail_encryption' => 'ssl',
            'mail_username' => 'noreply@hiba.test',
            'mail_password' => 'app-password',
            'mail_from_address' => 'noreply@hiba.test',
            'mail_from_name' => 'হীবা',
        ])->assertRedirect();

        $this->assertSame('smtp.hostinger.test', setting('mail.host'));
        $this->assertSame('465', (string) setting('mail.port'));
        // গোপন পাসওয়ার্ড খালি পাঠালে আগেরটাই থাকে
        $this->assertSame('app-password', setting('mail.password'));

        $this->actingAs($admin)->put('/admin/settings/mail', [
            'mail_host' => 'smtp.hostinger.test',
            'mail_port' => 465,
            'mail_encryption' => 'ssl',
            'mail_username' => 'noreply@hiba.test',
            'mail_password' => '',
            'mail_from_address' => 'noreply@hiba.test',
            'mail_from_name' => 'হীবা',
        ])->assertRedirect();

        $this->assertSame('app-password', setting('mail.password'));
    }

    public function test_admin_can_turn_notification_channels_on(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super-admin');

        $this->actingAs($admin)->put('/admin/settings/notify', [
            'notify_email' => 1,
            'notify_types' => 'listing,request,handover',
            'notify_sms_types' => '',
            'notify_sms_max_per_day' => 3,
        ])->assertRedirect();

        $this->assertTrue(setting_bool('notify.email'));
        $this->assertSame('listing,request,handover', setting('notify.types'));
        $this->assertSame(3, (int) setting('notify.sms_max_per_day'));
    }
}
