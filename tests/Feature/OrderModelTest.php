<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Gate;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class OrderModelTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_snapshots_survive_catalog_edits_and_archiving_and_keep_decimal_strings(): void
    {
        $item = OrderItem::factory()->create(['product_name_snapshot' => 'Original demo', 'sku_snapshot' => 'DEMO-ORIGINAL', 'unit_price' => '1200.05', 'quantity' => 2, 'line_total' => '2400.10']);
        $product = $item->product;
        $product->update(['name' => 'Edited demo', 'price' => '1400.00', 'sku' => 'EDITED-DEMO']);
        $product->delete();
        $fresh = $item->fresh();
        $this->assertSame('Original demo', $fresh->product_name_snapshot);
        $this->assertSame('DEMO-ORIGINAL', $fresh->sku_snapshot);
        $this->assertSame('1200.05', $fresh->unit_price);
        $this->assertSame('2400.10', $fresh->line_total);
        $this->assertTrue($fresh->product->trashed());
        $this->assertSame(OrderStatus::PendingPayment, $fresh->order->order_status);
        $this->assertSame($fresh->order->id, $fresh->order->user->orders()->first()->id);
    }

    public function test_unique_checkout_number_and_product_per_order_constraints_are_enforced(): void
    {
        $order = Order::factory()->create();
        foreach (['checkout_key', 'order_number'] as $field) {
            try {
                Order::factory()->create([$field => $order->$field]);
                $this->fail('Duplicate order identity accepted.');
            } catch (QueryException $e) {
                $this->assertSame('23000', (string) $e->getCode());
            }
        }
        $item = OrderItem::factory()->create(['order_id' => $order->id]);
        try {
            OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $item->product_id]);
            $this->fail('Duplicate item accepted.');
        } catch (QueryException $e) {
            $this->assertSame('23000', (string) $e->getCode());
        }
    }

    public function test_history_foreign_keys_restrict_deletion_of_orders_products_and_users(): void
    {
        $item = OrderItem::factory()->create();
        foreach ([$item->order, $item->product, $item->order->user] as $model) {
            try {
                $model instanceof Product ? $model->forceDelete() : $model->delete();
                $this->fail('History reference deleted.');
            } catch (QueryException $e) {
                $this->assertSame('23000', (string) $e->getCode());
            }
        }
    }

    public function test_untrusted_mass_assignment_is_refused_and_policy_hides_foreign_orders(): void
    {
        foreach ([new Order, new OrderItem] as $model) {
            try {
                $model->fill(['user_id' => 123, 'total' => '0.00', 'payment_status' => 'paid']);
                $this->fail('Trusted model publicly fillable.');
            } catch (MassAssignmentException) {
                $this->addToAssertionCount(1);
            }
        }
        $order = Order::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->assertTrue(Gate::forUser($order->user)->allows('view', $order));
        $this->assertSame(404, Gate::forUser($other)->inspect('view', $order)->status());
        $this->assertTrue(Gate::forUser($admin)->allows('view', $order));
        $this->assertTrue(Gate::forUser($admin)->allows('updateStatus', $order));
        $this->assertFalse(Gate::forUser($order->user)->allows('updateStatus', $order));
    }

    public function test_status_transition_matrix_has_only_the_approved_edges(): void
    {
        foreach (['pending_payment' => ['confirmed', 'cancelled'], 'confirmed' => ['processing', 'cancelled'], 'processing' => ['completed'], 'completed' => [], 'cancelled' => []] as $from => $expected) {
            $this->assertSame($expected, array_map(fn ($status) => $status->value, OrderStatus::from($from)->allowedNext()));
        }
    }
}
