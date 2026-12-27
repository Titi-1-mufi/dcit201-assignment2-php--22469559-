<?php

declare(strict_types=1);
//Nantogmah Mufida Maltiti
//22469559
//q4 abstraction


require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/Savereport.php';

$scores = [
    ['Student' => 'Ama Mensah', 'Lab 1' => 18, 'Lab 2' => 19, 'Total' => 37],
    ['Student' => 'Kwame Boateng', 'Lab 1' => 15, 'Lab 2' => 17, 'Total' => 32],
    ['Student' => 'Efua Owusu', 'Lab 1' => 20, 'Lab 2' => 18, 'Total' => 38],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-27';

$csvExporter = new CsvExporter($title, $date);
$mdExporter = new MarkdownExporter($title, $date);

echo " CSV EXPORT \n";
echo $csvExporter->export($scores) . "\n";

echo " MARKDOWN EXPORT \n";
echo $mdExporter->export($scores) . "\n";

$csvPath = saveReport($csvExporter, $scores, 'lab_scores');
$mdPath = saveReport($mdExporter, $scores, 'lab_scores');

echo "Saved CSV: {$csvPath}\n";
echo "Saved Markdown: {$mdPath}\n\n";

try {
    // @phpstan-ignore-next-line
    $invalid = new ReportExporter($title, $date);
} catch (Throwable $e) {
    echo "Expected error instantiating ReportExporter: " . $e->getMessage() . "\n";
}