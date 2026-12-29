
<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 3: Polymorphism
*/

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . PHP_EOL
        . "Amount: GHS " . number_format($amount, 2) . PHP_EOL
        . "Fee: GHS " . number_format($fee, 2) . PHP_EOL
        . "Total: GHS " . number_format($total, 2) . PHP_EOL;
}
