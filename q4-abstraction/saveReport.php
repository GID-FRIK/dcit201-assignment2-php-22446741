<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 4: Abstraction
*/

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . '/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}