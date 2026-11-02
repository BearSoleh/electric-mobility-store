<?php

namespace Tests\Concerns;

use App\Models\Product;

trait BuildsCheckoutRequests
{
    protected function shippingDetails(array $changes = []): array
    {
        return array_replace(['customer_name' => 'Demo Recipient', 'customer_email' => 'demo-recipient@example.test', 'phone' => '+60123456789', 'shipping_address_line_1' => '1 Synthetic Street', 'shipping_address_line_2' => null, 'city' => 'Demo City', 'state' => 'Kedah', 'postcode' => '05000', 'country' => 'Malaysia', 'notes' => null, 'acknowledgement' => '1'], $changes);
    }

    protected function reviewProduct(Product $product, int $quantity = 2): array
    {
        $this->post('/cart/items/'.$product->id, ['quantity' => $quantity])->assertRedirect('/cart');
        $this->get('/checkout')->assertOk();

        return $this->shippingDetails(['checkout_key' => session('checkout_quote_v1')['key']]);
    }
}
