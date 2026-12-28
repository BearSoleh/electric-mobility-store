<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class CatalogBrowsingTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_comparison_shows_visible_models_and_only_offers_in_stock_items(): void
    {
        $available = Product::factory()->create(['name' => 'City test model']);
        $soldOut = Product::factory()->create(['stock_quantity' => 0]);
        $archived = Product::factory()->create(['name' => 'Archived test model']);
        $archived->delete();
        $this->get('/')->assertOk()->assertSee('Compare Specifications')
            ->assertSee($available->name)->assertSee($soldOut->name)->assertDontSee($archived->name)
            ->assertSee('—')->assertSee('Out of stock')
            ->assertSee(route('products.show', $available->slug))
            ->assertSee('action="'.route('cart.items.store', $available).'"', false)
            ->assertDontSee('action="'.route('cart.items.store', $soldOut).'"', false);
    }

    public function test_listing_category_detail_and_home_exclude_hidden_records(): void
    {
        $visible = Product::factory()->create(['name' => 'Visible demo', 'is_featured' => true, 'stock_quantity' => 0]);
        $hidden = Product::factory()->create(['name' => 'Hidden demo', 'is_active' => false, 'is_featured' => true]);
        $hiddenCategory = Category::factory()->create(['is_active' => false]);
        $hiddenParent = Product::factory()->create(['category_id' => $hiddenCategory->id, 'name' => 'Hidden parent demo', 'is_featured' => true]);
        $archived = Product::factory()->create();
        $archived->delete();
        $this->get('/shop')->assertOk()->assertSee('Visible demo')->assertSee('Out of stock')->assertDontSee('Hidden demo')->assertDontSee('Hidden parent demo');
        $this->get('/shop/category/'.$visible->category->slug)->assertOk()->assertSee('Visible demo');
        $this->get('/products/'.$visible->slug)->assertOk()->assertSee('RM 1,200.00')->assertDontSee('>DEMO</span>', false)->assertDontSee('Add to cart');
        foreach ([$hidden, $hiddenParent, $archived] as $product) {
            $this->get('/products/'.$product->slug)->assertNotFound();
        }
        $this->get('/shop/category/'.$hiddenCategory->slug)->assertNotFound();
        $this->get('/products/unknown-product')->assertNotFound();
        $this->get('/')->assertOk()->assertSee('Visible demo')->assertDontSee('Hidden demo');
    }

    public function test_search_filters_and_price_sort_work_together_with_literal_wildcards(): void
    {
        $category = Category::factory()->create();
        $cheap = Product::factory()->create(['category_id' => $category->id, 'name' => 'Urban 100% scooter', 'price' => '900.00', 'brand' => 'Test maker', 'sku' => 'DEMO-CHEAP']);
        $dear = Product::factory()->create(['category_id' => $category->id, 'name' => 'Urban bike', 'price' => '1800.00']);
        Product::factory()->create(['name' => 'Urban other category', 'price' => '100.00']);
        $this->get('/shop?category='.$category->slug.'&q=Urban&sort=price_asc')->assertOk()->assertSeeInOrder(['Urban 100% scooter', 'Urban bike'])->assertDontSee('Urban other category');
        $this->get('/shop/category/'.$category->slug.'?sort=price_desc')->assertOk()->assertSeeInOrder(['Urban bike', 'Urban 100% scooter']);
        $this->get('/shop?q=100%25')->assertOk()->assertSee('Urban 100% scooter')->assertDontSee('Urban bike');
        $this->get('/shop?q=DEMO-CHEAP')->assertOk()->assertSee('Urban 100% scooter')->assertDontSee('Urban bike');
        $this->get('/shop?q=Test%20maker')->assertOk()->assertSee('Urban 100% scooter');
        $this->get('/shop?q=not-found-anywhere')->assertOk()->assertSee('No products found.')->assertSee('Clear filters');
    }

    public function test_pagination_and_newest_ties_are_deterministic_and_keep_filters(): void
    {
        $category = Category::factory()->create();
        for ($i = 1; $i <= 13; $i++) {
            Product::factory()->create(['category_id' => $category->id, 'name' => 'Paged '.str_pad((string) $i, 2, '0', STR_PAD_LEFT), 'price' => '1000.00']);
        }
        $response = $this->get('/shop?category='.$category->slug.'&q=Paged&sort=price_asc');
        $response->assertOk()->assertSee('Paged 01')->assertDontSee('Paged 13')->assertSee('page=2', false)->assertSee('q=Paged', false);
        $this->get('/shop?category='.$category->slug.'&q=Paged&sort=price_asc&page=2')->assertOk()->assertSee('Paged 13')->assertDontSee('Paged 01');
        $this->get('/shop?sort=newest')->assertOk()->assertSeeInOrder(['Paged 13', 'Paged 12']);
    }

    public function test_invalid_queries_redirect_once_to_safe_canonical_listing(): void
    {
        foreach (['/shop?q[]=bad', '/shop?sort=price%20desc%3Bdrop', '/shop?page=0', '/shop?category[]=bad'] as $url) {
            $this->get($url)->assertRedirect('/shop')->assertSessionHasErrors();
            $this->get('/shop')->assertOk();
        }
        $category = Category::factory()->create();
        $this->get('/shop/category/'.$category->slug.'?sort=bad')->assertRedirect('/shop/category/'.$category->slug);
    }

    public function test_detail_escapes_text_and_shows_consistent_demo_notice_and_missing_image_fallback(): void
    {
        $product = Product::factory()->create(['name' => '<script>bad()</script>', 'description' => '<img src=x onerror=bad()>', 'main_image_path' => null]);
        $this->get('/products/'.$product->slug)->assertOk()->assertSee('&lt;script&gt;bad()&lt;/script&gt;', false)->assertSee('&lt;img src=x onerror=bad()&gt;', false)->assertSee('Stock quantities are simulated')->assertSee('product-unavailable.svg')->assertDontSee('<script>bad()</script>', false);
    }
}
