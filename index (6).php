<?php
declare(strict_types=1);

// Name: Rosa Adzo Mifetu Apaloo
// Student ID: 22447940
// Question: 1 - Encapsulation test

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', 'Rosa Adzo Mifetu Apaloo');
echo "Student: " . $record->getName() . PHP_EOL;
echo "Add DCIT 201: " . ($record->addScore("DCIT 201", 91.0) ? "accepted" : "rejected") . PHP_EOL;
echo "Add DCIT 203: " . ($record->addScore("DCIT 203", 73.0) ? "accepted" : "rejected") . PHP_EOL;
echo "Add DCIT 205: " . ($record->addScore("DCIT 205", 59.0) ? "accepted" : "rejected") . PHP_EOL;

echo "Score above 100: " . ($record->addScore('DCIT 207', 105.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo "Duplicate course: " . ($record->addScore('DCIT 201', 70.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo "Bad course code: " . ($record->addScore('dcit201', 70.0) ? 'accepted' : 'rejected') . PHP_EOL;
echo "Course count: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . number_format($record->getAverage(), 2) . PHP_EOL;
echo "Grade for DCIT 201: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "Grade for DCIT 203: " . $record->getGrade('DCIT 203') . PHP_EOL;
echo "Grade for missing course: " . $record->getGrade('DCIT 299') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: " . $error->getMessage() . PHP_EOL;
}
try {
    $unused = $record->scores;
} catch (Error $error) {
    echo "Private scores protected: " . $error->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '87654321';
} catch (Error $error) {
    echo "Readonly ID protected: " . $error->getMessage() . PHP_EOL;
}

