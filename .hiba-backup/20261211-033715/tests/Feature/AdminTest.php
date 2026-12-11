<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        $admin = User::where('email', 'admin@hiba.test')->firstOrFail();
        return $admin;
    }

    public function test_member_cannot_access_admin_area(): void
    {
        $member = User::factory()->create();
        $member->assignRole('member');

        $this->actingAs($member)->get('/admin')->assertForbidden();
    }

    public function test_moderator_can_approve_listing(): void
    {
        $moderator = User::where('email', 'moderator@hiba.test')->firstOrFail();
        $listing = Listing::factory()->pending()->create();

        $this->actingAs($moderator)
            ->post(route('admin.moderation.approve', $listing))
            ->assertRedirect();

        $this->assertSame('approved', $listing->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'listing.approved', 'target_id' => $listing->id]);
    }

    public function test_admin_dashboard_and_settings_pages_render(): void
    {
        $admin = $this->admin();

        foreach (['/admin', '/admin/analytics', '/admin/moderation', '/admin/users', '/admin/locations',
                  '/admin/audit-logs', '/admin/settings/system', '/admin/branding'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    /**
     * রিগ্রেশন: পুরোনো কোডে আবেদন অনুমোদন করলে আবেদনকারীর জিও-তথ্য বদলে যেত।
     * এখন কেবল ভূমিকা প্রদান হয় — জিও অপরিবর্তিত থাকতে হবে।
     */
    public function test_approving_volunteer_application_does_not_mutate_geography(): void
    {
        $admin = $this->admin();
        $applicant = User::factory()->create(['division_id' => 1, 'district_id' => 2]);
        $application = VolunteerApplication::factory()->create([
            'user_id' => $applicant->id,
            'role_type' => 'mediator',
            'division_id' => 3,
            'district_id' => 4,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.applications.approve', $application))
            ->assertRedirect();

        $fresh = $applicant->fresh();
        $this->assertSame('approved', $application->fresh()->status);
        $this->assertTrue($fresh->hasRole('mediator'));
        $this->assertSame(1, $fresh->division_id);
        $this->assertSame(2, $fresh->district_id);
    }

    public function test_audit_log_chains_hashes(): void
    {
        $admin = $this->admin();
        $listingA = Listing::factory()->pending()->create();
        $listingB = Listing::factory()->pending()->create();

        $this->actingAs($admin)->post(route('admin.moderation.approve', $listingA));
        $this->actingAs($admin)->post(route('admin.moderation.approve', $listingB));

        $logs = \App\Models\AuditLog::orderBy('id')->get();
        $this->assertNotNull($logs[1]->prev_hash);
        $this->assertSame($logs[0]->hash, $logs[1]->prev_hash);
    }
}
