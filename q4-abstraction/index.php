<?php
declare(strict_types=1);

// Name: Rosa Adzo Mifetu Apaloo
// Student ID: 22447940
// Question: 4 - Abstraction test

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama', 'Course' => 'DCIT 201', 'Score' => 86],
    ['Student' => 'Kojo', 'Course' => 'DCIT 203', 'Score' => 74],
    ['Student' => 'Esi', 'Course' => 'DCIT 205', 'Score' => 68],
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-28');

echo "CSV REPORT" . PHP_EOL . $csv->export($rows) . PHP_EOL . PHP_EOL;
echo "MARKDOWN REPORT" . PHP_EOL . $markdown->export($rows) . PHP_EOL;

echo "Saved CSV: " . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo "Saved Markdown: " . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Invalid', '2026-12-28');
} catch (Error $error) {
    echo "Abstract class cannot be instantiated: " . $error->getMessage() . PHP_EOL;
}

