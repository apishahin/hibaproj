<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LoginRedirect;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * v25.6 — লগইনের পরে সদস্য প্রথমে কোন পাতায় যাবে, সেটা অ্যাডমিন ঠিক করেন।
 * ডিফল্ট আচরণ আগের মতোই (ড্যাশবোর্ড), তাই পুরোনো সাইটে কিছু বদলায় না।
 */
class LoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        Settings::resetFake();
    }

    private function member(array $attrs = []): User
    {
        $u = User::factory()->create($attrs + ['onboarding_completed' => true]);
        $u->syncRoles(['member']);

        return $u;
    }

    public function test_default_is_dashboard(): void
    {
        $this->assertSame(url('/dashboard'), LoginRedirect::destination($this->member()));
    }

    public function test_plain_login_lands_on_dashboard(): void
    {
        $member = $this->member(['password' => bcrypt('password')]);

        $this->post('/login', ['identifier' => $member->email, 'password' => 'password'])
            ->assertRedirect(url('/dashboard'));
    }

    public function test_admin_choice_changes_the_landing_page(): void
    {
        Settings::fake(['auth.after_login' => 'explore']);

        $this->assertSame(url('/explore'), LoginRedirect::destination($this->member()));

        $member = $this->member(['password' => bcrypt('password')]);
        $this->post('/login', ['identifier' => $member->email, 'password' => 'password'])
            ->assertRedirect(url('/explore'));
    }

    public function test_custom_link_wins_over_the_choice(): void
    {
        Settings::fake(['auth.after_login' => 'explore', 'auth.after_login_custom' => '/campaigns']);

        $this->assertSame(url('/campaigns'), LoginRedirect::destination($this->member()));
    }

    public function test_external_links_are_refused(): void
    {
        Settings::fake(['auth.after_login_custom' => 'https://evil.example/phish']);

        $dest = LoginRedirect::destination($this->member());
        $this->assertStringNotContainsString('evil.example', $dest);
        $this->assertSame(url('/phish'), $dest, 'বাইরের হোস্ট বাদ, শুধু ভেতরের path');
    }

    public function test_admin_path_is_blocked_for_members(): void
    {
        Settings::fake(['auth.after_login_custom' => '/admin/users']);

        $this->assertSame(url('/dashboard'), LoginRedirect::destination($this->member()));
    }

    public function test_admin_can_still_send_admins_to_admin_panel(): void
    {
        Settings::fake(['auth.after_login_custom' => '/admin/users']);

        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);

        $this->assertSame(url('/admin/users'), LoginRedirect::destination($admin));
    }

    public function test_unknown_value_falls_back_to_dashboard(): void
    {
        Settings::fake(['auth.after_login' => 'কিছু_না']);

        $this->assertSame(url('/dashboard'), LoginRedirect::destination($this->member()));
    }

    public function test_admin_selected_destination_wins_over_intended_url(): void
    {
        Settings::fake(['auth.after_login' => 'explore']);

        $this->assertSame(url('/explore'), LoginRedirect::afterLogin($this->member(), url('/saved')));
    }

    public function test_onboarding_comes_first(): void
    {
        Settings::fake(['auth.after_login' => 'explore']);
        $fresh = $this->member(['onboarding_completed' => false]);

        $this->assertSame(route('onboarding.show'), LoginRedirect::afterLogin($fresh));
    }

    public function test_onboarding_finish_lands_on_the_chosen_page(): void
    {
        Settings::fake(['auth.after_login' => 'explore']);

        $div = \App\Models\Division::first() ?? \App\Models\Division::create([
            'name_bn' => 'ঢাকা', 'name_en' => 'Dhaka', 'slug' => 'dhaka',
        ]);
        $dist = \App\Models\District::first() ?? \App\Models\District::create([
            'division_id' => $div->id, 'name_bn' => 'ঢাকা', 'name_en' => 'Dhaka', 'slug' => 'dhaka-dist',
        ]);

        $fresh = $this->member(['onboarding_completed' => false]);
        $this->actingAs($fresh)->post('/welcome', [
            'name' => 'নতুন সদস্য',
            'division_id' => $div->id,
            'district_id' => $dist->id,
            'preferred_intent' => 'both',
            'accept_charter' => 1,
        ])->assertRedirect(url('/explore'));

        $this->assertTrue((bool) $fresh->fresh()->onboarding_completed);
    }

    public function test_admin_sees_the_choice_in_auth_settings(): void
    {
        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);

        $html = $this->actingAs($admin)->get('/admin/settings/auth')->assertOk()->getContent();

        $this->assertStringContainsString('auth_after_login', $html);
        $this->assertStringContainsString('লগইনের পরে প্রথমে কোন পাতা', $html);
        $this->assertStringContainsString('সেভ করা উপহার', $html);
        $this->assertStringContainsString('auth_after_login_custom', $html);
    }
}
