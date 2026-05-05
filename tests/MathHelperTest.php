<?php

/**
 * Unit test cases for: src/MathHelper.php
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/MathHelper.php';

final class MathHelperTest extends TestCase
{
    public function testPowerReturnsCorrectResult(): void
    {
        $this->assertSame(8, MathHelper::power(2, 3));
        $this->assertSame(1, MathHelper::power(5, 0));
        $this->assertSame(27, MathHelper::power(3, 3));
    }

    public function testFactorialReturnsCorrectResult(): void
    {
        $this->assertSame(1, MathHelper::factorial(0));
        $this->assertSame(1, MathHelper::factorial(1));
        $this->assertSame(6, MathHelper::factorial(3));
        $this->assertSame(120, MathHelper::factorial(5));
    }

    public function testFactorialNegativeThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Factorial of negative number is not defined.');

        MathHelper::factorial(-1);
    }
}
