<?php
// Dennis Adorku 
// 22438936
// q4
declare(strict_types=1);

require 'reports.php';

$rows = [
    ['id' => '11111111', 'name' => 'Ama Mensah', 'score' => 85],
    ['id' => '22222222', 'name' => 'Kofi Boateng', 'score' => 72],
    ['id' => '33333333', 'name' => 'Esi Owusu', 'score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', date('Y-m-d')),
    new MarkdownExporter('Lab Scores', date('Y-m-d')),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', date('Y-m-d'));
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
