<?php

declare(strict_types=1);

class Calculator
{
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public function divide(float $a, float $b): float
    {
        if ($b === 0.0) {
            throw new InvalidArgumentException('Division by zero is not allowed.');
        }

        return $a / $b;
    }

    public function modulo(int $a, int $b): int
    {
        if ($b === 0) {
            throw new InvalidArgumentException('Modulo by zero is not allowed.');
        }

        return $a % $b;
    }
}

if (PHP_SAPI === 'cli' && basename(__FILE__) === basename($_SERVER['argv'][0])) {
    $calculator = new Calculator();
    $operation = $argv[1] ?? 'add';
    $a = isset($argv[2]) ? (float) $argv[2] : 0.0;
    $b = isset($argv[3]) ? (float) $argv[3] : 0.0;

    try {
        switch ($operation) {
            case 'add':
                $result = $calculator->add($a, $b);
                break;
            case 'subtract':
                $result = $calculator->subtract($a, $b);
                break;
            case 'multiply':
                $result = $calculator->multiply($a, $b);
                break;
            case 'divide':
                $result = $calculator->divide($a, $b);
                break;
            case 'modulo':
                $result = $calculator->modulo((int) $a, (int) $b);
                break;
            default:
                throw new InvalidArgumentException('Unknown operation: ' . $operation);
        }

        echo $result . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        fwrite(STDERR, 'Error: ' . $e->getMessage() . PHP_EOL);
        exit(1);
    }
}

if (PHP_SAPI !== 'cli') {
    $result = '';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $operation = $_POST['operation'] ?? 'add';
        $a = isset($_POST['a']) ? (float) $_POST['a'] : 0.0;
        $b = isset($_POST['b']) ? (float) $_POST['b'] : 0.0;

        $calculator = new Calculator();

        try {
            switch ($operation) {
                case 'add':
                    $result = $calculator->add($a, $b);
                    break;
                case 'subtract':
                    $result = $calculator->subtract($a, $b);
                    break;
                case 'multiply':
                    $result = $calculator->multiply($a, $b);
                    break;
                case 'divide':
                    $result = $calculator->divide($a, $b);
                    break;
                case 'modulo':
                    $result = $calculator->modulo((int) $a, (int) $b);
                    break;
                default:
                    throw new InvalidArgumentException('Unknown operation: ' . $operation);
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }

    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; }
        input, select, button { margin: 5px; padding: 8px; }
        .result { font-size: 1.2em; color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Simple Calculator</h1>
    <form method="post">
        <input type="number" name="a" step="any" placeholder="First number" required>
        <select name="operation">
            <option value="add">+</option>
            <option value="subtract">-</option>
            <option value="multiply">*</option>
            <option value="divide">/</option>
            <option value="modulo">%</option>
        </select>
        <input type="number" name="b" step="any" placeholder="Second number" required>
        <button type="submit">Calculate</button>
    </form>
    <div class="result">Result: $result</div>
    <div class="error">$error</div>
</body>
</html>
HTML;
}

// Test modification
