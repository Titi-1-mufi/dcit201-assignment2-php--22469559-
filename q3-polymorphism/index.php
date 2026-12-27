<?php
declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q3 polymorphism
require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(
    PaymentMethod $method,
    float $amount
): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f\nMethod: %s\nFee: GHS %.2f\nTotal: GHS %.2f\n",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0;

echo "CHECKOUT SYSTEM\n\n";

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);

    $totalFees += $payment->getFee(200.00);
}

echo "\nTotal fees: GHS "
    . number_format($totalFees, 2);

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "\n\nInvalid phone rejected: "
        . $e->getMessage();
}