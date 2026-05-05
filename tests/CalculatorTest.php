<?php
/*
 * This file is part of the Calculator package.
 *
 * Unit test case written for \index.php
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    public function testAddReturnsSum(): void
    {
        $this->assertSame(5.0, $this->calculator->add(2.0, 3.0));
        $this->assertSame(-1.0, $this->calculator->add(2.0, -3.0));
    }

    public function testSubtractReturnsDifference(): void
    {
        $this->assertSame(2.0, $this->calculator->subtract(5.0, 3.0));
        $this->assertSame(8.0, $this->calculator->subtract(5.0, -3.0));
    }

    public function testMultiplyReturnsProduct(): void
    {
        $this->assertSame(15.0, $this->calculator->multiply(3.0, 5.0));
        $this->assertSame(-6.0, $this->calculator->multiply(2.0, -3.0));
    }

    public function testDivideReturnsQuotient(): void
    {
        $this->assertSame(2.0, $this->calculator->divide(10.0, 5.0));
        $this->assertSame(-2.5, $this->calculator->divide(5.0, -2.0));
    }

    public function testDivideByZeroThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Division by zero is not allowed.');

        $this->calculator->divide(10.0, 0.0);
    }

    public function testModuloReturnsRemainder(): void
    {
        $this->assertSame(1, $this->calculator->modulo(10, 3));
        $this->assertSame(0, $this->calculator->modulo(10, 5));
    }

    public function testModuloByZeroThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Modulo by zero is not allowed.');

        $this->calculator->modulo(10, 0);
    }
}
