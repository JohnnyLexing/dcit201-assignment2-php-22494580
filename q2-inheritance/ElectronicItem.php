<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 2

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        protected int $warrantyMonths
    ) {
        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months must not be negative.');
        }

        parent::__construct($sku, $name, $price);
    }

    public function getDetails(): string
    {
        return parent::getDetails() . " - {$this->warrantyMonths}-month warranty";
    }
}
