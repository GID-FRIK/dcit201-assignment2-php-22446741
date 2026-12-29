<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 4: Abstraction
*/

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$students = [
    [
        'Student ID' => '22446741',
        'Name' => 'Angelina',
        'Score' => 85
    ],
    [
        'Student ID' => '22446742',
        'Name' => 'Ama',
        'Score' => 78
    ],
    [
        'Student ID' => '22446743',
        'Name' => 'Kofi',
        'Score' => 92
    ]
];

$csvExporter = new CsvExporter('Student Scores Report', '2026-12-29');
$markdownExporter = new MarkdownExporter('Student Scores Report', '2026-12-29');

echo "CSV REPORT\n";
echo $csvExporter->export($students);

echo "\n\nMARKDOWN REPORT\n";
echo $markdownExporter->export($students);

echo "\n\nSAVING REPORTS\n";

$csvPath = saveReport($csvExporter, $students, 'student-scores');
$markdownPath = saveReport($markdownExporter, $students, 'student-scores');

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

echo "\nTESTING ABSTRACT CLASS\n";

try {
    $report = new ReportExporter('Test Report', '2026-12-29');
} catch (Error $error) {
    echo "Correct: ReportExporter cannot be instantiated because it is abstract.\n";
}

echo "\nQuestion 4 tests completed.\n";