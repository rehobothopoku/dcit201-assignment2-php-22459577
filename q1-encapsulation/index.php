<?php
//Name: Esek-Rehoboth Opoku
//Student ID:22459577
//Question 1- Encapsulation
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'accepted' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

show('DCIT 201 = 82', $record->addScore('DCIT 201', 82));
show('DCIT 203 = 74.5', $record->addScore('DCIT 203', 74.5));
show('MATH 223 = 44', $record->addScore('MATH 223', 44));
show('DCIT 205 = 101', $record->addScore('DCIT 205', 101));
show('DCIT 205 = -1', $record->addScore('DCIT 205', -1));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201 = 60', $record->addScore('dcit201', 60));

echo "Courses: {$record->getCourseCount()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

$record->setName('  Ama K. Mensah ');
echo "New name: {$record->getName()}\n";

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Change ID: {$e->getMessage()}\n";
}