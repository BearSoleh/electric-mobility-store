<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart\SessionCart;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class CartTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_guest_can_add_merge_update_remove_and_see_server_totals(): void
    {
        $p = Product::factory()->create(['price' => '1200.05', 'stock_quantity' => 5]);
        $this->post('/cart/items/'.$p->id, ['quantity' => 2, 'price' => '0.01'])->assertRedirect('/cart');
        $this->post('/cart/items/'.$p->id, ['quantity' => 1])->assertRedirect('/cart');
        $this->get('/cart')->assertOk()->assertSee('RM 3,600.15')->assertSee('Cart (3)');
        $this->patch('/cart/items/'.$p->id, ['quantity' => 1])->assertRedirect('/cart');
        $this->get('/cart')->assertSee('RM 1,200.05');
        $this->delete('/cart/items/'.$p->id)->assertRedirect('/cart');
        $this->delete('/cart/items/'.$p->id)->assertRedirect('/cart');
        $this->get('/cart')->assertOk()->assertSee('Your cart is empty.');
    }

    public function test_invalid_quantities_stock_and_line_limits_do_not_change_cart(): void
    {
        $p = Product::factory()->create(['stock_quantity' => 100]);
        foreach ([0, -1, 100, '1.5', '1e1', true, ['bad']] as $quantity) {
            $this->post('/cart/items/'.$p->id, ['quantity' => $quantity])->assertSessionHasErrors('quantity');
        }
        $this->assertSame(0, app(SessionCart::class)->snapshot()->unitCount);
        $this->post('/cart/items/'.$p->id, ['quantity' => 99])->assertSessionHasNoErrors();
        $this->post('/cart/items/'.$p->id, ['quantity' => 1])->assertSessionHasErrors('quantity');
        $this->assertSame(99, app(SessionCart::class)->snapshot()->unitCount);
        $this->delete('/cart/items/'.$p->id);
        $low = Product::factory()->create(['stock_quantity' => 1]);
        $this->post('/cart/items/'.$low->id, ['quantity' => 2])->assertSessionHasErrors('quantity');
        foreach (Product::factory()->count(20)->create() as $product) {
            $this->post('/cart/items/'.$product->id, ['quantity' => 1])->assertSessionHasNoErrors();
        }
        $this->post('/cart/items/'.$p->id, ['quantity' => 1])->assertSessionHasErrors('cart');
        $this->assertSame(20, app(SessionCart::class)->snapshot()->unitCount);
    }

    public function test_hidden_missing_and_out_of_stock_products_are_not_addable(): void
    {
        $hidden = Product::factory()->create(['is_active' => false]);
        $parent = Product::factory()->create(['category_id' => Category::factory()->create(['is_active' => false])]);
        $archived = Product::factory()->create();
        $archived->delete();
        foreach ([$hidden, $parent, $archived] as $p) {
            $this->post('/cart/items/'.$p->id, ['quantity' => 1])->assertNotFound();
        }
        $this->post('/cart/items/99999999', ['quantity' => 1])->assertNotFound();
        $p = Product::factory()->create(['stock_quantity' => 0]);
        $this->post('/cart/items/'.$p->id, ['quantity' => 1])->assertSessionHasErrors('quantity');
        $this->patch('/cart/items/'.$p->id, ['quantity' => 1])->assertNotFound();
    }

    public function test_product_form_and_cart_empty_admin_and_lock_failure_states_work(): void
    {
        $p = Product::factory()->create();
        $this->get('/products/'.$p->slug)->assertOk()->assertSee('Add to cart')->assertSee('name="quantity"', false);
        $p->update(['stock_quantity' => 0]);
        $this->get('/products/'.$p->slug)->assertDontSee('Add to cart');
        $this->get('/cart')->assertSee('Your cart is empty.');
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/cart')->assertOk();
        $this->app['router']->get('/phase4-test-lock-timeout', fn () => throw new LockTimeoutException);
        $this->get('/phase4-test-lock-timeout')->assertStatus(503)->assertHeader('Retry-After', '10');
    }
}
