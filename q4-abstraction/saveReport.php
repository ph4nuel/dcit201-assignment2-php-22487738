<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 4: Abstraction (Report Exporters)
 */
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

// Accepts any Exportable, so it works with every export format
function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}
