<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 1: Encapsulation (Student Academic Record)
 */
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function yesNo(bool $value): string
{
    return $value ? 'true' : 'false';
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";

echo "--- Adding scores ---\n";
echo 'DCIT 201, 85 (expect true): ' . yesNo($record->addScore('DCIT 201', 85)) . "\n";
echo 'DCIT 203, 72.5 (expect true): ' . yesNo($record->addScore('DCIT 203', 72.5)) . "\n";
echo 'MATH 223, 44 (expect true): ' . yesNo($record->addScore('MATH 223', 44)) . "\n";
echo 'Score above 100 (expect false): ' . yesNo($record->addScore('DCIT 207', 101)) . "\n";
echo 'Score below 0 (expect false): ' . yesNo($record->addScore('DCIT 207', -1)) . "\n";
echo 'Duplicate course (expect false): ' . yesNo($record->addScore('DCIT 201', 90)) . "\n";
echo 'Badly formatted code (expect false): ' . yesNo($record->addScore('dcit201', 70)) . "\n";

echo "--- Results ---\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Score for DCIT 203: {$record->getScore('DCIT 203')}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'DCIT 999'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

echo "--- Errors that should be caught ---\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}
try {
    new StudentRecord('123', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}\n";
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}
