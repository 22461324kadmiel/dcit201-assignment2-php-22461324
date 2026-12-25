<?php
// Name: Tornyo Kadmiel Elikem | Student ID: 22461324 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Reports.php';

$rows = [
    ['Student' => 'Ama Mensah', 'ID' => '10912345', 'Score' => 85],
    ['Student' => 'Kofi Boateng', 'ID' => '10923456', 'Score' => 72],
    ['Student' => 'Esi Owusu', 'ID' => '10934567', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-25'),
    new MarkdownExporter('Lab Scores', '2026-12-25'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-25');
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}