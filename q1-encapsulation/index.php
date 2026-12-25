<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22459513', '  Jeroen Nii Atchere Cobblah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

echo 'Valid DCIT 201 (84.5): ' . ($record->addScore('DCIT 201', 84.5) ? 'added' : 'rejected') . "\n";
echo 'Valid STAT 112 (72.0): ' . ($record->addScore('STAT 112', 72.0) ? 'added' : 'rejected') . "\n";
echo 'Score > 100 (105.0): ' . ($record->addScore('DCIT 202', 105.0) ? 'added' : 'rejected') . "\n";
echo 'Duplicate DCIT 201: ' . ($record->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . "\n";
echo 'Bad format (dcit201): ' . ($record->addScore('dcit201', 80.0) ? 'added' : 'rejected') . "\n";

echo 'Course count: ' . $record->getCourseCount() . "\n";
echo 'Average: ' . $record->getAverage() . "\n";
echo 'Grade DCIT 201: ' . $record->getGrade('DCIT 201') . "\n";
echo 'Grade STAT 112: ' . $record->getGrade('STAT 112') . "\n";
echo 'Grade DCIT 999: ' . $record->getGrade('DCIT 999') . "\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . "\n";
}

try {
    // @phpstan-ignore-next-line
    $record->scores;
} catch (Throwable $e) {
    echo '$scores blocked: ' . $e->getMessage() . "\n";
}

try {
    // @phpstan-ignore-next-line
    $record->studentId = '11112222';
} catch (Throwable $e) {
    echo '$studentId immutable: ' . $e->getMessage() . "\n";
}