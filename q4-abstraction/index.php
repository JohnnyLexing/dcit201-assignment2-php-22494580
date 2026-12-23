<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 4

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $exporter, string $basename, string $directory): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+$/D', $basename)) {
        throw new InvalidArgumentException('The report basename may contain only letters, numbers, "_" and "-".');
    }

    if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
        throw new RuntimeException("Unable to create report output directory: {$directory}");
    }

    $path = rtrim($directory, DIRECTORY_SEPARATOR)
        . DIRECTORY_SEPARATOR
        . $basename
        . '.'
        . $exporter->getFileExtension();
    $bytesWritten = file_put_contents($path, $exporter->export(), LOCK_EX);

    if ($bytesWritten === false) {
        throw new RuntimeException("Unable to write report file: {$path}");
    }

    return $path;
}

$rows = [
    ['Course' => 'DCIT 201', 'Score' => 85, 'Grade' => 'A'],
    ['Course' => 'MATH 121', 'Score' => 78.5, 'Grade' => 'B+'],
    ['Course' => 'STAT 111', 'Score' => 91, 'Grade' => 'A'],
];
$date = date('Y-m-d');
$outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
$exporters = [
    new CsvExporter('Student Score Report', $date, $rows),
    new MarkdownExporter('Student Score Report', $date, $rows),
];

echo "Saved reports:\n";
foreach ($exporters as $exporter) {
    $path = saveReport($exporter, 'student-score-report', $outputDirectory);
    echo '  output/' . basename($path) . "\n";
}
