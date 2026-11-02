<?php

namespace App\Services\Cart;

use App\Models\User;
use App\Support\DemoCommerce;
use Carbon\CarbonImmutable;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutReview
{
    public function __construct(private Session $session) {}

    public function current(): ?CheckoutQuote
    {
        $data = $this->session->get('checkout_quote_v1');
        if (! is_array($data)) {
            return null;
        }
        try {
            return CheckoutQuote::fromArray($data);
        } catch (\InvalidArgumentException|\TypeError|InvalidFormatException) {
            $this->session->forget('checkout_quote_v1');

            return null;
        }
    }

    public function issue(User $customer, CartSnapshot $cart): CheckoutQuote
    {
        if (! $cart->canCheckout) {
            throw ValidationException::withMessages(['checkout' => 'Review your cart before checkout.']);
        }
        $lines = [];
        foreach ($cart->lines as $line) {
            $lines[] = ['product_id' => $line['product_id'], 'category_id' => $line['category_id'], 'name' => $line['name'], 'sku' => $line['sku'], 'quantity' => $line['quantity'], 'unit_price' => $line['unit_price']];
        }
        $fee = DemoCommerce::shippingFee();
        $signature = CheckoutQuote::signatureFor($customer->id, $cart->nonce, $cart->version, $lines, $fee);
        $old = $this->current();
        if ($old && $old->expiresAt->isFuture() && hash_equals($old->signature, $signature)) {
            return $old;
        }
        $quote = new CheckoutQuote((string) Str::uuid(), $customer->id, $cart->nonce, $cart->version, $lines, $fee, $signature, CarbonImmutable::now()->addSeconds(config('commerce.quote_ttl_seconds')));
        $this->session->put('checkout_quote_v1', $quote->toArray());

        return $quote;
    }
}
