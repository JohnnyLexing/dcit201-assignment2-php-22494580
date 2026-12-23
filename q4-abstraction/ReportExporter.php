<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 4

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    /**
     * @param list<array<string, string|int|float>> $rows
     */
    public function __construct(
        protected readonly string $title,
        protected readonly string $date,
        protected readonly array $rows
    ) {
        if (trim($title) === '' || trim($date) === '') {
            throw new InvalidArgumentException('Report title and date must not be empty.');
        }

        if ($rows === []) {
            throw new InvalidArgumentException('A report must contain at least one row.');
        }

        $columns = array_keys($rows[0]);
        if ($columns === []) {
            throw new InvalidArgumentException('Report rows must contain at least one column.');
        }

        foreach ($rows as $row) {
            if (array_keys($row) !== $columns) {
                throw new InvalidArgumentException('Every report row must have the same columns in the same order.');
            }
        }
    }

    final public function export(): string
    {
        $columns = array_keys($this->rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($this->rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter();

        return implode("\n", $lines) . "\n";
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract protected function formatFooter(): string;
}
