<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 2- Inheritance
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

// Two food items (one not expired, one expired), an electronic item and a smartphone
$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
foreach (['Rice' => $rice, 'Milk' => $milk] as $label => $food) {
    echo "$label expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

// applyDiscount() is inherited from Product
$phone->applyDiscount(10);
echo "After 10% off: {$phone->getSummary()}\n";
echo "Phone SKU: {$phone->getSku()}, price: {$phone->getPrice()}\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Bad discount: {$e->getMessage()}\n";
}

echo 'Phone is a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(get_parent_class($phone)) . PHP_EOL;