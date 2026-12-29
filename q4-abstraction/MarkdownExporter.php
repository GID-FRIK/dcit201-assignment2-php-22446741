<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 4: Abstraction
*/

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = '# ' . $this->title . "\n\n";

        $output .= '| ' . implode(' | ', $columns) . " |\n";
        $output .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map('strval', array_values($row))) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}