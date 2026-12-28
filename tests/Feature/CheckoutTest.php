<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart\SessionCart;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Monolog\Handler\TestHandler;
use Tests\Concerns\BuildsCheckoutRequests;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use BuildsCheckoutRequests,UsesIsolatedDatabaseTransactions;

    public function test_valid_order_has_exact_server_snapshots_totals_and_one_stock_deduction(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u);
        config(['commerce.demo_shipping_fee' => '10.00']);
        $p = Product::factory()->create(['price' => '1200.05', 'stock_quantity' => 5, 'name' => 'Original demo']);
        $data = $this->reviewProduct($p);
        $response = $this->post('/checkout', $data + ['total' => '0.00', 'user_id' => 999999, 'payment_status' => 'paid']);
        $order = Order::sole();
        $this->assertStringStartsWith('ORD-', $order->order_number);
        $response->assertStatus(303)->assertRedirect('/checkout/confirmation/'.$order->order_number);
        $this->assertSame($u->id, $order->user_id);
        $this->assertSame('2400.10', $order->subtotal);
        $this->assertSame('2410.10', $order->total);
        $this->assertSame('10.00', $order->shipping_fee);
        $this->assertSame(OrderStatus::PendingPayment, $order->order_status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame('manual_demo', $order->payment_method);
        $this->assertTrue($order->is_demo);
        $this->assertNotNull($order->stock_deducted_at);
        $this->assertSame('05000', $order->postcode);
        $this->assertSame(3, $p->fresh()->stock_quantity);
        $this->assertSame(0, app(SessionCart::class)->snapshot()->unitCount);
        $item = $order->items->sole();
        $this->assertSame('1200.05', $item->unit_price);
        $this->assertSame('2400.10', $item->line_total);
        $this->assertSame('Original demo', $item->product_name_snapshot);
        $this->get('/checkout/confirmation/'.$order->order_number)->assertOk()->assertSee('No payment has been processed.')->assertSee('Unpaid')->assertSee('RM 2,410.10');
        $p->update(['price' => '1500.00', 'name' => 'Edited later']);
        $this->get('/checkout/confirmation/'.$order->order_number)->assertSee('Original demo')->assertDontSee('Edited later');
    }

    public function test_replay_survives_lost_quote_and_does_not_clear_a_new_cart_or_reopen_cancelled_order(): void
    {
        $this->actingAs(User::factory()->create());
        $p = Product::factory()->create(['stock_quantity' => 5]);
        $data = $this->reviewProduct($p);
        $this->post('/checkout', $data)->assertStatus(303);
        $order = Order::sole();
        $this->post('/checkout', $data)->assertStatus(303);
        $this->assertSame(3, $p->fresh()->stock_quantity);
        $this->assertDatabaseCount('orders', 1);
        $this->post('/cart/items/'.$p->id, ['quantity' => 1]);
        $this->patch('/cart/items/'.$p->id, ['quantity' => 2]);
        $this->patch('/cart/items/'.$p->id, ['quantity' => 1]);
        $order->forceFill(['order_status' => OrderStatus::Cancelled, 'cancelled_at' => now(), 'stock_restored_at' => now()])->save();
        $this->travel(21)->minutes();
        $this->post('/checkout', $data)->assertStatus(303);
        $this->travelBack();
        $this->assertSame(1, app(SessionCart::class)->snapshot()->unitCount);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->order_status);
        $this->assertDatabaseCount('order_items', 1);
        $this->post('/checkout', array_replace($data, ['city' => 'Different address']))->assertStatus(409);
        $this->assertSame(3, $p->fresh()->stock_quantity);
    }

    public function test_empty_invalid_foreign_and_malformed_reviews_cannot_create_orders(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner);
        $this->get('/checkout')->assertRedirect('/cart');
        $p = Product::factory()->create();
        $data = $this->reviewProduct($p, 1);
        $this->post('/checkout', $data)->assertStatus(303);
        $order = Order::sole();
        $this->get('/checkout/confirmation/DEMO-UNKNOWN')->assertNotFound();
        $this->actingAs(User::factory()->create());
        $this->get('/checkout/confirmation/'.$order->order_number)->assertNotFound();
        $this->post('/checkout', $data)->assertSessionHasErrors('checkout');
        $this->assertDatabaseCount('orders', 1);
        session()->put('checkout_quote_v1', ['expires_at' => ['bad']]);
        session()->save();
        $this->post('/checkout', $this->shippingDetails(['checkout_key' => (string) Str::uuid()]))->assertSessionHasErrors('checkout');
    }

    public function test_review_reuses_valid_key_and_rotates_expired_changed_price_and_stale_cart_keys(): void
    {
        $this->actingAs(User::factory()->create());
        $p = Product::factory()->create(['stock_quantity' => 5]);
        $data = $this->reviewProduct($p, 1);
        $this->get('/checkout')->assertOk();
        $this->assertSame($data['checkout_key'], session('checkout_quote_v1')['key']);
        $this->travel(21)->minutes();
        $this->from('/checkout')->post('/checkout', $data)->assertSessionHasErrors('checkout');
        $this->get('/checkout')->assertOk();
        $this->assertNotSame($data['checkout_key'], session('checkout_quote_v1')['key']);
        $this->travelBack();
        $current = $this->shippingDetails(['checkout_key' => session('checkout_quote_v1')['key']]);
        $p->update(['price' => '1300.00']);
        $this->from('/checkout')->post('/checkout', $current)->assertSessionHasErrors('checkout');
        $this->get('/checkout')->assertSee('RM 1,300.00');
        $key = session('checkout_quote_v1')['key'];
        $this->assertNotSame($current['checkout_key'], $key);
        $this->assertDatabaseCount('orders', 0);
        $oldQuote = session('checkout_quote_v1');
        $this->patch('/cart/items/'.$p->id, ['quantity' => 2]);
        $this->withSession(['checkout_quote_v1' => $oldQuote]);
        $this->post('/checkout', $this->shippingDetails(['checkout_key' => $key]))->assertSessionHasErrors('checkout');
    }

    public function test_catalog_and_fee_changes_after_review_are_rejected_without_any_deduction(): void
    {
        $this->actingAs(User::factory()->create());
        $changes = [fn ($p) => $p->update(['name' => 'Changed name']), fn ($p) => $p->update(['sku' => 'CHANGED-'.$p->id]), fn ($p) => $p->update(['category_id' => Category::factory()->create()->id]), fn ($p) => $p->update(['is_active' => false]), fn ($p) => $p->category->update(['is_active' => false]), fn ($p) => $p->update(['stock_quantity' => 0]), fn ($p) => $p->delete(), fn ($p) => config(['commerce.demo_shipping_fee' => '12.00'])];
        foreach ($changes as $change) {
            session()->forget(['cart_v1', 'checkout_quote_v1']);
            config(['commerce.demo_shipping_fee' => '0.00']);
            $p = Product::factory()->create(['stock_quantity' => 3]);
            $data = $this->reviewProduct($p, 1);
            $change($p);
            $before = $p->fresh()?->stock_quantity;
            $this->from('/checkout')->post('/checkout', $data)->assertSessionHasErrors('checkout');
            $this->assertDatabaseCount('orders', 0);
            if (! $p->trashed()) {
                $this->assertSame($before, $p->fresh()->stock_quantity);
            }
        }
    }

    public function test_field_validation_retains_input_but_never_reuses_an_old_hidden_review_key(): void
    {
        $this->actingAs(User::factory()->create());
        $p = Product::factory()->create();
        $data = $this->reviewProduct($p, 1);
        foreach (['phone' => '<script>bad()</script>', 'postcode' => '1234', 'state' => 'Unknown', 'country' => 'Other', 'acknowledgement' => '0', 'checkout_key' => 'invalid', 'customer_name' => str_repeat('x', 101)] as $field => $value) {
            $this->from('/checkout')->post('/checkout', array_replace($data, [$field => $value]))->assertSessionHasErrors($field);
        }
        $this->from('/checkout')->post('/checkout', array_replace($data, ['customer_name' => '<script>bad()</script>', 'postcode' => 'bad']))->assertSessionHasErrors('postcode');
        $p->update(['price' => '1400.00']);
        $response = $this->get('/checkout')->assertOk()->assertSee('&lt;script&gt;bad()&lt;/script&gt;', false)->assertDontSee('<script>bad()</script>', false);
        $newKey = session('checkout_quote_v1')['key'];
        $this->assertNotSame($data['checkout_key'], $newKey);
        $response->assertSee('name="checkout_key" value="'.$newKey.'"', false);
    }

    public function test_failed_item_write_rolls_back_everything_and_logs_no_recipient_or_key(): void
    {
        $this->actingAs(User::factory()->create());
        $p = Product::factory()->create(['stock_quantity' => 5]);
        $data = $this->reviewProduct($p);
        $handler = new TestHandler;
        $logger = Log::channel()->getLogger();
        $logger->pushHandler($handler);
        OrderItem::creating(function (OrderItem $item): void {
            $item->product_id = 99999999;
        });
        try {
            $this->from('/checkout')->post('/checkout', $data)->assertSessionHasErrors('checkout');
        } finally {
            OrderItem::flushEventListeners();
            $logger->popHandler();
        }
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertSame(5, $p->fresh()->stock_quantity);
        $this->assertSame(2, app(SessionCart::class)->snapshot()->unitCount);
        $this->assertNotEmpty($handler->getRecords());
        $logs = serialize($handler->getRecords());
        foreach (['customer_name', 'customer_email', 'shipping_address_line_1', 'checkout_key'] as $field) {
            $this->assertStringNotContainsString($data[$field], $logs);
        }
    }

    public function test_large_exact_order_total_is_supported_without_product_price_limit_regression(): void
    {
        $this->actingAs(User::factory()->create());
        $p = Product::factory()->create(['price' => '9999999.99', 'stock_quantity' => 100]);
        $data = $this->reviewProduct($p, 99);
        $this->post('/checkout', $data)->assertStatus(303);
        $this->assertSame('989999999.01', Order::sole()->total);
        $this->assertSame(1, $p->fresh()->stock_quantity);
        $this->get('/checkout/confirmation/'.Order::sole()->order_number)->assertSee('RM 989,999,999.01');
    }
}
