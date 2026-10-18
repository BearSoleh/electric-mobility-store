<?php

namespace App\Support;

use InvalidArgumentException;

final class Money
{
    public static function toMinorUnits(string $amount): int
    {
        if (! preg_match('/^\d{1,7}(?:\.\d{1,2})?$/D', $amount)) {
            throw new InvalidArgumentException('Use an amount from 0 to 9,999,999.99 with up to two decimal places.');
        }
        [$whole,$fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    public static function format(string $amount): string
    {
        $minor = self::toMinorUnits($amount);

        return 'RM '.number_format(intdiv($minor, 100), 0, '.', ',').'.'.str_pad((string) ($minor % 100), 2, '0', STR_PAD_LEFT);
    }
}
