<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        return ['order_id' => Order::factory(), 'product_id' => Product::factory(), 'product_name_snapshot' => 'Synthetic demo product', 'sku_snapshot' => 'DEMO-SYNTHETIC', 'unit_price' => '1200.00', 'quantity' => 1, 'line_total' => '1200.00'];
    }
}
