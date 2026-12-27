<?php
declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q1 encapsulation

require_once 'StudentRecord.php';

$student = new StudentRecord("12345678", "Ama Mensah");

echo "Student ID: " . $student->studentId . "\n";
echo "Name: " . $student->getName() . "\n";

echo "\nADDING SCORES\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 123", 75));

echo "Invalid score: ";
var_dump($student->addScore("DCIT 202", 105));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));

echo "Invalid course code: ";
var_dump($student->addScore("DCIT201", 80));

echo "\nAverage: " . $student->getAverage();
echo "\nCourse count: " . $student->getCourseCount();

echo "\nDCIT 201 Grade: "
    . $student->getGrade("DCIT 201");

echo "\nUnrecorded course: "
    . $student->getGrade("DCIT 203");

try {
    $student->setName(" ");
} catch (InvalidArgumentException $e) {
    echo "\nEmpty name rejected: " . $e->getMessage();
}

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "\nStudent ID cannot be changed.";
}

try {
    $student->scores["DCIT 201"] = 90;
} catch (Error $e) {
    echo "\nPrivate scores cannot be accessed.";
}