<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

final class BankTransfer implements PaymentMethod
{
    public function getName(): string
    {
        return 'Bank transfer';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
