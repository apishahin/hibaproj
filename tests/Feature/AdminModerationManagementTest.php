<?php

namespace Tests\Feature;

use App\Models\AbuseReport;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\Settings;
use App\Models\Wish;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModerationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->syncRoles(['super-admin']);
        return $admin;
    }

    public function test_admin_can_delete_listing_from_moderation_queue(): void
    {
        $admin = $this->admin();
        $listing = Listing::factory()->create(['status' => 'approved', 'approved_at' => now()]);

        $this->actingAs($admin)->get(route('admin.review.queue', ['tab' => 'approved']))
            ->assertOk()
            ->assertSee(route('admin.review.destroy', $listing), false)
            ->assertSee('মুছুন');

        $this->delete(route('admin.review.destroy', $listing), ['tab' => 'approved'])
            ->assertRedirect(route('admin.review.queue', ['tab' => 'approved']));

        $this->assertTrue(Listing::withTrashed()->findOrFail($listing->id)->trashed());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'listing.deleted',
            'target_type' => Listing::class,
            'target_id' => $listing->id,
        ]);
    }

    public function test_admin_delete_action_rejects_reserved_listings(): void
    {
        $admin = $this->admin();
        $listing = Listing::factory()->create(['status' => 'reserved']);

        $this->actingAs($admin)->from(route('admin.review.queue', ['tab' => 'all']))
            ->delete(route('admin.review.destroy', $listing), ['tab' => 'all'])
            ->assertRedirect(route('admin.review.queue', ['tab' => 'all']))
            ->assertSessionHasErrors('listing');

        $this->assertFalse(Listing::withTrashed()->findOrFail($listing->id)->trashed());
    }

    public function test_admin_can_configure_published_gift_request_gate_and_unlimited_limit(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/settings/listings')->assertOk()
            ->assertSee('requests_require_published_gift')->assertSee('requests_min_approved_gifts')->assertSee('requests_max_active_per_user');
        $this->actingAs($admin)->put('/admin/settings/listings', [
            'listings_auto_approve' => '0', 'listings_require_photo' => '0', 'listings_max_active_per_user' => 20,
            'listings_review_note_required' => '1', 'requests_require_published_gift' => '1',
            'requests_min_approved_gifts' => 4, 'requests_max_active_per_user' => 0,
            'intent_safe_hub' => '1', 'intent_public_landmark' => '1', 'intent_courier' => '1',
            'intent_self_drop' => '1', 'intent_pickup' => '1',
        ])->assertRedirect('/admin/settings/listings');
        $this->assertTrue(setting_bool('requests.require_published_gift'));
        $this->assertSame(4, (int) setting('requests.min_approved_gifts'));
        $this->assertSame(0, (int) setting('requests.max_active_per_user'));
    }

    public function test_category_manager_can_create_edit_toggle_and_safely_delete_categories(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name_bn' => 'পাঠ্যবই', 'name_en' => 'Textbooks', 'slug' => 'textbooks-test', 'icon' => 'menu_book', 'sort_order' => 17,
        ])->assertRedirect();
        $category = Category::where('slug', 'textbooks-test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.categories'))->assertOk()->assertSee('পাঠ্যবই')->assertSee('menu_book');
        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name_bn' => 'শিক্ষার বই', 'name_en' => 'Learning books', 'slug' => 'learning-books-test', 'icon' => 'school', 'sort_order' => 9,
        ])->assertRedirect();
        $this->assertSame('learning-books-test', $category->fresh()->slug);
        $this->actingAs($admin)->post(route('admin.categories.toggle', $category->fresh()))->assertRedirect();
        $this->assertFalse($category->fresh()->is_active);
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category->fresh()))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);

        $used = Category::factory()->create();
        $listing = Listing::factory()->create(['category_id' => $used->id]);
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $used))->assertRedirect()->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $used->id]);
    }

    public function test_report_handler_role_can_open_reports_without_listing_permission(): void
    {
        $role = Role::create(['name' => 'report-only', 'guard_name' => 'web']);
        $role->givePermissionTo('reports.handle');
        $handler = User::factory()->create();
        $handler->syncRoles([$role]);
        $this->actingAs($handler)->get(route('admin.moderation'))->assertOk()->assertSee('রিপোর্ট ও নিরাপত্তা')->assertDontSee(route('admin.review.queue'))->assertDontSee(route('admin.categories'));
    }

    public function test_report_inbox_can_filter_and_resolve_or_reopen_a_report(): void
    {
        $admin = $this->admin();
        $reporter = User::factory()->create();
        $listing = Listing::factory()->create();
        $report = AbuseReport::create([
            'reporter_id' => $reporter->id,
            'reportable_type' => Listing::class,
            'reportable_id' => $listing->id,
            'reason' => 'safety_risk',
            'description' => 'এখানে নিরাপত্তা ঝুঁকি আছে বলে মনে হচ্ছে।',
            'severity' => 'high',
            'status' => 'open',
            'is_anonymous' => false,
        ]);
        $this->actingAs($admin)->get(route('admin.moderation', ['tab' => 'open', 'q' => 'নিরাপত্তা']))
            ->assertOk()->assertSee('রিপোর্ট ও নিরাপত্তা')->assertSee($report->description)->assertSee('উপহার খুলুন');
        $this->actingAs($admin)->put(route('admin.moderation.reports.update', $report), [
            'status' => 'resolved', 'resolution_note' => 'বিষয়টি যাচাই করে নিষ্পত্তি করা হয়েছে।',
        ])->assertRedirect();
        $this->assertSame('resolved', $report->fresh()->status);
        $this->assertSame($admin->id, $report->fresh()->resolved_by);
        $this->actingAs($admin)->put(route('admin.moderation.reports.update', $report), ['status' => 'open'])
            ->assertRedirect();
        $this->assertNull($report->fresh()->resolved_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'report.open']);
    }
}
