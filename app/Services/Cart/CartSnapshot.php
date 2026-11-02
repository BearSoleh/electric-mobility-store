<?php

namespace App\Services\Cart;

final readonly class CartSnapshot
{
    /** @param array<int,int> $items
     * @param  list<array{product_id:int,category_id:?int,quantity:int,name:string,sku:?string,unit_price:?string,line_total_minor:int,is_available:bool,error:?string}>  $lines
     */
    public function __construct(public string $nonce, public int $version, public array $items, public array $lines, public int $unitCount, public int $subtotalMinor, public bool $canCheckout) {}
}
