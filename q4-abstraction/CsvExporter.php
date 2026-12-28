<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 4: Abstraction (Report Exporters)
 */
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
