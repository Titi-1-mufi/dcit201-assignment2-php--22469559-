<?php
declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q3 polymorphism
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}