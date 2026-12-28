<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 3- Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}