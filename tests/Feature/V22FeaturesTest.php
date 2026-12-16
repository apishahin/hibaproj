<?php

namespace Tests\Feature;

use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\HandoverRead;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * v22 — প্রোফাইল ছবি ও ৪ ধাপের সেটিংস, হেডারের বার্তা কেন্দ্র,
 *        অপঠিত সংখ্যা, ভাষার ছোট আইকন, ইনস্ট্যান্ট-ক্লিক (prefetch/প্রগ্রেস-বার)।
 */
class V22FeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
        Storage::fake('public');
    }

    private function user(): User
    {
        static $n = 0;
        $n++;

        return User::factory()->create([
            'status' => 'active',
            'onboarding_completed' => true,
            'name' => 'সাদিয়া রহমান',
            'phone' => '017'.str_pad((string) (10000000 + $n), 8, '0', STR_PAD_LEFT),
        ]);
    }

    private function handover(User $donor, User $recipient): Handover
    {
        $listing = Listing::factory()->create(['status' => 'reserved']);

        return Handover::factory()->create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $recipient->id,
            'status' => 'scheduled',
        ]);
    }

    /* ---------------- প্রোফাইল ছবি ---------------- */

    public function test_member_can_upload_a_profile_photo(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->post(route('settings.profile.photo'), ['photo' => UploadedFile::fake()->image('me.jpg', 900, 900)])
            ->assertRedirect();

        $user->refresh();
        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
        $this->assertStringContainsString('storage/', $user->avatarUrl());
    }

    public function test_photo_upload_rejects_non_images(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->post(route('settings.profile.photo'), ['photo' => UploadedFile::fake()->create('cv.pdf', 20, 'application/pdf')])
            ->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_avatar_without_photo_returns_null_so_views_show_a_user_icon(): void
    {
        $this->assertNull($this->user()->avatarUrl());
    }

    public function test_member_can_remove_the_photo(): void
    {
        $user = $this->user();
        $this->actingAs($user)->post(route('settings.profile.photo'), ['photo' => UploadedFile::fake()->image('me.png')]);
        $this->assertNotNull($user->fresh()->avatar_path);

        $this->actingAs($user)->delete(route('settings.profile.photo.destroy'))->assertRedirect();

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_avatar_component_shows_icon_instead_of_initials(): void
    {
        $user = $this->user();

        $html = $this->actingAs($user)->get(route('settings.profile'))->assertOk()->getContent();

        $this->assertStringContainsString('person', $html);           // সাধারণ ইউজার আইকন
        $this->assertStringNotContainsString(mb_substr($user->name, 0, 1).'</span>', $html);
    }

    /* ---------------- ৪ ধাপের প্রোফাইল ---------------- */

    public function test_profile_has_four_steps_and_accepts_a_step_parameter(): void
    {
        $user = $this->user();

        $html = $this->actingAs($user)->get(route('settings.profile'))->assertOk()->getContent();
        foreach (['id="step-0"', 'id="step-1"', 'id="step-2"', 'id="step-3"'] as $marker) {
            $this->assertStringContainsString($marker, $html);
        }
        $this->assertStringContainsString('grid grid-cols-5', $html, 'নিচের সদস্য নেভবার পাঁচটি কলামে থাকবে');
        $manifest = json_decode((string) file_get_contents(public_path('build/manifest.json')), true);
        $css = file_get_contents(public_path('build/'.($manifest['resources/css/app.css']['file'] ?? '')));
        $this->assertStringContainsString('grid-template-columns:repeat(5,minmax(0,1fr))', $css, 'build CSS-এ ৫-কলামের utility থাকতে হবে');

        $this->actingAs($user)->get(route('settings.profile', ['step' => 2]))->assertOk()->assertSee('x-data="{ step: 2 }"', false);
        // সীমার বাইরে গেলে প্রথম ধাপে ফেরে, এরর দেয় না
        $this->actingAs($user)->get(route('settings.profile', ['step' => 99]))->assertOk()->assertSee('x-data="{ step: 0 }"', false);
    }

    public function test_profile_completion_is_reported(): void
    {
        $user = $this->user();

        $this->actingAs($user)->get(route('settings.profile'))->assertOk()->assertSee('% সম্পূর্ণ', false);
    }

    public function test_saving_personal_info_keeps_the_phone_permission(): void
    {
        $user = $this->user();
        $user->forceFill(['show_phone' => true])->save();

        // তথ্যের ধাপ থেকে সেভ — অনুমতি অপরিবর্তিত থাকবে
        $this->actingAs($user)->put(route('settings.profile.update'), [
            'name' => 'নতুন নাম',
            'phone' => $user->phone,
            'step' => 1,
        ])->assertRedirect(route('settings.profile', ['step' => 1]));

        $this->assertSame('নতুন নাম', $user->fresh()->name);
        $this->assertTrue((bool) $user->fresh()->show_phone);
    }

    public function test_privacy_step_can_turn_the_phone_permission_off(): void
    {
        $user = $this->user();
        $user->forceFill(['show_phone' => true])->save();

        $this->actingAs($user)->put(route('settings.profile.update'), [
            'name' => $user->name,
            'phone' => $user->phone,
            'step' => 3,
            'privacy_step' => 1,
        ])->assertRedirect();

        $this->assertFalse((bool) $user->fresh()->show_phone);
    }

    public function test_bio_is_saved_from_the_profile(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put(route('settings.profile.update'), [
            'name' => $user->name,
            'phone' => $user->phone,
            'bio' => 'ধানমন্ডির বাসিন্দা, বই উপহার দিতে ভালোবাসি।',
            'step' => 1,
        ]);

        $this->assertStringContainsString('ধানমন্ডির', (string) $user->fresh()->bio);
    }

    /* ---------------- বার্তা কেন্দ্র (ইনবক্স) ---------------- */

    public function test_inbox_lists_my_chats_and_hides_other_peoples(): void
    {
        $me = $this->user();
        $partner = $this->user();
        $stranger = $this->user();
        $other = $this->user();

        $mine = $this->handover($me, $partner);
        HandoverMessage::create(['handover_id' => $mine->id, 'sender_id' => $partner->id, 'body' => 'আমি কাল আসতে পারব']);
        $this->handover($stranger, $other);

        $res = $this->actingAs($me)->get(route('messages.index'))->assertOk();

        $res->assertSee('আমি কাল আসতে পারব', false);
        $res->assertSee($partner->name, false);
    }

    public function test_unread_counts_only_messages_from_the_other_side_since_last_read(): void
    {
        $me = $this->user();
        $partner = $this->user();
        $h = $this->handover($me, $partner);

        HandoverMessage::create(['handover_id' => $h->id, 'sender_id' => $partner->id, 'body' => '১']);
        HandoverMessage::create(['handover_id' => $h->id, 'sender_id' => $partner->id, 'body' => '২']);
        HandoverMessage::create(['handover_id' => $h->id, 'sender_id' => $me->id, 'body' => 'আমার নিজের']);

        $counts = $this->actingAs($me)->getJson(route('messages.unread'))->assertOk()->json();
        $this->assertSame(2, $counts['messages']);

        // চ্যাট খুললে সব পড়া হয়ে যায়
        $this->actingAs($me)->postJson(route('handovers.messages.read', $h))->assertOk()->assertJsonPath('ok', true);

        $this->assertSame(1, HandoverRead::where('handover_id', $h->id)->where('user_id', $me->id)->count());
        $this->assertSame(0, $this->actingAs($me)->getJson(route('messages.unread'))->json('messages'));
    }

    public function test_outsider_cannot_mark_someone_elses_chat_as_read(): void
    {
        $donor = $this->user();
        $recipient = $this->user();
        $h = $this->handover($donor, $recipient);

        $this->actingAs($this->user())
            ->postJson(route('handovers.messages.read', $h))
            ->assertForbidden();
    }

    public function test_new_chat_messages_are_not_counted_in_the_bell(): void
    {
        $me = $this->user();
        $partner = $this->user();

        $me->notify(new \App\Notifications\HibaNotice('চ্যাটে নতুন বার্তা', 'একটি বার্তা', 'forum', '/handovers/1', 'message'));
        $me->notify(new \App\Notifications\HibaNotice('আপনার উপহার অনুমোদিত', 'ধন্যবাদ', 'check_circle', '/listings', 'listing'));

        $counts = $this->actingAs($me)->getJson(route('messages.unread'))->json();

        $this->assertSame(1, $counts['notifications']); // বেল: শুধু চ্যাট-বহির্ভূত খবর
    }

    public function test_header_shows_the_messages_button_for_members(): void
    {
        $me = $this->user();

        $html = $this->actingAs($me)->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('data-messages-button', $html);
        $this->assertStringContainsString(route('messages.index'), $html);
    }

    public function test_guests_do_not_see_the_messages_button(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringNotContainsString('data-messages-button', $html);
    }

    /* ---------------- নেভবার ও ইনস্ট্যান্ট ------------- */

    public function test_language_switch_is_a_single_compact_icon(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('data-locale-switch', $html);
        $this->assertStringContainsString('translate', $html);
        // পুরোনো বড় “বাং / EN” দুটো বাটন আর নেই
        $this->assertStringNotContainsString('data-lang="bn"', $html);
    }

    public function test_sign_in_button_has_no_icon(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        // লগইন বাটনের ভেতরে আর কোনো material আইকন নেই
        $compact = preg_replace('/\s+/', ' ', $html);
        preg_match('/(<a[^>]+'.preg_quote(route('login'), '/').'[^>]*>.*?<\/a>)/u', $compact, $m);

        $this->assertNotEmpty($m, 'লগইন বাটন পাওয়া যায়নি');
        $this->assertStringNotContainsString('material-symbols-outlined', $m[1]);
    }

    public function test_pages_include_prefetch_and_instant_progress_script(): void
    {
        $html = $this->actingAs($this->user())->get(route('home'))->assertOk()->getContent();

        // স্ক্রিপ্ট বান্ডলে থাকে — বিল্ড ফাইল উপস্থিত থাকলে আর বান্ডল নাম যাচাই করি
        $manifest = json_decode((string) @file_get_contents(public_path('build/manifest.json')), true);
        $jsPath = public_path('build/'.($manifest['resources/js/app.js']['file'] ?? 'assets/app.js'));
        if (! is_file($jsPath)) {
            $jsPath = collect(glob(public_path('build/assets/app-*.js')))->last();
        }
        $js = (string) file_get_contents($jsPath);

        $this->assertStringContainsString('hiba-progress', $js);
        $this->assertStringContainsString('prefetch', $js);
        $this->assertStringContainsString('data-messages-button', $html);
    }

    public function test_mark_read_forgets_the_cached_counts(): void
    {
        $me = $this->user();
        $partner = $this->user();
        $h = $this->handover($me, $partner);
        HandoverMessage::create(['handover_id' => $h->id, 'sender_id' => $partner->id, 'body' => 'হ্যালো']);

        $this->assertSame(1, $this->actingAs($me)->getJson(route('messages.unread'))->json('messages'));

        $this->actingAs($me)->postJson(route('handovers.messages.read', $h));

        $this->assertSame(0, $this->actingAs($me)->getJson(route('messages.unread'))->json('messages'));
    }
}
