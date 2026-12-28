<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 4: Abstraction (Report Exporters)
 */
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // Each format must supply its own version of these two methods
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count | " . $this->stamp($this->date) . "\n";
    }

    // final: every format follows the same steps in the same order
    final public function export(array $rows): string
    {
        // The keys of the first row are the column names
        $output = $this->formatHeader(array_keys($rows[0] ?? []));
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows));
    }
}
