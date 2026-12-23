<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
