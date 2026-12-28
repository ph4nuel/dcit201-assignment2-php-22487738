<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 2: Inheritance (Campus Shop Products)
 */
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A16', 2500.00, 'PH-001', 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "--- Expiry check ---\n";
$today = '2026-12-28'; // fixed so the output is the same on every run
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()} on $today: " . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

echo "--- 10% discount on the phone ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "150% discount rejected: {$e->getMessage()}\n";
}

echo "--- Is a SmartPhone a Product? ---\n";
echo 'instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class('ElectronicItem') . "\n";
