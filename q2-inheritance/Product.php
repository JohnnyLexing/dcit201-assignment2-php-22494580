<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 2

class Product
{
    public function __construct(
        private readonly string $sku,
        protected string $name,
        protected float $price
    ) {
        if (trim($sku) === '' || trim($name) === '') {
            throw new InvalidArgumentException('Product SKU and name must not be empty.');
        }

        if ($price < 0) {
            throw new InvalidArgumentException('Product price must not be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getDetails(): string
    {
        return sprintf('%s (SKU: %s) - GHS %.2f', $this->name, $this->getSku(), $this->price);
    }
}
