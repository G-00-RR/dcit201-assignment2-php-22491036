<?php
// Name: Razak Rakib | Student ID: 22491036 | Question 1

require_once 'StudentRecord.php';

function show(string $label, mixed $value): void
{
    echo $label . ': ' . var_export($value, true) . PHP_EOL;
}

$record = new StudentRecord('22491036', '  Ama Mensah  ');
show('Name', $record->getName());
show('Average with no scores', $record->getAverage());
show('Add DCIT 201', $record->addScore('DCIT 201', 84));
show('Add DCIT 203', $record->addScore('DCIT 203', 77.5));
show('Add MATH 223', $record->addScore('MATH 223', 62));
show('Score above 100 (should fail)', $record->addScore('DCIT 205', 105));
show('Duplicate course (should fail)', $record->addScore('DCIT 201', 50));
show('Bad course code (should fail)', $record->addScore('dcit201', 50));
show('Courses', $record->getCourseCount());
show('Average', $record->getAverage());
show('Grade DCIT 201', $record->getGrade('DCIT 201'));
show('Grade DCIT 203', $record->getGrade('DCIT 203'));
show('Grade MATH 223', $record->getGrade('MATH 223'));
show('Grade STAT 111', $record->getGrade('STAT 111'));

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Outside access blocked: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Change blocked: ' . $e->getMessage() . PHP_EOL;
}
