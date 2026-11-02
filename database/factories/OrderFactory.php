<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return ['order_number' => 'DEMO-'.Str::ulid(), 'user_id' => User::factory(), 'checkout_key' => (string) Str::uuid(), 'request_fingerprint' => hash('sha256', 'synthetic'), 'cart_nonce' => (string) Str::uuid(), 'cart_version' => 1, 'customer_name' => 'Synthetic Recipient', 'customer_email' => 'recipient@example.test', 'phone' => '+60123456789', 'shipping_address_line_1' => '1 Demo Street', 'shipping_address_line_2' => null, 'city' => 'Demo City', 'state' => 'Kedah', 'postcode' => '05000', 'country' => 'Malaysia', 'currency' => 'MYR', 'subtotal' => '1200.00', 'shipping_fee' => '0.00', 'total' => '1200.00', 'order_status' => 'pending_payment', 'payment_status' => 'unpaid', 'payment_method' => 'manual_demo', 'is_demo' => true, 'notes' => null, 'stock_deducted_at' => now()];
    }
}
