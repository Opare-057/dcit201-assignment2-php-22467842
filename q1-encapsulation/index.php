<?php
// Name: Wilson Oparebea Kumi | Student ID: 22467842 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

function report(string $label, bool $added): void
{
    echo $label . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('22467842', '  Wilson Oparebea Kumi  ');
echo $record->studentId . ' - ' . $record->getName() . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

report('DCIT 201, 85', $record->addScore('DCIT 201', 85));
report('DCIT 203, 76.5', $record->addScore('DCIT 203', 76.5));
report('MATH 223, 62', $record->addScore('MATH 223', 62));
report('CBAS 210, 105', $record->addScore('CBAS 210', 105));
report('DCIT 201 again', $record->addScore('DCIT 201', 90));
report('dcit201, 70', $record->addScore('dcit201', 70));

echo 'Score for DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('1234', 'Test');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
