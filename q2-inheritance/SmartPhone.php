<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 2

require_once __DIR__ . '/ElectronicItem.php';

final class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        int $warrantyMonths,
        private readonly string $operatingSystem
    ) {
        if (trim($operatingSystem) === '') {
            throw new InvalidArgumentException('Operating system must not be empty.');
        }

        parent::__construct($sku, $name, $price, $warrantyMonths);
    }

    public function getDetails(): string
    {
        return parent::getDetails() . " - {$this->operatingSystem}";
    }
}
