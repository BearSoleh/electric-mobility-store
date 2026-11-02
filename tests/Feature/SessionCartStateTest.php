<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\Cart\SessionCart;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class SessionCartStateTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_live_price_unavailable_lines_and_stock_reduction_are_visible_without_clamping(): void
    {
        $p = Product::factory()->create(['stock_quantity' => 3, 'price' => '1200.05', 'name' => 'Private later demo']);
        $cart = app(SessionCart::class);
        $cart->add($p, 2);
        $this->assertSame(240010, $cart->snapshot()->subtotalMinor);
        $p->update(['price' => '1400.00', 'stock_quantity' => 1]);
        $s = $cart->snapshot();
        $this->assertSame(2, $s->unitCount);
        $this->assertFalse($s->canCheckout);
        $this->assertSame('1400.00', $s->lines[0]['unit_price']);
        $p->update(['is_active' => false]);
        $s = $cart->snapshot();
        $this->assertSame('Unavailable product', $s->lines[0]['name']);
        $this->assertNull($s->lines[0]['unit_price']);
        $this->get('/cart')->assertDontSee('Private later demo')->assertSee('Unavailable product');
        $cart->remove($p->id);
        $this->assertSame(0, $cart->snapshot()->unitCount);
    }

    public function test_version_prevents_stale_order_clear_and_sessions_remain_independent(): void
    {
        $p = Product::factory()->create(['stock_quantity' => 4]);
        $cart = app(SessionCart::class);
        $cart->add($p, 1);
        $before = $cart->snapshot();
        session()->put('checkout_quote_v1', ['old' => 'quote']);
        $cart->update($p->id, 2);
        $cart->update($p->id, 1);
        $cart->clearIfVersion($before->nonce, $before->version);
        $this->assertSame(1, $cart->snapshot()->unitCount);
        $this->assertNull(session('checkout_quote_v1'));
        $this->assertGreaterThan($before->version, $cart->snapshot()->version);
        $this->assertArrayNotHasKey('price', session('cart_v1'));
        $other = new SessionCart(new Store('isolated-cart', new ArraySessionHandler(120)));
        $this->assertSame(0, $other->snapshot()->unitCount);
        $current = $cart->snapshot();
        $cart->clearIfVersion($current->nonce, $current->version);
        $this->assertSame(0, $cart->snapshot()->unitCount);
    }

    public function test_malformed_session_recovers_to_empty_cart_and_fee_is_not_silently_coerced(): void
    {
        session()->put('cart_v1', ['nonce' => ['bad'], 'version' => -1, 'items' => ['bad' => ['bad']]]);
        $this->get('/cart')->assertOk()->assertSee('Your cart is empty.');
        $p = Product::factory()->create();
        app(SessionCart::class)->add($p, 1);
        config(['commerce.demo_shipping_fee' => 'not-money']);
        $this->get('/cart')->assertStatus(503)->assertDontSee('Place demo order');
    }
}
