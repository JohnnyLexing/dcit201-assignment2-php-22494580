<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 2

require_once __DIR__ . '/Product.php';

final class FoodItem extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        private readonly DateTimeImmutable $expiryDate
    ) {
        parent::__construct($sku, $name, $price);
    }

    public function getDetails(): string
    {
        return parent::getDetails() . ' - expires ' . $this->expiryDate->format('Y-m-d');
    }
}
