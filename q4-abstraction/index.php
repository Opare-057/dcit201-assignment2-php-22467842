<?php
// Name: Wilson Oparebea Kumi | Student ID: 22467842 | Question 4
declare(strict_types=1);

require __DIR__ . '/exporters.php';
chdir(__DIR__); // so the output folder is created inside this question's folder

$rows = [
    ['Student ID' => '22467842', 'Name' => 'Wilson Kumi', 'Score' => 85],
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 78],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];
foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
