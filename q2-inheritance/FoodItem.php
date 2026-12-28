<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 2: Inheritance (Campus Shop Products)
 */
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate // Y-m-d, e.g. 2027-06-30
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Y-m-d dates sort correctly as text, so they can be compared directly.
    // The item is still good on the expiry date itself.
    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}
