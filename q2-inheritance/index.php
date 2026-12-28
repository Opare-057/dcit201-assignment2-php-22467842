<?php
// Name: Wilson Oparebea Kumi | Student ID: 22467842 | Question 2
declare(strict_types=1);

require __DIR__ . '/products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 18, 'FD-002', '2026-11-15');
$iron = new ElectronicItem('Electric Iron', 150, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 1800, 'PH-001', 24, 128);

foreach ([$rice, $milk, $iron, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-28';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? ' is expired' : ' is not expired') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'New price: ' . number_format($phone->getPrice(), 2) . PHP_EOL;

echo 'Phone instanceof Product: ' . var_export($phone instanceof Product, true) . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(get_parent_class($phone)) . PHP_EOL;
