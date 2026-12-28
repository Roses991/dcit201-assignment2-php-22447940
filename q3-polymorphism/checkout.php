<?php
declare(strict_types=1);

// Name: Rosa Adzo Mifetu Apaloo
// Student ID: 22447940
// Question: 3 - Polymorphism checkout function

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        '%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f',
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

