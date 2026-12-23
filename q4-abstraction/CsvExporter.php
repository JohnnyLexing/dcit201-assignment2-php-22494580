<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 4

require_once __DIR__ . '/ReportExporter.php';

final class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatCsvRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->formatCsvRow(array_values($row));
    }

    protected function formatFooter(): string
    {
        return $this->formatCsvRow([$this->stamp($this->date)]);
    }

    /** @param list<string|int|float> $values */
    private function formatCsvRow(array $values): string
    {
        return implode(',', array_map(
            static fn (string|int|float $value): string =>
                '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        ));
    }
}
