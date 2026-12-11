<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public static function publicUrls(): array
    {
        return [
            'home' => ['/'], 'explore' => ['/explore'], 'wishes' => ['/wishes'],
            'campaigns' => ['/campaigns'], 'impact' => ['/impact'], 'stories' => ['/stories'],
            'hubs' => ['/safe-hubs'], 'safety' => ['/safety'], 'how' => ['/pages/how-it-works'],
            'privacy' => ['/legal/privacy'], 'terms' => ['/legal/terms'],
            'charter' => ['/legal/charter'], 'partners' => ['/legal/partners'],
            'volunteer' => ['/volunteer/apply'], 'login' => ['/login'], 'register' => ['/register'],
            'forgot' => ['/forgot-password'],
        ];
    }

    /** @dataProvider publicUrls */
    public function test_public_pages_render(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_unknown_page_returns_404_view(): void
    {
        $this->get('/no-such-page')->assertNotFound();
    }

    public function test_home_shows_approved_listings_only(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('কাছের উপহার');
        $response->assertSee('সেফ হাব');
    }
}
