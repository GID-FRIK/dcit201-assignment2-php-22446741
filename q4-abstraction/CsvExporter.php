<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 4: Abstraction
*/

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map('strval', array_values($row))) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}