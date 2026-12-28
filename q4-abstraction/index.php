<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 4- Abstraction
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['ID' => '12345678', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '23456789', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '34567890', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', $date),
    new MarkdownExporter('DCIT 201 Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}