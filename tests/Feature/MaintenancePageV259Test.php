<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * v25.9 — আপডেটের সময় সাইট বন্ধ থাকলে ব্যবহারকারী যেন ভাঙা পাতার বদলে
 * সুন্দর বাংলা “একটু পরেই ফিরছি” পাতা দেখেন (php artisan down --render=errors.503)।
 */
class MaintenancePageV259Test extends TestCase
{
    public function test_maintenance_page_exists_and_is_bilingual(): void
    {
        $this->assertTrue(view()->exists('errors.503'));

        $bn = view('errors.503')->render();
        $this->assertStringContainsString('একটু পরেই ফিরছি', $bn);
        $this->assertStringContainsString('noindex', $bn);

        $en = view('errors.503', ['__forceEn' => true])->render();
        $this->assertStringContainsString('Back in a moment', $en);
    }

    public function test_route_cache_can_be_built_for_production(): void
    {
        // v25.9 — ডুপ্লিকেট রুট-নাম থাকলে route:cache ভাঙত (লাইভে optimize ফেল)
        $this->artisan('route:cache')->assertSuccessful();
        $this->artisan('route:clear')->assertSuccessful();
    }
}
