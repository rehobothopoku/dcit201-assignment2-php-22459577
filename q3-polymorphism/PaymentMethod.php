<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 3- Polymorphism
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}