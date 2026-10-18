<?php

namespace Tests\Feature;

use App\Models\Category;
use DOMDocument;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['Electric Bicycle', 'Electric Bike', 'Electric Scooter', 'Electric Motorcycle'] as $name) {
            Category::factory()->create(['name' => $name]);
        }
    }

    public function test_home_offers_a_real_shop_preview_without_claiming_inventory(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Move forward.')->assertSee('Ride electric.')
            ->assertSee('Shop mobility')->assertSee('id="shop"', false)
            ->assertSee('Electric Bicycle')->assertSee('Electric Bike')->assertSee('Electric Scooter')->assertSee('Electric Motorcycle')
            ->assertSee('Concept images')->assertDontSee('Add to cart')->assertDontSee('EFORGE');
    }

    public function test_public_and_auth_screens_are_available_in_english(): void
    {
        foreach (['/' => 'Electric Mobility Store', '/about' => 'Academic prototype', '/login' => 'Welcome back.', '/register' => 'Your next chapter.', '/admin/login' => 'Administrator sign in'] as $url => $copy) {
            $this->get($url)->assertOk()->assertSee('lang="en"', false)->assertSee($copy);
        }
    }

    public function test_navigation_links_resolve_and_shop_links_target_the_existing_section(): void
    {
        $response = $this->get('/');
        $document = new DOMDocument;
        @$document->loadHTML($response->getContent());
        foreach ($document->getElementsByTagName('a') as $link) {
            $href = $link->getAttribute('href');
            $fragment = parse_url($href, PHP_URL_FRAGMENT);
            $path = parse_url($href, PHP_URL_PATH) ?: '/';
            if ($fragment !== null && ($path === '/' || $href[0] === '#')) {
                $this->assertNotNull($document->getElementById($fragment), 'Missing anchor: '.$fragment);
            } else {
                $this->get($path)->assertOk();
            }
        }
    }
}
