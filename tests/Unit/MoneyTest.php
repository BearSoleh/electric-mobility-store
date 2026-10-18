<?php

namespace Tests\Unit;

use App\Support\Money;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_money_uses_exact_minor_units_and_consistent_rm_display(): void
    {
        foreach ([['0', 0, 'RM 0.00'], ['1200.05', 120005, 'RM 1,200.05'], ['9999999.99', 999999999, 'RM 9,999,999.99'], ['1.1', 110, 'RM 1.10']] as [$input,$minor,$display]) {
            $this->assertSame($minor, Money::toMinorUnits($input));
            $this->assertSame($display, Money::format($input));
        }
    }

    public function test_invalid_money_is_rejected_instead_of_silently_coerced(): void
    {
        foreach (['-1', '1.234', '1e3', '1,000', '10000000', 'NaN', '', ' 1'] as $input) {
            try {
                Money::toMinorUnits($input);
                $this->fail('Accepted invalid amount: '.$input);
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
