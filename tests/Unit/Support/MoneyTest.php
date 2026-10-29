<?php

namespace Tests\Unit\Support;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_normalizes_whole_amounts(): void
    {
        $this->assertSame('100.00', Money::normalize('100'));
        $this->assertSame('100.50', Money::normalize('100.5'));
        $this->assertSame('0.00', Money::normalize('0'));
    }

    public function test_it_sums_without_floating_point(): void
    {
        $this->assertSame('530.00', Money::sum(['450.00', '80.00']));
        $this->assertSame('0.30', Money::sum(['0.10', '0.20']));
    }

    public function test_it_formats_peso_amounts(): void
    {
        $this->assertSame('₱0.00', Money::formatPeso('0'));
        $this->assertSame('₱1,250.50', Money::formatPeso('1250.50'));
        $this->assertSame('$1,250.50', Money::format('1250.50', 'USD'));
        $this->assertSame('€1,250.50', Money::format('1250.50', 'EUR'));
        $this->assertSame(50, Money::heightPercent('50.00', 10000));
    }
}
