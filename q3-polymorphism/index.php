<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): void
{
    if ($amount <= 0) {
        throw new InvalidArgumentException('Checkout amount must be greater than zero.');
    }

    $fee = $method->getFee($amount);
    printf(
        "%s: amount GHS %.2f, fee GHS %.2f, total GHS %.2f\n",
        $method->getName(),
        $amount,
        $fee,
        $amount + $fee
    );
}

$amount = 250.00;
$methods = [
    new MobileMoney(Network::MTN),
    new CardPayment(),
    new CashPayment(),
    new BankTransfer(),
];

echo "Checkout options\n";
foreach ($methods as $method) {
    checkout($method, $amount);
}
