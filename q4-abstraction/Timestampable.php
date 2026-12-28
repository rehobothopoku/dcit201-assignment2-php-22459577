<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 4- Abstraction
declare(strict_types=1);

namespace q4;
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}