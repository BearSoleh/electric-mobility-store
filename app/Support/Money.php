<?php

namespace App\Support;

use InvalidArgumentException;

final class Money
{
    public static function toMinorUnits(string $amount, int $maxWholeDigits = 7): int
    {
        if ($maxWholeDigits < 1 || $maxWholeDigits > 12 || ! preg_match('/^\d{1,'.$maxWholeDigits.'}(?:\.\d{1,2})?$/D', $amount)) {
            throw new InvalidArgumentException('Use a non-negative amount within the supported limit, with up to two decimal places.');
        }
        [$whole,$fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    public static function fromMinorUnits(int $minor): string
    {
        if ($minor < 0 || $minor > 99999999999999) {
            throw new InvalidArgumentException('Amount is outside the supported order total range.');
        }

        return intdiv($minor, 100).'.'.str_pad((string) ($minor % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function format(string $amount, int $maxWholeDigits = 7): string
    {
        $minor = self::toMinorUnits($amount, $maxWholeDigits);

        return 'RM '.number_format(intdiv($minor, 100), 0, '.', ',').'.'.str_pad((string) ($minor % 100), 2, '0', STR_PAD_LEFT);
    }
}
