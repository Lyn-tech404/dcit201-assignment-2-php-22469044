<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $relativePath = "output/{$basename}." . $e->getFileExtension();
    $fullPath = $dir . DIRECTORY_SEPARATOR . "{$basename}." . $e->getFileExtension();

    file_put_contents($fullPath, $e->export($rows) . "\n");

    return $relativePath;
}

$scores = [
    ['Student ID' => '22469044', 'Name' => 'Kwame Mensah', 'Score' => 85.5],
    ['Student ID' => '22469051', 'Name' => 'Ama Boateng', 'Score' => 74.0],
    ['Student ID' => '22469089', 'Name' => 'Kofi Owusu', 'Score' => 62.5],
];

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "=== CSV Export ===\n";
echo $csvExporter->export($scores) . "\n\n";

echo "=== Markdown Export ===\n";
echo $mdExporter->export($scores) . "\n\n";

$csvPath = saveReport($csvExporter, $scores, 'dcit201_scores');
$mdPath = saveReport($mdExporter, $scores, 'dcit201_scores');

echo "Saved CSV report to: {$csvPath}\n";
echo "Saved Markdown report to: {$mdPath}\n\n";

try {
    $className = ReportExporter::class;
    $exporter = new $className('Test Report', '2026-12-28');
} catch (Error $e) {
    echo "Instantiating ReportExporter blocked: " . $e->getMessage() . "\n";
}
