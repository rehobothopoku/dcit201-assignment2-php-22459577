<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 2- Inheritance
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
    }

    // Y-m-d strings sort in date order, so they can be compared directly.
    // An item is still good on its expiry date.
    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }

    public function getSku(): string
    {
        return 'x';
    }
}