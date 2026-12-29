<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 1: Encapsulation Testing
*/

require_once 'StudentRecord.php';

// Create student record
$student = new StudentRecord("22446741", "Angelina Doku");

echo "STUDENT ACADEMIC RECORD\n";
echo "Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

// Add valid scores
echo "Adding valid scores:\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 76.0));
var_dump($student->addScore("DCIT 203", 68.0));
var_dump($student->addScore("DCIT 204", 52.0));

// Test invalid scores
echo "\nTesting invalid entries:\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 205", 110.0));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

echo "Bad course code: ";
var_dump($student->addScore("dcit201", 80.0));

// Display results
echo "\nTotal courses: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";

// Display grades
echo "\nGrades:\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";

// Test empty name
echo "\nTesting empty name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test private scores
echo "\nTesting private scores:\n";

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Error: Cannot access private scores.\n";
}

// Test readonly student ID
echo "\nTesting readonly student ID:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}