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

    public function test_mobile_admin_navigation_exposes_admin_sections(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin')->assertOk()->getContent();

        $this->assertStringContainsString('data-admin-nav-open', $html);
        $this->assertStringContainsString('id="admin-mobile-nav"', $html);
        $this->assertStringContainsString(route('admin.users'), $html);
        $this->assertStringContainsString(route('admin.settings.system'), $html);
        $this->assertStringContainsString(route('admin.audit-logs'), $html);
        $this->assertStringContainsString(route('admin.review.queue'), $html);
        $this->assertStringContainsString('উপহার তালিকা', $html);
        $this->assertStringContainsString('মডারেশন ও নিরাপত্তা', $html);
    }

    public function test_admin_dashboard_and_settings_pages_render(): void
    {
        $admin = $this->admin();

        foreach (['/admin', '/admin/analytics', '/admin/moderation', '/admin/users', '/admin/locations',
                  '/admin/audit-logs', '/admin/settings/system', '/admin/branding', '/admin/pages-ads', '/admin/api-access',
                  '/admin/settings/login', '/admin/settings/mail', '/admin/settings/storage',
                  '/admin/settings/general',
                  '/admin/settings', '/admin/settings/general', '/admin/settings/features',
                  '/admin/settings/payment', '/admin/settings/api', '/admin/settings/otp',
                  '/admin/settings/home', '/admin/settings/menu', '/admin/roles',
                  '/admin/review', '/admin/cms/pages', '/admin/cms/pages/create',
                  '/admin/locations/manage', '/admin/locations/manage?level=district'] as $url) {
            $response = $this->actingAs($admin)->get($url);
            // v25 — /admin/settings/storage এখন নিজেই পূর্ণ পেজ (আর রিডাইরেক্ট নয়)
            if (in_array($url, ['/admin/settings/login'], true)) {
                // পুরোনো সেটিংস রুটগুলো এখন নতুন সেটিংস গ্রুপে রিডাইরেক্ট করে
                // (/admin/settings/mail আর রিডাইরেক্ট নয় — v19-এ এটাই আসল SMTP ট্যাব)
                $response->assertRedirect();
                continue;
            }
            $this->assertSame(200, $response->getStatusCode(), "{$url} => ".$response->getStatusCode());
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
