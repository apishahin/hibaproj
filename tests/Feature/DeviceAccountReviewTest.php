<?php

namespace Tests\Feature;

use App\Models\DeviceAccountLink;
use App\Models\DeviceDuplicateReview;
use App\Models\User;
use App\Services\DeviceAccountReviewService;
use App\Support\Settings;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class DeviceAccountReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Settings::resetFake();
        parent::tearDown();
    }

    public function test_same_browser_token_creates_manual_review_for_second_account_without_ip_matching(): void
    {
        Settings::fake(['device_review.enabled' => '1', 'device_review.scope' => 'all_logins']);
        $first = User::factory()->create();
        $second = User::factory()->create();
        $request = Request::create('/');
        $request->attributes->set('device_review.token', str_repeat('a', 64));
        $service = app(DeviceAccountReviewService::class);

        $service->record($first, $request);
        $service->record($second, $request);

        $hash = hash('sha256', str_repeat('a', 64));
        $this->assertSame(2, DeviceAccountLink::where('device_hash', $hash)->count());
        $this->assertDatabaseHas('device_duplicate_reviews', [
            'device_hash' => $hash,
            'existing_user_id' => $first->id,
            'duplicate_user_id' => $second->id,
            'status' => 'pending',
            'source' => 'web_cookie',
        ]);
        $this->assertSame(2, User::whereIn('id', [$first->id, $second->id])->where('status', 'active')->count());
    }

    public function test_repeated_use_by_the_same_account_does_not_create_duplicate_review(): void
    {
        Settings::fake(['device_review.enabled' => '1', 'device_review.scope' => 'all_logins']);
        $user = User::factory()->create();
        $request = Request::create('/');
        $request->attributes->set('device_review.token', str_repeat('b', 64));
        $service = app(DeviceAccountReviewService::class);

        $service->record($user, $request);
        $service->record($user, $request);

        $this->assertSame(1, DeviceAccountLink::count());
        $this->assertSame(0, DeviceDuplicateReview::count());
    }

    public function test_device_review_can_be_disabled_by_admin_setting(): void
    {
        Settings::fake(['device_review.enabled' => '0', 'device_review.scope' => 'all_logins']);
        $user = User::factory()->create();
        $request = Request::create('/');
        $request->attributes->set('device_review.token', str_repeat('c', 64));
        app(DeviceAccountReviewService::class)->record($user, $request);

        $this->assertSame(0, DeviceAccountLink::count());
        $this->assertSame(0, DeviceDuplicateReview::count());
    }

    public function test_admin_can_dismiss_or_suspend_only_the_new_account(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->givePermissionTo('users.manage');
        $existing = User::factory()->create();
        $duplicate = User::factory()->create();
        $review = DeviceDuplicateReview::create([
            'device_hash' => hash('sha256', str_repeat('d', 64)),
            'existing_user_id' => $existing->id,
            'duplicate_user_id' => $duplicate->id,
            'source' => 'web_cookie',
            'status' => 'pending',
            'detected_at' => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.device-reviews.index'))
            ->assertOk()
            ->assertSee($existing->name)
            ->assertSee($duplicate->name);

        $this->post(route('admin.device-reviews.resolve', $review), [
            'decision' => 'suspend_new_account',
            'note' => 'Admin confirmed duplicate.',
        ])->assertRedirect();

        $this->assertSame('active', $existing->fresh()->status);
        $this->assertSame('suspended', $duplicate->fresh()->status);
        $this->assertSame('confirmed_duplicate', $review->fresh()->status);
    }
}
