<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 4- Abstraction
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}