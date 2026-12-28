<?php
// Dennis Adorku
// 22438936
// q1
declare(strict_types=1);

require 'StudentRecord.php';

$record = new StudentRecord('12345678', '  Ama Mensah ');
echo "{$record->studentId}: {$record->getName()}\n";
echo 'Average with no scores: ' . $record->getAverage() . "\n";

$tests = [['DCIT 201', 82], ['MATH 121', 67.5], ['UGRC 110', 74],
          ['STAT 111', 120], ['DCIT 201', 50], ['dcit201', 60]];

foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo 'Courses: ' . $record->getCourseCount() . "\n";
echo 'Average: ' . $record->getAverage() . "\n";
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . "\n";

foreach (['DCIT 201', 'MATH 121', 'UGRC 110', 'PHIL 101'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
