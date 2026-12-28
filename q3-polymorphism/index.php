<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 3- Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

printf("Total fees: GHS %.2f\n", $totalFees);

foreach (['12345', '1241234567', '02412345678'] as $badPhone) {
    try {
        new MobileMoney(Network::Telecel, $badPhone);
    } catch (InvalidArgumentException $e) {
        echo "Rejected $badPhone: {$e->getMessage()}\n";
    }
}