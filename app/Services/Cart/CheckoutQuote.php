<?php

namespace App\Services\Cart;

use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use InvalidArgumentException;

final readonly class CheckoutQuote
{
    public function __construct(public string $key, public int $userId, public string $cartNonce, public int $cartVersion, public array $lines, public string $shippingFee, public string $signature, public CarbonImmutable $expiresAt) {}

    public static function signatureFor(int $userId, string $nonce, int $version, array $lines, string $fee): string
    {
        return hash('sha256', json_encode([$userId, $nonce, $version, $lines, $fee], JSON_THROW_ON_ERROR));
    }

    public function toArray(): array
    {
        return ['key' => $this->key, 'user_id' => $this->userId, 'cart_nonce' => $this->cartNonce, 'cart_version' => $this->cartVersion, 'lines' => $this->lines, 'shipping_fee' => $this->shippingFee, 'signature' => $this->signature, 'expires_at' => $this->expiresAt->toIso8601String()];
    }

    public static function fromArray(array $data): self
    {
        foreach (['key', 'user_id', 'cart_nonce', 'cart_version', 'lines', 'shipping_fee', 'signature', 'expires_at'] as $field) {
            if (! array_key_exists($field, $data)) {
                throw new InvalidArgumentException('Invalid review.');
            }
        }
        if (! is_string($data['key']) || ! Str::isUuid($data['key']) || ! is_int($data['user_id']) || $data['user_id'] < 1 || ! is_string($data['cart_nonce']) || ! Str::isUuid($data['cart_nonce']) || ! is_int($data['cart_version']) || $data['cart_version'] < 0 || ! is_array($data['lines']) || ! array_is_list($data['lines']) || count($data['lines']) < 1 || count($data['lines']) > 20 || ! is_string($data['shipping_fee']) || ! is_string($data['signature']) || ! is_string($data['expires_at'])) {
            throw new InvalidArgumentException('Invalid review.');
        }
        $lastId = 0;
        foreach ($data['lines'] as $line) {
            if (! is_array($line) || ! isset($line['product_id'],$line['category_id'],$line['quantity'],$line['name'],$line['unit_price']) || ! array_key_exists('sku', $line) || ! is_int($line['product_id']) || $line['product_id'] <= $lastId || ! is_int($line['category_id']) || $line['category_id'] < 1 || ! is_int($line['quantity']) || $line['quantity'] < 1 || $line['quantity'] > 99 || ! is_string($line['name']) || ! is_string($line['unit_price']) || ($line['sku'] !== null && ! is_string($line['sku']))) {
                throw new InvalidArgumentException('Invalid review line.');
            }
            Money::toMinorUnits($line['unit_price']);
            $lastId = $line['product_id'];
        }
        Money::toMinorUnits($data['shipping_fee']);
        $expected = self::signatureFor($data['user_id'], $data['cart_nonce'], $data['cart_version'], $data['lines'], $data['shipping_fee']);
        if (! hash_equals($expected, $data['signature'])) {
            throw new InvalidArgumentException('Review changed.');
        }

        return new self($data['key'], $data['user_id'], $data['cart_nonce'], $data['cart_version'], $data['lines'], $data['shipping_fee'], $data['signature'], CarbonImmutable::parse($data['expires_at']));
    }

    public function items(): array
    {
        $items = [];
        foreach ($this->lines as $line) {
            $items[$line['product_id']] = $line['quantity'];
        }

        return $items;
    }
}
