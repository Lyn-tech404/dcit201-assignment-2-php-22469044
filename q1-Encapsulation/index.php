<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

require_once 'StudentRecord.php';

try {
    $invalidStudent = new StudentRecord('1234', 'Ama Boateng');
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: " . $e->getMessage() . "\n\n";
}

$student = new StudentRecord('22469044', '  Kwame Mensah  ');
echo "Student: " . $student->getName() . " (ID: " . $student->studentId . ")\n";
echo "Initial Average (no scores): " . $student->getAverage() . "\n\n";

echo "Adding DCIT 201 (85.5): " . ($student->addScore('DCIT 201', 85.5) ? 'Success' : 'Failed') . "\n";
echo "Adding DCIT 203 (74.0): " . ($student->addScore('DCIT 203', 74.0) ? 'Success' : 'Failed') . "\n";
echo "Adding MATH 223 (62.5): " . ($student->addScore('MATH 223', 62.5) ? 'Success' : 'Failed') . "\n\n";

echo "Adding score > 100 (105): " . ($student->addScore('DCIT 205', 105) ? 'Success' : 'Failed') . "\n";
echo "Adding duplicate course (DCIT 201): " . ($student->addScore('DCIT 201', 90) ? 'Success' : 'Failed') . "\n";
echo "Adding bad format (dcit201): " . ($student->addScore('dcit201', 80) ? 'Success' : 'Failed') . "\n\n";

echo "Score for DCIT 201: " . ($student->getScore('DCIT 201') ?? 'Not found') . "\n";
echo "Score for PHYS 101: " . ($student->getScore('PHYS 101') ?? 'Not found') . "\n";
echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n\n";

echo "Grade for DCIT 201: " . $student->getGrade('DCIT 201') . "\n";
echo "Grade for DCIT 203: " . $student->getGrade('DCIT 203') . "\n";
echo "Grade for MATH 223: " . $student->getGrade('MATH 223') . "\n";
echo "Grade for PHYS 101: " . $student->getGrade('PHYS 101') . "\n\n";

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    $scoresProp = 'scores';
    $scores = $student->$scoresProp;
} catch (Error $e) {
    echo "Direct \$scores access blocked: " . $e->getMessage() . "\n";
}

try {
    $idProp = 'studentId';
    $student->$idProp = '11111111';
} catch (Error $e) {
    echo "Modifying \$studentId blocked: " . $e->getMessage() . "\n";
}
