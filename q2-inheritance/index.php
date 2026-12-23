<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$products = [
    new FoodItem('FOOD-001', 'Ghanaian cocoa powder', 42.50, new DateTimeImmutable('2027-06-30')),
    new SmartPhone('ELEC-014', 'Smartphone X', 3499.99, 24, 'Android 16'),
];

echo "Product catalogue\n";
foreach ($products as $product) {
    echo $product->getDetails() . "\n";
}
