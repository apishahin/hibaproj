<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserDeletionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::where('email', 'admin@hiba.test')->firstOrFail();
    }

    public function test_users_manage_admin_can_anonymize_account_and_withdraw_current_gifts(): void
    {
        $admin = $this->admin();
        $member = User::factory()->create([
            'name' => 'পরীক্ষার সদস্য',
            'email' => 'member-to-remove@example.test',
            'phone' => '01712345678',
            'avatar_path' => 'avatars/member.jpg',
            'onboarding_data' => ['private_note' => 'ব্যক্তিগত তথ্য'],
        ]);
        $member->syncRoles(['member']);
        $token = $member->createToken('অপ্রয়োজনীয় টোকেন');
        Storage::disk('public')->put('avatars/member.jpg', 'avatar');

        $activeGift = Listing::factory()->create(['donor_id' => $member->id, 'status' => 'approved']);
        $completedGift = Listing::factory()->create(['donor_id' => $member->id, 'status' => 'handed_over']);

        $this->actingAs($admin)->from(route('admin.users'))->delete(route('admin.users.destroy', $member), [
            'confirm' => 1,
        ])->assertRedirect(route('admin.users'));

        $deleted = $member->fresh();
        $this->assertSame('মুছে ফেলা অ্যাকাউন্ট', $deleted->name);
        $this->assertNull($deleted->email);
        $this->assertNull($deleted->phone);
        $this->assertNull($deleted->avatar_path);
        $this->assertNull($deleted->onboarding_data);
        $this->assertSame('suspended', $deleted->status);
        $this->assertNotNull($deleted->account_deleted_at);
        $this->assertCount(0, $deleted->getRoleNames());
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $token->accessToken->id]);
        $this->assertDatabaseHas('listings', ['id' => $activeGift->id, 'status' => 'withdrawn']);
        $this->assertDatabaseHas('listings', ['id' => $completedGift->id, 'status' => 'handed_over']);
        $this->assertFalse(Storage::disk('public')->exists('avatars/member.jpg'));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'user.deleted',
            'target_id' => $member->id,
        ]);
    }

    public function test_user_deletion_is_offered_to_user_managers_but_not_for_themselves(): void
    {
        $admin = $this->admin();
        $member = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.users', ['q' => $member->email]))
            ->assertOk()
            ->assertSee('action="'.route('admin.users.destroy', $member).'"', false);

        $this->actingAs($admin)->get(route('admin.users', ['q' => $admin->email]))
            ->assertOk()
            ->assertDontSee('action="'.route('admin.users.destroy', $admin).'"', false);
    }

    public function test_admin_cannot_delete_self_or_account_with_active_handover(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin), ['confirm' => 1])->assertForbidden();

        $member = User::factory()->create();
        $recipient = User::factory()->create();
        \App\Models\Handover::factory()->create([
            'donor_id' => $member->id,
            'recipient_id' => $recipient->id,
            'status' => 'at_hub',
        ]);

        $this->actingAs($admin)->from(route('admin.users'))->delete(route('admin.users.destroy', $member), [
            'confirm' => 1,
        ])->assertRedirect(route('admin.users'))->assertSessionHasErrors('user');

        $this->assertNull($member->fresh()->account_deleted_at);
        $this->assertSame('active', $member->fresh()->status);
        $this->assertFalse(AuditLog::where('action', 'user.deleted')->where('target_id', $member->id)->exists());
    }
}
