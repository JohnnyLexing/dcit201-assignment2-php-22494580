<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 1

final class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private readonly string $studentName
    ) {
        if (trim($studentId) === '' || trim($studentName) === '') {
            throw new InvalidArgumentException('Student ID and name must not be empty.');
        }
    }

    public function addScore(string $courseCode, float $score): void
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/D', $courseCode)) {
            throw new InvalidArgumentException('Course codes must use the format "DCIT 201".');
        }

        if ($score < 0 || $score > 100) {
            throw new InvalidArgumentException('A score must be between 0 and 100.');
        }

        if (array_key_exists($courseCode, $this->scores)) {
            throw new InvalidArgumentException("A score for {$courseCode} has already been added.");
        }

        $this->scores[$courseCode] = $score;
    }

    /** @return array<string, float> */
    public function getScores(): array
    {
        return $this->scores;
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return array_sum($this->scores) / count($this->scores);
    }

    public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - average: %.2f%%",
            $this->studentName,
            $this->studentId,
            $this->getAverage()
        );
    }
}
