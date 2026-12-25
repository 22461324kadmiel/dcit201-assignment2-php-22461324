<?php
// Name: Tornyo Kadmiel Elikem | Student ID: 22461324 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10912345', '  Ama Mensah  ');
echo "Name: {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

$tests = [
    ['DCIT 201', 85], ['DCIT 203', 72.5], ['MATH 223', 79.5],
    ['DCIT 205', 105], ['DCIT 201', 60], ['dcit201', 50],
];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

// These should all fail
try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}