<?php
// Name: RAZAK RAKIB | Student ID: 22491036 | Question 4

require_once 'exporters.php';

$rows = [
    ['ID' => '22000001', 'Name' => 'Ama Mensah', 'Score' => 84],
    ['ID' => '22000002', 'Name' => 'Kofi Boateng', 'Score' => 71],
    ['ID' => '22000003', 'Name' => 'Efua Asante', 'Score' => 66],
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
    new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
