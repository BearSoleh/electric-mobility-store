<?php

namespace App\Support;

use InvalidArgumentException;

final class DemoCommerce
{
    public static function shippingFee(): string
    {
        $fee = config('commerce.demo_shipping_fee');
        abort_unless(is_string($fee), 503);
        try {
            return Money::fromMinorUnits(Money::toMinorUnits($fee));
        } catch (InvalidArgumentException) {
            abort(503);
        }
    }
}
