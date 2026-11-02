<?php

namespace App\Services\Orders;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart\CheckoutQuote;
use App\Services\Cart\SessionCart;
use App\Support\DemoCommerce;
use App\Support\Money;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private SessionCart $cart) {}

    public function place(User $customer, string $key, array $details, ?CheckoutQuote $quote): Order
    {
        abort_unless($customer->role === 'customer', 403);
        $normalized = [];
        foreach (['customer_name', 'customer_email', 'phone', 'shipping_address_line_1', 'shipping_address_line_2', 'city', 'state', 'postcode', 'country', 'notes'] as $field) {
            $normalized[$field] = $details[$field] ?? null;
        }
        $fingerprint = hash('sha256', json_encode($normalized, JSON_THROW_ON_ERROR));
        $existing = Order::where('user_id', $customer->id)->where('checkout_key', $key)->first();
        if ($existing) {
            return $this->replay($existing, $fingerprint);
        }
        if (! $quote || $quote->key !== $key || $quote->userId !== $customer->id) {
            $this->reviewRequired();
        }
        $state = $this->cart->snapshot();
        if (! $quote->expiresAt->isFuture() || ! $state->canCheckout || $quote->cartNonce !== $state->nonce || $quote->cartVersion !== $state->version || $quote->items() !== $state->items) {
            $this->reviewRequired();
        }
        try {
            return DB::transaction(function () use ($customer, $key, $normalized, $fingerprint, $quote): Order {
                $categoryIds = array_values(array_unique(array_column($quote->lines, 'category_id')));
                sort($categoryIds, SORT_NUMERIC);
                $categories = Category::whereIn('id', $categoryIds)->orderBy('id')->sharedLock()->get()->keyBy('id');
                $products = Product::withTrashed()->whereIn('id', array_keys($quote->items()))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $winner = Order::where('user_id', $customer->id)->where('checkout_key', $key)->lockForUpdate()->first();
                if ($winner) {
                    return $this->replay($winner, $fingerprint);
                }
                if (! $quote->expiresAt->isFuture() || DemoCommerce::shippingFee() !== $quote->shippingFee) {
                    $this->reviewRequired();
                }
                $subtotal = 0;
                foreach ($quote->lines as $line) {
                    $p = $products->get($line['product_id']);
                    $category = $categories->get($line['category_id']);
                    if (! $p || $p->trashed() || ! $p->is_active || ! $category?->is_active || $p->category_id !== $line['category_id'] || $p->name !== $line['name'] || $p->sku !== $line['sku'] || $p->price !== $line['unit_price'] || $p->stock_quantity < $line['quantity']) {
                        $this->reviewRequired();
                    }
                    $subtotal += Money::toMinorUnits($p->price) * $line['quantity'];
                }
                $shipping = Money::toMinorUnits($quote->shippingFee);
                $total = $subtotal + $shipping;
                $order = new Order;
                $order->forceFill(array_merge($normalized, ['order_number' => 'DEMO-'.Str::ulid(), 'user_id' => $customer->id, 'checkout_key' => $key, 'request_fingerprint' => $fingerprint, 'cart_nonce' => $quote->cartNonce, 'cart_version' => $quote->cartVersion, 'currency' => 'MYR', 'country' => 'Malaysia', 'subtotal' => Money::fromMinorUnits($subtotal), 'shipping_fee' => $quote->shippingFee, 'total' => Money::fromMinorUnits($total), 'order_status' => OrderStatus::PendingPayment, 'payment_status' => 'unpaid', 'payment_method' => 'manual_demo', 'is_demo' => true, 'stock_deducted_at' => now()]))->save();
                foreach ($quote->lines as $line) {
                    $p = $products->get($line['product_id']);
                    $item = $order->items()->make();
                    $item->forceFill(['product_id' => $p->id, 'product_name_snapshot' => $p->name, 'sku_snapshot' => $p->sku, 'unit_price' => $p->price, 'quantity' => $line['quantity'], 'line_total' => Money::fromMinorUnits(Money::toMinorUnits($p->price) * $line['quantity'])])->save();
                    $p->decrement('stock_quantity', $line['quantity']);
                }

                return $order;
            }, attempts: 5);
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062 && str_contains($e->getMessage(), 'orders_checkout_key_unique')) {
                $winner = Order::where('user_id', $customer->id)->where('checkout_key', $key)->first();
                if ($winner) {
                    return $this->replay($winner, $fingerprint);
                }
            }
            Log::error('Demo checkout write failed.', ['sqlstate' => (string) $e->getCode(), 'driver_code' => $e->errorInfo[1] ?? null]);
            throw ValidationException::withMessages(['checkout' => 'The demo order could not be saved. Review your cart and try again.']);
        }
    }

    private function replay(Order $order, string $fingerprint): Order
    {
        abort_unless(hash_equals($order->request_fingerprint, $fingerprint), 409);

        return $order;
    }

    private function reviewRequired(): never
    {
        throw ValidationException::withMessages(['checkout' => 'Your cart or checkout review changed or expired. Review the current items, prices and stock before placing a demo order.']);
    }
}
