<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 4

require_once __DIR__ . '/ReportExporter.php';

final class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . "\n\n";
        $header .= '| ' . implode(' | ', array_map($this->escapeCell(...), $columns)) . " |\n";
        $header .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map($this->escapeCell(...), array_values($row))) . ' |';
    }

    protected function formatFooter(): string
    {
        return "\n---\n\n_" . $this->stamp($this->date) . '_';
    }

    private function escapeCell(string|int|float $value): string
    {
        return str_replace(["|", "\r", "\n"], ["\\|", ' ', ' '], (string) $value);
    }
}
