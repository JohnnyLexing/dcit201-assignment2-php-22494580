<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22494580', 'John Fofie Junior');
$student->addScore('DCIT 201', 85.0);
$student->addScore('MATH 121', 78.5);
$student->addScore('STAT 111', 91.0);

echo "Student record\n";
echo "Student ID: {$student->studentId}\n";
echo $student->getSummary() . "\n";
echo "Scores:\n";

foreach ($student->getScores() as $courseCode => $score) {
    printf("  %s: %.1f%%\n", $courseCode, $score);
}
