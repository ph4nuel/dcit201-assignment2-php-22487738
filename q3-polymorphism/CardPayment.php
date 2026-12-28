<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private const FEE_RATE = 0.025; // 2.5%

    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        // substr with -4 takes the last 4 characters
        return 'Card (**** ' . substr($this->cardNumber, -4) . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * self::FEE_RATE;
    }
}
