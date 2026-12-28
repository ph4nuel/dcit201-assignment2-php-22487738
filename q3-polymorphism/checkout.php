<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// Works with any PaymentMethod: it never checks which class it was given
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        'GHS %.2f by %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
