<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class OrderAccessTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_owner_reads_snapshots_but_other_accounts_cannot_read_private_details(): void
    {
        $item = OrderItem::factory()->create();
        $order = $item->order;
        $other = Order::factory()->create(['customer_name' => 'OTHER PRIVATE RECIPIENT', 'shipping_address_line_1' => 'OTHER PRIVATE ADDRESS']);
        $this->actingAs($order->user)->get('/account/orders')->assertOk()->assertSee($order->order_number)->assertDontSee($other->order_number)->assertDontSee('OTHER PRIVATE');
        $this->get('/account/orders/'.$order->order_number)->assertOk()->assertSee($item->product_name_snapshot)->assertSee($order->shipping_address_line_1);
        foreach (['/account/orders/'.$other->order_number, '/checkout/confirmation/'.$other->order_number, '/account/orders/DEMO-UNKNOWN'] as $url) {
            $this->get($url)->assertNotFound()->assertDontSee('OTHER PRIVATE');
        }
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/account/orders')->assertForbidden();
        $this->get('/account/orders/'.$order->order_number)->assertForbidden();
        $this->get('/admin/orders/'.$order->id)->assertOk();
    }

    public function test_history_pagination_status_filter_and_invalid_query_recovery(): void
    {
        $user = User::factory()->create();
        $orders = Order::factory()->count(16)->create(['user_id' => $user->id, 'created_at' => '2026-10-18 08:00:00']);
        $confirmed = Order::factory()->create(['user_id' => $user->id, 'order_status' => 'confirmed']);
        $this->actingAs($user)->get('/account/orders?status=pending_payment')->assertOk()->assertSeeInOrder([$orders->last()->order_number, $orders[14]->order_number])->assertDontSee($confirmed->order_number)->assertSee('page=2', false);
        $this->get('/account/orders?status=pending_payment&page=2')->assertSee($orders->first()->order_number)->assertDontSee($orders->last()->order_number);
        foreach (['status=bad', 'status[]=bad', 'page=0', 'page[]=1'] as $query) {
            $this->get('/account/orders?'.$query)->assertRedirect('/account/orders')->assertSessionHasErrors();
            $this->get('/account/orders')->assertOk();
        }
        $this->actingAs(User::factory()->create())->get('/account/orders')->assertSee('No demo orders yet.');
    }

    public function test_guest_and_customer_admin_matrix_and_no_order_edit_delete_routes(): void
    {
        $order = Order::factory()->create();
        $this->get('/account/orders')->assertRedirect('/login');
        $this->get('/admin/orders')->assertRedirect('/admin/login');
        $this->patch('/admin/orders/'.$order->id.'/status', [])->assertRedirect('/admin/login');
        $this->actingAs($order->user)->get('/admin/orders')->assertForbidden();
        $this->get('/admin/orders/'.$order->id)->assertForbidden();
        $this->patch('/admin/orders/'.$order->id.'/status', [])->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->delete('/admin/orders/'.$order->id)->assertStatus(405);
        $this->patch('/admin/orders/'.$order->id, ['total' => '0.00'])->assertStatus(405);
    }
}
