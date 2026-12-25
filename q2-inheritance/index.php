<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$bread = new FoodItem('FOOD-001', 'Sugar Bread', 25.00, '2026-12-30');
$phone = new SmartPhone('TECH-101', 'iPhone 15', 7800.00, 12, 'iOS');

echo $bread->describe() . "\n";
echo 'Bread 10% off: ' . $bread->getDiscountedPrice(10) . "\n";
echo 'Bread SKU: ' . $bread->getSku() . "\n";

echo $phone->describe() . "\n";
echo 'Phone summary: ' . $phone->summary() . "\n";
echo 'Phone 5% off: ' . $phone->getDiscountedPrice(5) . "\n";

echo 'Phone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'yes' : 'no') . "\n";
echo 'Phone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Phone parent class: ' . get_parent_class($phone) . "\n";

try {
    new FoodItem('FOOD-002', 'Milk', -5.00, '2026-12-28');
} catch (Throwable $e) {
    echo 'Negative price rejected: ' . $e->getMessage() . "\n";
}