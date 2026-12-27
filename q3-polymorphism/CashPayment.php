<?php
declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q3 polymorphism
require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}