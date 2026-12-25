<?php
// Name: Tornyo Kadmiel Elikem | Student ID: 22461324 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$tv = new ElectronicItem('LED TV 43 inch', 2500, 'EL-001', 24);
$phone = new SmartPhone('Galaxy A15', 1800, 'PH-001', 12, 128);

foreach ([$rice, $milk, $tv, $phone] as $item) {
    echo $item->getSummary() . "\n";
}

$today = '2026-12-25';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? ' is expired' : ' is not expired') . "\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}\n";

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";