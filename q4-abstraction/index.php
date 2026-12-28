<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 4: Abstraction (Report Exporters)
 */
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10987654', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10987655', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10987656', 'Name' => 'Efua Darko', 'Score' => 64],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "--- CSV ---\n";
echo $csv->export($rows);

echo "--- Markdown ---\n";
echo $markdown->export($rows);

echo "--- Saved files ---\n";
echo saveReport($csv, $rows, 'lab-scores') . "\n";
echo saveReport($markdown, $rows, 'lab-scores') . "\n";

echo "--- Abstract class ---\n";
try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
