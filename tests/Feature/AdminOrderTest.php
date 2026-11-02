<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Testing\TestResponse;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    private function requestStatus(Order $order, string $expected, string $status, array $extra = []): TestResponse
    {
        return $this->from('/admin/orders/'.$order->id)->patch('/admin/orders/'.$order->id.'/status', array_replace(['expected_status' => $expected, 'status' => $status, 'confirm_status' => '1'], $extra));
    }

    public function test_every_allowed_transition_records_actor_time_and_keeps_payment_unpaid(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        foreach ([['pending_payment', 'confirmed'], ['pending_payment', 'cancelled'], ['confirmed', 'processing'], ['confirmed', 'cancelled'], ['processing', 'completed']] as [$from,$to]) {
            $order = Order::factory()->create(['order_status' => $from]);
            $p = Product::factory()->create(['stock_quantity' => 3]);
            OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $p->id, 'quantity' => 2, 'line_total' => '2400.00']);
            $this->requestStatus($order, $from, $to, ['payment_status' => 'paid', 'total' => '0.00'])->assertRedirect('/admin/orders/'.$order->id)->assertSessionHasNoErrors();
            $fresh = $order->fresh();
            $this->assertSame($to, $fresh->order_status->value);
            $this->assertSame($admin->id, $fresh->status_updated_by);
            $this->assertNotNull($fresh->{$to.'_at'});
            $this->assertSame('unpaid', $fresh->payment_status);
            $this->assertSame('1200.00', $fresh->total);
            $this->assertSame($to === 'cancelled' ? 5 : 3, $p->fresh()->stock_quantity);
        }
    }

    public function test_disallowed_stale_and_unconfirmed_transitions_have_no_writes(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $allowed = ['pending_payment' => ['confirmed', 'cancelled'], 'confirmed' => ['processing', 'cancelled'], 'processing' => ['completed'], 'completed' => [], 'cancelled' => []];
        foreach ($allowed as $from => $targets) {
            foreach (array_keys($allowed) as $to) {
                if ($from === $to || in_array($to, $targets, true)) {
                    continue;
                }$order = Order::factory()->create(['order_status' => $from]);
                $this->requestStatus($order, $from, $to)->assertSessionHasErrors('status');
                $this->assertSame($from, $order->fresh()->order_status->value);
            }
        }
        $order = Order::factory()->create(['order_status' => 'confirmed']);
        $this->requestStatus($order, 'pending_payment', 'processing')->assertSessionHasErrors('status');
        $this->requestStatus($order, 'confirmed', 'processing', ['confirm_status' => '0'])->assertSessionHasErrors('confirm_status');
        $this->requestStatus($order, 'confirmed', 'paid')->assertSessionHasErrors('status');
        $this->assertSame(OrderStatus::Confirmed, $order->fresh()->order_status);
    }

    public function test_cancellation_restores_current_stock_once_even_after_archiving(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $order = Order::factory()->create();
        $p = Product::factory()->create(['stock_quantity' => 3]);
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $p->id, 'quantity' => 2]);
        $p->update(['stock_quantity' => 7, 'is_active' => false]);
        $p->category->update(['is_active' => false]);
        $p->delete();
        $this->requestStatus($order, 'pending_payment', 'cancelled')->assertSessionHasNoErrors();
        $updated = $order->fresh()->updated_at->toISOString();
        $restored = $order->fresh()->stock_restored_at->toISOString();
        $this->assertSame(9, Product::withTrashed()->find($p->id)->stock_quantity);
        $this->travel(2)->seconds();
        $this->requestStatus($order, 'pending_payment', 'cancelled')->assertSessionHasNoErrors();
        $this->travelBack();
        $this->assertSame(9, Product::withTrashed()->find($p->id)->stock_quantity);
        $this->assertSame($updated, $order->fresh()->updated_at->toISOString());
        $this->assertSame($restored, $order->fresh()->stock_restored_at->toISOString());
    }

    public function test_restoration_ceiling_and_missing_loaded_product_roll_back_entire_cancellation(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $order = Order::factory()->create();
        $first = Product::factory()->create(['stock_quantity' => 3]);
        $second = Product::factory()->create(['stock_quantity' => 999999]);
        foreach ([$first, $second] as $p) {
            OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $p->id, 'quantity' => 2]);
        }
        $this->requestStatus($order, 'pending_payment', 'cancelled')->assertSessionHasErrors('status');
        $this->assertSame(3, $first->fresh()->stock_quantity);
        $this->assertSame(999999, $second->fresh()->stock_quantity);
        $this->assertNull($order->fresh()->stock_restored_at);
        $second->update(['stock_quantity' => 5]);
        OrderItem::retrieved(function (OrderItem $item): void {
            $item->product_id = 99999999;
        });
        try {
            $this->requestStatus($order, 'pending_payment', 'cancelled')->assertSessionHasErrors('status');
        } finally {
            OrderItem::flushEventListeners();
        }
        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->order_status);
        $this->assertSame(3, $first->fresh()->stock_quantity);
        $this->assertSame(5, $second->fresh()->stock_quantity);
    }

    public function test_admin_search_filters_pagination_escaped_notes_and_dashboard_counts(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $match = Order::factory()->create(['customer_name' => 'Needle 100%', 'notes' => '<script>bad()</script>']);
        $other = Order::factory()->create(['customer_name' => 'Needle 100x', 'order_status' => 'confirmed']);
        $this->get('/admin/orders?q=100%25')->assertOk()->assertSee($match->order_number)->assertDontSee($other->order_number);
        $this->get('/admin/orders?status=confirmed')->assertSee($other->order_number)->assertDontSee($match->order_number);
        foreach (['q[]=bad', 'status=bad', 'page=0'] as $query) {
            $this->get('/admin/orders?'.$query)->assertRedirect('/admin/orders')->assertSessionHasErrors();
            $this->get('/admin/orders')->assertOk();
        }
        Order::factory()->count(14)->create();
        $this->get('/admin/orders')->assertSee('page=2', false);
        $this->get('/admin/orders/'.$match->id)->assertSee('&lt;script&gt;bad()&lt;/script&gt;', false)->assertDontSee('<script>bad()</script>', false)->assertSee('Unpaid');
        $this->get('/admin')->assertOk()->assertSee('Total demo orders')->assertSee('Pending demo orders');
    }
}
