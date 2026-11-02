<?php

namespace Tests\Unit;

use App\Support\Money;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_order_totals_support_large_exact_amounts_without_widening_product_limits(): void
    {
        $this->assertSame(999999999, Money::toMinorUnits('9999999.99'));
        $this->assertSame('24000100.00', Money::fromMinorUnits(2400010000));
        $this->assertSame(2400010000, Money::toMinorUnits('24000100.00', 12));
        $this->assertSame('RM 24,000,100.00', Money::format('24000100.00', 12));
        $this->assertSame('999999999999.99', Money::fromMinorUnits(99999999999999));
        $this->expectException(InvalidArgumentException::class);
        Money::toMinorUnits('10000000.00');
    }

    public function test_invalid_order_money_and_digit_limits_are_rejected(): void
    {
        foreach ([fn () => Money::fromMinorUnits(-1), fn () => Money::fromMinorUnits(100000000000000), fn () => Money::toMinorUnits('1', 13), fn () => Money::toMinorUnits('1', 0), fn () => Money::toMinorUnits('1000000000000', 12), fn () => Money::toMinorUnits('1e2', 12)] as $operation) {
            try {
                $operation();
                $this->fail('Invalid order amount accepted.');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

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
