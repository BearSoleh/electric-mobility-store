<?php

namespace App\Services\Cart;

use App\Models\Product;
use App\Support\Money;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SessionCart
{
    public function __construct(private Session $session) {}

    private function state(): array
    {
        $state = $this->session->get('cart_v1');
        $valid = is_array($state) && isset($state['nonce'],$state['version'],$state['items']) && is_string($state['nonce']) && Str::isUuid($state['nonce']) && is_int($state['version']) && $state['version'] >= 0 && $state['version'] < PHP_INT_MAX && is_array($state['items']) && count($state['items']) <= config('commerce.cart_max_lines');
        if ($valid) {
            foreach ($state['items'] as $id => $qty) {
                if (! ctype_digit((string) $id) || (int) $id < 1 || ! is_int($qty) || $qty < 1 || $qty > config('commerce.cart_max_quantity')) {
                    $valid = false;
                    break;
                }
            }
        }
        if (! $valid) {
            $state = ['nonce' => (string) Str::uuid(), 'version' => 0, 'items' => []];
            $this->session->put('cart_v1', $state);
            $this->session->forget('checkout_quote_v1');
        }
        ksort($state['items'], SORT_NUMERIC);

        return $state;
    }

    public function unitCount(): int
    {
        return array_sum($this->state()['items']);
    }

    public function snapshot(): CartSnapshot
    {
        $state = $this->state();
        $items = $state['items'];
        $products = $items ? Product::visible()->whereIn('id', array_keys($items))->get()->keyBy('id') : collect();
        $lines = [];
        $subtotal = 0;
        $valid = (bool) $items;
        foreach ($items as $id => $qty) {
            $p = $products->get($id);
            $error = ! $p ? 'This item is no longer available. Remove it to continue.' : ($p->stock_quantity < $qty ? 'Stock changed. Update the quantity or remove this item.' : null);
            $total = $p ? Money::toMinorUnits($p->price) * $qty : 0;
            if (! $error) {
                $subtotal += $total;
            } else {
                $valid = false;
            }
            $lines[] = ['product_id' => (int) $id, 'category_id' => $p?->category_id, 'quantity' => $qty, 'name' => $p?->name ?? 'Unavailable product', 'sku' => $p?->sku, 'unit_price' => $p?->price, 'line_total_minor' => $total, 'is_available' => $error === null, 'error' => $error];
        }

        return new CartSnapshot($state['nonce'], $state['version'], $items, $lines, array_sum($items), $subtotal, $valid);
    }

    public function add(Product $product, int $quantity): void
    {
        $state = $this->state();
        $qty = ($state['items'][$product->id] ?? 0) + $quantity;
        if ($quantity < 1 || $qty > config('commerce.cart_max_quantity')) {
            $this->invalidQuantity();
        }
        $this->validateProduct($product->id, $qty);
        if (! isset($state['items'][$product->id]) && count($state['items']) >= config('commerce.cart_max_lines')) {
            throw ValidationException::withMessages(['cart' => 'Keep a maximum of 20 different products in your cart.']);
        }
        $state['items'][$product->id] = $qty;
        $this->write($state);
    }

    public function update(int $productId, int $quantity): void
    {
        $state = $this->state();
        abort_unless(isset($state['items'][$productId]), 404);
        if ($quantity < 1 || $quantity > config('commerce.cart_max_quantity')) {
            $this->invalidQuantity();
        }
        $this->validateProduct($productId, $quantity);
        $state['items'][$productId] = $quantity;
        $this->write($state);
    }

    public function remove(int $productId): void
    {
        $state = $this->state();
        if (! isset($state['items'][$productId])) {
            return;
        }unset($state['items'][$productId]);
        $this->write($state);
    }

    public function clearIfVersion(string $nonce, int $version): void
    {
        $state = $this->state();
        if ($state['nonce'] !== $nonce || $state['version'] !== $version) {
            return;
        }$state['items'] = [];
        $this->write($state);
    }

    private function write(array $state): void
    {
        $state['version']++;
        $this->session->put('cart_v1', $state);
        $this->session->forget('checkout_quote_v1');
    }

    private function validateProduct(int $id, int $qty): void
    {
        $p = Product::visible()->findOrFail($id);
        if ($qty > $p->stock_quantity) {
            throw ValidationException::withMessages(['quantity' => 'The requested quantity is not available. Check the current demo stock.']);
        }
    }

    private function invalidQuantity(): never
    {
        throw ValidationException::withMessages(['quantity' => 'Choose a whole quantity from 1 to 99 within the available stock.']);
    }
}
