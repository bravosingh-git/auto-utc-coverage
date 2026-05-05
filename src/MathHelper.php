<?php

declare(strict_types=1);

class MathHelper
{
    public static function power(int $base, int $exponent): int
    {
        return $base ** $exponent;
    }

    public static function factorial(int $n): int
    {
        if ($n < 0) {
            throw new InvalidArgumentException('Factorial of negative number is not defined.');
        }
        if ($n === 0 || $n === 1) {
            return 1;
        }
        return $n * self::factorial($n - 1);
    }
}
