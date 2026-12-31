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
            ->assertSee('House of')->assertSee('Electric Wheelers.')
            ->assertSee('Shop mobility')->assertSee('id="shop"', false)
            ->assertSee('Electric Bicycle')->assertSee('Electric Bike')->assertSee('Electric Scooter')->assertSee('Electric Motorcycle')
            ->assertSee('Concept images')->assertDontSee('Add to cart')->assertSee('A student-built demo store');
    }

    public function test_contact_provides_two_labelled_pins_without_a_route_between_stores(): void
    {
        $this->get('/contact')->assertOk()->assertViewIs('contact')
            ->assertSee('EFORGE Petaling Jaya')->assertSee('EFORGE Kota Kemuning')
            ->assertSee('3.1161436')->assertSee('101.6044633')
            ->assertSee('2.9471388')->assertSee('101.5450499')
            ->assertDontSee('saddr=')->assertDontSee('daddr=')->assertDontSee('output=embed')
            ->assertSee('Plaza Mayang')->assertSee('Plaza Se Ruang')
            ->assertSee('https://www.google.com/maps/dir/?api=1&destination=EFORGE+Petaling+Jaya')
            ->assertSee('https://www.google.com/maps/dir/?api=1&destination=EFORGE+Kota+Kemuning');
    }

    public function test_footer_has_hours_contacts_and_an_enquiry_for_either_branch(): void
    {
        $this->get('/')->assertOk()->assertSee(url('/contact'))
            ->assertSee('10:30 am')->assertSee('7:30 pm')->assertSee('6:00 pm')
            ->assertSee('https://wa.me/60162088738')->assertSee('https://wa.me/60162088430')
            ->assertSee('mailto:eforgemy@gmail.com')->assertSee('mailto:eforgekk@gmail.com')
            ->assertSee('data-enquiry')->assertSee('Administrator sign in');
    }

    public function test_about_includes_the_history_service_and_demo_notice(): void
    {
        $this->get('/about')->assertOk()->assertSee('2019')->assertSee('test ride')
            ->assertSee('brake tuning')->assertSee('Academic prototype');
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
            if (! in_array(parse_url($href, PHP_URL_SCHEME), [null, 'http', 'https'], true)
                || ! in_array(parse_url($href, PHP_URL_HOST), [null, parse_url(url('/'), PHP_URL_HOST)], true)) {
                continue;
            }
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
