<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$milk = new FoodItem('Evaporated Milk', 18.50, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 250.00, 'EL-101', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 4500.00, 'SP-201', 24, 256);

echo "=== Product Summaries ===\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "=== Expiry Checks (Today: {$today}) ===\n";
echo "Is Jasmine Rice expired? " . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Is Evaporated Milk expired? " . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n\n";

echo "=== Discount on SmartPhone (10% off) ===\n";
$phone->applyDiscount(10);
echo "Updated Phone Summary: " . $phone->getSummary() . "\n\n";

echo "=== Inheritance Verification ===\n";
echo "SmartPhone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'True' : 'False') . "\n";
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? 'True' : 'False') . "\n";
echo "Direct parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
